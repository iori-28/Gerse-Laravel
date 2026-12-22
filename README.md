# GameVerse Admin (Gerse-Laravel)

The back office for **GameVerse**, a family-friendly game store. Admins manage the game catalog here, and the storefront ([Gerse-React](https://github.com/iori-28/Gerse-React), [live demo](https://gameverse-react-alpha.vercel.app/)) can read it through a small JSON API. The third part of the project is the marketing landing page ([Gerse-Tailwind](https://github.com/iori-28/Gerse-Tailwind), [live demo](https://gameverse-tailwind.netlify.app/)).

Built for the Funtasya World Web Developer internship test (course material: *Laravel CRUD, back-end dasar*).

## Screenshots

![Game list with promo prices, sorted by biggest discount](docs/index-desktop.png)

| Game details | Edit form |
| --- | --- |
| ![Game details page](docs/show-desktop.png) | ![Edit form with cover image](docs/form-desktop.png) |

| Phone: list | Phone: details |
| --- | --- |
| <img src="docs/index-mobile.png" alt="Game list on a phone" width="300"> | <img src="docs/show-mobile.png" alt="Game details on a phone" width="300"> |

The screenshots show sample cover images added to some games. The seeded catalog has no cover files, so a fresh install shows a tinted tile with the game's initial instead (see "Paper Castle Knight" above).

## Features

- **Full CRUD** for games: list, add, view, edit and delete
- **Promotions**: a discount from 0 to 90 percent, shown as a promo pill, the original price and the final price
- **Search, filters and sorting**: search by title, filter by genre and age, sort by newest, title, price, discount or rating. Filters stay in the URL, so pagination keeps them.
- **Catalog summary**: total games, featured, free to play, games for ages 7 and under, and the average rating, all from a single query
- **Cover image upload** (JPG, PNG or WebP, max 2 MB) with a preview before saving. The old file is deleted when a cover is replaced or a game is deleted, and kept when validation fails.
- **Friendly URLs** using slugs (`/games/sky-garden-builders`). Titles that would produce the same slug are rejected with a clear message.
- **Validation** in Form Requests, with a summary, an error under each field and the input kept
- **Feedback**: a success message after every change, a confirmation before deleting, empty states and a custom 404 page
- **Responsive and accessible**: the table collapses on phones, form fields have labels, error messages are linked to their fields, and text contrast meets WCAG AA

## Tech stack

Laravel 13 · PHP 8.3 · MySQL 8.4 · Blade · Tailwind CSS v4 · Vite · PHPUnit

## Setup (Windows, PowerShell)

You need PHP 8.3+, Composer, Node.js and MySQL. [Laragon](https://laragon.org) includes PHP, Composer and MySQL.

Enable PHP's `zip` extension first (Laragon: Menu > PHP > Extensions > zip, or remove the `;` before `extension=zip` in `php.ini`). Without it, Composer clones every package with Git, which is slow and can fail with "Filename too long" on Windows.

```powershell
git clone https://github.com/iori-28/Gerse-Laravel.git gerse-laravel
cd gerse-laravel
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Create an empty MySQL database called `gerse_laravel` (for example in HeidiSQL or phpMyAdmin). If your MySQL user is not `root` without a password, change `DB_USERNAME` and `DB_PASSWORD` in `.env`. Then:

```powershell
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open <http://localhost:8000>. The API is at <http://localhost:8000/api/games>. For live CSS reloading while you work, run `npm run dev` in a second terminal.

Upgrading an older copy: `php artisan migrate` adds the discount and trailer columns and keeps your existing games.

## JSON API

Read-only, no login needed. Any website may call it (`Access-Control-Allow-Origin: *`), which the storefront on another domain needs.

| Endpoint | Returns |
| --- | --- |
| `GET /api/games` | A page of games in `data`, plus `links` and `meta` |
| `GET /api/games/{slug}` | One game in `data`, or 404 with `{"message": "Game not found."}` |

Query parameters for `GET /api/games`:

| Parameter | Example | Meaning |
| --- | --- | --- |
| `search` | `?search=garden` | Title contains this text |
| `genre` | `?genre=Puzzle` | Action, Adventure, RPG, Puzzle, Racing, Sports, Strategy or Education |
| `max_age` | `?max_age=7` | Age rating is at most this number |
| `featured` | `?featured=1` | Featured games only |
| `on_sale` | `?on_sale=1` | Discounted games only |
| `sort` | `?sort=price_asc` | `latest` (default), `featured`, `discount`, `rating`, `price_asc`, `price_desc`. Price sorts use the final price. |
| `per_page` | `?per_page=100` | 1 to 100, default 12 |
| `page` | `?page=2` | Page number |

Unknown or malformed values are ignored instead of causing an error.

`GET /api/games/turbo-snail-rally` responds with:

```json
{
  "data": {
    "id": 14,
    "title": "Turbo Snail Rally",
    "slug": "turbo-snail-rally",
    "genre": "Racing",
    "age_rating": 3,
    "age_rating_label": "3+",
    "price": 49000,
    "price_label": "Rp 49.000",
    "discount_percent": 70,
    "final_price": 14700,
    "final_price_label": "Rp 14.700",
    "rating": 4.1,
    "cover_image_url": null,
    "trailer_url": null,
    "description": "Boost your snail across garden tracks, dodge raindrops and collect clover for upgrades.",
    "is_featured": false
  }
}
```

`cover_image_url` is a full URL once a cover is uploaded. `trailer_url` is `null` for the whole demo catalog, because the games are fictional and have no trailers.

## Modernized from the course

- **Laravel 13**: Form Requests with `prepareForValidation`, `Attribute` accessors, the `#[Scope]` attribute, the `@session` Blade directive
- **Tailwind CSS v4**: brand colors in `@theme` and shared components as `@utility` classes, with no `tailwind.config.js`

## Beyond the tutorial

- A JSON API built with an API Resource, so the storefront gets the same field names and formatted prices everywhere
- One `filter` query scope shared by the admin list and the API. It escapes `%` and `_`, so they are searched as plain text.
- Slug route keys with a duplicate-slug check
- Promo prices, age ratings, catalog statistics and a cover preview
- A hand-written demo catalog of 20 fictional, family-friendly games
- Feature tests for every action, including edge cases such as bad query strings, wrong file types and duplicate titles

## Tests

```powershell
php artisan test
vendor\bin\pint --test
composer audit
```

The tests use an in-memory SQLite database, so they never touch your MySQL data.

## Known limitations

- **There is no login.** Anyone who can open the admin pages can add, edit and delete games. This is fine for a local demo, but the admin needs authentication before it goes on a public server.
- An uploaded cover can be replaced, but not removed without uploading another one.
