<?php

use App\Models\Genre;
use App\Models\Movie;
use Inertia\Testing\AssertableInertia as Assert;

it('lists movies on the browse page', function () {
    Movie::factory()->count(3)->create();

    $this->get('/movies')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('movies/index')
            ->has('movies.data', 3)
            ->has('genres')
            ->where('filters.sort', 'top_rated')
        );
});

it('filters movies by genre', function () {
    $drama = Genre::factory()->create(['slug' => 'drama']);
    $comedy = Genre::factory()->create(['slug' => 'comedy']);

    Movie::factory()->create(['title' => 'Sad Story'])->genres()->attach($drama);
    Movie::factory()->create(['title' => 'Funny Story'])->genres()->attach($comedy);

    $this->get('/movies?genre=drama')
        ->assertInertia(fn (Assert $page) => $page
            ->has('movies.data', 1)
            ->where('movies.data.0.title', 'Sad Story')
            ->where('filters.genre', 'drama')
        );
});

it('searches movies by title', function () {
    Movie::factory()->create(['title' => 'The Dark Knight']);
    Movie::factory()->create(['title' => 'Sunshine']);

    $this->get('/movies?q=dark')
        ->assertInertia(fn (Assert $page) => $page
            ->has('movies.data', 1)
            ->where('movies.data.0.title', 'The Dark Knight')
        );
});

it('filters by type and minimum rating', function () {
    Movie::factory()->create(['type' => 'series', 'rating' => 9.1]);
    Movie::factory()->create(['type' => 'movie', 'rating' => 6.0]);

    $this->get('/movies?type=series')
        ->assertInertia(fn (Assert $page) => $page->has('movies.data', 1)
            ->where('movies.data.0.type', 'series'));

    $this->get('/movies?min_rating=8')
        ->assertInertia(fn (Assert $page) => $page->has('movies.data', 1));
});

it('sorts movies by newest release year', function () {
    Movie::factory()->create(['title' => 'Old', 'release_year' => 1990]);
    Movie::factory()->create(['title' => 'New', 'release_year' => 2024]);

    $this->get('/movies?sort=newest')
        ->assertInertia(fn (Assert $page) => $page->where('movies.data.0.title', 'New'));
});

it('rejects an unknown genre filter', function () {
    $this->get('/movies?genre=does-not-exist')->assertSessionHasErrors('genre');
});

it('paginates the catalogue at 24 per page', function () {
    Movie::factory()->count(30)->create();

    $this->get('/movies')
        ->assertInertia(fn (Assert $page) => $page
            ->has('movies.data', 24)
            ->where('movies.meta.total', 30)
            ->where('movies.meta.last_page', 2)
            // Page links live under meta.links for a paginated resource
            // collection; the front-end Pagination reads them from there.
            ->has('movies.meta.links')
        );
});
