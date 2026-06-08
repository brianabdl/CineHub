<?php

use App\Models\Genre;
use App\Models\Movie;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the home page with curated rows', function () {
    $genre = Genre::factory()->create();
    Movie::factory()->featured()->create()->genres()->attach($genre);
    Movie::factory()->count(5)->create()->each(fn (Movie $movie) => $movie->genres()->attach($genre));

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('home')
            ->has('featured.data')
            ->has('trending.data')
            ->has('topRated.data')
            ->has('newReleases.data')
            ->has('genres.data', 1)
        );
});

it('exposes a null featured slot when nothing is featured', function () {
    Movie::factory()->count(3)->create();

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('featured', null));
});
