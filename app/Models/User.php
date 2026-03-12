<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;

class User extends Authenticatable implements MustVerifyEmail
{
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, CanResetPassword;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function favoriteGames()
    {
        return $this->belongsToMany(Game::class, 'favorite_games', 'user_id', 'game_id');
    }
    
    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorite_games');
    }

    public function favorites()
    {
        return $this->belongsToMany(Game::class, 'favorite_games');
    }
    
    protected static function booted()
    {
        static::deleting(function ($user) {
            // Delete all reviews of this user when the user is deleted
            $user->reviews()->delete();
        });
    }
}
