@extends('layouts.app')

@section('title', 'Page not found')

@section('content')
    <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
        <p class="font-display text-sm font-semibold text-primary">404</p>
        <h1 class="mt-1 font-display text-2xl font-semibold">Page not found</h1>
        <p class="mt-2 text-sm text-slate-600">This game may have been renamed or deleted.</p>
        <a href="{{ route('games.index') }}" class="btn-primary mt-5">Back to games</a>
    </div>
@endsection
