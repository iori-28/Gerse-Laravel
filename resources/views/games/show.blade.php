@extends('layouts.app')

@section('title', $game->title)

@section('content')
    <a href="{{ route('games.index') }}" class="text-sm text-slate-600 hover:text-primary">&larr; Back to games</a>

    <article class="mt-4 grid gap-8 rounded-xl border border-slate-200 bg-white p-5 sm:p-6 md:grid-cols-[2fr_3fr]">
        {{-- self-start: a stretched aspect-ratio tile would grow wider than its column --}}
        <x-game-cover :game="$game" class="w-full self-start text-6xl" />

        <div class="flex flex-col">
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge bg-slate-50 text-slate-700 ring-slate-200">{{ $game->genre }}</span>
                <span class="badge bg-slate-50 text-slate-700 ring-slate-200">Ages {{ $game->age_rating }}+</span>
                @if ($game->is_featured)
                    <x-featured-badge />
                @endif
            </div>

            <h1 class="mt-3 font-display text-3xl font-semibold">{{ $game->title }}</h1>

            <dl class="mt-4 grid grid-cols-2 gap-4 border-y border-slate-100 py-4">
                <div>
                    <dt class="text-sm text-slate-600">Price</dt>
                    <dd class="mt-0.5 font-display text-xl font-semibold"><x-game-price :game="$game" /></dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-600">Rating</dt>
                    <dd class="mt-0.5 font-display text-xl font-semibold">{{ $game->rating }} <span class="text-base font-normal text-slate-500">/ 5</span></dd>
                </div>
            </dl>

            <div class="mt-4 text-slate-700">
                @if ($game->description)
                    <p class="leading-relaxed whitespace-pre-line">{{ $game->description }}</p>
                @else
                    <p class="text-slate-500 italic">No description yet.</p>
                @endif
            </div>

            @if ($game->trailer_url)
                <p class="mt-4 text-sm">
                    <a href="{{ $game->trailer_url }}" target="_blank" rel="noopener noreferrer" class="font-medium text-primary underline hover:text-primary-dark">Watch trailer<span class="sr-only"> (opens in a new tab)</span></a>
                </p>
            @endif

            <p class="mt-6 text-xs text-slate-500">
                Added {{ $game->created_at->format('j M Y') }} · Last updated {{ $game->updated_at->diffForHumans() }} ·
                <a href="{{ route('api.games.show', $game) }}" class="underline hover:text-primary">View as JSON</a>
            </p>

            <div class="mt-6 flex flex-wrap gap-3 md:mt-auto md:pt-6">
                <a href="{{ route('games.edit', $game) }}" class="btn-primary">Edit game</a>
                <form method="POST" action="{{ route('games.destroy', $game) }}" data-confirm="Delete &quot;{{ $game->title }}&quot;? This cannot be undone.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </article>
@endsection
