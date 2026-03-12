<?php

namespace App\Http\Controllers\Admin;

use App\Models\Game;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 5);
        $search = $request->get('search');

        $query = Game::query();

        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }

        $games = $query->paginate($perPage)->withQueryString();

        return view('admin.games.index', compact('games', 'search'));
    }

   public function edit($id)
    {
        $game = Game::findOrFail($id);
        return view('admin.games.edit', compact('game'));
    }


    public function update(Request $request, Game $game)
    {
        $request->validate([
            'title' => 'required|unique:games,title,' . $game->id,
            'description' => 'required',
            'genre' => 'required|string',
            'release_date' => 'required|date',
            'developer' => 'required|string',
            'price' => 'required|numeric|min:0',
            'pegi' => 'nullable|integer|in:3,7,12,16,18', // PEGI için standart değerler
            'game_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'trailer_url' => 'nullable|url',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        // Tekli ana resim işlemleri
        if ($request->hasFile('image')) {
            if ($game->image) {
                Storage::disk('public')->delete($game->image);
            }
            $game->image = $request->file('image')->store('games', 'public');
        }

        // Trailer güncellemesi
        $game->trailer_url = $request->trailer_url;

        // Çoklu resimler - sadece seçilenleri sil
        $existingImages = json_decode($game->images ?? '[]', true); // Mevcut resimler
        $deletedImages = $request->input('delete_images', []);      // Silinmesi istenenler (checkbox)

        // Yeni dizi: silinmeyen eski resimler
        $updatedImages = array_filter($existingImages, function ($img) use ($deletedImages) {
            return !in_array($img, $deletedImages);
        });

        // Seçilenleri storage'dan sil
        foreach ($deletedImages as $imgToDelete) {
            Storage::disk('public')->delete($imgToDelete);
        }

        // Yeni resimleri yükle
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $updatedImages[] = $image->store('games', 'public');
            }
        }

        // Yeni images listesini veritabanına yaz
        $game->images = json_encode(array_values($updatedImages)); // indexleri sıfırla

        // Diğer alanları güncelle
        $game->update([
            'title' => $request->title,
            'description' => $request->description,
            'genre' => $request->genre,
            'release_date' => $request->release_date,
            'developer' => $request->developer,
            'price' => $request->price,
            'pegi' => $request->pegi,           
            'game_url' => $request->game_url, 
        ]);

        return redirect()->route('admin.games.index')->with('success', 'Oyun güncellendi!');
    }

    public function show(Game $game)
    {
        // Eğer oyun bulunamazsa 404 döndür
        if (!$game) {
            return abort(404);
        }

        return view('game.show', compact('game')); // 'game.show' sizin oyun detaylarını gösteren Blade dosyanız.
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:games,title',
            'description' => 'required',
            'genre' => 'required|string',
            'release_date' => 'required|date',
            'developer' => 'required|string',
            'price' => 'required|numeric|min:0',
            'pegi' => 'nullable|integer|in:3,7,12,16,18',
            'game_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'trailer_url' => 'nullable|url', // Trailer URL doğrulaması
            'images' => 'nullable|array', // Resimler için array kontrolü
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        // Ana resim kaydetme
        $path = $request->file('image') ? $request->file('image')->store('games', 'public') : null;

        // Diğer resimleri kaydetme
        $imageUrls = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageUrls[] = $image->store('games', 'public');
            }
        }

        // Oyun kaydetme
        Game::create([
            'title' => $request->title,
            'description' => $request->description,
            'genre' => $request->genre,
            'release_date' => $request->release_date,
            'developer' => $request->developer,
            'price' => $request->price,
            'pegi'=> $request->pegi,
            'game_url'=> $request->game_url,
            'image' => $path,
            'trailer_url' => $request->trailer_url, // Trailer URL'sini kaydet
            'images' => json_encode($imageUrls), // Resimlerin JSON formatında kaydedilmesi
        ]);

        return redirect()->route('admin.games.index')->with('success', 'Oyun başarıyla eklendi!');
    }

    public function destroy(Game $game)
    {
        // Oyunla ilişkili tüm yorumları sil
        $game->reviews()->delete(); // Yorumları siler

        // Oyun resmi varsa, fiziksel olarak da sil
        if ($game->image) {
            Storage::disk('public')->delete($game->image);
        }

        // Oyunu sil
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Oyun ve ilgili yorumlar başarıyla silindi!');
    }

    public function create()
    {
        return view('admin.games.create');
    }
}
