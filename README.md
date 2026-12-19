# KPC website

One accessible website where the Kurdistan Paralympic Committee publishes its news, events and
competition results in Sorani Kurdish, English and Arabic.

Built as a proposal for KPC; not yet in official use.

## Setup

Requirements: PHP 8.3+, Composer, Node.js, MySQL.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `kpc`, then set `DB_CONNECTION=mysql` in `.env` (and
`DB_USERNAME` / `DB_PASSWORD` if yours differ from `root` with no password).

```bash
php artisan migrate --seed
composer run dev
```

With Laravel Herd the site is served at `http://kpc.test`; without Herd, at `http://localhost:8000`.

## Demo accounts

| Email             | Password | Role   |
| ----------------- | -------- | ------ |
| `admin@kpc.test`  | `12345`  | admin  |
| `editor@kpc.test` | `12345`  | editor |

These accounts are for local development only.

## Roles

| Can…                                      | Admin | Editor         |
| ----------------------------------------- | ----- | -------------- |
| Open the dashboard and article management | Yes   | Yes            |
| Open `/admin`                             | Yes   | No (403)       |
| View posts                                | Yes   | Yes            |
| Create posts                              | Yes   | Yes            |
| Edit posts                                | Any   | Only their own |
| Delete posts                              | Any   | Only their own |
| Restore or permanently delete posts       | Yes   | No             |

New accounts get the editor role by default.

## Tech stack

- Laravel 13 (PHP 8.3+), MySQL
- React + TypeScript via Inertia (Laravel React starter kit)
- Tailwind CSS, shadcn/ui
- Pest for tests, PHPStan and Pint for code quality

## Running tests and checks

```bash
php artisan test          # tests only
composer ci:check         # everything CI runs: formatting, types, PHPStan, Pint, tests
```

## AI use

All AI use is logged in [`docs/AI_LOG.md`](docs/AI_LOG.md): the ERD critique,
code reviews, the cases where AI was wrong, and which tools we used.

## Database (ERD)

![ERD](docs/KPC_DB_ERD.png)

## Client interview (Dec 18, 2026)

**Client:** Kurdistan Paralympic Committee (KPC), represented by Dler Bahjat Abdullah, KPC member.

**Problem:** KPC shares news only on Facebook, irregularly, with no central place for
news, events and results.

**Findings**

- Users: 1–2 staff post content; they are comfortable with computers.
- Language: mostly Sorani Kurdish (RTL); English and Arabic secondary.
- Content: news, events, competition results.
- Accessibility: required, since the audience includes people with disabilities.
- Approval: not required; an admin switch to turn approval on/off is wanted.
- Branding: KPC logo (in repo); white base with red, green, yellow accents for the
  public site; light/dark mode switch in the dashboard.
- Domain: none yet.

## Who built what

| Feature                                     | Built by     |
| ------------------------------------------- | ------------ |
| Client interview notes                      | Mahmood Dler |
| ERD                                         | Mahmood Dler |
| Database models and migrations              | Ali Ary      |
| Model factories                             | Ali Ary      |
| Demo data seeder                            | Mahmood Dler |
| Role middleware and post policy, with tests | Mahmood Dler |
