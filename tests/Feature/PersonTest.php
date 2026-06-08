<?php

use App\Models\Movie;
use App\Models\Person;
use Inertia\Testing\AssertableInertia as Assert;

it('renders a person page grouped by credit role', function () {
    $person = Person::factory()->create(['known_for_department' => 'Directing']);

    $directed = Movie::factory()->create();
    $directed->people()->attach($person, ['role' => 'director', 'credit_order' => 0]);

    $acted = Movie::factory()->create();
    $acted->people()->attach($person, ['role' => 'actor', 'character' => 'Self', 'credit_order' => 1]);

    $this->get("/people/{$person->slug}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('people/show')
            ->where('person.data.name', $person->name)
            ->has('knownFor.data', 2)
            ->has('credits', 2)
        );
});

it('returns 404 for an unknown person', function () {
    $this->get('/people/nobody')->assertNotFound();
});
