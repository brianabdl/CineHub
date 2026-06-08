<?php

namespace App\Http\Controllers;

use App\Http\Resources\MovieCardResource;
use App\Http\Resources\MovieDetailResource;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MovieController extends Controller
{
    /**
     * Sort options keyed by the public query value.
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private const SORTS = [
        'top_rated' => ['rating', 'desc'],
        'most_voted' => ['votes', 'desc'],
        'newest' => ['release_year', 'desc'],
        'oldest' => ['release_year', 'asc'],
        'title' => ['title', 'asc'],
    ];

    public function index(Request $request): Response
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'genre' => ['nullable', 'string', 'exists:genres,slug'],
            'type' => ['nullable', 'in:movie,series'],
            'year_min' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'year_max' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'min_rating' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);

        $sortKey = $validated['sort'] ?? 'top_rated';
        [$sortColumn, $sortDirection] = self::SORTS[$sortKey];

        $movies = Movie::query()
            ->with('genres')
            ->when($validated['q'] ?? null, fn ($query, $term) => $query->where('title', 'like', "%{$term}%"))
            ->when($validated['genre'] ?? null, fn ($query, $slug) => $query->whereHas('genres', fn ($genre) => $genre->where('slug', $slug)))
            ->when($validated['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($validated['year_min'] ?? null, fn ($query, $year) => $query->where('release_year', '>=', $year))
            ->when($validated['year_max'] ?? null, fn ($query, $year) => $query->where('release_year', '<=', $year))
            ->when($validated['min_rating'] ?? null, fn ($query, $rating) => $query->where('rating', '>=', $rating))
            ->orderBy($sortColumn, $sortDirection)
            ->orderBy('id')
            ->paginate(24)
            ->withQueryString();

        return Inertia::render('movies/index', [
            'movies' => MovieCardResource::collection($movies),
            'genres' => Genre::query()->orderBy('name')->get(['name', 'slug', 'color_key']),
            'filters' => [
                'q' => $validated['q'] ?? '',
                'genre' => $validated['genre'] ?? null,
                'type' => $validated['type'] ?? null,
                'year_min' => $validated['year_min'] ?? null,
                'year_max' => $validated['year_max'] ?? null,
                'min_rating' => $validated['min_rating'] ?? null,
                'sort' => $sortKey,
            ],
        ]);
    }

    public function show(Request $request, Movie $movie): Response
    {
        $movie->load([
            'genres',
            'cast' => fn ($query) => $query->take(12),
            'crew',
            'reviews' => fn ($query) => $query->with('user')->latest(),
        ]);

        if ($user = $request->user()) {
            $movie->in_watchlist = $user->watchlist()->whereKey($movie->id)->exists();
        }

        $related = Movie::query()
            ->with('genres')
            ->whereKeyNot($movie->id)
            ->whereHas('genres', fn ($query) => $query->whereIn('genres.id', $movie->genres->pluck('id')))
            ->orderByDesc('rating')
            ->take(6)
            ->get();

        return Inertia::render('movies/show', [
            'movie' => new MovieDetailResource($movie),
            'related' => MovieCardResource::collection($related),
            'hasReviewed' => $request->user()
                ? $movie->reviews->contains('user_id', $request->user()->id)
                : false,
        ]);
    }
}
