<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    private const SORTS = [
        'latest' => ['created_at', 'desc'],
        'title' => ['title', 'asc'],
        'price' => ['price', 'asc'],
        'discount' => ['discount_percent', 'desc'],
        'rating' => ['rating', 'desc'],
    ];

    public function index(Request $request)
    {
        // Keep plain strings only: a URL like ?genre[]=x would otherwise crash the view
        $filters = array_filter($request->only('search', 'genre', 'max_age', 'sort'), 'is_string');
        [$column, $direction] = self::SORTS[$filters['sort'] ?? 'latest'] ?? self::SORTS['latest'];

        $games = Game::query()
            ->filter($filters)
            ->orderBy($column, $direction)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // A page past the end (an old link, or games deleted since) is not an empty catalog
        if ($games->isEmpty() && $games->currentPage() > 1) {
            return redirect($games->url($games->lastPage()));
        }

        // One query for the whole summary row
        $stats = Game::toBase()->selectRaw('
            count(*) as total,
            sum(case when is_featured then 1 else 0 end) as featured,
            sum(case when price = 0 then 1 else 0 end) as free,
            sum(case when age_rating <= 7 then 1 else 0 end) as family,
            avg(rating) as average_rating
        ')->first();

        return view('games.index', [
            'games' => $games,
            'stats' => $stats,
            'filters' => $filters,
            'filtered' => array_filter(Arr::except($filters, 'sort'), 'strlen') !== [],
        ]);
    }

    public function create()
    {
        return view('games.create', ['game' => new Game]);
    }

    public function store(StoreGameRequest $request)
    {
        $data = $request->safe()->except('cover_image');

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $game = Game::create($data);

        return redirect()->route('games.show', $game)->with('success', "\"{$game->title}\" was added to the catalog.");
    }

    public function show(Game $game)
    {
        return view('games.show', ['game' => $game]);
    }

    public function edit(Game $game)
    {
        return view('games.edit', ['game' => $game]);
    }

    public function update(UpdateGameRequest $request, Game $game)
    {
        // Leaving the file input empty keeps the current cover
        $data = $request->safe()->except('cover_image');
        $oldCover = null;

        if ($request->hasFile('cover_image')) {
            $oldCover = $game->cover_image;
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $game->update($data);

        // Delete the old file only after the database update succeeded
        if ($oldCover) {
            Storage::disk('public')->delete($oldCover);
        }

        return redirect()->route('games.show', $game)->with('success', "\"{$game->title}\" was updated.");
    }

    public function destroy(Game $game)
    {
        $game->delete();

        if ($game->cover_image) {
            Storage::disk('public')->delete($game->cover_image);
        }

        return redirect()->route('games.index')->with('success', "\"{$game->title}\" was deleted.");
    }
}
