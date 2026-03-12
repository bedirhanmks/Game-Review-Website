<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritesController extends Controller
{
    // Favori oyun eklemek ya da kaldırmak için
    public function toggleFavorite(Game $game)
    {
        $user = auth()->user();

        // Adminlerin favorilere oyun eklemesine izin verme
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Admin favori oyun ekleyemez.');
        }

        // Oyun zaten favorideyse kaldır, değilse ekle
        if ($user->favoriteGames()->where('game_id', $game->id)->exists()) {
            $user->favoriteGames()->detach($game); // Favorilerden çıkar
            return redirect()->back()->with('success', 'Favorilerden kaldırıldı.');
        } else {
            $user->favoriteGames()->attach($game); // Favorilere ekle
            return redirect()->back()->with('success', 'Favorilere eklendi.');
        }
    }

    // Kullanıcının favori oyunlarını göster
    public function showFavorites(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user(); // Kullanıcıyı alıyoruz
        
        // Sayfa başına gösterilecek oyun sayısını alıyoruz (varsayılan 5)
        $perPage = $request->input('per_page', 5);
        
        // Kullanıcının favori oyunlarını sayfalı olarak alıyoruz
        $favorites = $user->favoriteGames()->paginate($perPage);

        // $user'ı ve $favorites'i view'a geçiriyoruz
        return view('favorites', compact('favorites', 'user'));
    }
}

