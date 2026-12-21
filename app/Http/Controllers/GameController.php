<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    private const SORTS = [
        'latest' => ['created_at', 'desc'],
        'title' => ['title', 'asc'],
        'price' => ['price', 'asc'],
        'rating' => ['rating', 'desc'],
    ];

    public function index(Request $request)
    {
        // Keep plain strings only: a URL like ?genre[]=x would otherwise crash the query and the view
        $filters = array_filter($request->only('search', 'genre', 'max_age', 'sort'), 'is_string');
        $search = trim($filters['search'] ?? '');
        $genre = $filters['genre'] ?? '';
        $maxAge = (int) ($filters['max_age'] ?? 0);
        [$column, $direction] = self::SORTS[$filters['sort'] ?? 'latest'] ?? self::SORTS['latest'];

        $games = Game::query()
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($genre, fn ($query) => $query->where('genre', $genre))
            ->when($maxAge, fn ($query) => $query->where('age_rating', '<=', $maxAge))
            ->orderBy($column, $direction)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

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
            'filtered' => $search || $genre || $maxAge,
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
