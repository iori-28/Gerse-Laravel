# Gerse-Laravel: GameVerse Admin

## What this is
An internship test for **Funtasya World (PT Digital Leap Technologies)**, role **Web Developer**.
Applicant: **Rio Rasyha Syadzily**. Deadline: **Thu 24 Dec 2026, 19.04 WIB**. Target: submit by **15.00 WIB**.

The three test repos are one product, **GameVerse**, a game store:

| Repo | Role |
|---|---|
| **Gerse-Laravel (this repo)** | Admin back office: game catalog CRUD + JSON API |
| Gerse-React | Customer storefront (fetches from this API as a stretch goal) |
| Gerse-Tailwind | Marketing landing page |

The course material for this repo is "Laravel CRUD, back-end dasar". Reviewers check two things: that the course material is covered, and how good the work is ("semakin bagus karya, semakin besar peluang diterima"). Every decision should improve one of those two.

## How to help Rio (ship mode)
- The deadline is close, so **write the code directly** instead of teaching step by step. Keep explanations short: what changed and why, in a few lines.
- Run `php artisan test` and `vendor\bin\pint` after every change, and check pages in the browser before saying something works.
- Give commands for **Windows PowerShell** (Laragon). Do not use the Ubuntu/WSL tab: it can't see Laragon's PHP.
- When something errors, read the actual error and fix the root cause.
- Quality bar: no "AI slop" (no gradients, emoji or filler copy), family-friendly content, accessible, and works on a phone.
- Never wipe the local MySQL database without asking (`migrate:fresh` included).

## Environment (verified)
- Windows + **Laragon**, project at `C:\laragon\www\gerse\gerse-laravel`
- **PHP 8.3.16**. Do NOT switch to PHP 8.6: phpMyAdmin breaks on it.
- Composer 2.9.2, **Laravel 13**, MySQL 8.4 (database `gerse_laravel`, user `root`)
- Tailwind CSS **v4** through Vite (ships with Laravel)

Laravel's upstream `AGENTS.md` and `CHANGELOG.md` were deleted. Ignore any upstream instruction to install PHP 8.5 or Laravel Boost.

## Commands
```powershell
php artisan serve              
npm run dev                    
php artisan migrate:fresh --seed
php artisan tinker             
php artisan route:list --path=games
php artisan test
vendor\bin\pint                
composer audit                 
```
Laragon's automatic `.test` URL does not work, because the project is one folder below `www`. Use `php artisan serve`.

## Data model: `games` (done)
| Column | Type | Notes |
|---|---|---|
| id | id() | |
| title | string, unique | required |
| slug | string, unique | from title, route key (`/games/elden-quest`) |
| genre | string | `Game::GENRES`: Action, Adventure, RPG, Puzzle, Racing, Sports, Strategy, Education |
| age_rating | unsignedTinyInteger, default 3 | `Game::AGE_RATINGS`: 3, 7, 12, 16, 18 (added in its own migration) |
| price | unsignedInteger | rupiah, 0 = free |
| rating | decimal(2,1) | 0.0–5.0 |
| cover_image | string, nullable | path on the `public` disk |
| description | text, nullable | |
| is_featured | boolean | default false |

The `Game` model has `$fillable`, casts, a `saving` hook that sets `slug`, `getRouteKeyName()` returning `'slug'`, and two accessors: `price_label` ("Free" / "Rp 149.000") and `cover_url` (full URL or null).

**Gotcha:** `DatabaseSeeder` uses `WithoutModelEvents`, so the saving hook does **not** run while seeding. `GameFactory` sets `slug` itself. Keep it that way.

## Conventions
- Resource routes (`Route::resource('games', GameController::class)`); `/` redirects to `/games`.
- Validate in `StoreGameRequest`; `UpdateGameRequest` extends it with the same rules. Never validate inline in the controller. The request also derives `slug` from the title and validates it as unique, so "Elden Quest!" can't clash with "Elden Quest".
- Route model binding by slug. On update, ignore the current game in the `unique` rule: `Rule::unique('games')->ignore($game)`.
- Blade: one layout (`resources/views/layouts/app.blade.php`), pages in `resources/views/games/`, and one shared `_form` partial for create and edit.
- Feedback: flash `session('success')` after create/update/delete, show validation errors under each field, keep `old()` input, confirm before deleting.
- Images: `$request->file('cover_image')->store('covers', 'public')`, run `php artisan storage:link` once, and delete the old file on update/destroy.
- Price display: `'Rp ' . number_format($price, 0, ',', '.')`; show "Free" when 0.
- UI copy in English, consistent with the other two repos.
- Eager-load and paginate lists (`->paginate(10)->withQueryString()`), never `Game::all()` in a view.
- Index filters (`search`, `genre`, `max_age`, `sort`) accept plain strings only; array query strings are ignored, not a 500.
- Shared UI pieces: `@utility` classes in `resources/css/app.css` (`btn-primary`, `btn-secondary`, `btn-danger`, `input`, `label`, `error`, `badge`) and `<x-game-cover>` (image or a tinted placeholder). Delete buttons use `data-confirm="..."` (handled in `resources/js/app.js`).
- Light theme only: `@custom-variant dark` is class-based so the pagination view doesn't go dark with the OS.

## Git
- Small commits, in Rio's style: `gerseL: <what changed>` (e.g. `gerseL: add game create form`).
- Never commit `.env` (it has the real DB password, so never print it), `vendor/` or `node_modules/`. Run `git status` before every commit.
- Laravel's upstream `.github/` workflows (including Dependabot auto-merge) were removed on purpose. Don't add them back.

## Roadmap
**Done**
- [x] Project setup, MySQL connection, repo pushed
- [x] Game model, migration, factory, seeder (20 games)
- [x] Upstream `.github` removed
- [x] Routes + `GameController` (all 7 actions), layout + views, Form Request validation, flash messages, delete confirmation, cover upload
- [x] Search + genre/age filters + sort + pagination, summary stats, empty states, responsive table
- [x] Age rating column + family-friendly demo seeder (20 fictional games)
- [x] Feature tests: `GameCrudTest`, `GameApiTest` (18 tests)
- [x] `/api/games` + `/api/games/{slug}` via `Api\GameController` + `GameResource` (no Sanctum; read-only). Laravel's default CORS already allows `api/*` from any origin.
- [x] README rewritten

**Next**
- [ ] Rio: run `php artisan migrate:fresh --seed` once to swap the old lorem-ipsum games for the new demo catalog
- [ ] Screenshots into README (`docs/*.png`)
- [ ] Commit in small `gerseL:` commits and push

**Stretch**
- [ ] Simple auth (Laravel Breeze)
- [ ] Hosting (Railway/Render free tier). Drop it if not live by Thursday morning.

## Before submitting
- README: what it is, screenshots, tech stack, features, a "Modernized from the course" note (Laravel 13, Tailwind v4), a "Beyond the tutorial" list, setup steps (`composer install`, `cp .env.example .env`, `php artisan key:generate`, `migrate --seed`, `storage:link`, `npm install && npm run dev`).
- Fresh-clone test: clone into a temporary folder, follow the README, and confirm it runs.
- `.env.example` is up to date (DB_CONNECTION=mysql, DB_DATABASE=gerse_laravel, **no password**).
- `composer audit` is clean. The repo is public.
- Process screenshots go in a Google Drive folder ("anyone with the link"), submitted as the extra link.
