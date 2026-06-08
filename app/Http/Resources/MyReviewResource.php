<?php

namespace App\Http\Resources;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A review shown on the author's own account page, carrying its movie.
 *
 * @mixin Review
 */
class MyReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'rating' => (float) $this->rating,
            'body' => $this->body,
            'created_at' => $this->created_at?->toIso8601String(),
            'created_at_label' => $this->created_at?->isoFormat('MMM D, YYYY'),
            'movie' => $this->whenLoaded('movie', fn () => [
                'slug' => $this->movie->slug,
                'title' => $this->movie->title,
                'release_year' => $this->movie->release_year,
            ]),
        ];
    }
}

