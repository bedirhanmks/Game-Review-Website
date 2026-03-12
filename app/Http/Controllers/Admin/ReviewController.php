<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        // Sayfa başına yorum sayısını al
        $perPage = $request->get('perPage', 10);  

        // Onay bekleyen yorumlar
        $pendingReviews = Review::where('is_approved', false)
                                ->with('user', 'game')
                                ->paginate($perPage);

        // Onaylanmış yorumlar
        $approvedReviews = Review::where('is_approved', true)
                                ->with('user', 'game')
                                ->paginate($perPage);

        return view('admin.reviews.index', compact('pendingReviews', 'approvedReviews','perPage'));
    }

    public function approve($id)
    {
        $review = Review::findOrFail($id);
        $review->is_approved = true;
        $review->save();

        return redirect()->back()->with('success', 'Yorum onaylandı.');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Yorum silindi.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'game_id' => 'required|exists:games,id', // Yorumun hangi oyuna ait olduğunu belirtir
            'title' => 'required|string|max:255', // Yorum başlığı
            'description' => 'required|string', // Yorum açıklaması
        ]);
    
        // Yorum verisini kaydetme
        $review = new Review();
        $review->user_id = auth()->id(); // Yorum, giriş yapan kullanıcıya ait
        $review->game_id = $request->game_id; // Yorumun ait olduğu oyun
        $review->title = $request->title; // Başlık
        $review->description = $request->description; // Açıklama
        $review->is_approved = false; // Başlangıçta yorum onaylanmamış
        $review->save(); // Yorum kaydedilir

        return redirect()->route('games.index')->with('success', 'Yorum başarıyla eklendi!');
    }

    
    
}
