<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameSeeder extends Seeder
{
    /**
     * A hand-written, family-friendly demo catalog (all titles are fictional).
     */
    public function run(): void
    {
        $games = [
            ['Sky Garden Builders', 'Strategy', 3, 99000, 20, 4.6, true, 'Grow floating islands full of flowers and link them with rope bridges. No timers, no pressure: build at your own pace.'],
            ['Pocket Planet Explorer', 'Education', 7, 0, 0, 4.5, true, 'Land on all eight planets and learn one surprising fact at every stop. Includes a picture glossary for young readers.'],
            ['The Lighthouse Puzzle', 'Puzzle', 7, 99000, 40, 4.7, true, 'Rotate mirrors to guide the light home across 60 hand-drawn levels that slowly get trickier.'],
            ['Cloud Kingdom Quest', 'RPG', 7, 199000, 30, 4.6, true, 'Team up with a gentle dragon to bring the rain back to a sleepy kingdom. Choices matter, but nobody is ever left behind.'],
            ['Galaxy Go-Karts', 'Racing', 7, 149000, 50, 4.4, true, 'Race on moon tracks with floaty low-gravity jumps. Split-screen for up to four players on one couch.'],
            ['Lantern Lake Fishing Club', 'Sports', 3, 49000, 0, 4.4, false, 'Cast a line at dusk and catch glowing fish to fill your lakeside journal.'],
            ['Turbo Snail Rally', 'Racing', 3, 49000, 70, 4.1, false, 'Boost your snail across garden tracks, dodge raindrops and collect clover for upgrades.'],
            ['Number Ninja Academy', 'Education', 7, 0, 0, 4.3, false, 'Practise addition and times tables through quick training rounds with a friendly sensei.'],
            ['Dino Dig Detectives', 'Adventure', 7, 149000, 25, 4.5, false, 'Dig up fossils, rebuild skeletons and find out who left giant footprints in the museum.'],
            ['Bakery Rush', 'Strategy', 3, 49000, 0, 4.0, false, 'Run a tiny bakery and serve warm bread to the whole village before the morning bell.'],
            ['Robo Recycle', 'Puzzle', 3, 0, 0, 4.2, false, 'Help a cheerful robot sort the city\'s recycling and keep the river clean.'],
            ['Starlight Soccer League', 'Sports', 3, 99000, 0, 4.3, false, 'Five-a-side matches with simple controls, made for playing together as a family.'],
            ['Jungle River Rafting', 'Adventure', 7, 99000, 0, 4.1, false, 'Paddle through rapids, spot rare birds and help lost animals find their way home.'],
            ['Kite Festival', 'Racing', 3, 49000, 0, 3.9, false, 'Design your own kite, then race it through rings in the sky above a seaside town.'],
            ['Word Wizards', 'Education', 7, 49000, 10, 4.4, false, 'Spell words to cast spells and grow your vocabulary one friendly duel at a time.'],
            ['Little Farm Friends', 'Strategy', 3, 0, 0, 4.2, false, 'Plant, water and harvest crops while caring for a barn full of animals.'],
            ['Paper Castle Knight', 'Action', 7, 149000, 60, 4.3, false, 'Fold, cut and leap your way through a castle made entirely of paper.'],
            ['Ocean Ranger', 'Action', 7, 99000, 0, 4.0, false, 'Pilot a small submarine to free sea turtles and clear plastic from the reef.'],
            ['Mystery at Maple Street', 'Adventure', 12, 149000, 0, 4.5, false, 'Talk to the neighbours and piece together clues in a cosy detective story.'],
            ['Code the Castle', 'Education', 12, 99000, 0, 4.6, false, 'Learn the basics of programming by writing commands that build a castle, block by block.'],
        ];

        // Lists show the newest game first, so insert in reverse to keep the order above (the storefront's local copy uses it too)
        foreach (array_reverse($games) as [$title, $genre, $age, $price, $discount, $rating, $featured, $description]) {
            Game::factory()->create([
                'title' => $title,
                'slug' => Str::slug($title),
                'genre' => $genre,
                'age_rating' => $age,
                'price' => $price,
                'discount_percent' => $discount,
                'rating' => $rating,
                'is_featured' => $featured,
                'description' => $description,
            ]);
        }
    }
}
