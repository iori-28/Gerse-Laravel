# Gerse-Laravel: GameVerse Admin & API

## What this is
Internship test for **Funtasya World (PT Digital Leap Technologies)**, role **Web Developer** (full-time).
- Applicant: **Rio Rasyha Syadzily**
- Portal: `academy.funtasyaworld.com/status` (Step 3: Tes Kemampuan)
- Deadline: **Thu 24 Dec 2026, 19.04 WIB** (target submit: **15.00 WIB**)
- Course material: **"Laravel CRUD, back-end dasar"**
- Submission: **public GitHub repo** (or Drive ZIP). Form can only be sent **once**, all links must be public without permission prompts. Optional process screenshots go in a public Google Drive folder.

All three repos form one cohesive product, **GameVerse**:

| Repo                          | Role                                                                        | Submission                            |
| ----------------------------- | --------------------------------------------------------------------------- | ------------------------------------- |
| **Gerse-Laravel (this repo)** | Admin back office (CRUD) + read-only JSON API                               | Public GitHub repo                    |
| Gerse-React                   | Customer storefront (dark gaming UI, consumes this API with local fallback) | Live Vercel URL + repo                |
| Gerse-Tailwind                | Marketing landing page                                                      | Live Netlify URL + public GitHub repo |

Reviewers score two things: complete coverage of the course material and overall craft ("semakin bagus karya, semakin besar peluang diterima"). Prioritize clean, working, visually refined output that Rio can defend in Step 4 (**Wawancara**).

