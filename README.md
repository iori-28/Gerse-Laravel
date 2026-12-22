# GameVerse Admin (Gerse-Laravel)

The back office for **GameVerse**, a family-friendly game store. Admins manage the game catalog here, and the storefront ([Gerse-React](../gerse-react)) reads it through a small JSON API.

Built for the Funtasya World Web Developer internship test (course material: *Laravel CRUD, back-end dasar*).

<!-- Screenshots: add docs/index.png, docs/form.png, docs/show.png -->

## Features

- **Full CRUD** for games: list, add, view, edit and delete
- **Search, filters and sorting**: search by title, filter by genre and by age, sort by newest, title, price or rating. Filters stay in the URL, so pagination keeps them.
- **Catalog summary**: total games, featured, free to play, games for ages 7 and under, and the average rating, all from a single query
- **Age ratings** (3+, 7+, 12+, 16+, 18+) so the catalog can stay family-friendly
- **Cover image upload** with validation (JPG/PNG/WebP, max 2 MB). The old file is deleted when a cover is replaced or a game is deleted.
- **Friendly URLs** using slugs (`/games/sky-garden-builders`). Titles that would produce the same slug are rejected with a clear message.
- **Validation** in Form Requests, with errors shown under each field and the input kept
- **Feedback**: a success message after every change, and a confirmation before deleting
- **JSON API** for the storefront: `GET /api/games` (paginated, `?genre=` and `?featured=1`) and `GET /api/games/{slug}`
- **Responsive and accessible**: the table collapses on phones, the page works by keyboard, form fields have labels, and errors are announced to screen readers
- **18 feature tests** covering CRUD, validation, uploads, filters and the API

## Tech stack

Laravel 13 · PHP 8.3 · MySQL 8.4 · Blade · Tailwind CSS v4 · Vite · PHPUnit

## Modernized from the course

- **Laravel 13** instead of older versions: Form Requests with `prepareForValidation`, `Attribute` accessors, `@session` Blade directive, `Route::redirect`
- **Tailwind CSS v4** with `@theme` brand tokens and `@utility` components (no `tailwind.config.js`)

## Beyond the tutorial

- Slug route keys with a duplicate-slug check
- Age ratings and an age filter
- A summary row with catalog statistics
- A JSON API with an API Resource (`GameResource`) that returns the full cover URL
- A hand-written, family-friendly demo catalog of 20 fictional games
- Feature tests for every action, including edge cases (bad query strings, non-image uploads, duplicate titles)

## Setup (Windows + Laragon)

```powershell
git clone <this repo> gerse-laravel
cd gerse-laravel
composer install
copy .env.example .env
php artisan key:generate
```

Create a MySQL database called `gerse_laravel` (for example in HeidiSQL or phpMyAdmin), set `DB_PASSWORD` in `.env` if your MySQL user has one, then:

```powershell
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open <http://localhost:8000>. For live CSS reloading while you work, run `npm run dev` next to `php artisan serve`.

## Tests

```powershell
php artisan test
```

The tests use an in-memory SQLite database, so they never touch your MySQL data.
