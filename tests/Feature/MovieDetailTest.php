<?php

use App\Models\Genre;
use App\Models\Movie;
use App\Models\Person;
use App\Models\Review;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('renders a movie detail page with its relationships', function () {
    $genre = Genre::factory()->create();
    $movie = Movie::factory()->create();
    $movie->genres()->attach($genre);

    $director = Person::factory()->create();
    $actor = Person::factory()->create();
    $movie->people()->attach($director, ['role' => 'director', 'credit_order' => 0]);
    $movie->people()->attach($actor, ['role' => 'actor', 'character' => 'Hero', 'credit_order' => 1]);

    Review::factory()->for($movie)->for(User::factory())->create();

    $this->get("/movies/{$movie->slug}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('movies/show')
            ->where('movie.data.title', $movie->title)
            ->has('movie.data.genres', 1)
            ->has('movie.data.cast', 1)
            ->has('movie.data.crew', 1)
            ->has('movie.data.reviews', 1)
            ->where('hasReviewed', false)
        );
});

it('surfaces related titles that share a genre', function () {
    $genre = Genre::factory()->create();
    $movie = Movie::factory()->create();
    $movie->genres()->attach($genre);

    $related = Movie::factory()->create();
    $related->genres()->attach($genre);

    $this->get("/movies/{$movie->slug}")
        ->assertInertia(fn (Assert $page) => $page
            ->has('related.data', 1)
            ->where('related.data.0.slug', $related->slug)
        );
});

it('reports whether the signed-in user has reviewed', function () {
    $user = User::factory()->create();
    $movie = Movie::factory()->create();
    Review::factory()->for($movie)->for($user)->create();

    $this->actingAs($user)
        ->get("/movies/{$movie->slug}")
        ->assertInertia(fn (Assert $page) => $page
            ->where('hasReviewed', true)
            ->where('movie.data.in_watchlist', false)
        );
});

it('returns 404 for an unknown movie', function () {
    $this->get('/movies/nope')->assertNotFound();
});
