<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class Tmdb
{
    /**
     * Whether a TMDb credential is configured. When false, the app simply
     * falls back to the typographic poster placeholders (DESIGN.md §8.6).
     */
    public function isConfigured(): bool
    {
        return filled(config('services.tmdb.token')) || filled(config('services.tmdb.key'));
    }

    /**
     * Look up a title on TMDb and return its artwork paths and overview.
     *
     * @return array{poster_path: ?string, backdrop_path: ?string, overview: ?string}|null
     */
    public function fetchImages(string $title, ?int $year, string $type = 'movie'): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $endpoint = $type === 'series' ? 'search/tv' : 'search/movie';
        $yearParam = $type === 'series' ? 'first_air_date_year' : 'year';

        try {
            $response = $this->request()->get($endpoint, array_filter([
                'query' => $title,
                $yearParam => $year,
                'include_adult' => 'false',
            ]));
        } catch (\Throwable) {
            // Network hiccup — the catalogue still works without artwork.
            return null;
        }

        if ($response->failed()) {
            return null;
        }

        $match = $response->json('results.0');

        if (! $match) {
            return null;
        }

        return [
            'poster_path' => $match['poster_path'] ?? null,
            'backdrop_path' => $match['backdrop_path'] ?? null,
            'overview' => filled($match['overview'] ?? null) ? $match['overview'] : null,
        ];
    }

    /**
     * Look up a cast/crew member on TMDb and return their profile photo path.
     *
     * When an IMDb identifier (nconst) is known we resolve the exact person via
     * the `/find` endpoint; otherwise we fall back to a name search. Returns
     * null whenever there is no credential, no match, or the request fails.
     *
     * @return array{profile_path: ?string}|null
     */
    public function fetchProfile(string $name, ?string $imdbId = null): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        try {
            $match = filled($imdbId)
                ? $this->findByImdbId($imdbId)
                : $this->searchPersonByName($name);
        } catch (\Throwable) {
            // Network hiccup — the catalogue still works with avatar placeholders.
            return null;
        }

        if (! $match) {
            return null;
        }

        return [
            'profile_path' => $match['profile_path'] ?? null,
        ];
    }

    /**
     * Resolve a person by their IMDb identifier (e.g. "nm0000206").
     *
     * @return array<string, mixed>|null
     */
    private function findByImdbId(string $imdbId): ?array
    {
        $response = $this->request()->get('find/'.$imdbId, [
            'external_source' => 'imdb_id',
        ]);

        if ($response->failed()) {
            return null;
        }

        return $response->json('person_results.0');
    }

    /**
     * Resolve a person by name when no IMDb identifier is available.
     *
     * @return array<string, mixed>|null
     */
    private function searchPersonByName(string $name): ?array
    {
        $response = $this->request()->get('search/person', [
            'query' => $name,
            'include_adult' => 'false',
        ]);

        if ($response->failed()) {
            return null;
        }

        return $response->json('results.0');
    }

    /**
     * Build a full image URL from a stored TMDb path and a size token.
     */
    public static function imageUrl(?string $path, string $size): ?string
    {
        if (blank($path)) {
            return null;
        }

        return rtrim((string) config('services.tmdb.image_base'), '/').'/'.$size.$path;
    }

    private function request(): PendingRequest
    {
        // Trailing slash keeps the version segment (/3) when resolving relative paths.
        $request = Http::baseUrl(rtrim((string) config('services.tmdb.base_url'), '/').'/')
            ->timeout(10)
            ->retry(2, 250, throw: false)
            ->acceptJson();

        if (filled($token = config('services.tmdb.token'))) {
            return $request->withToken($token);
        }

        // v3 API key is passed as a query parameter on every request.
        return $request->withQueryParameters(['api_key' => config('services.tmdb.key')]);
    }
}
