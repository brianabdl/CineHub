<?php

namespace App\Http\Resources;

use App\Models\Movie;
use App\Services\Tmdb;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Full movie shape for the detail page.
 *
 * @mixin Movie
 */
class MovieDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'original_title' => $this->original_title,
            'type' => $this->type,
            'release_year' => $this->release_year,
            'runtime_minutes' => $this->runtime_minutes,
            'synopsis' => $this->synopsis,
            'language' => $this->language,
            'rating' => (float) $this->rating,
            'votes' => $this->votes,
            'backdrop_hue' => $this->backdrop_hue,
            'poster_url' => Tmdb::imageUrl($this->poster_path, config('services.tmdb.poster_size')),
            'backdrop_url' => Tmdb::imageUrl($this->backdrop_path, config('services.tmdb.backdrop_size')),
            'genres' => GenreResource::collection($this->whenLoaded('genres')),
            'cast' => CreditResource::collection($this->whenLoaded('cast')),
            'crew' => CreditResource::collection($this->whenLoaded('crew')),
            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
            'in_watchlist' => $this->when(isset($this->in_watchlist), fn () => (bool) $this->in_watchlist),
        ];
    }
}
