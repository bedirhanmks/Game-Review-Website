<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;



class ReviewController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $perPage = $request->get('per_page', 5);  // 5, 10 veya 15'ten biri seçilecek

        $reviews = $user->reviews()->paginate($perPage);

        return view('reviews.index', compact('reviews'));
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
    
    public function store(Request $request, $gameId)
    {

        // Admin'in yorum yapmasını engelle
        if (Auth::user()->role === 'admin') {
            return response()->json(['message' => 'Admin olarak yorum yapamazsınız.'], 403);
        }
        
        $request->validate([
            'comment' => 'required|string|min:5',
            'rating' => 'required|integer|between:1,10',
        ]);

        $user = Auth::user();

        // Aynı kullanıcı aynı oyuna yorum yapmış mı kontrol et
        $existingReview = Review::where('user_id', $user->id)
            ->where('game_id', $gameId)
            ->first();

        if ($existingReview) {
            // Eğer varsa, silinmiş yorum olup olmadığını kontrol et
            if ($existingReview->is_deleted) {
                // Eğer silindiyse, yorumu geri getir ve güncelle
                $existingReview->is_deleted = false;  // Silinmiş yorum geri getirilir
                $existingReview->comment = $request->comment;
                $existingReview->rating = $request->rating;
                $existingReview->save();

                return redirect()->back()->with('success', 'Daha önce sildiğiniz yorum geri getirildi ve güncellendi.');
            }

            return redirect()->back()->with('error', 'Bu oyuna zaten yorum yaptınız.');
        }

        // Eğer yoksa, yeni yorum ekle
        $review = new Review();
        $review->user_id = $user->id;
        $review->game_id = $gameId;
        $review->comment = $request->comment;
        $review->rating = $request->rating;
        $review->reviewer_type = $user->role;
        $review->save();

        // Yorum başarıyla kaydedildikten sonra yönlendirme yapılır
        return redirect()->route('games.show', $gameId)->with('success', 'Yorum başarıyla kaydedildi!');
    }



    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        // Yorumun sahibi mevcut kullanıcı ile eşleşiyor mu kontrol et
        if ($review->user_id !== auth()->id()) {
            abort(403); // Yetkisiz erişim
        }

        // Yorum düzenleme sayfasına yönlendir
        return view('reviews.edit', compact('review'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $review = Review::findOrFail($id);
            $review->comment = $request->input('comment');
            $review->rating = $request->input('rating');
            $review->save();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Yorum güncellenirken bir hata oluştu.'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);  // Yorumun silinmesine yetkili olup olmadığını kontrol et
        
        // Yorum silme işlemi (soft delete yerine gerçekten silme)
        $review->forceDelete();  // Bu satır soft delete yerine gerçek silme işlemi yapar.

        // Yorumun bağlı olduğu oyunun ortalama puanını yeniden hesapla
        $game = $review->game;
        $game->average_rating = $game->averageRating();  // Ortalamayı yeniden hesapla
        $game->save();

        // Yönlendirme işlemi
        return redirect()->back()->with('success', 'Yorum silindi.');
    }

    public function myReviews()
    {
        $reviews = \App\Models\Review::with('game')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(5); // Sayfalama burada aktif oluyor

        return view('reviews.my_reviews', compact('reviews'));
    }


}
