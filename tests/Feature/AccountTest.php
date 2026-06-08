<?php

use App\Models\Movie;
use App\Models\Review;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('redirects guests away from the account hub', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

it('renders the account hub with the user watchlist and reviews', function () {
    $user = User::factory()->create();

    $saved = Movie::factory()->count(2)->create();
    $user->watchlist()->attach($saved);

    $reviewed = Movie::factory()->create();
    Review::factory()->for($reviewed)->for($user)->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('account')
            ->has('watchlist.data', 2)
            ->has('reviews.data', 1)
            ->where('reviews.data.0.movie.title', $reviewed->title)
            ->where('stats.watchlist', 2)
            ->where('stats.reviews', 1)
        );
});

it('shows empty collections for a new user', function () {
    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertInertia(fn (Assert $page) => $page
            ->component('account')
            ->has('watchlist.data', 0)
            ->has('reviews.data', 0)
        );
});
