<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
    
        if (Auth::check() && !Auth::user()->hasVerifiedEmail()) {
        // Kullanıcı giriş yapmış ama e-postasını doğrulamamış
        return redirect()->route('verification.notice');
        }
        
        $query = Game::query();

        // Fiyat filtresi
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Tür filtresi
        if ($request->filled('genres')) {
            $selectedGenres = $request->input('genres');
            $query->where(function($q) use ($selectedGenres) {
                foreach ($selectedGenres as $genre) {
                    $q->orWhere('genre', 'LIKE', "%{$genre}%");
                }
            });
        }

        // Geliştirici filtresi
        if ($request->filled('developers')) {
            $selectedDevelopers = $request->input('developers');
            $query->where(function($q) use ($selectedDevelopers) {
                foreach ($selectedDevelopers as $dev) {
                    $q->orWhere('developer', 'LIKE', "%{$dev}%");
                }
            });
        }

        // Yayın tarihi filtresi
        if ($request->filled('release_year_min')) {
            $query->whereYear('release_date', '>=', $request->release_year_min);
        }
        if ($request->filled('release_year_max')) {
            $query->whereYear('release_date', '<=', $request->release_year_max);
        }

        // 📌 Sıralama
        switch ($request->input('sort')) {
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'release_date_asc':
                $query->orderBy('release_date', 'asc');
                break;
            case 'release_date_desc':
                $query->orderBy('release_date', 'desc');
                break;
            case 'average_rating_desc':
                $query->orderByDesc('average_rating'); // Ortalama puan: yüksekten düşüğe
                break;
            case 'average_rating_asc':
                $query->orderBy('average_rating'); // Ortalama puan: düşükten yükseğe
                break;
            case 'created_at_desc':
            default:
                $query->orderBy('created_at', 'desc'); // ✅ Son eklenen en üstte
                break;
        }

        // Sayfa başına gösterim sayısı
        $perPage = in_array($request->input('per_page'), ['12','18','24']) ? $request->input('per_page') : 12;

        $games = $query->paginate($perPage)->withQueryString();

        // Checkbox seçenekleri
        $allGenres = Game::select('genre')->get()->flatMap(function($game) {
            return explode(',', $game->genre);
        })->map(fn($g) => trim($g))->unique()->sort()->values();

        $allDevelopers = Game::select('developer')->get()->flatMap(function($game) {
            return explode(',', $game->developer);
        })->map(fn($d) => trim($d))->unique()->sort()->values();

        // Her oyun için average_rating'i güncelle
        foreach ($games as $game) {
            $game->updateAverageRating(); // Burada updateAverageRating metodunu çağırıyoruz.
        }

        return view('games.index', compact('games', 'allGenres', 'allDevelopers'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        // Eğer oyun bulunamazsa 404 döndür
        if (!$game) {
            return abort(404);
        }

        return view('game.show', compact('game')); // 'game.show' sizin oyun detaylarını gösteren Blade dosyanız.
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
     
    }

    public function toggleFavorite(Game $game)
    {
        $user = auth()->user();

        // Oyun zaten favorideyse kaldır, değilse ekle
        if ($user->favoriteGames()->where('game_id', $game->id)->exists()) {
            $user->favoriteGames()->detach($game);
            return redirect()->back()->with('success', 'Favorilerden kaldırıldı.');
        } else {
            $user->favoriteGames()->attach($game);
            return redirect()->back()->with('success', 'Favorilere eklendi.');
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        //
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        if (!$query) {
            return response()->json([]);
        }

        $games = Game::where('title', 'LIKE', '%' . $query . '%')
                    ->take(5)
                    ->get(['id', 'title', 'image']);  // 'image' eklemeyi unutma eğer frontend kullanıyorsa

        return response()->json($games);
    }
}
