<?php

namespace App\Console\Commands;

use App\Models\Genre;
use App\Models\Movie;
use App\Models\Person;
use App\Models\Review;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;

/**
 * Imports the public IMDb datasets (https://datasets.imdbws.com) into the
 * CineHub catalogue. The dumps are large, so every file is streamed line by
 * line and deleted before the next is downloaded to keep disk usage low.
 *
 * IMDb's datasets carry no plot text, review prose, or artwork, so synopses
 * stay empty (TMDb can backfill them — see cinehub:fetch-posters) and a small
 * set of demo reviews is generated so the reviews feature has content.
 */
#[Signature('cinehub:import-imdb
    {--limit=400 : Maximum number of titles to import}
    {--min-votes=25000 : Only consider titles with at least this many votes}
    {--no-credits : Skip cast & crew (avoids the two largest dumps)}
    {--no-reviews : Skip generating demo reviews}
    {--keep-files : Keep the downloaded dumps instead of deleting them}
    {--dir= : Directory holding pre-downloaded dumps (skips downloading)}')]
#[Description('Import movies, people and genres from the public IMDb datasets')]
class ImportImdb extends Command
{
    private const BASE_URL = 'https://datasets.imdbws.com/';

    /** IMDb title types we surface, mapped to our movie/series enum. */
    private const TYPE_MAP = [
        'movie' => 'movie',
        'tvMovie' => 'movie',
        'tvSeries' => 'series',
        'tvMiniSeries' => 'series',
    ];

    /** IMDb principal categories we keep, mapped to our role enum. */
    private const ROLE_MAP = [
        'actor' => 'actor',
        'actress' => 'actor',
        'self' => 'actor',
        'director' => 'director',
        'writer' => 'writer',
        'producer' => 'producer',
    ];

    /** Genres that get a coloured chip (DESIGN.md §3.5); others fall back to neutral. */
    private const GENRE_COLORS = [
        'action', 'comedy', 'drama', 'horror', 'sci-fi', 'romance', 'documentary', 'animation',
    ];

    /** @var list<string> */
    private array $reviewBodies = [
        'Holds up on a rewatch. The pacing is deliberate, but every scene earns its place.',
        'Gorgeous to look at, and the score does a lot of the emotional lifting.',
        'The performances carry this one — I was hooked from the very first act.',
        'A little long in the middle, but the ending lands with real weight.',
        'Not for everyone, yet I have not stopped thinking about it since the credits.',
        'Smart, stylish, and surprisingly funny when it wants to be.',
        'The craft is undeniable, even when the story plays it a touch safe.',
        'One of those rare films that genuinely rewards your full attention.',
        'Tense from start to finish. I forgot to breathe in a couple of scenes.',
        'Visually stunning, emotionally a little cold, and still absolutely worth it.',
    ];

    private string $dir;

    private bool $downloading;

    public function handle(): int
    {
        $this->dir = rtrim($this->option('dir') ?: storage_path('app/imdb'), '/');
        $this->downloading = $this->option('dir') === null;
        File::ensureDirectoryExists($this->dir);

        $limit = (int) $this->option('limit');
        $minVotes = (int) $this->option('min-votes');

        $this->components->info("Importing up to {$limit} titles from the IMDb datasets (min {$minVotes} votes).");

        // 1. Ratings — the seed set of well-rated, well-voted titles.
        $ratings = $this->loadRatings($minVotes);
        $this->components->twoColumnDetail('Rated titles above threshold', number_format(count($ratings)));

        // 2. Basics — resolve titles/types/genres, then take the top by votes.
        $selected = $this->selectTitles($ratings, $limit);
        unset($ratings);
        $this->components->twoColumnDetail('Titles selected', number_format(count($selected)));

        if ($selected === []) {
            $this->components->error('No titles matched. Try a lower --min-votes.');

            return self::FAILURE;
        }

        $this->wipeCatalogue();
        $movieIds = $this->insertGenresAndMovies($selected);

        if (! $this->option('no-credits')) {
            [$credits, $needed] = $this->loadPrincipals($selected);
            $people = $this->loadNames($needed);
            $this->insertPeopleAndCredits($credits, $people, $movieIds);
            $this->components->twoColumnDetail('People imported', number_format(count($people)));
        }

        if (! $this->option('no-reviews')) {
            $this->seedDemoReviews($movieIds);
        }

        $this->newLine();
        $this->components->info('IMDb import complete: '.number_format(count($movieIds)).' titles in the catalogue.');

        return self::SUCCESS;
    }

    /**
     * @return array<string, array{rating: float, votes: int}>
     */
    private function loadRatings(int $minVotes): array
    {
        $handle = $this->openDataset('title.ratings.tsv.gz');
        $ratings = [];

        // tconst, averageRating, numVotes
        fgets($handle); // header
        while (($line = fgets($handle)) !== false) {
            [$tconst, $rating, $votes] = explode("\t", rtrim($line, "\n"));

            if ((int) $votes >= $minVotes) {
                $ratings[$tconst] = ['rating' => (float) $rating, 'votes' => (int) $votes];
            }
        }

        $this->closeDataset($handle, 'title.ratings.tsv.gz');

        return $ratings;
    }

