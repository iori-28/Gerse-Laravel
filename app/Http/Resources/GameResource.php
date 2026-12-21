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
            'price' => $this->price,
            'rating' => (float) $this->rating,
            'cover_image_url' => $this->cover_url,
            'description' => $this->description,
            'is_featured' => $this->is_featured,
        ];
    }
}
