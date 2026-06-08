<?php

use App\Models\Genre;
use App\Models\Movie;
use App\Models\Person;
use Illuminate\Support\Facades\File;

/**
 * Writes a gzipped TSV dataset fixture.
 *
 * @param  list<list<string>>  $rows  data rows (the header is added automatically)
 */
function writeDataset(string $path, array $header, array $rows): void
{
    $handle = gzopen($path, 'wb');
    gzwrite($handle, implode("\t", $header)."\n");
    foreach ($rows as $row) {
        gzwrite($handle, implode("\t", $row)."\n");
    }
    gzclose($handle);
}

beforeEach(function () {
    $this->dir = sys_get_temp_dir().'/imdb_test_'.uniqid();
    File::ensureDirectoryExists($this->dir);

    writeDataset("{$this->dir}/title.ratings.tsv.gz",
        ['tconst', 'averageRating', 'numVotes'],
        [['tt0001', '8.5', '100000'], ['tt0002', '7.2', '5']], // tt0002 below threshold
    );

    writeDataset("{$this->dir}/title.basics.tsv.gz",
        ['tconst', 'titleType', 'primaryTitle', 'originalTitle', 'isAdult', 'startYear', 'endYear', 'runtimeMinutes', 'genres'],
        [
            ['tt0001', 'movie', 'Test Movie', 'Le Test', '0', '1999', '\N', '120', 'Drama,Sci-Fi'],
            ['tt0002', 'movie', 'Ignored', 'Ignored', '0', '2000', '\N', '90', 'Comedy'],
        ],
    );

    writeDataset("{$this->dir}/title.principals.tsv.gz",
        ['tconst', 'ordering', 'nconst', 'category', 'job', 'characters'],
        [
            ['tt0001', '1', 'nm0001', 'actor', '\N', '["Hero"]'],
            ['tt0001', '2', 'nm0002', 'director', '\N', '\N'],
        ],
    );

    writeDataset("{$this->dir}/name.basics.tsv.gz",
        ['nconst', 'primaryName', 'birthYear', 'deathYear', 'primaryProfession', 'knownForTitles'],
        [
            ['nm0001', 'Jane Star', '1970', '\N', 'actress,producer', 'tt0001'],
            ['nm0002', 'John Helm', '1960', '\N', 'director', 'tt0001'],
        ],
    );
});

afterEach(function () {
    File::deleteDirectory($this->dir);
});

it('imports movies, genres and credits from local IMDb dumps', function () {
    $this->artisan('cinehub:import-imdb', [
        '--dir' => $this->dir,
        '--min-votes' => 1000,
        '--limit' => 10,
        '--no-reviews' => true,
    ])->assertSuccessful();

    // Only the title above the vote threshold is imported.
    expect(Movie::count())->toBe(1);

    $movie = Movie::with(['genres', 'cast', 'crew'])->firstWhere('tconst', 'tt0001');

    expect($movie->title)->toBe('Test Movie')
        ->and($movie->type)->toBe('movie')
        ->and($movie->release_year)->toBe(1999)
        ->and($movie->runtime_minutes)->toBe(120)
        ->and($movie->rating)->toBe(8.5)
        ->and($movie->original_title)->toBe('Le Test')
        ->and($movie->genres->pluck('slug')->sort()->values()->all())->toBe(['drama', 'sci-fi'])
        ->and($movie->cast->first()->name)->toBe('Jane Star')
        ->and($movie->cast->first()->pivot->character)->toBe('Hero')
        ->and($movie->crew->first()->name)->toBe('John Helm');

    // Sci-Fi keeps its coloured chip; both people are stored with their nconst.
    expect(Genre::firstWhere('slug', 'sci-fi')->color_key)->toBe('sci-fi')
        ->and(Person::firstWhere('nconst', 'nm0001')->name)->toBe('Jane Star');
});

it('re-running replaces the previous catalogue', function () {
    $this->artisan('cinehub:import-imdb', ['--dir' => $this->dir, '--min-votes' => 1000, '--no-reviews' => true])->assertSuccessful();
    $this->artisan('cinehub:import-imdb', ['--dir' => $this->dir, '--min-votes' => 1000, '--no-reviews' => true])->assertSuccessful();

    expect(Movie::count())->toBe(1);
});
