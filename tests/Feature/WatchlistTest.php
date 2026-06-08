<?php

use App\Models\Movie;
use App\Models\User;

it('requires authentication to toggle the watchlist', function () {
    $movie = Movie::factory()->create();

    $this->post("/movies/{$movie->slug}/watchlist")->assertRedirect('/login');
});

it('adds and removes a movie from the watchlist', function () {
    $user = User::factory()->create();
    $movie = Movie::factory()->create();

    $this->actingAs($user)->post("/movies/{$movie->slug}/watchlist")->assertRedirect();
    expect($user->watchlist()->whereKey($movie->id)->exists())->toBeTrue();

    $this->actingAs($user)->post("/movies/{$movie->slug}/watchlist")->assertRedirect();
    expect($user->watchlist()->whereKey($movie->id)->exists())->toBeFalse();
});
