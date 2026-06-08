<?php

use App\Models\Movie;
use App\Models\Person;
use App\Services\Tmdb;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    config([
        'services.tmdb.token' => 'test-token',
        'services.tmdb.key' => null,
        'services.tmdb.base_url' => 'https://api.themoviedb.org/3',
        'services.tmdb.image_base' => 'https://image.tmdb.org/t/p',
        'services.tmdb.poster_size' => 'w500',
        'services.tmdb.backdrop_size' => 'w1280',
        'services.tmdb.profile_size' => 'w185',
        // Skip Inertia SSR so page renders don't reach for the Vite SSR server,
        // which would trip preventStrayRequests() below.
        'inertia.ssr.enabled' => false,
    ]);

    // Fail loudly if any request escapes the fakes instead of hitting TMDb for real.
    Http::preventStrayRequests();
});

it('treats missing credentials as not configured', function () {
    config(['services.tmdb.token' => null, 'services.tmdb.key' => null]);

    expect(app(Tmdb::class)->isConfigured())->toBeFalse()
        ->and(app(Tmdb::class)->fetchImages('Anything', 2020))->toBeNull();
});

it('fetches poster and backdrop paths from TMDb', function () {
    Http::fake([
        '*/search/*' => Http::response([
            'results' => [['poster_path' => '/poster.jpg', 'backdrop_path' => '/backdrop.jpg', 'overview' => 'A hacker learns the truth.']],
        ]),
    ]);

    $images = app(Tmdb::class)->fetchImages('The Matrix', 1999);

    expect($images)->toBe([
        'poster_path' => '/poster.jpg',
        'backdrop_path' => '/backdrop.jpg',
        'overview' => 'A hacker learns the truth.',
    ]);
});

it('backfills movie artwork and synopsis via the fetch-posters command', function () {
    Http::fake([
        '*/search/*' => Http::response([
            'results' => [['poster_path' => '/p.jpg', 'backdrop_path' => '/b.jpg', 'overview' => 'A gripping plot.']],
        ]),
    ]);

    $movie = Movie::factory()->create(['poster_path' => null, 'backdrop_path' => null, 'synopsis' => null]);

    $this->artisan('cinehub:fetch-posters')->assertSuccessful();

    expect($movie->refresh()->poster_path)->toBe('/p.jpg')
        ->and($movie->backdrop_path)->toBe('/b.jpg')
        ->and($movie->synopsis)->toBe('A gripping plot.');
});

it('builds full image URLs from stored paths in the resource', function () {
    $movie = Movie::factory()->create(['poster_path' => '/p.jpg', 'backdrop_path' => '/b.jpg']);

    $this->get("/movies/{$movie->slug}")
        ->assertInertia(fn (Assert $page) => $page
            ->where('movie.data.poster_url', 'https://image.tmdb.org/t/p/w500/p.jpg')
            ->where('movie.data.backdrop_url', 'https://image.tmdb.org/t/p/w1280/b.jpg')
        );
});

it('leaves image URLs null when a movie has no artwork', function () {
    $movie = Movie::factory()->create(['poster_path' => null, 'backdrop_path' => null]);

    $this->get("/movies/{$movie->slug}")
        ->assertInertia(fn (Assert $page) => $page
            ->where('movie.data.poster_url', null)
            ->where('movie.data.backdrop_url', null)
        );
});

it('fails the command cleanly without credentials', function () {
    config(['services.tmdb.token' => null, 'services.tmdb.key' => null]);

    $this->artisan('cinehub:fetch-posters')->assertFailed();
});

it('resolves a person profile by IMDb identifier via the find endpoint', function () {
    Http::fake([
        '*/find/nm0000206*' => Http::response([
            'person_results' => [['profile_path' => '/keanu.jpg']],
        ]),
    ]);

    $profile = app(Tmdb::class)->fetchProfile('Keanu Reeves', 'nm0000206');

    expect($profile)->toBe(['profile_path' => '/keanu.jpg']);
});

it('falls back to a name search when no IMDb identifier is known', function () {
    Http::fake([
        '*/search/person*' => Http::response([
            'results' => [['profile_path' => '/by-name.jpg']],
        ]),
    ]);

    $profile = app(Tmdb::class)->fetchProfile('Some Actor');

    expect($profile)->toBe(['profile_path' => '/by-name.jpg']);
});

it('backfills cast/crew profile photos via the fetch-profiles command', function () {
    Http::fake([
        '*/find/*' => Http::response([
            'person_results' => [['profile_path' => '/photo.jpg']],
        ]),
    ]);

    $person = Person::factory()->create(['nconst' => 'nm0000206', 'profile_path' => null]);

    $this->artisan('cinehub:fetch-profiles')->assertSuccessful();

    expect($person->refresh()->profile_path)->toBe('/photo.jpg');
});

it('builds full profile URLs from stored paths in the person resource', function () {
    $person = Person::factory()->withProfile('/photo.jpg')->create();

    $this->get("/people/{$person->slug}")
        ->assertInertia(fn (Assert $page) => $page
            ->where('person.data.profile_url', 'https://image.tmdb.org/t/p/w185/photo.jpg')
        );
});

it('leaves the profile URL null when a person has no photo', function () {
    $person = Person::factory()->create(['profile_path' => null]);

    $this->get("/people/{$person->slug}")
        ->assertInertia(fn (Assert $page) => $page
            ->where('person.data.profile_url', null)
        );
});

it('fails the fetch-profiles command cleanly without credentials', function () {
    config(['services.tmdb.token' => null, 'services.tmdb.key' => null]);

    $this->artisan('cinehub:fetch-profiles')->assertFailed();
});
