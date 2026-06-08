<?php

namespace App\Http\Resources;

use App\Models\Movie;
use App\Services\Tmdb;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Compact movie shape used by cards, rows, and grids.
 *
 * @mixin Movie
 */
class MovieCardResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'type' => $this->type,
            'release_year' => $this->release_year,
            'runtime_minutes' => $this->runtime_minutes,
            'rating' => (float) $this->rating,
            'votes' => $this->votes,
            'backdrop_hue' => $this->backdrop_hue,
            'poster_url' => Tmdb::imageUrl($this->poster_path, config('services.tmdb.poster_size')),
            'genres' => GenreResource::collection($this->whenLoaded('genres')),
        ];
    }
}
