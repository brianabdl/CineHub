<?php

namespace App\Http\Resources;

use App\Models\Person;
use App\Services\Tmdb;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Person
 */
class PersonResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'birth_year' => $this->birth_year,
            'death_year' => $this->death_year,
            'known_for_department' => $this->known_for_department,
            'biography' => $this->biography,
            'profile_url' => Tmdb::imageUrl($this->profile_path, config('services.tmdb.profile_size')),
        ];
    }
}
