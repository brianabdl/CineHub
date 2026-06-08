# Development & Quality

## Testing

CineHub uses [Pest 4](https://pestphp.com). Feature tests in `tests/Feature`
cover every surface (browse, detail, reviews, watchlist, account, import, TMDb).

```bash
php artisan test --compact                        # run the full suite
php artisan test --compact --filter=ReviewTest    # run a single test file
```

Every change should be covered by a new or updated test.

## Linting & formatting

```bash
composer lint          # auto-format PHP with Pint (parallel)
npm run lint           # auto-fix JS/TS with ESLint
npm run types:check    # TypeScript type check (tsc --noEmit)
```

## Combined checks

```bash
composer test          # Pint style check + full Pest suite
composer ci:check      # eslint + prettier + tsc + tests (the full CI gate)
```

Run `composer ci:check` before pushing; it mirrors the CI pipeline.
