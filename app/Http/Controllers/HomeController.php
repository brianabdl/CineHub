<?php

namespace App\Http\Controllers;

use App\Http\Resources\GenreResource;
use App\Http\Resources\MovieCardResource;
use App\Http\Resources\MovieDetailResource;
use App\Models\Genre;
use App\Models\Movie;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $featured = Movie::query()
            ->with('genres')
            ->where('is_featured', true)
            ->inRandomOrder()
            ->first();

        return Inertia::render('home', [
            'featured' => $featured ? new MovieDetailResource($featured) : null,
            'trending' => MovieCardResource::collection(
                Movie::query()->with('genres')->orderByDesc('votes')->take(12)->get()
            ),
            'topRated' => MovieCardResource::collection(
                Movie::query()->with('genres')->orderByDesc('rating')->take(12)->get()
            ),
            'newReleases' => MovieCardResource::collection(
                Movie::query()->with('genres')->orderByDesc('release_year')->orderByDesc('id')->take(12)->get()
            ),
            'genres' => GenreResource::collection(
                Genre::query()->withCount('movies')->orderBy('name')->get()
            ),
        ]);
    }
}
