<?php

namespace Database\Factories;

use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Game>
 */
class GameFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(rand(2, 3), true));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'genre' => fake()->randomElement(['Action', 'Adventure', 'RPG', 'Puzzle', 'Racing', 'Sports', 'Strategy', 'Education']),
            'price' => fake()->randomElement([0, 49000, 99000, 149000, 199000, 299000]),
            'rating' => fake()->randomFloat(1, 3, 5),
            'description' => fake()->paragraph(3),
            'is_featured' => fake()->boolean(25),
        ];
    }
}
