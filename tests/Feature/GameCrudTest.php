<?php

namespace Tests\Feature;

use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GameCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Sky Garden Builders',
            'genre' => 'Strategy',
            'age_rating' => 3,
            'price' => 99000,
            'discount_percent' => 20,
            'rating' => 4.5,
            'description' => 'Grow floating islands.',
            'is_featured' => '1',
        ], $overrides);
    }

    public function test_home_redirects_to_games(): void
    {
        $this->get('/')->assertRedirect('/games');
    }

    public function test_index_lists_games_with_price_labels(): void
    {
        Game::factory()->create(['title' => 'Free One', 'slug' => 'free-one', 'price' => 0]);
        Game::factory()->create(['title' => 'Paid One', 'slug' => 'paid-one', 'price' => 149000]);

        $this->get('/games')
            ->assertOk()
            ->assertSee('Free One')
            ->assertSee('Free')
            ->assertSee('Rp 149.000');
    }

    public function test_index_filters_by_search_genre_and_age(): void
    {
        Game::factory()->create(['title' => 'Robo Recycle', 'slug' => 'robo-recycle', 'genre' => 'Puzzle', 'age_rating' => 3]);
        Game::factory()->create(['title' => 'Robo Racer', 'slug' => 'robo-racer', 'genre' => 'Racing', 'age_rating' => 12]);
        Game::factory()->create(['title' => 'Bakery Rush', 'slug' => 'bakery-rush', 'genre' => 'Strategy', 'age_rating' => 3]);

        $this->get('/games?search=robo')->assertSee('Robo Recycle')->assertSee('Robo Racer')->assertDontSee('Bakery Rush');
        $this->get('/games?genre=Racing')->assertSee('Robo Racer')->assertDontSee('Robo Recycle');
        $this->get('/games?max_age=7')->assertSee('Robo Recycle')->assertDontSee('Robo Racer');
        $this->get('/games?search=nothing-matches')->assertSee('No games found');
    }

    public function test_index_ignores_unknown_sort_and_array_input(): void
    {
        $this->get('/games?sort=drop_table&genre[]=x&search[]=y')->assertOk();
        $this->getJson('/api/games?genre[]=x')->assertOk();
    }

    public function test_store_creates_game_with_slug_and_cover(): void
    {
        $response = $this->post('/games', $this->validData([
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 800, 600),
        ]));

        $game = Game::firstOrFail();
        $response->assertRedirect(route('games.show', $game))->assertSessionHas('success');

        $this->assertSame('sky-garden-builders', $game->slug);
        $this->assertTrue($game->is_featured);
        Storage::disk('public')->assertExists($game->cover_image);
    }

    public function test_unchecked_featured_box_saves_false(): void
    {
        $data = $this->validData();
        unset($data['is_featured']);

        $this->post('/games', $data);

        $this->assertFalse(Game::firstOrFail()->is_featured);
    }

    public function test_store_rejects_invalid_data_and_keeps_input(): void
    {
        $this->from('/games/create')
            ->post('/games', $this->validData(['title' => '', 'genre' => 'Horror', 'rating' => 6, 'price' => -1, 'age_rating' => 5]))
            ->assertRedirect('/games/create')
            ->assertSessionHasErrors(['title', 'genre', 'rating', 'price', 'age_rating'])
            ->assertSessionHasInput('description', 'Grow floating islands.');

        $this->assertDatabaseCount('games', 0);
    }

    public function test_store_rejects_title_with_duplicate_slug(): void
    {
        Game::factory()->create(['title' => 'Elden Quest', 'slug' => 'elden-quest']);

        $this->post('/games', $this->validData(['title' => 'Elden Quest!']))
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('games', 1);
    }

    public function test_store_rejects_non_image_cover(): void
    {
        $this->post('/games', $this->validData(['cover_image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')]))
            ->assertSessionHasErrors('cover_image');
    }

    public function test_show_and_edit_pages_use_slug(): void
    {
        $game = Game::factory()->create(['title' => 'Word Wizards', 'slug' => 'word-wizards']);

        $this->get('/games/word-wizards')->assertOk()->assertSee('Word Wizards');
        $this->get('/games/word-wizards/edit')->assertOk()->assertSee('value="Word Wizards"', false);
        $this->get('/games/does-not-exist')->assertNotFound();
    }

    public function test_update_keeps_own_title_and_cover_when_no_new_file(): void
    {
        $cover = UploadedFile::fake()->image('old.jpg')->store('covers', 'public');
        $game = Game::factory()->create(['title' => 'Ocean Ranger', 'slug' => 'ocean-ranger', 'cover_image' => $cover]);

        $this->put("/games/{$game->slug}", $this->validData(['title' => 'Ocean Ranger', 'price' => 0, 'discount_percent' => 0]))
            ->assertRedirect('/games/ocean-ranger')
            ->assertSessionHasNoErrors();

        $game->refresh();
        $this->assertSame(0, $game->price);
        $this->assertSame($cover, $game->cover_image);
        Storage::disk('public')->assertExists($cover);
    }

    public function test_update_replaces_cover_and_deletes_old_file(): void
    {
        $old = UploadedFile::fake()->image('old.jpg')->store('covers', 'public');
        $game = Game::factory()->create(['cover_image' => $old]);

        $this->put("/games/{$game->slug}", $this->validData([
            'title' => 'Renamed Game',
            'cover_image' => UploadedFile::fake()->image('new.png'),
        ]))->assertRedirect('/games/renamed-game');

        $game->refresh();
        $this->assertSame('renamed-game', $game->slug);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($game->cover_image);
    }

    public function test_update_rejects_another_games_title(): void
    {
        Game::factory()->create(['title' => 'Taken Title', 'slug' => 'taken-title']);
        $game = Game::factory()->create();

        $this->put("/games/{$game->slug}", $this->validData(['title' => 'Taken Title']))
            ->assertSessionHasErrors('title');
    }

    public function test_destroy_deletes_game_and_cover(): void
    {
        $cover = UploadedFile::fake()->image('c.jpg')->store('covers', 'public');
        $game = Game::factory()->create(['cover_image' => $cover]);

        $this->delete("/games/{$game->slug}")
            ->assertRedirect('/games')
            ->assertSessionHas('success');

        $this->assertModelMissing($game);
        Storage::disk('public')->assertMissing($cover);
    }

    public function test_store_saves_discount_and_trailer_and_show_displays_them(): void
    {
        $this->post('/games', $this->validData(['trailer_url' => 'https://example.com/trailer']))->assertSessionHasNoErrors();

        $this->get('/games/sky-garden-builders')
            ->assertSee('-20%')
            ->assertSee('Rp 99.000')
            ->assertSee('Rp 79.200')
            ->assertSee('href="https://example.com/trailer"', false);
    }

    public function test_discount_must_be_a_whole_number_from_0_to_90(): void
    {
        foreach ([null, -1, 91, 12.5, 'half'] as $discount) {
            $this->post('/games', $this->validData(['discount_percent' => $discount]))->assertSessionHasErrors('discount_percent');
        }

        $this->post('/games', $this->validData(['discount_percent' => 90]))->assertSessionHasNoErrors();
    }

    public function test_free_game_cannot_have_a_discount(): void
    {
        $this->post('/games', $this->validData(['price' => '0', 'discount_percent' => '10']))
            ->assertSessionHasErrors(['discount_percent' => 'A free game cannot have a discount.']);
    }

    public function test_trailer_must_be_an_http_link(): void
    {
        foreach (['javascript:alert(1)', 'ftp://example.com/a', 'not a link', 'https://example.com/'.str_repeat('a', 255)] as $url) {
            $this->post('/games', $this->validData(['trailer_url' => $url]))->assertSessionHasErrors('trailer_url');
        }

        $this->post('/games', $this->validData(['trailer_url' => '']))->assertSessionHasNoErrors();
        $this->assertNull(Game::firstOrFail()->trailer_url);
    }

    public function test_array_title_is_a_validation_error(): void
    {
        $this->postJson('/games', $this->validData(['title' => ['x']]))->assertJsonValidationErrors('title');
    }

    public function test_failed_update_keeps_old_input_and_current_cover(): void
    {
        $cover = UploadedFile::fake()->image('old.jpg')->store('covers', 'public');
        $game = Game::factory()->create(['title' => 'Kite Festival', 'slug' => 'kite-festival', 'cover_image' => $cover]);

        $this->followingRedirects()
            ->from('/games/kite-festival/edit')
            ->put('/games/kite-festival', $this->validData([
                'title' => 'Kite Party',
                'discount_percent' => 95,
                'trailer_url' => 'https://example.com/kites',
                'cover_image' => UploadedFile::fake()->image('new.jpg'),
            ]))
            ->assertSee('value="Kite Party"', false)
            ->assertSee('value="95"', false)
            ->assertSee('value="https://example.com/kites"', false)
            ->assertSee('The game was not saved')
            ->assertSee('id="discount_percent-error"', false);

        $this->assertSame($cover, $game->fresh()->cover_image);
        $this->assertSame([$cover], Storage::disk('public')->allFiles());
    }

    public function test_cover_larger_than_2_mb_is_rejected(): void
    {
        $this->post('/games', $this->validData(['cover_image' => UploadedFile::fake()->image('big.jpg')->size(2049)]))
            ->assertSessionHasErrors(['cover_image' => 'The cover image must be 2 MB or smaller.']);
    }

    public function test_update_rejects_title_with_another_games_slug(): void
    {
        Game::factory()->create(['title' => 'Elden Quest', 'slug' => 'elden-quest']);
        $game = Game::factory()->create();

        $this->put("/games/{$game->slug}", $this->validData(['title' => 'Elden Quest!']))->assertSessionHasErrors('slug');
    }

    public function test_pagination_links_keep_filters(): void
    {
        Game::factory()->count(11)->create(['genre' => 'Puzzle']);

        $this->get('/games?genre=Puzzle&sort=title')->assertSee('genre=Puzzle&amp;sort=title&amp;page=2', false);
    }

    public function test_index_shows_promo_and_featured_badges(): void
    {
        Game::factory()->create(['price' => 100000, 'discount_percent' => 0, 'is_featured' => false]);
        $this->get('/games')->assertDontSee('Original price')->assertDontSee('<path d="M10 1.8', false);

        Game::factory()->create(['price' => 100000, 'discount_percent' => 35, 'is_featured' => true]);
        $this->get('/games')->assertSee('-35%')->assertSee('Rp 65.000')->assertSee('<path d="M10 1.8', false);
    }

    public function test_index_shows_empty_state_and_delete_confirmation(): void
    {
        $this->get('/games')->assertSee('The catalog is empty');

        Game::factory()->create(['title' => 'Bakery Rush', 'slug' => 'bakery-rush']);
        $this->get('/games')->assertSee('data-confirm="Delete &quot;Bakery Rush&quot;?', false);
    }

    public function test_page_past_the_end_goes_to_the_last_page(): void
    {
        Game::factory()->count(11)->create(['genre' => 'Puzzle']);

        $this->get('/games?genre=Puzzle&page=99')->assertRedirect('/games?genre=Puzzle&page=2');
        $this->get('/games?genre=Racing&page=99')->assertRedirect('/games?genre=Racing&page=1');
        $this->get('/games?genre=Racing&page=1')->assertOk()->assertSee('No games found');
    }

    public function test_missing_page_uses_the_admin_layout(): void
    {
        $this->get('/games/does-not-exist')->assertNotFound()->assertSee('Page not found')->assertSee('Back to games');
    }
}
