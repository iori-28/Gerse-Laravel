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
        // false when per_page is missing, not a whole number or an array
        $perPage = filter_var($request->query('per_page'), FILTER_VALIDATE_INT);

        $query = Game::query()
            ->filter($request->query())
            ->when($request->boolean('featured'), fn ($query) => $query->where('is_featured', true))
            ->when($request->boolean('on_sale'), fn ($query) => $query->where('discount_percent', '>', 0));

        // Sorting by price uses what the customer pays, after the discount
        $query = match ($request->query('sort')) {
            'featured' => $query->orderByDesc('is_featured'),
            'discount' => $query->orderByDesc('discount_percent'),
            'rating' => $query->orderByDesc('rating'),
            'price_asc' => $query->orderByRaw('price * (100 - discount_percent) asc'),
            'price_desc' => $query->orderByRaw('price * (100 - discount_percent) desc'),
            default => $query,
        };

        // Newest first is the default order, and the tie-breaker for the others
        $games = $query->latest()->orderByDesc('id')
            ->paginate($perPage === false ? 12 : max(1, min(100, $perPage)))
            ->withQueryString();

        return GameResource::collection($games);
    }

    public function show(Game $game)
    {
        return new GameResource($game);
    }
}
