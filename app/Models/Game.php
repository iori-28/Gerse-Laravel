<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Game extends Model
{
    use HasFactory;

    public const GENRES = ['Action', 'Adventure', 'RPG', 'Puzzle', 'Racing', 'Sports', 'Strategy', 'Education'];

    public const AGE_RATINGS = [3, 7, 12, 16, 18];

    protected $fillable = [
        'title',
        'genre',
        'age_rating',
        'price',
        'rating',
        'cover_image',
        'description',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'age_rating' => 'integer',
            'rating' => 'decimal:1',
            'is_featured' => 'boolean',
        ];
    }

    // Auto-generate slug from title every time a game is saved
    protected static function booted(): void
    {
        static::saving(function (Game $game) {
            $game->slug = Str::slug($game->title);
        });
    }

    // URLs use the slug: /games/elden-quest instead of /games/7
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // "Free" or "Rp 149.000"
    protected function priceLabel(): Attribute
    {
        return Attribute::get(fn () => $this->price === 0 ? 'Free' : 'Rp '.number_format($this->price, 0, ',', '.'));
    }

    // Full public URL of the cover, or null when there is none
    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->cover_image ? Storage::disk('public')->url($this->cover_image) : null);
    }
}