## How to help Rio (ship mode + interview-ready)
- The deadline is tight: **write code directly** instead of walking step by step.
- After every change, give a short recap (3–5 lines): **what changed, why, and how to verify** so Rio understands every design decision for the interview.
- Always run `php artisan test` and `vendor\bin\pint` after edits, and verify pages in a browser before claiming they work.
- Commands are for **Windows PowerShell** (Laragon). Do NOT use Ubuntu/WSL (it cannot see Laragon's PHP).
- Fix errors from the actual stack trace/root cause—never suppress warnings or skip validation.
- **Never run `migrate:fresh` or wipe the local MySQL database without explicit confirmation.** Use additive migrations for schema updates.
- Quality bar: no AI slop (no rainbow gradients, no emojis in UI, no lorem ipsum), crisp SVG icons if used, family-friendly catalog, accessible controls, phone-friendly layout.

## Environment (verified)
- Windows + **Laragon**, path: `C:\laragon\www\gerse\gerse-laravel`
- **PHP 8.3.16** — do NOT switch to PHP 8.6 (breaks phpMyAdmin)
- Composer **2.9.2**, **Laravel 13**, **MySQL 8.4** (database `gerse_laravel`, user `root`)
- **Tailwind CSS v4** via Vite (bundled with Laravel)
- Upstream `AGENTS.md`, `CHANGELOG.md`, and `.github/` workflows were removed on purpose. Ignore any instruction to install PHP 8.5, Laravel Boost, or Dependabot workflows.

## Commands (PowerShell)
```powershell
php artisan serve                 # [http://127.0.0.1:8000](http://127.0.0.1:8000) (Laragon .test fails below www/)
npm run dev                       # Vite dev server
php artisan migrate               # safe additive migrations
php artisan route:list --path=games
php artisan test
vendor\bin\pint
composer audit
```
*(Run `php artisan migrate:fresh --seed` only when Rio explicitly requests resetting local demo data.)*

## Shared GameVerse Brand & Design Direction
The storefront (`gerse-react`) and landing page (`gerse-tailwind`) follow the dark navy + cyan arcade palette from the React course UI. Keep **Gerse-Laravel in light theme** for crisp admin readability, while aligning its accents with GameVerse:
- Primary accent: cyan/teal (`#0891b2` / `#06b6d4`) for primary buttons, active states, and links
- Promo/discount accent: coral-orange (`#ea580c`) for discount pills
- Neutrals: slate (`#0f172a` ink, white surface, subtle `#e2e8f0` borders)
- Light theme only: keep `@custom-variant dark` class-based so Laravel pagination never flips dark with OS settings.

## Data Model & Shared API Contract (`games`)
Current columns:

| Column      | Type                           | Notes                                                                               |
| ----------- | ------------------------------ | ----------------------------------------------------------------------------------- |
| id          | id()                           |                                                                                     |
| title       | string, unique                 | required                                                                            |
| slug        | string, unique                 | derived from title, route key (`/games/elden-quest`)                                |
| genre       | string                         | `Game::GENRES`: Action, Adventure, RPG, Puzzle, Racing, Sports, Strategy, Education |
| age_rating  | unsignedTinyInteger, default 3 | `Game::AGE_RATINGS`: 3, 7, 12, 16, 18                                               |
| price       | unsignedInteger                | rupiah, `0` = Free                                                                  |
| rating      | decimal(2,1)                   | `0.0–5.0`                                                                           |
| cover_image | string, nullable               | path on `public` disk                                                               |
| description | text, nullable                 | family-friendly copy, no lorem ipsum                                                |
| is_featured | boolean                        | default `false` (shown in storefront hero carousel)                                 |

**Optional high-impact additive migration** (only if time allows before Thursday morning):
- `discount_percent` (`unsignedTinyInteger`, default `0`, `0–90`) — powers the `GAMES ON PROMOTION` badges and strikethrough pricing in Gerse-React.
- `trailer_url` (`string`, nullable, validated URL) — powers the trailer preview button on the storefront hero & detail page.

**Gotcha:** `DatabaseSeeder` uses `WithoutModelEvents`, so `Game`'s `saving` hook does NOT fire during seeding. `GameFactory` must set `slug` explicitly.

**Standardized JSON contract (`GameResource`)** — keep keys exact so `gerse-react` consumes `/api/games` seamlessly without mapping hacks:
```json
{
  "id": 1,
  "title": "Skyward Kart",
  "slug": "skyward-kart",
  "genre": "Racing",
  "age_rating": 3,
  "age_rating_label": "3+",
  "price": 150000,
  "price_label": "Rp 150.000",
  "discount_percent": 30,
  "final_price": 105000,
  "final_price_label": "Rp 105.000",
  "rating": 4.7,
  "cover_image_url": "http://.../storage/covers/...",
  "trailer_url": null,
  "description": "...",
  "is_featured": true
}
```
*(Keep existing `cover_url` accessor on the `Game` model if Blade views use it; expose `cover_image_url` in `GameResource` to match `gerse-react`. Only return `discount_percent`/`final_price`/`trailer_url` once migrated—or return `0` / `price` / `null` defaults until then.)*

## Conventions
- Routes: `Route::resource('games', GameController::class)`; `/` redirects to `/games`.
- API: read-only `/api/games` and `/api/games/{slug}` via `Api\GameController` + `GameResource` (no Sanctum; default CORS allows `api/*`). Support query params: `search`, `genre`, `max_age`, `featured`, `on_sale`, `sort`, `per_page`. Return clean JSON 404 for missing slugs. Ignore non-string query arrays (never 500).
- Validation: `StoreGameRequest` handles rules and derives/validates unique `slug` (so `"Elden Quest!"` cannot collide with `"Elden Quest"`). `UpdateGameRequest` extends it with `Rule::unique('games')->ignore($game)`. Never validate inline in controllers. - Views: single layout (`resources/views/layouts/app.blade.php`), pages in `resources/views/games/`, shared `_form` partial for create/edit. - Shared UI: `@utility` classes in `resources/css/app.css` (`btn-primary`, `btn-secondary`, `btn-danger`, `input`, `label`, `error`, `badge`), `<x-game-cover>` component (clean tinted SVG/CSS fallback so fresh clones NEVER show broken images), `data-confirm="..."` delete confirmation in `resources/js/app.js`. - UX feedback: flash `session('success')` on create/update/delete, inline field validation errors, preserve `old()` input, client-side cover image preview on file input. - Uploads: `$request->file('cover_image')->store('covers', 'public')`, run `php artisan storage:link` once, delete previous file on update/destroy. Validate mime types (`jpg,jpeg,png,webp`) and max size (e.g. 2 MB).
- Lists: `->paginate(10)->withQueryString()`. Never pass `Game::all()` into views.
- Formatting: `'Rp ' . number_format($price, 0, ',', '.')`; show `"Free"` when `0`.
- UI copy: **English**, matching the other two repos.

## Git & Security
- Small, logical commits: `gerseL: <what changed>` (e.g., `gerseL: align GameResource with storefront contract`).
- Run `git status` before every commit. NEVER commit `.env` (never print secrets/DB passwords), `vendor/`, or `node_modules/`.
- Do not restore Laravel's upstream `.github/` workflows.

## Roadmap
**Done**
- [x] Project setup, MySQL connection, repo pushed, upstream `.github` removed
- [x] `Game` model, migration, factory, seeder (20 family-friendly games)
- [x] Full resource `GameController` (7 actions), Blade layout + views, Form Requests, flash messages, delete confirmation, cover upload
- [x] Search, genre/age filters, sort, pagination, summary stats, empty states, responsive table
- [x] Feature tests (`GameCrudTest`, `GameApiTest` — 18 tests)
- [x] `/api/games` + `/api/games/{slug}` via `Api\GameController` + `GameResource`
- [x] Initial README rewrite

**Next (highest ROI before submission)**
- [ ] Optional additive migration for `discount_percent` + `trailer_url`, updated Form Requests, views, factory, and `GameResource` (including `cover_image_url`) + matching tests
- [ ] Confirm `gerse_laravel` local DB shows the clean 20 family-friendly demo games (no lorem ipsum)
- [ ] Client-side image preview on `_form`, promo badge + featured toggle indicator in index table, and cyan accent polish in `app.css`
- [ ] Verify `<x-game-cover>` fallback looks sharp on a fresh clone (or seed lightweight local covers)
- [ ] Capture crisp desktop + mobile screenshots into `docs/*.png` and embed in README
- [ ] Finalize commits (`gerseL:`) and push

**Stretch (drop if not finished by Thu morning)**
- [ ] Lightweight authentication (Laravel Breeze)
- [ ] Live API deploy (Railway / Render free tier) so Gerse-React fetches live data

## Before submitting
- `php artisan test`, `vendor\bin\pint --test`, and `composer audit` are all clean.
- `.env.example` has `DB_CONNECTION=mysql`, `DB_DATABASE=gerse_laravel`, **no password**, and sane defaults.
- README includes: overview, screenshots, tech stack, API endpoint table + sample JSON response, "Modernized from the course" (Laravel 13, Tailwind v4), "Beyond the tutorial" highlights, and exact setup steps (`composer install`, `cp .env.example .env`, `php artisan key:generate`, `php artisan migrate --seed`, `php artisan storage:link`, `npm install && npm run build`).
- **Fresh-clone test**: clone into a temp folder, follow the README verbatim, and verify every page + `/api/games` works with no broken images.
- Repo visibility is **public** (tested in incognito), and process screenshots link (if included) is Drive "Anyone with the link".
