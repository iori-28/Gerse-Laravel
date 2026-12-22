<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GameResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'genre' => $this->genre,
            'age_rating' => $this->age_rating,
            'age_rating_label' => $this->age_rating.'+',
            'price' => $this->price,
            'price_label' => $this->price_label,
            'discount_percent' => $this->discount_percent,
            'final_price' => $this->final_price,
            'final_price_label' => $this->final_price_label,
            'rating' => (float) $this->rating,
            'cover_image_url' => $this->cover_url,
            'trailer_url' => $this->trailer_url,
            'description' => $this->description,
            'is_featured' => $this->is_featured,
        ];
    }
}
