<?php

namespace Tests\Feature;

use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_games_in_storefront_shape(): void
    {
        Game::factory()->count(3)->create();

        $this->getJson('/api/games')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [['id', 'title', 'slug', 'genre', 'age_rating', 'price', 'rating', 'cover_image_url', 'description', 'is_featured']],
                'links',
                'meta',
            ]);
    }

    public function test_index_filters_featured(): void
    {
        Game::factory()->create(['is_featured' => true]);
        Game::factory()->count(2)->create(['is_featured' => false]);

        $this->getJson('/api/games?featured=1')->assertJsonCount(1, 'data');
    }

    public function test_show_finds_game_by_slug(): void
    {
        Game::factory()->create(['title' => 'Kite Festival', 'slug' => 'kite-festival', 'rating' => 3.9]);

        $this->getJson('/api/games/kite-festival')
            ->assertOk()
            ->assertJsonPath('data.title', 'Kite Festival')
            ->assertJsonPath('data.rating', 3.9);

        $this->getJson('/api/games/missing')->assertNotFound();
    }
}
