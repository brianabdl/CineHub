# Architecture

CineHub is a server-driven SPA built on the Laravel React starter kit. Inertia
bridges Laravel controllers to React pages, so there is no separate API layer.

## Request → response flow

Controllers return `Inertia::render()` responses, shaping every payload through
**API Resources** (`app/Http/Resources`). Raw models are never passed to pages.
Each surface has its own resource (e.g. `MovieCardResource` for grids versus
`MovieDetailResource` for the detail page). Validation lives in Form Requests
(`app/Http/Requests`).

The frontend calls backend routes through **Wayfinder**-generated functions
(`resources/js/actions` and `resources/js/routes`) instead of hardcoded URLs.

## Domain models

`app/Models` holds the domain: `Movie` (slug-routed), `Person`, `Genre`,
`Review`, and `User`.

- Movies ↔ genres and movies ↔ people are many-to-many.
- The `movie_person` pivot carries `role`, `character`, and `credit_order`;
  `Movie::cast()` and `Movie::crew()` filter on the pivot `role`.
- The watchlist is a `watchlists` pivot between `User` and `Movie`.

## Routes

| File | Access |
| --- | --- |
| `routes/web.php` | Public catalogue routes; reviews + watchlist require `auth` |
| `routes/settings.php` | Account dashboard and settings require `auth` + `verified` |

Auth routes themselves are registered by Fortify (see `FortifyServiceProvider`
and `app/Actions/Fortify`).

## TMDb integration

`app/Services/Tmdb.php` degrades gracefully: `isConfigured()` gates all network
access, and failures return `null`, so the catalogue keeps working with
placeholder art when TMDb is unavailable.

## Project layout

| Path | Contents |
| --- | --- |
| `app/Models` | `Movie`, `Person`, `Genre`, `Review`, `User` domain models |
| `app/Http/Controllers` | Page controllers returning Inertia responses |
| `app/Http/Resources` | API Resources shaping payloads sent to React |
| `app/Http/Requests` | Form Request validation |
| `app/Services/Tmdb.php` | TMDb client (degrades gracefully when unconfigured) |
| `app/Console/Commands` | `cinehub:import-imdb`, `cinehub:fetch-posters`, `cinehub:fetch-profiles` |
| `resources/js/pages` | Inertia React pages |
| `resources/js/components/cinehub` | CineHub presentational components |
| `resources/js/components/ui` | shadcn/Radix UI primitives |
| `resources/js/actions`, `resources/js/routes` | Wayfinder-generated route helpers |
| `routes/web.php`, `routes/settings.php` | Application routes |
| `database/seeders/CineHubSeeder.php` | Demo catalogue seeder |
| `tests/Feature` | Feature tests for every surface |

The visual design system (colors, components, page templates) is documented in
[`../DESIGN.md`](../DESIGN.md).
