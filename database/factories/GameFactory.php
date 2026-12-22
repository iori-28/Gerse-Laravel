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
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(rand(2, 3), true));

        return [
            'title' => $title,
            // Set here because seeding runs WithoutModelEvents, so the model's saving hook is skipped
            'slug' => Str::slug($title),
            'genre' => fake()->randomElement(Game::GENRES),
            'age_rating' => fake()->randomElement([3, 7, 12]),
            'price' => fake()->randomElement([0, 49000, 99000, 149000, 199000, 299000]),
            'discount_percent' => 0,
            'rating' => fake()->randomFloat(1, 3, 5),
            'trailer_url' => null,
            'description' => fake()->paragraph(3),
            'is_featured' => fake()->boolean(25),
        ];
    }
}
