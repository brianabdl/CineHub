# Installation

This guide covers setting up CineHub for local development.

## Requirements

| Tool | Version |
| --- | --- |
| PHP | 8.3+ |
| Composer | latest |
| Node.js | 20+ |
| npm | latest |

No external database server is required. CineHub uses SQLite by default.

## Setup

```bash
git clone <repo-url> cinehub
cd cinehub

# Install dependencies, create .env, generate key, migrate, and build assets
composer setup

# Seed a demo catalogue (genres, movies, people, reviews, and a test user)
php artisan migrate --seed
```

`composer setup` runs `composer install`, copies `.env.example` to `.env`,
generates the application key, runs migrations against SQLite, installs npm
packages, and builds the frontend assets.

The seeded test user is `test@example.com`.

## Running locally

```bash
composer dev
```

This runs the PHP server, queue worker, log viewer (Pail), and Vite dev server
together. The app is served at `http://localhost:8000`.

To run only the frontend dev server:

```bash
npm run dev
```

## Production build

After making frontend changes outside of `composer dev`, rebuild assets:

```bash
npm run build
```

## Next steps

- [Load real catalogue data](data-import.md) from IMDb and TMDb
- [Run tests and quality checks](development.md)
