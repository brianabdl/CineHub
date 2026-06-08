<?php

namespace Database\Factories;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Movie>
 */
class MovieFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title($this->faker->unique()->catchPhrase());
        $year = $this->faker->numberBetween(1975, 2026);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.$year.'-'.$this->faker->unique()->numberBetween(1, 999999),
            'original_title' => null,
            'type' => $this->faker->randomElement(['movie', 'movie', 'movie', 'series']),
            'release_year' => $year,
            'runtime_minutes' => $this->faker->numberBetween(82, 178),
            'synopsis' => $this->faker->paragraph(4),
            'language' => 'en',
            'rating' => $this->faker->randomFloat(1, 4.5, 9.3),
            'votes' => $this->faker->numberBetween(450, 1_900_000),
            'is_featured' => false,
            'backdrop_hue' => $this->faker->numberBetween(0, 359),
        ];
    }

    public function series(): static
    {
        return $this->state(fn () => ['type' => 'series']);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
