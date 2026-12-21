@extends('layouts.app')

@section('title', 'Add game')

@section('content')
    <a href="{{ route('games.index') }}" class="text-sm text-slate-600 hover:text-primary">&larr; Back to games</a>
    <h1 class="mt-2 mb-6 font-display text-2xl font-semibold">Add game</h1>

    <form method="POST" action="{{ route('games.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('games._form')

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('games.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Save game</button>
        </div>
    </form>
@endsection
