<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Game extends Model
{
    use HasFactory;

    // Kitleye atama izni verilen alanlar
    protected $fillable = [
        'title', 
        'description', 
        'image', 
        'genre', 
        'release_date', 
        'developer', 
        'price',
        'pegi',
        'game_url',
        'trailer_url', 
        'images'
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function userReviews()
    {
        return $this->hasMany(Review::class, 'game_id')->where('reviewer_type', 'user');
    }

    public function companyReviews()
    {
        return $this->hasMany(Review::class, 'game_id')->where('reviewer_type', 'company');
    }

    public function averageRating()
    {
        // Kullanıcı ve şirket yorumlarının onaylı olanlarının ortalamasını alalım
        $userAvg = $this->userReviews()->approved()->avg('rating');
        $companyAvg = $this->companyReviews()->approved()->avg('rating');

        // Eğer yorum yoksa sıfır kabul edelim
        $userAvg = $userAvg ?: 0;
        $companyAvg = $companyAvg ?: 0;

    }

    public function averageUserRating()
    {
        // Sadece onaylanmış kullanıcı yorumlarının ortalamasını al
        return $this->userReviews()->approved()->avg('rating') ?: 0;
    }

    public function averageCompanyRating()
    {
        // Sadece onaylanmış şirket yorumlarının ortalamasını al
        return $this->companyReviews()->approved()->avg('rating') ?: 0;
    }

    public function usersWhoFavorited()
    {
        return $this->belongsToMany(User::class, 'favorite_games');
    }

    public function updateAverageRating()
    {
        // Yalnızca company türündeki yorumların ortalaması
        $averageRating = $this->reviews()
            ->where('reviewer_type', 'company')
            ->avg('rating');

        $this->average_rating = $averageRating ?? 0;  // null ise 0 ata
        $this->save();
    }
    
}
