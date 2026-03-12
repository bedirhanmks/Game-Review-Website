<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserReviewSeeder extends Seeder
{
    public function run()
    {
        $users = DB::table('users')->where('role', 'user')->get();
        $gameIds = DB::table('games')->pluck('id');

        $positiveComments = [
            'Gerçekten çok keyif aldım!',
            'Grafikler ve oynanış şahane.',
            'Uzun zamandır böyle kaliteli bir oyun oynamamıştım.',
            'Hikaye mükemmel ilerliyor.',
            'Ses efektleri ve atmosfer çok iyi.',
            'Dostlarımla oynamak çok eğlenceliydi.',
            'Oyun motoru harika çalışıyor.',
            'Beklentimin çok üstündeydi.',
        ];

        $neutralComments = [
            'Fena değil, ama geliştirilebilir.',
            'Bazı hatalar vardı ama genel olarak iyiydi.',
            'Ortalama bir deneyimdi.',
            'Fiyatına göre kabul edilebilir.',
            'Çok şey beklemeyin ama zaman geçer.',
        ];

        $negativeComments = [
            'Maalesef beklentimi karşılamadı.',
            'Sıkıcı ve tekrarlayan görevler.',
            'Çok fazla bug var.',
            'Kontroller zorlayıcıydı.',
            'Senaryo pek ilgi çekici değildi.',
            'Grafikler eski ve özensizdi.',
            'Zaman kaybıydı, tavsiye etmem.',
        ];

        foreach ($users as $user) {
            foreach ($gameIds as $gameId) {
                // Daha önce yorum yapmış mı kontrol et
                $exists = DB::table('reviews')
                    ->where('user_id', $user->id)
                    ->where('game_id', $gameId)
                    ->exists();

                if ($exists) {
                    continue; // Varsa atla
                }

                $rating = rand(1, 10);

                if ($rating >= 8) {
                    $comment = $positiveComments[array_rand($positiveComments)];
                } elseif ($rating >= 5) {
                    $comment = $neutralComments[array_rand($neutralComments)];
                } else {
                    $comment = $negativeComments[array_rand($negativeComments)];
                }

                DB::table('reviews')->insert([
                    'user_id' => $user->id,
                    'game_id' => $gameId,
                    'comment' => $comment,
                    'rating' => $rating,
                    'user_type' => 'user',
                    'reviewer_type' => 'user',
                    'is_approved' => true,
                    'created_at' => Carbon::now()->subDays(rand(1, 60)),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
