# Audit results after changes

## Project and setup

project: Blog CMS by Yasser Elgammal
source: https://github.com/YasserElgammal/blog-cms
original commit: f5663fb
local setup: PHP 8.4 Laravel 12 SQLite and Vite

this project has a public blog an admin panel users roles posts categories tags comments and Eloquent relationships. the existing audit records say the project was run locally with sample data and the first audit was saved before the application code was changed.

## Skills

| Area | Skill | What was checked |
|---|---|---|
| security | awesome-security-audit | input to output authorization SQL XSS CSRF and mass assignment |
| performance | awesome-performance-audit | work performed on the local category and tag requests |
| database | awesome-database-audit | Eloquent relationships queries and migrations |
| architecture | awesome-architecture-audit | controllers models views and documentation |
| testing | awesome-regression-sweep | the existing test suite frontend build and regression checks |

The first three installed skills used for database architecture and regression were already available locally. Security and performance were installed from https://github.com/khasky/awesome-agent-skills at b731bd3ef9680c71af5824a2fc0c83201f63ab32. Each skill was applied as a guided review; these are not independent automated scanner results.

## Findings and fixes

| Issue | Original file and line | Severity | Before | Fix and after |
|---|---|---|---|---|
| unsafe post HTML | app/Http/Requests/Admin/PostRequest.php:29; resources/views/front/post.blade.php:38 | High | a local published post returned a script marker in the HTML response | sanitize post and page HTML and post API content with Symfony HTML Sanitizer. the same local response no longer contained the marker and safe bold formatting remained |
| newsletter failed | app/Jobs/NewsLetterWeekly.php:41-44 | High | the job used contact_mail but the settings table has contact_email. the local job raised a TypeError | use contact_email with configured mail defaults. the local job completed with Mail fake |
| newsletter selected drafts | app/Jobs/NewsLetterWeekly.php:35 | High | the original query selected a local draft. the separate email field error stopped the job before delivery | filter to published posts. after the fix 14 captured messages included the published post and none included the draft |
| missing author avatar | app/Http/Controllers/Front/HomeController.php:16; app/Models/Category.php:36 | Medium | the home query returned NULL for an author avatar that existed in the database | select avatar with the author. the local home and category pages displayed the avatar path |
| category API loaded unused posts | app/Http/Controllers/Api/ApiCategoryController.php:27 | Medium | a category lookup ran 2 queries and loaded 11 posts the response did not use | stop loading the posts relation. the same category lookup ran 1 query |
| tag list loaded whole posts to count them | app/Http/Controllers/Admin/TagController.php:24; resources/views/admin/tag/index.blade.php:43 | Medium | the list loaded related post models just to show a count | use withCount. the checked list loaded no post relations and the fixture tag still showed a count of 2 |

## Validation and limits

- before changes the project tests passed: 50 tests and 150 assertions
- after changes the tests passed: 55 tests and 168 assertions
- npm run build passed before the changes
- the five new regression tests check HTML sanitization the newsletter avatars the category API query and tag counts
- all dynamic checks used local test data. mail was captured with Mail fake and no real emails were sent
- response-time percentiles and production load were not measured. fewer database queries or hydrated models do not by themselves prove a specific latency improvement
- the initial audit considered the search query as a possible SQL injection issue. it uses query-builder parameter binding so that lead was not reported as confirmed injection
- static checks were repeated on the changed paths and the related regression tests were rerun. this does not prove the entire project is secure or production ready
- the original and after evidence is in audit/baseline-results.txt audit/after-results.txt and tests/Feature/AuditRegressionTest.php
- these results come from the saved local audit logs. the student should review the findings, code and results before submitting; the logs do not establish that the student independently performed those checks

## Sources

- original project: https://github.com/YasserElgammal/blog-cms
- audit skills: https://github.com/khasky/awesome-agent-skills
- sanitizer documentation: https://symfony.com/doc/7.4/html_sanitizer.html
