@extends('layouts.app')

@section('title', 'Games')

@section('content')
    <div class="mb-6">
        <h1 class="font-display text-2xl font-semibold">Games</h1>
        <p class="mt-1 text-sm text-slate-600">Manage games in the GameVerse store.</p>
    </div>

    {{-- Summary --}}
    <dl class="mb-8 grid grid-cols-2 gap-3 lg:grid-cols-5">
        @foreach ([['Total games', number_format($stats->total)], ['Featured', number_format($stats->featured ?? 0)], ['Free to play', number_format($stats->free ?? 0)], ['For ages 7 and under', number_format($stats->family ?? 0)], ['Average rating', $stats->total ? number_format($stats->average_rating, 1) . ' / 5' : '–']] as [$label, $value])
            <div @class([
                'rounded-xl border border-slate-200 bg-white p-4',
                'col-span-2 lg:col-span-1' => $loop->last,
            ])>
                <dt class="text-sm text-slate-600">{{ $label }}</dt>
                <dd class="mt-1 font-display text-2xl font-semibold">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Filters (GET, so the URL can be bookmarked and pagination keeps them) --}}
    <form method="GET" action="{{ route('games.index') }}" role="search" aria-label="Filter games"
        class="mb-4 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr_auto] lg:items-end">
        <div>
            <label for="search" class="label">Search by title</label>
            <input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}"
                placeholder="e.g. Sky Garden" class="input">
        </div>
        <div>
            <label for="genre" class="label">Genre</label>
            <select id="genre" name="genre" class="input">
                <option value="">All genres</option>
                @foreach (App\Models\Game::GENRES as $genre)
                    <option value="{{ $genre }}" @selected(($filters['genre'] ?? '') === $genre)>{{ $genre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="max_age" class="label">Suitable for</label>
            <select id="max_age" name="max_age" class="input">
                <option value="">Any age</option>
                @foreach (App\Models\Game::AGE_RATINGS as $age)
                    <option value="{{ $age }}" @selected((int) ($filters['max_age'] ?? 0) === $age)>Ages {{ $age }} and up
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="sort" class="label">Sort by</label>
            <select id="sort" name="sort" class="input">
                @foreach (['latest' => 'Newest first', 'title' => 'Title A–Z', 'price' => 'Price, low to high', 'discount' => 'Biggest discount', 'rating' => 'Highest rated'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'latest') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary flex-1 lg:flex-none">Apply</button>
            @if ($filtered || isset($filters['sort']))
                <a href="{{ route('games.index') }}" class="btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    @if ($games->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            @if ($filtered)
                <h2 class="font-display text-lg font-semibold">No games found</h2>
                <p class="mt-1 text-sm text-slate-600">Try a different title, or clear the filters.</p>
                <a href="{{ route('games.index') }}" class="btn-secondary mt-5">Clear filters</a>
            @else
                <h2 class="font-display text-lg font-semibold">The catalog is empty</h2>
                <p class="mt-1 text-sm text-slate-600">Add the first game and it will appear here.</p>
                <a href="{{ route('games.create') }}" class="btn-primary mt-5">Add game</a>
            @endif
        </div>
    @else
        <p class="mb-3 text-sm text-slate-600" aria-live="polite">
            Showing {{ $games->firstItem() }}–{{ $games->lastItem() }} of {{ $games->total() }}
            {{ Str::plural('game', $games->total()) }}
        </p>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Games in the catalog</caption>
                <thead
                    class="border-b border-slate-200 bg-slate-50 text-xs font-medium tracking-wide text-slate-600 uppercase">
                    <tr>
                        <th scope="col" class="px-4 py-3">Game</th>
                        <th scope="col" class="hidden px-4 py-3 md:table-cell">Genre</th>
                        <th scope="col" class="hidden px-4 py-3 md:table-cell">Age</th>
                        <th scope="col" class="hidden px-4 py-3 sm:table-cell">Price</th>
                        <th scope="col" class="hidden px-4 py-3 sm:table-cell">Rating</th>
                        <th scope="col" class="px-4 py-3 text-right"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($games as $game)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <x-game-cover :game="$game" class="w-12 shrink-0 text-lg sm:w-16" />
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                            <a href="{{ route('games.show', $game) }}"
                                                class="font-medium text-ink hover:text-primary focus-visible:outline-2 focus-visible:outline-primary">{{ $game->title }}</a>
                                            @if ($game->is_featured)
                                                <x-featured-badge />
                                            @endif
                                        </div>
                                        {{-- Compact details for small screens, where those columns are hidden --}}
                                        <p class="mt-0.5 text-xs text-slate-500 md:hidden">
                                            {{ $game->genre }} · Ages {{ $game->age_rating }}+<span class="sm:hidden"> ·
                                                <span class="whitespace-nowrap">{{ $game->rating }} / 5</span></span>
                                        </p>
                                        <x-game-price :game="$game" class="mt-1 text-sm sm:hidden" />
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-4 py-3 text-slate-700 md:table-cell">{{ $game->genre }}</td>
                            <td class="hidden px-4 py-3 md:table-cell">
                                <span
                                    class="badge bg-slate-50 text-slate-700 ring-slate-200">{{ $game->age_rating }}+</span>
                            </td>
                            <td class="hidden px-4 py-3 whitespace-nowrap sm:table-cell">
                                <x-game-price :game="$game" />
                            </td>
                            <td class="hidden px-4 py-3 whitespace-nowrap text-slate-700 sm:table-cell">{{ $game->rating }}
                                / 5</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col items-end gap-2 sm:flex-row sm:justify-end">
                                    <a href="{{ route('games.edit', $game) }}" class="btn-secondary min-h-9 px-3"
                                        aria-label="Edit {{ $game->title }}">Edit</a>
                                    <form method="POST" action="{{ route('games.destroy', $game) }}"
                                        data-confirm="Delete &quot;{{ $game->title }}&quot;? This cannot be undone.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger min-h-9 px-3"
                                            aria-label="Delete {{ $game->title }}">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $games->links() }}
        </div>
    @endif
@endsection
