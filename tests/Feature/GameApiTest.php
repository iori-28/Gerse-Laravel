<?php

namespace Tests\Feature;

use App\Models\Game;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameApiTest extends TestCase
{
    use RefreshDatabase;

    private function game(string $title, array $attributes = []): Game
    {
        return Game::factory()->create(['title' => $title, 'slug' => str($title)->slug(), ...$attributes]);
    }

    /** @return array<string> */
    private function titles(string $query): array
    {
        return $this->getJson("/api/games?{$query}")->assertOk()->json('data.*.title');
    }

    public function test_show_returns_exactly_the_contract_keys_and_types(): void
    {
        $game = $this->game('Skyward Kart', [
            'genre' => 'Racing',
            'age_rating' => 3,
            'price' => 150000,
            'discount_percent' => 30,
            'rating' => 4.7,
            'cover_image' => 'covers/kart.jpg',
            'description' => 'Race above the clouds.',
            'is_featured' => true,
        ]);

        // assertSame on the decoded array checks the keys, their order, the values and the JSON types
        $this->assertSame([
            'id' => $game->id,
            'title' => 'Skyward Kart',
            'slug' => 'skyward-kart',
            'genre' => 'Racing',
            'age_rating' => 3,
            'age_rating_label' => '3+',
            'price' => 150000,
            'price_label' => 'Rp 150.000',
            'discount_percent' => 30,
            'final_price' => 105000,
            'final_price_label' => 'Rp 105.000',
            'rating' => 4.7,
            'cover_image_url' => url('storage/covers/kart.jpg'),
            'trailer_url' => null,
            'description' => 'Race above the clouds.',
            'is_featured' => true,
        ], $this->getJson('/api/games/skyward-kart')->assertOk()->json('data'));
    }

    public function test_final_price_is_rounded_and_free_games_say_free(): void
    {
        $this->game('Odd Price', ['price' => 99999, 'discount_percent' => 33]);
        $this->game('Free Game', ['price' => 0]);

        $this->getJson('/api/games/odd-price')->assertJsonPath('data.final_price', 66999);
        $this->getJson('/api/games/free-game')
            ->assertJsonPath('data.price_label', 'Free')
            ->assertJsonPath('data.final_price_label', 'Free')
            ->assertJsonPath('data.cover_image_url', null);
    }

    public function test_seeded_catalog_has_20_games_and_8_promotions(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->getJson('/api/games?per_page=100')->assertJsonCount(20, 'data')->assertJsonStructure(['data', 'links', 'meta']);
        $this->getJson('/api/games?on_sale=1')->assertJsonCount(8, 'data');
        // Same first game as the storefront's local copy, so the hero looks the same with and without the API
        $this->getJson('/api/games')->assertJsonPath('data.0.slug', 'sky-garden-builders');
        $this->getJson('/api/games/turbo-snail-rally')->assertJsonPath('data.final_price', 14700);
    }

    public function test_index_filters(): void
    {
        $this->game('Robo Recycle', ['genre' => 'Puzzle', 'age_rating' => 3, 'is_featured' => true]);
        $this->game('Robo Racer', ['genre' => 'Racing', 'age_rating' => 12, 'is_featured' => false, 'price' => 100000, 'discount_percent' => 10]);

        $this->assertSame(['Robo Racer'], $this->titles('search=racer'));
        $this->assertSame(['Robo Recycle'], $this->titles('genre=Puzzle'));
        $this->assertSame(['Robo Recycle'], $this->titles('max_age=7'));
        $this->assertSame(['Robo Recycle'], $this->titles('featured=1'));
        $this->assertSame(['Robo Racer'], $this->titles('on_sale=true'));
        $this->assertCount(2, $this->titles('featured=0&on_sale=0'));
    }

    public function test_index_sorts(): void
    {
        $this->game('Old', ['price' => 100000, 'discount_percent' => 90, 'rating' => 3.0, 'created_at' => now()->subDays(2)]);
        $this->game('Middle', ['price' => 20000, 'discount_percent' => 10, 'rating' => 5.0, 'created_at' => now()->subDay()]);
        $this->game('New', ['price' => 50000, 'rating' => 4.0, 'is_featured' => true]);
        Game::where('title', '!=', 'New')->update(['is_featured' => false]);

        $this->assertSame(['New', 'Middle', 'Old'], $this->titles('sort=latest'));
        $this->assertSame(['New', 'Middle', 'Old'], $this->titles('sort=featured'));
        $this->assertSame(['Old', 'Middle', 'New'], $this->titles('sort=discount'));
        $this->assertSame(['Middle', 'New', 'Old'], $this->titles('sort=rating'));
        // Final prices: 10.000, 18.000 and 50.000
        $this->assertSame(['Old', 'Middle', 'New'], $this->titles('sort=price_asc'));
        $this->assertSame(['New', 'Middle', 'Old'], $this->titles('sort=price_desc'));
    }

    public function test_per_page_is_clamped_and_kept_in_links(): void
    {
        Game::factory()->count(13)->create();

        foreach (['' => 12, 'per_page=5' => 5, 'per_page=0' => 1, 'per_page=-4' => 1, 'per_page=99999' => 100, 'per_page=abc' => 12, 'per_page[]=5' => 12] as $query => $expected) {
            $this->getJson("/api/games?{$query}")->assertOk()->assertJsonPath('meta.per_page', $expected);
        }

        $this->assertStringContainsString('per_page=5&page=2', $this->getJson('/api/games?per_page=5')->json('links.next'));
    }

    public function test_hostile_query_values_are_ignored(): void
    {
        $this->game('Bakery Rush');

        foreach (['genre[]=x', 'search[]=x', 'max_age[]=3', 'featured[]=1', 'on_sale[]=1', 'sort[]=rating', 'page[]=2', 'sort=drop_table', 'genre=Horror', 'max_age=abc', 'max_age=-5', 'page=-1', 'page=abc'] as $query) {
            $this->assertSame(['Bakery Rush'], $this->titles($query), $query);
        }
    }

    public function test_search_treats_like_wildcards_as_plain_text(): void
    {
        $this->game('100% Puzzle!');
        $this->game('Bakery Rush');

        $this->assertSame(['100% Puzzle!'], $this->titles('search=%25'));
        $this->assertSame(['100% Puzzle!'], $this->titles('search=!'));
        $this->assertSame([], $this->titles('search=_'));
        $this->assertSame([], $this->titles('search='.urlencode("' or 1=1 --")));
    }

    public function test_missing_game_is_a_clean_json_404_even_without_accept_header(): void
    {
        $this->get('/api/games/missing')->assertNotFound()->assertExactJson(['message' => 'Game not found.']);
    }

    public function test_storefront_origin_is_allowed_by_cors(): void
    {
        $this->getJson('/api/games', ['Origin' => 'http://localhost:5173'])->assertHeader('Access-Control-Allow-Origin', '*');
    }
}
