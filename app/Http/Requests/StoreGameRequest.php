<?php

namespace App\Http\Requests;

use App\Models\Game;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            // An unchecked checkbox sends nothing, so default it to false
            'is_featured' => $this->boolean('is_featured'),
            // "Elden Quest" and "Elden Quest!" share a slug, so the slug must be unique too
            'slug' => Str::slug((string) $this->input('title')),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // null when creating, the current game when updating
        $game = $this->route('game');

        return [
            'title' => ['required', 'string', 'max:100', Rule::unique('games')->ignore($game)],
            'slug' => ['required', Rule::unique('games')->ignore($game)],
            'genre' => ['required', Rule::in(Game::GENRES)],
            'age_rating' => ['required', 'integer', Rule::in(Game::AGE_RATINGS)],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'rating' => ['required', 'numeric', 'decimal:0,1', 'between:0,5'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_featured' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.required' => 'The title needs at least one letter or number.',
            'slug.unique' => 'A game with a very similar title already exists.',
            'cover_image.max' => 'The cover image must be 2 MB or smaller.',
            'price.max' => 'The price must be at most Rp 10.000.000.',
        ];
    }
}
