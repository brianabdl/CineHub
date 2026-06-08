<?php

namespace App\Http\Resources;

use App\Models\Person;
use App\Services\Tmdb;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A person in the context of a single film credit (carries pivot data).
 *
 * @mixin Person
 */
class CreditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'profile_url' => Tmdb::imageUrl($this->profile_path, config('services.tmdb.profile_size')),
            'role' => $this->pivot->role,
            'character' => $this->pivot->character,
            'credit_order' => $this->pivot->credit_order,
        ];
    }
}