    /**
     * @param  array<string, array{rating: float, votes: int}>  $ratings
     * @return array<string, array{tconst: string, title: string, original_title: ?string, type: string, year: ?int, runtime: ?int, genres: list<string>, rating: float, votes: int}>
     */
    private function selectTitles(array $ratings, int $limit): array
    {
        $handle = $this->openDataset('title.basics.tsv.gz');
        $candidates = [];

        // tconst, titleType, primaryTitle, originalTitle, isAdult, startYear, endYear, runtimeMinutes, genres
        fgets($handle); // header
        while (($line = fgets($handle)) !== false) {
            $row = explode("\t", rtrim($line, "\n"));
            $tconst = $row[0];

            if (! isset($ratings[$tconst]) || ! isset(self::TYPE_MAP[$row[1]]) || ($row[4] ?? '0') === '1') {
                continue;
            }

            $candidates[$tconst] = [
                'tconst' => $tconst,
                'title' => $row[2],
                'original_title' => $this->value($row[3] ?? null),
                'type' => self::TYPE_MAP[$row[1]],
                'year' => $this->intValue($row[5] ?? null),
                'runtime' => $this->intValue($row[7] ?? null),
                'genres' => $this->splitGenres($row[8] ?? null),
                'rating' => $ratings[$tconst]['rating'],
                'votes' => $ratings[$tconst]['votes'],
            ];
        }

        $this->closeDataset($handle, 'title.basics.tsv.gz');

        uasort($candidates, fn ($a, $b) => $b['votes'] <=> $a['votes']);

        return array_slice($candidates, 0, $limit, true);
    }

    /**
     * @param  array<string, array<string, mixed>>  $selected
     * @return array<string, int> map of tconst => movie id
     */
    private function insertGenresAndMovies(array $selected): array
    {
        // Genres referenced by the selected titles.
        $genreIds = [];
        foreach ($selected as $movie) {
            foreach ($movie['genres'] as $name) {
                $slug = Str::slug($name);
                $genreIds[$slug] ??= Genre::create([
                    'name' => $name,
                    'slug' => $slug,
                    'color_key' => in_array($slug, self::GENRE_COLORS, true) ? $slug : null,
                ])->id;
            }
        }

        $topVotes = max(array_column($selected, 'votes'));
        $slugs = [];
        $movieIds = [];
        $genrePivot = [];

        foreach ($selected as $data) {
            $slug = Str::slug($data['title']).'-'.($data['year'] ?: 'na');
            if (isset($slugs[$slug])) {
                $slug .= '-'.ltrim($data['tconst'], 't');
            }
            $slugs[$slug] = true;

            $movie = Movie::create([
                'tconst' => $data['tconst'],
                'title' => $data['title'],
                'slug' => $slug,
                'original_title' => $data['original_title'] === $data['title'] ? null : $data['original_title'],
                'type' => $data['type'],
                'release_year' => $data['year'],
                'runtime_minutes' => $data['runtime'],
                'synopsis' => null,
                'rating' => $data['rating'],
                'votes' => $data['votes'],
                'is_featured' => $data['votes'] >= $topVotes * 0.7,
                'backdrop_hue' => crc32($data['tconst']) % 360,
            ]);

            $movieIds[$data['tconst']] = $movie->id;

            foreach ($data['genres'] as $name) {
                $genrePivot[] = ['movie_id' => $movie->id, 'genre_id' => $genreIds[Str::slug($name)]];
            }
        }

        foreach (array_chunk($genrePivot, 500) as $chunk) {
            DB::table('genre_movie')->insert($chunk);
        }

        return $movieIds;
    }

    /**
     * @param  array<string, array<string, mixed>>  $selected
     * @return array{0: list<array{tconst: string, nconst: string, role: string, character: ?string, order: int}>, 1: array<string, true>}
     */
    private function loadPrincipals(array $selected): array
    {
        $handle = $this->openDataset('title.principals.tsv.gz');
        $credits = [];
        $needed = [];

        // tconst, ordering, nconst, category, job, characters
        fgets($handle); // header
        while (($line = fgets($handle)) !== false) {
            $row = explode("\t", rtrim($line, "\n"));

            if (! isset($selected[$row[0]]) || ! isset(self::ROLE_MAP[$row[3]])) {
                continue;
            }

            $character = null;
            if (($row[5] ?? '\N') !== '\N') {
                $character = json_decode($row[5], true)[0] ?? null;
            }

            $needed[$row[2]] = true;
            $credits[] = [
                'tconst' => $row[0],
                'nconst' => $row[2],
                'role' => self::ROLE_MAP[$row[3]],
                'character' => $character,
                'order' => (int) $row[1],
            ];
        }

        $this->closeDataset($handle, 'title.principals.tsv.gz');

        return [$credits, $needed];
    }

