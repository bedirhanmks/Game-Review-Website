<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function stats()
    {
        // En çok favori eklenen 5 oyun
        $popularGames = Game::withCount('usersWhoFavorited')
            ->orderByDesc('users_who_favorited_count')
            ->take(5)
            ->get();

        // Onaylı kullanıcı yorum sayısı
        $userReviewCount = Review::where('is_approved', true)
            ->whereHas('user', function ($query) {
                $query->where('role', 'user');
            })->count();

        // Onaylı şirket yorum sayısı
        $companyReviewCount = Review::where('is_approved', true)
            ->whereHas('user', function ($query) {
                $query->where('role', 'company');
            })->count();

        // Toplam yorum sayısı (Kullanıcı ve Şirket yorumları)
        $totalReviewCount = Review::where('is_approved', true)->count();

        // Ortalama yorum puanları (Kullanıcılar ve Şirketler için ayrı ayrı)
        $averageUserRating = Review::where('is_approved', true)
            ->whereHas('user', function ($query) {
                $query->where('role', 'user');
            })->avg('rating') ?: 0;

        $averageCompanyRating = Review::where('is_approved', true)
            ->whereHas('user', function ($query) {
                $query->where('role', 'company');
            })->avg('rating') ?: 0;

        // Toplam oyun sayısı
        $totalGameCount = Game::count();

        // Toplam kullanıcı sayısı
        $totalUserCount = User::where('role', 'user')->count();

        // Toplam şirket sayısı
        $totalCompanyCount = User::where('role', 'company')->count();

        // En yüksek puan alan oyunlar
        $highestRatedGames = Game::withAvg('reviews as average_rating', 'rating')
            ->orderBy('average_rating', 'desc') // Puanı yüksekten düşüğe sıralıyoruz
            ->take(10)
            ->get();

        // En popüler yorum türleri (Kullanıcı ve Şirket)
        $reviewTypes = Review::select('reviewer_type', DB::raw('count(*) as count'))
            ->groupBy('reviewer_type')
            ->get();

        // Son 30 günde eklenen oyunlar
        $recentGames = Game::where('created_at', '>=', now()->subDays(30))->get();

        return view('admin.stats', compact(
            'userReviewCount',
            'companyReviewCount',
            'popularGames',
            'totalReviewCount',
            'averageUserRating',
            'averageCompanyRating',
            'totalUserCount',
            'totalGameCount',
            'totalCompanyCount',
            'highestRatedGames',
            'reviewTypes',
            'recentGames'
        ));
    }

}
