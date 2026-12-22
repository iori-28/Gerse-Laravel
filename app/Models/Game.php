<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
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
        'discount_percent',
        'rating',
        'cover_image',
        'trailer_url',
        'description',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'discount_percent' => 'integer',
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

    /**
     * Search, genre and age filters shared by the admin list and the API.
     * Unknown values and arrays are ignored, so a URL like ?genre[]=x cannot crash the query.
     */
    #[Scope]
    protected function filter(Builder $query, array $filters): void
    {
        $filters = array_filter($filters, 'is_string');
        $search = trim($filters['search'] ?? '');
        $genre = $filters['genre'] ?? '';
        $maxAge = (int) ($filters['max_age'] ?? 0);

        $query
            // Escape LIKE wildcards so "100%" searches for a percent sign ("!" works as the escape on MySQL and SQLite)
            ->when($search !== '', fn ($query) => $query->whereRaw("title like ? escape '!'", ['%'.preg_replace('/[!%_]/', '!$0', $search).'%']))
            ->when(in_array($genre, self::GENRES, true), fn ($query) => $query->where('genre', $genre))
            ->when($maxAge > 0, fn ($query) => $query->where('age_rating', '<=', $maxAge));
    }

    // Integer rupiah after the discount
    protected function finalPrice(): Attribute
    {
        return Attribute::get(fn () => (int) round($this->price * (100 - $this->discount_percent) / 100));
    }

    protected function priceLabel(): Attribute
    {
        return Attribute::get(fn () => self::rupiah($this->price));
    }

    protected function finalPriceLabel(): Attribute
    {
        return Attribute::get(fn () => self::rupiah($this->final_price));
    }

    // "Free" or "Rp 149.000"
    private static function rupiah(int $amount): string
    {
        return $amount === 0 ? 'Free' : 'Rp '.number_format($amount, 0, ',', '.');
    }

    // Full public URL of the cover, or null when there is none
    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->cover_image ? Storage::disk('public')->url($this->cover_image) : null);
    }
}
