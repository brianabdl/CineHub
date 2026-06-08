# Catalogue Data

CineHub ships with a small demo catalogue via the seeder. For a realistic
dataset, import titles from the public [IMDb datasets](https://datasets.imdbws.com)
and backfill artwork from [TMDb](https://www.themoviedb.org).

## Importing from IMDb

```bash
php artisan cinehub:import-imdb --limit=400
```

The IMDb dumps are large; each file is streamed line by line and deleted before
the next one downloads, so disk usage stays low.

### Options

| Flag | Description |
| --- | --- |
| `--limit=` | Maximum number of titles to import |
| `--min-votes=` | Skip titles below a vote-count threshold |
| `--no-credits` | Skip cast/crew import |
| `--no-reviews` | Skip generated reviews |
| `--keep-files` | Keep downloaded dataset files after import |
| `--dir=` | Directory to download dataset files into |

Run `php artisan cinehub:import-imdb --help` for the full list.

## Artwork from TMDb

IMDb data carries no images, so configure a TMDb credential to backfill posters,
backdrops, and cast/crew profiles. Add either credential to `.env`:

```env
TMDB_API_TOKEN=   # v4 read access token (preferred)
TMDB_API_KEY=     # or v3 API key
```

Get a credential at <https://www.themoviedb.org/settings/api>.

Then backfill images:

```bash
php artisan cinehub:fetch-posters           # backfill missing poster/backdrop art
php artisan cinehub:fetch-posters --force   # re-fetch everything

php artisan cinehub:fetch-profiles          # backfill missing cast/crew profiles
php artisan cinehub:fetch-profiles --force  # re-fetch everything
```

## Graceful fallback

Without a TMDb credential, the app generates typographic poster placeholders, so
the catalogue works fully out of the box, with no external services required.
