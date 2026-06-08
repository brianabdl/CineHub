<?php

namespace Database\Factories;

use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Person>
 */
class PersonFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->name();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.$this->faker->unique()->numberBetween(1, 999999),
            'birth_year' => $this->faker->numberBetween(1940, 1998),
            'death_year' => null,
            'known_for_department' => $this->faker->randomElement(['Acting', 'Directing', 'Writing']),
            'biography' => $this->faker->paragraph(3),
            'profile_path' => null,
        ];
    }

    /**
     * Give the person a TMDb profile photo path.
     */
    public function withProfile(string $path = '/profile.jpg'): static
    {
        return $this->state(fn () => ['profile_path' => $path]);
    }
}
