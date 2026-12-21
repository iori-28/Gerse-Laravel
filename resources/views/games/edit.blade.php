@extends('layouts.app')

@section('title', 'Edit '.$game->title)

@section('content')
    <a href="{{ route('games.show', $game) }}" class="text-sm text-slate-600 hover:text-primary">&larr; Back to {{ $game->title }}</a>
    <h1 class="mt-2 mb-6 font-display text-2xl font-semibold">Edit game</h1>

    <form method="POST" action="{{ route('games.update', $game) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('games._form')

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('games.show', $game) }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Save changes</button>
        </div>
    </form>
@endsection