    /**
     * @param  array<string, true>  $needed
     * @return array<string, array{name: string, birth: ?int, death: ?int, department: ?string}>
     */
    private function loadNames(array $needed): array
    {
        $handle = $this->openDataset('name.basics.tsv.gz');
        $people = [];

        // nconst, primaryName, birthYear, deathYear, primaryProfession, knownForTitles
        fgets($handle); // header
        while (($line = fgets($handle)) !== false) {
            $row = explode("\t", rtrim($line, "\n"));

            if (! isset($needed[$row[0]])) {
                continue;
            }

            $profession = $this->value($row[4] ?? null);
            $people[$row[0]] = [
                'name' => $row[1],
                'birth' => $this->intValue($row[2] ?? null),
                'death' => $this->intValue($row[3] ?? null),
                'department' => $profession ? Str::title(explode(',', $profession)[0]) : null,
            ];
        }

        $this->closeDataset($handle, 'name.basics.tsv.gz');

        return $people;
    }

    /**
     * @param  list<array{tconst: string, nconst: string, role: string, character: ?string, order: int}>  $credits
     * @param  array<string, array{name: string, birth: ?int, death: ?int, department: ?string}>  $people
     * @param  array<string, int>  $movieIds
     */
    private function insertPeopleAndCredits(array $credits, array $people, array $movieIds): void
    {
        $personIds = [];
        foreach ($people as $nconst => $data) {
            $personIds[$nconst] = Person::create([
                'nconst' => $nconst,
                'name' => $data['name'],
                'slug' => Str::slug($data['name']).'-'.ltrim($nconst, 'n'),
                'birth_year' => $data['birth'],
                'death_year' => $data['death'],
                'known_for_department' => $data['department'],
                'biography' => null,
            ])->id;
        }

        $rows = [];
        foreach ($credits as $credit) {
            if (! isset($movieIds[$credit['tconst']], $personIds[$credit['nconst']])) {
                continue;
            }

            $rows[] = [
                'movie_id' => $movieIds[$credit['tconst']],
                'person_id' => $personIds[$credit['nconst']],
                'role' => $credit['role'],
                'character' => $credit['character'],
                'credit_order' => $credit['order'],
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('movie_person')->insert($chunk);
        }
    }

    /**
     * IMDb ships no review prose, so we generate a small demo set on the most
     * popular titles to keep the reviews feature populated.
     *
     * @param  array<string, int>  $movieIds
     */
    private function seedDemoReviews(array $movieIds): void
    {
        $users = User::factory(8)->create();
        $users->push(User::firstOrCreate(
            ['email' => 'demo@cinehub.test'],
            ['name' => 'Demo Curator', 'password' => 'password'],
        ));

        foreach (array_slice(array_values($movieIds), 0, 60) as $movieId) {
            foreach ($users->random(fake()->numberBetween(2, 4)) as $user) {
                Review::create([
                    'movie_id' => $movieId,
                    'user_id' => $user->id,
                    'rating' => fake()->randomFloat(1, 6, 10),
                    'body' => fake()->randomElement($this->reviewBodies),
                    'created_at' => fake()->dateTimeBetween('-1 year'),
                ]);
            }
        }
    }

    private function wipeCatalogue(): void
    {
        DB::table('movie_person')->delete();
        DB::table('genre_movie')->delete();
        DB::table('watchlists')->delete();
        Review::query()->delete();
        Movie::query()->delete();
        Person::query()->delete();
        Genre::query()->delete();
    }

    /**
     * @return resource
     */
    private function openDataset(string $file)
    {
        $path = $this->dir.'/'.$file;

        if ($this->downloading && ! File::exists($path)) {
            $this->components->task("Downloading {$file}", function () use ($file, $path) {
                Process::timeout(0)->run(['curl', '-sSL', '--fail', '-o', $path, self::BASE_URL.$file])->throw();
            });
        }

        $handle = gzopen($path, 'rb');

        if ($handle === false) {
            throw new \RuntimeException("Unable to open dataset: {$path}");
        }

        $this->components->task("Parsing {$file}", fn () => null);

        return $handle;
    }

    /**
     * @param  resource  $handle
     */
    private function closeDataset($handle, string $file): void
    {
        gzclose($handle);

        if ($this->downloading && ! $this->option('keep-files')) {
            File::delete($this->dir.'/'.$file);
        }
    }

    /**
     * @return list<string>
     */
    private function splitGenres(?string $value): array
    {
        if (blank($value) || $value === '\N') {
            return [];
        }

        return array_map(trim(...), explode(',', $value));
    }

    private function value(?string $value): ?string
    {
        return ($value === null || $value === '\N' || $value === '') ? null : $value;
    }

    private function intValue(?string $value): ?int
    {
        $value = $this->value($value);

        return $value === null ? null : (int) $value;
    }
}
