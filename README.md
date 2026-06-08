# CineHub

A movie catalogue and review application. Browse and search a film catalogue,
explore movie and cast/crew details, write reviews, curate a personal watchlist,
and manage your account.

## Overview

CineHub is a server-driven SPA built on the Laravel React starter kit. Visitors
browse the public catalogue freely; registered users unlock reviews, a personal
watchlist, and an account hub.

Catalogue data is imported from the public [IMDb datasets](https://datasets.imdbws.com),
and artwork and synopses are backfilled from [TMDb](https://www.themoviedb.org)
when an API credential is configured. Without one, the UI falls back to generated
typographic poster placeholders, so everything works out of the box.

## Features

- Public catalogue: browse, search, and view movie and person details
- Reviews: registered users rate and review titles
- Watchlist: curate a personal list of films to watch
- Account hub: profile and security settings with Fortify-backed auth
- Smart artwork: TMDb-backed posters with graceful placeholder fallback

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 13 (PHP 8.3+) |
| Frontend | Inertia v3 + React 19 (server-driven SPA) |
| Styling | Tailwind CSS v4 with shadcn / Radix UI primitives |
| Auth | Laravel Fortify |
| Routing | Laravel Wayfinder (type-safe route/controller calls) |
| Database | SQLite (zero-config) |
| Testing | Pest 4 |

## Quick start

```bash
git clone <repo-url> cinehub
cd cinehub
composer setup             # install deps, configure env, migrate, build assets
php artisan migrate --seed # seed a demo catalogue
composer dev               # serve the app at http://localhost:8000
```

See the [installation guide](docs/installation.md) for full details.

## Documentation

| Guide | Description |
| --- | --- |
| [Installation](docs/installation.md) | Requirements, setup, and running locally |
| [Catalogue Data](docs/data-import.md) | Importing from IMDb and TMDb artwork |
| [Development and Quality](docs/development.md) | Testing, linting, and CI checks |
| [Architecture](docs/architecture.md) | How the application is structured |
| [Design System](DESIGN.md) | Colors, components, and page templates |

## License

Released under the [MIT License](https://opensource.org/licenses/MIT).
