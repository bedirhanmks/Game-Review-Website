<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{

    use HasFactory;

    // Toplu atamaya izin verilen alanlar
    protected $fillable = [
        'game_id', 
        'user_id', 
        'rating', 
        'comment', 
        'is_approved',
        'reviewer_type', // Eğer reviewer_type kullanıyorsanız
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    protected $dates = ['deleted_at'];

    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at'); // Eğer soft delete kullanıyorsanız
        // return $query->where('is_deleted', false); // Manuel silme alanı eklediyseniz
    }

    public function averageRating()
    {
        return $this->active()->where('game_id', $this->game_id)->avg('rating');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeUserReviews($query)
    {
        return $query->where('reviewer_type', 'user');
    }

    public function scopeCompanyReviews($query)
    {
        return $query->where('reviewer_type', 'company');
    }


}
