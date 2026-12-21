@props(['game'])

@php
    // Soft tint per genre for games without a cover image
    $tint = [
        'Action' => 'bg-rose-100 text-rose-700',
        'Adventure' => 'bg-emerald-100 text-emerald-700',
        'RPG' => 'bg-violet-100 text-violet-700',
        'Puzzle' => 'bg-sky-100 text-sky-700',
        'Racing' => 'bg-orange-100 text-orange-700',
        'Sports' => 'bg-lime-100 text-lime-700',
        'Strategy' => 'bg-amber-100 text-amber-700',
        'Education' => 'bg-teal-100 text-teal-700',
    ][$game->genre] ?? 'bg-slate-100 text-slate-600';
@endphp

@if ($game->cover_url)
    <img src="{{ $game->cover_url }}" alt="Cover of {{ $game->title }}" loading="lazy"
        {{ $attributes->merge(['class' => 'aspect-[4/3] rounded-lg object-cover bg-slate-100']) }}>
@else
    <div {{ $attributes->merge(['class' => "grid aspect-[4/3] place-items-center rounded-lg font-display font-semibold $tint"]) }} aria-hidden="true">
        {{ Str::upper(Str::substr($game->title, 0, 1)) }}
    </div>
@endif
