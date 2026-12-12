# AI usage

i used Codex to help with the Laravel project audit and the assignment report

## Prompt

“these are the requirments of this assignment i want you to search for a larvel project from github  بحيث يحتوي على:

Database & Eloquent Relationships.

Authentication & Authorization.

CRUD Operations.

عدة Models وControllers.

واجهات استخدام قابلة للتشغيل. find it and install it and install and use Skill Category

المطلوب فحصه

Security Audit

SQL Injection, XSS, CSRF, Authorization, Mass Assignment

Performance Audit

Response Time, Caching, Resource Consumption

Database Optimization

N+1 Queries, Indexing, Eloquent Queries

Code Review & Architecture

Clean Code, SOLID, Laravel Best Practices

Testing & Quality Assurance

Functional Testing, Edge Cases, Error Handling do that and tell me when u finish and give me a report of what u have found if there is any decicions to make tell me i will choose ”

later i asked: “good proceed with next requirments and show me the before and after tests ”

## How AI was used

i used it to understand the assignment and explain it to me and solve it step by step
i asked Codex to help me find and set up the Blog CMS project and used five skills to review security performance database queries architecture and testing

the first audit found unsafe HTML in posts a newsletter error and a query that included drafts. it also found a missing author avatar and two places that loaded extra post data

after that Codex helped fix the issues and prepared the audit report with the findings and results

## What was checked

the saved test results show 50 tests passed before the changes and 55 tests passed after the changes. the local newsletter check used fake mail and did not send real emails

the category API check went from 2 queries to 1 query. the unsafe script appeared in the original post response but did not appear in the response after the fix. the full details are in the audit report
