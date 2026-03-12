<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            ['name' => 'yigitkaraman', 'email' => 'yigitkaraman@example.com'],
            ['name' => 'denizcan.ozal', 'email' => 'denizcan.ozal@example.com'],
            ['name' => 'kuzeycelik', 'email' => 'kuzeycelik@example.com'],
            ['name' => 'cyberwolf', 'email' => 'cyberwolf@example.com'],
            ['name' => 'mertgokcen', 'email' => 'mertgokcen@example.com'],
            ['name' => 'sercan.aygun', 'email' => 'sercan.aygun@example.com'],
            ['name' => 'altan.karabay', 'email' => 'altan.karabay@example.com'],
            ['name' => 'blackshadow', 'email' => 'blackshadow@example.com'],
            ['name' => 'elif.kaymaz', 'email' => 'elif.kaymaz@example.com'],
            ['name' => 'cerenaydin', 'email' => 'cerenaydin@example.com'],
            ['name' => 'darknights', 'email' => 'darknights@example.com'],
            ['name' => 'ozge.celik', 'email' => 'ozge.celik@example.com'],
            ['name' => 'ArcaneKnight', 'email' => 'arcaneknight@example.com'],
            ['name' => 'mavi_kaplan', 'email' => 'mavi_kaplan@example.com'],
            ['name' => 'XPWizard', 'email' => 'xpwizard@example.com'],
            ['name' => 'NightHawk','email' => 'contact@nighthawk.com'],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => Hash::make('password123'), // Sabit şifre
                'role' => 'user',
                'email_verified_at' => now(),
                'remember_token' => \Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
