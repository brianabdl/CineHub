<?php

use App\Models\Movie;
use App\Models\User;

it('requires authentication to post a review', function () {
    $movie = Movie::factory()->create();

    $this->post("/movies/{$movie->slug}/reviews", ['rating' => 8, 'body' => 'A solid watch overall.'])
        ->assertRedirect('/login');

    expect($movie->reviews()->count())->toBe(0);
});

it('lets a signed-in user post a review', function () {
    $user = User::factory()->create();
    $movie = Movie::factory()->create();

    $this->actingAs($user)
        ->post("/movies/{$movie->slug}/reviews", ['rating' => 9, 'body' => 'One of the best I have seen.'])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($movie->reviews()->count())->toBe(1)
        ->and($movie->reviews()->first()->rating)->toBe(9.0);
});

it('validates the review payload', function () {
    $user = User::factory()->create();
    $movie = Movie::factory()->create();

    $this->actingAs($user)
        ->post("/movies/{$movie->slug}/reviews", ['rating' => 0, 'body' => 'short'])
        ->assertSessionHasErrors(['rating', 'body']);
});

it('updates the existing review instead of duplicating it', function () {
    $user = User::factory()->create();
    $movie = Movie::factory()->create();

    $this->actingAs($user)->post("/movies/{$movie->slug}/reviews", ['rating' => 6, 'body' => 'It was fine for a rainy day.']);
    $this->actingAs($user)->post("/movies/{$movie->slug}/reviews", ['rating' => 8, 'body' => 'It grew on me after a rewatch.']);

    expect($movie->reviews()->count())->toBe(1)
        ->and($movie->reviews()->first()->rating)->toBe(8.0);
});
