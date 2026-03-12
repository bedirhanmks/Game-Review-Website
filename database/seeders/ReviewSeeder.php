<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $companyUsers = DB::table('users')->where('role', 'company')->get();
        $gameIds = DB::table('games')->pluck('id');

        $positiveComments = [
            'Harika bir deneyimdi!',
            'Beklediğimden daha iyiydi.',
            'Grafikler ve oynanış mükemmeldi.',
            'Sesler ve atmosfer etkileyiciydi.',
            'Oynaması çok keyifliydi.',
            'Fiyatına göre fazlasıyla başarılı.',
            'Tekrar tekrar oynanabilir.',
            'Senaryo oldukça sürükleyiciydi.',
        ];

        $neutralComments = [
            'Bazı eksikleri var ama genel olarak iyi.',
            'Orta karar bir oyun.',
            'Ne çok kötü ne çok iyi.',
            'Belli alanlarda geliştirilebilir.',
            'Fiyat/performans dengesi fena değil.',
        ];

        $negativeComments = [
            'Hayal kırıklığı yarattı.',
            'Beklentilerimi karşılamadı.',
            'Grafikler vasattı.',
            'Kontroller çok kötüydü.',
            'Senaryo kopuk ve sıkıcıydı.',
            'Bugsız bir oyun bekliyordum.',
            'Zaman kaybıydı.',
        ];

        foreach ($companyUsers as $user) {
            foreach ($gameIds as $gameId) {
                // Daha önce yorum yapmış mı kontrol et
                $exists = DB::table('reviews')
                    ->where('user_id', $user->id)
                    ->where('game_id', $gameId)
                    ->exists();

                if ($exists) {
                    continue; // Varsa geç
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
                    'user_type' => 'company',
                    'reviewer_type' => 'company',
                    'is_approved' => true,
                    'created_at' => Carbon::now()->subDays(rand(1, 30)),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
