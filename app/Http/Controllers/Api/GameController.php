<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Game;
use Illuminate\Http\Request;

// Read-only JSON API for the GameVerse storefront (Gerse-React)
class GameController extends Controller
{
    public function index(Request $request)
    {
        $games = Game::query()
            ->when(is_string($genre = $request->query('genre')) ? $genre : null, fn ($query, $genre) => $query->where('genre', $genre))
            ->when($request->boolean('featured'), fn ($query) => $query->where('is_featured', true))
            ->latest()
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return GameResource::collection($games);
    }

    public function show(Game $game)
    {
        return new GameResource($game);
    }
}
