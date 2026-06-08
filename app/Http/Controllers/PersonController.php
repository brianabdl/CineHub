<?php

namespace App\Http\Controllers;

use App\Http\Resources\MovieCardResource;
use App\Http\Resources\PersonResource;
use App\Models\Person;
use Inertia\Inertia;
use Inertia\Response;

class PersonController extends Controller
{
    public function show(Person $person): Response
    {
        $person->load(['movies' => fn ($query) => $query->with('genres')->orderByDesc('release_year')]);

        $knownFor = $person->movies
            ->sortByDesc('rating')
            ->unique('id')
            ->take(8)
            ->values();

        // Nested resource collections are not auto-wrapped by Inertia, so resolve to plain arrays.
        $credits = $person->movies
            ->groupBy(fn ($movie) => $movie->pivot->role)
            ->map(fn ($movies, $role) => [
                'role' => $role,
                'movies' => MovieCardResource::collection($movies->unique('id')->values())->resolve(),
            ])
            ->values();

        return Inertia::render('people/show', [
            'person' => new PersonResource($person),
            'knownFor' => MovieCardResource::collection($knownFor),
            'credits' => $credits,
        ]);
    }
}
