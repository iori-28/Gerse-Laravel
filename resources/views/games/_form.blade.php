{{-- Shared by create and edit. Expects $game (a new Game when creating). --}}

<div class="grid gap-6 rounded-xl border border-slate-200 bg-white p-5 sm:p-6 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="label">Title <span class="text-red-600" aria-hidden="true">*</span></label>
        <input id="title" name="title" type="text" value="{{ old('title', $game->title) }}" required maxlength="100"
            class="input" @if ($errors->hasAny(['title', 'slug'])) aria-invalid="true" aria-describedby="title-error" @endif>
        @if ($errors->hasAny(['title', 'slug']))
            <p id="title-error" class="error">{{ $errors->first('title') ?: $errors->first('slug') }}</p>
        @endif
    </div>

    <div>
        <label for="genre" class="label">Genre <span class="text-red-600" aria-hidden="true">*</span></label>
        <select id="genre" name="genre" required class="input" @error('genre') aria-invalid="true" aria-describedby="genre-error" @enderror>
            <option value="" disabled @selected(! old('genre', $game->genre))>Choose a genre</option>
            @foreach (App\Models\Game::GENRES as $genre)
                <option value="{{ $genre }}" @selected(old('genre', $game->genre) === $genre)>{{ $genre }}</option>
            @endforeach
        </select>
        @error('genre') <p id="genre-error" class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="age_rating" class="label">Age rating <span class="text-red-600" aria-hidden="true">*</span></label>
        <select id="age_rating" name="age_rating" required class="input" @error('age_rating') aria-invalid="true" aria-describedby="age_rating-error" @enderror>
            @foreach (App\Models\Game::AGE_RATINGS as $age)
                <option value="{{ $age }}" @selected((int) old('age_rating', $game->age_rating ?? 3) === $age)>Ages {{ $age }}+</option>
            @endforeach
        </select>
        @error('age_rating') <p id="age_rating-error" class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="price" class="label">Price (Rp) <span class="text-red-600" aria-hidden="true">*</span></label>
        <input id="price" name="price" type="number" min="0" max="10000000" step="1000" inputmode="numeric" required
            value="{{ old('price', $game->price ?? 0) }}" class="input" aria-describedby="price-hint{{ $errors->has('price') ? ' price-error' : '' }}" @error('price') aria-invalid="true" @enderror>
        <p id="price-hint" class="mt-1.5 text-xs text-slate-500">Enter 0 for a free game.</p>
        @error('price') <p id="price-error" class="error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="rating" class="label">Rating (0–5) <span class="text-red-600" aria-hidden="true">*</span></label>
        <input id="rating" name="rating" type="number" min="0" max="5" step="0.1" inputmode="decimal" required
            value="{{ old('rating', $game->rating ?? '') }}" class="input" @error('rating') aria-invalid="true" aria-describedby="rating-error" @enderror>
        @error('rating') <p id="rating-error" class="error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="label">Description</label>
        <textarea id="description" name="description" rows="4" maxlength="2000" class="input"
            @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $game->description) }}</textarea>
        @error('description') <p id="description-error" class="error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="cover_image" class="label">Cover image</label>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            @if ($game->exists)
                <x-game-cover :game="$game" class="w-32 shrink-0 text-3xl" />
            @endif
            <div class="flex-1">
                <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200"
                    aria-describedby="cover_image-hint{{ $errors->has('cover_image') ? ' cover_image-error' : '' }}" @error('cover_image') aria-invalid="true" @enderror>
                <p id="cover_image-hint" class="mt-1.5 text-xs text-slate-500">
                    JPG, PNG or WebP, up to 2 MB.@if ($game->cover_image) Leave empty to keep the current cover.@endif
                </p>
                @error('cover_image') <p id="cover_image-error" class="error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="md:col-span-2">
        <div class="flex items-start gap-3">
            <input id="is_featured" name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $errors->any() ? false : $game->is_featured))
                class="mt-0.5 size-4 rounded border-slate-300 accent-primary">
            <div>
                <label for="is_featured" class="text-sm font-medium text-slate-700">Feature on the store homepage</label>
                <p class="text-xs text-slate-500">Featured games appear first in the storefront.</p>
            </div>
        </div>
    </div>
</div>
