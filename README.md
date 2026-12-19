# KPC website

One accessible website where the Kurdistan Paralympic Committee publishes its news, events and
competition results in Sorani Kurdish, English and Arabic.

Built as a proposal for KPC; not yet in official use.

## Setup

Requirements: PHP 8.4, Composer, Node.js, MySQL.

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
| Client interview notes                      | Starkster    |
| ERD                                         | roderio      |
| Database models and migrations              | Bionicdragon |
| Model factories                             | Starkster    |
| Demo data seeder                            | roderio      |
| Role middleware and post policy, with tests | roderio      |
