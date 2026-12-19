# KPC website

**Proposal:** one accessible website where the Kurdistan Paralympic Committee publishes its
news, events and competition results in Sorani Kurdish, English and Arabic, instead of only on Facebook.

## Setup

Requirements: PHP 8.4, Composer, Node.js. The app uses SQLite by default.

```bash
git clone <repo-url> kpc
cd kpc
composer run setup        # installs dependencies, creates .env, runs migrations, builds assets
php artisan db:seed       # adds demo accounts and sample content
composer run dev          # starts the server, queue and Vite
```

With Laravel Herd the site is served at `http://kpc.test`. Without Herd, `composer run dev`
serves it at `http://localhost:8000`.

To start over with fresh demo data: `php artisan migrate:fresh --seed`.

## Demo accounts

| Role   | Email             | Password | Access                                                                      |
| ------ | ----------------- | -------- | --------------------------------------------------------------------------- |
| Admin  | `admin@kpc.test`  | `12345`  | Everything, including `/admin`; can edit any post                           |
| Editor | `editor@kpc.test` | `12345`  | Dashboard and articles; can edit only their own posts; gets 403 on `/admin` |

These accounts are for local development only.

## Database (ERD)

![KPC database ERD](docs/KPC_DB_ERD.png)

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
