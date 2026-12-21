<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'genre',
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
}
