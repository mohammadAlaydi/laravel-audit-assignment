# Initial audit findings

Project: Blog CMS, https://github.com/YasserElgammal/blog-cms
Original commit: f5663fb (full commit available in git history)
Environment: local Windows, PHP 8.4, Laravel 12, SQLite; no external target was tested

The project has authentication, role gates, Eloquent relationships, CRUD and browser views. Dependencies were installed without running third-party install scripts. The first pass did not change tracked application code. The existing suite passed: 50 tests and 150 assertions. The frontend build passed.

| Issue | File and line at original commit | Severity | Evidence / suggested fix |
|---|---|---|---|
| Stored script in published post | app/Http/Requests/Admin/PostRequest.php:29 and resources/views/front/post.blade.php:38 | High | Local test saved a script marker as post content; GET returned status 200 with the raw script. A writer can create a published post. Sanitize allowed HTML on output and retain formatting. |
| Newsletter job uses a nonexistent setting | app/Jobs/NewsLetterWeekly.php:41-44; database/migrations/2023_01_05_224832_create_settings_table.php | High | The local job failed with TypeError because contact_mail is null; the schema and settings form use contact_email. Use the existing field and handle missing settings safely. |
| Newsletter query selects unpublished drafts | app/Jobs/NewsLetterWeekly.php:35 | High | The local query included a draft. The current job crashes before delivery because of the separate setting bug; once that is fixed, the draft can be passed into the email. Filter to published posts. |
| Home and category lists omit the author avatar | app/Http/Controllers/Front/HomeController.php:16; app/Models/Category.php:36 | Medium | Local fixture had avatar audit/avatar-test.png in the database but the restricted author select returned NULL. The post card uses $post->user->avatar, so it displays the default. Include the avatar column. |
| Category API eagerly loads posts it never returns | app/Http/Controllers/Api/ApiCategoryController.php:27; app/Http/Resources/CategoryResource.php:20-24 | Medium | The local category lookup used two queries and hydrated 11 posts although the resource returns only id, name and slug. Avoid the unused relation. |
| Tag list hydrates whole posts to count them | app/Http/Controllers/Admin/TagController.php:24; resources/views/admin/tag/index.blade.php:43 | Medium | The page loads all related post models for each listed tag but displays only the count. Use withCount and the posts_count attribute. |

Validation is limited to the local isolated database and source traces. Potential SQL injection was checked as a lead: the search term is passed through Laravel's bound query builder rather than concatenated into raw SQL. It was not reported as confirmed SQL injection. Authentication, CSRF and the existing ownership checks were examined in the relevant paths; this is not a complete security certification.

Skills used in the initial review:
- awesome-security-audit: source-to-sink and authorization review (https://github.com/khasky/awesome-agent-skills/tree/main/skills/awesome-security-audit)
- awesome-performance-audit: local workload and unnecessary model hydration (https://github.com/khasky/awesome-agent-skills/tree/main/skills/awesome-performance-audit)
- awesome-database-audit: query and schema review (https://github.com/khasky/awesome-agent-skills/tree/main/skills/awesome-database-audit)
- awesome-architecture-audit: code flows and documentation (https://github.com/khasky/awesome-agent-skills/tree/main/skills/awesome-architecture-audit)
- awesome-regression-sweep: original build and existing automated tests (https://github.com/khasky/awesome-agent-skills/tree/main/skills/awesome-regression-sweep)

The installed local versions of database, architecture and regression skills were already present; security and performance were installed from the same online collection at commit b731bd3ef9680c71af5824a2fc0c83201f63ab32. Their instructions were read before use. This report is the baseline; it does not claim every possible issue was checked.
