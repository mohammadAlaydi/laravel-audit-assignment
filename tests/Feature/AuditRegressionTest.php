<?php

namespace Tests\Feature;

use App\Jobs\NewsLetterWeekly;
use App\Mail\NewsLetter;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use Tests\Traits\CreatesBasicData;

class AuditRegressionTest extends TestCase
{
    use CreatesBasicData, RefreshDatabase;

    public function test_post_page_and_api_remove_unsafe_html_but_keep_formatting(): void
    {
        $data = $this->createBasicData();
        $content = '<p>hello <strong>reader</strong></p><script>alert(123)</script><a href="javascript:alert(1)" onclick="alert(2)">link</a>';
        $post = Post::factory()->create(['user_id' => $data['user']->id, 'category_id' => $data['category']->id, 'status' => true, 'content' => $content]);
        $page = Page::factory()->create(['user_id' => $data['user']->id, 'content' => $content]);

        $this->get('/post/'.$post->slug)->assertOk()->assertSee('<strong>reader</strong>', false)->assertDontSee('<script>alert(123)</script>', false)->assertDontSee('javascript:alert(1)', false)->assertDontSee('onclick="alert(2)"', false);
        $this->get('/page/'.$page->slug)->assertOk()->assertSee('<strong>reader</strong>', false)->assertDontSee('<script>alert(123)</script>', false);
        $response = $this->getJson('/api/posts/'.$post->id)->assertOk();
        $this->assertStringNotContainsString('<script>', $response->getContent());
    }

    public function test_newsletter_uses_the_configured_email_and_excludes_drafts(): void
    {
        $data = $this->createBasicData();
        $data['user']->update(['news_letter' => true]);
        $published = Post::factory()->create(['user_id' => $data['user']->id, 'category_id' => $data['category']->id, 'status' => true]);
        $draft = Post::factory()->create(['user_id' => $data['user']->id, 'category_id' => $data['category']->id, 'status' => false]);
        Mail::fake();

        (new NewsLetterWeekly())->handle();

        Mail::assertSent(NewsLetter::class, function (NewsLetter $mail) use ($published, $draft) {
            return $mail->website_email !== '' && $mail->posts->contains('id', $published->id) && ! $mail->posts->contains('id', $draft->id);
        });
    }

    public function test_author_avatar_is_shown_on_home_and_category_pages(): void
    {
        $data = $this->createBasicData();
        $data['user']->update(['avatar' => 'images/profiles/audit-avatar.png']);
        Post::factory()->create(['user_id' => $data['user']->id, 'category_id' => $data['category']->id, 'status' => true]);

        $this->get('/')->assertOk()->assertSee('storage/images/profiles/audit-avatar.png', false);
        $this->get('/category/'.$data['category']->slug)->assertOk()->assertSee('storage/images/profiles/audit-avatar.png', false);
    }

    public function test_category_api_does_not_fetch_unused_posts(): void
    {
        $data = $this->createBasicData();
        $queries = [];
        DB::listen(function ($event) use (&$queries) { $queries[] = strtolower($event->sql); });

        $this->getJson('/api/categories/'.$data['category']->id)->assertOk();

        $this->assertFalse(collect($queries)->contains(fn ($sql) => str_contains($sql, 'from "posts"') || str_contains($sql, 'from `posts`')));
    }

    public function test_tag_list_counts_posts_without_loading_the_post_models(): void
    {
        $data = $this->createBasicData();
        $data['user']->update(['role_id' => 2]);
        $tag = Tag::factory()->create();
        $post = Post::factory()->create(['user_id' => $data['user']->id, 'category_id' => $data['category']->id]);
        $tag->posts()->attach($post);

        $response = $this->actingAs($data['user'])->get(route('admin.tag.index'))->assertOk();
        $listed = $response->viewData('tags')->firstWhere('id', $tag->id);
        $this->assertSame(1, $listed->posts_count);
        $this->assertFalse($listed->relationLoaded('posts'));
    }
}
