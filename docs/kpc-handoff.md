# Handoff: KPC website (CMPE 410 Laravel project), continue in Claude Code

**Focus of next session:** keep developing the KPC website in the repo, starting with the Sprint 1 checkpoint due **Sun 2026-12-20, 11:59 PM (Asia/Baghdad)**.

## Working agreement (most important)

- **Guide, don't write the code.** The user explicitly asked for this. Give steps, commands, docs pages, hints and review feedback. Don't write files for them. They must type the code themselves, because 40% of the grade is an individual code defense plus a live change with no AI.
- End each step with a short **self-check question** they should be able to answer in the defense.
- The user prefers short, broken-up answers with no long paragraphs.
- Remind them to **log AI use in `docs/AI_LOG.md`**. They need 2 AI code reviews (each finding accepted or rejected, with a reason) and at least 2 cases where AI was wrong. One "AI was wrong" case is already logged.
- **Pre-push routine:** `npm run check:fix && composer lint`, then `composer ci:check`. CI has already failed on Pint `concat_space`, unused imports and PHPStan generics. Suggest a git pre-commit hook.

## Where things live (read these, don't re-derive)

- Repo: `github.com/roderio/kpc`. Read `README.md` (setup, demo accounts, roles, interview, who built what), `docs/AI_LOG.md`, `docs/KPC_DB_ERD.png`, and `git log`.
- Plan doc (sprints, backlog KPC-1…KPC-25, Definition of Done, risks): https://claude.ai/artifact/1z4P5oehTTfxF9R2xA7Aay. It's private to the user, so ask them to paste the parts you need.
- Course brief: `CMPE_410_Project_-_Fall_2026.pdf` is **not in the repo**. Ask the user to put it in `docs/`. Key points:
    - 8 requirements: real client; 2+ roles enforced on the server; 5+ models with 1-to-many and many-to-many plus an ERD; 5+ controllers including resource controllers, named routes and groups; migrations + factories + seeders (`migrate --seed`); Form Requests on every form; responsive UI; Git repo
    - Grading: demo 20%, individual defense 40%, software 25%, process 15%, bonuses up to +25% (public repo, deployed, Pest tests, JS front end, AI feature, real use)
    - Final submission due **2027-01-03**

## Decisions already made

- **Stack:** Laravel 13 + React/TypeScript via Inertia (React starter kit) for **all** pages, admin included. The lecturer approved React as long as the students own the code. No Filament, no WorkOS.
- **Roles:** `role` column on users (`admin` / `editor`, default `editor`), `EnsureUserHasRole` middleware with alias `role:`, `User::hasAnyRole()` (their own helper, strict `in_array`), and a `PostPolicy` with `before()` returning `true` for admins and `null` otherwise.
- **Data:** 7 models: User, Post, Category, Tag, Sport, Athlete, Event. The pivots are `post_tag` and `athlete_event`. **Results live on the `athlete_event` pivot** (`position` int, `medal` enum). Translatable text is stored in JSON columns (`en`/`ar`/`ckb`); spatie/laravel-translatable is planned for Sprint 2.
- **Client:** KPC, represented by a KPC member (the user's relative). It is effectively a **mock/proposal client**. The README says "not yet in official use", so **don't claim the "in real use" bonus**. The client wants it easy to use and to run, Sorani by default (RTL), accessibility as a must, news/events/results, an optional approval switch (`posts.status` draft/pending/published), and red/green/yellow accents on white.
- **Hosting:** the DigitalOcean student credit has ended (verified), so use **Azure for Students ($100)**, with Heroku as a fallback. Domain: a free `.me` (Namecheap) or `.tech` from the Student Pack. Check that those offers are still live before relying on them.
- **CI:** `.github/workflows/tests.yml` runs `composer setup` and `composer ci:check`; `.env.example` uses sqlite so CI works.

## Status as of 2026-12-19 20:30

**Done (on GitHub):** migrations, models, factories (with an admin state), PHPStan clean, `EnsureUserHasRole` middleware, seeder with `admin@kpc.test` / `editor@kpc.test` (password is in the seeder and README), README mostly complete, ERD, AI_LOG started.

**Outstanding for the checkpoint (needs interview notes, ERD, migrations, seeders, login with roles, all pushed):**

1. **Admin-only route group:** `auth` + `verified` + `role:admin`, `prefix('admin')`, `name('admin.')`, one page named `admin.index`. The current group uses `role:admin,editor` and only covers `dashboard` and `manage_article`.
2. **Push `PostPolicy`.** It isn't on GitHub yet. Editors can update/delete only their own posts.
3. **`tests/Feature/RoleAccessTest.php`** (6 tests: guest redirect, editor 403, admin 200, own post, other's post, admin any post). Problems in the user's draft:
    - stray `<!-- ` before `<?php`
    - a redundant `uses(RefreshDatabase::class)` (already in `tests/Pest.php`)
    - `route('admin')` should be `route('admin.index')`
    - should use the factory states
4. **Fix cascades:** `posts.user_id`, `posts.category_id` and `athletes.sport_id` still `cascadeOnDelete()`. Discuss restrict vs nullOnDelete with the user.
5. **Seeder:** attach athletes to events **with pivot data** (`position`, `medal`) so the demo has results, and fill the `ckb` strings, which are currently empty.
6. **README fixes:**
    - add Tech stack, Running tests, and AI use sections
    - replace GitHub usernames (roderio / Starkster / Bionicdragon) with real names
    - change PHP 8.4 to 8.3+
    - set `APP_NAME=KPC`
7. **AI_LOG:** the round labels are mixed up (the real round 1 is missing), the result path is wrong (the file is `docs/KPC_DB_ERD.png`), and the migration review isn't logged yet. Also log that the previous assistant wrongly claimed `hasAnyRole` didn't exist, because it was reading an unpushed repo state.
8. `routes/web.php`: `__DIR__ . '/settings.php'` will fail Pint. Run `composer lint`.
9. **Fresh-clone test** with a new database, then `git tag checkpoint-1 && git push --tags`.

**After the checkpoint:** Sprint 2 (Dec 21–27) covers React news/athletes/events pages, admin CRUD with resource controllers + Form Requests, and Sorani/Arabic/English with RTL (use logical Tailwind classes). Sprint 3 (Dec 28–Jan 2) covers accessibility, AI translation, search, more Pest tests, the client feedback session and deployment. See the plan doc for the full backlog.

## Team

- **Mahmood (user):** Scrum Master and tech lead. Roles/policy, React public pages, i18n, AI feature, deployment.
- **Ali (partner):** database, admin CRUD, athletes/events pages, tests, README.

Both must be able to explain every file.

## Suggested skills (call via the Skill tool, if installed)

- `mattpocock-skills:teach`: the guiding, not-writing style the user wants
- `mattpocock-skills:code-review`: produce the 2 required AI code reviews; have the user accept or reject each finding in AI_LOG
- `mattpocock-skills:tdd`: Pest feature tests for roles, policy and CRUD
- `mattpocock-skills:diagnosing-bugs` or `engineering:debug`: CI and runtime failures
- `mattpocock-skills:grill-me`: defense prep (route, relationship, policy and migration questions; live-change drills)
