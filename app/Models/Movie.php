<?php

namespace App\Models;

use Database\Factories\MovieFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    /** @use HasFactory<MovieFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'release_year' => 'integer',
            'runtime_minutes' => 'integer',
            'rating' => 'float',
            'votes' => 'integer',
            'is_featured' => 'boolean',
            'backdrop_hue' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsToMany<Genre, $this>
     */
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    /**
     * @return BelongsToMany<Person, $this>
     */
    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class)
            ->withPivot(['role', 'character', 'credit_order'])
            ->orderBy('credit_order');
    }

    /**
     * @return BelongsToMany<Person, $this>
     */
    public function cast(): BelongsToMany
    {
        return $this->people()->wherePivot('role', 'actor');
    }

    /**
     * @return BelongsToMany<Person, $this>
     */
    public function crew(): BelongsToMany
    {
        return $this->people()->wherePivotIn('role', ['director', 'writer', 'producer']);
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function watchlistedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'watchlists')->withTimestamps();
    }
}
