<?php

use App\Models\Genre;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => Cache::forget('nav.genres'));

it('shares the genre list with every page for the navbar', function () {
    Genre::factory()->create(['name' => 'Action', 'slug' => 'action']);
    Genre::factory()->create(['name' => 'Drama', 'slug' => 'drama']);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('navGenres', 2)
            ->where('navGenres.0.name', 'Action')
        );
});

it('refreshes the cached navbar genres when a genre is added', function () {
    Genre::factory()->create(['name' => 'Action', 'slug' => 'action']);

    $this->get('/')
        ->assertInertia(fn (Assert $page) => $page->has('navGenres', 1));

    Genre::factory()->create(['name' => 'Drama', 'slug' => 'drama']);

    $this->get('/')
        ->assertInertia(fn (Assert $page) => $page->has('navGenres', 2));
});
