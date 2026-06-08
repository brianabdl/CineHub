<?php

namespace App\Console\Commands;

use App\Models\Movie;
use App\Services\Tmdb;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('cinehub:fetch-posters {--force : Re-fetch titles that already have a poster}')]
#[Description('Backfill movie poster/backdrop images from TMDb')]
class FetchMoviePosters extends Command
{
    public function handle(Tmdb $tmdb): int
    {
        if (! $tmdb->isConfigured()) {
            $this->components->error('No TMDb credentials found. Set TMDB_API_TOKEN (or TMDB_API_KEY) in your .env.');

            return self::FAILURE;
        }

        $query = Movie::query()
            ->when(! $this->option('force'), fn ($q) => $q->whereNull('poster_path'));

        $movies = $query->get();

        if ($movies->isEmpty()) {
            $this->components->info('Every title already has artwork. Use --force to re-fetch.');

            return self::SUCCESS;
        }

        $matched = 0;
        $missed = 0;

        $this->withProgressBar($movies, function (Movie $movie) use ($tmdb, &$matched, &$missed) {
            $images = $tmdb->fetchImages($movie->title, $movie->release_year, $movie->type);

            if ($images === null || (blank($images['poster_path']) && blank($images['backdrop_path']) && blank($images['overview']))) {
                $missed++;

                return;
            }

            $movie->update([
                'poster_path' => $images['poster_path'],
                'backdrop_path' => $images['backdrop_path'],
                // Backfill the plot only when we don't already have one (IMDb ships none).
                'synopsis' => $movie->synopsis ?: $images['overview'],
            ]);

            $matched++;
        });

        $this->newLine(2);
        $this->components->info("Artwork updated for {$matched} title(s); {$missed} had no TMDb match.");

        return self::SUCCESS;
    }
}
