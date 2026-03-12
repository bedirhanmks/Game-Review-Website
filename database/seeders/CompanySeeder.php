<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CompanySeeder extends Seeder
{
    public function run()
    {
        $companies = [
            ['name' => 'NovaTech Yazılım', 'email' => 'info@novatech.com'],
            ['name' => 'Atlas Bilişim', 'email' => 'iletisim@atlasbilisim.com'],
            ['name' => 'Mavi Nokta Teknoloji', 'email' => 'contact@mavinokta.com'],
            ['name' => 'VeriSoft Çözümleri', 'email' => 'destek@verisoft.com'],
            ['name' => 'Eksen Yazılım', 'email' => 'info@eksenyazilim.com'],
            ['name' => 'Kare Teknoloji', 'email' => 'iletisim@kareteknoloji.com'],
            ['name' => 'GlobalNet Yazılım', 'email' => 'info@globalnet.com'],
            ['name' => 'Sinerji Teknoloji', 'email' => 'info@sinerjitek.com'],
            ['name' => 'Beyaz Yazılım', 'email' => 'iletisim@beyazyazilim.com'],
            ['name' => 'Akademik Yazılım', 'email' => 'destek@akademikyazilim.com'],
            ['name' => 'Dijital Atılım', 'email' => 'info@dijitalatilim.com'],
            ['name' => 'Pixel Teknoloji', 'email' => 'iletisim@pixeltech.com'],
            ['name' => 'Artemis Yazılım', 'email' => 'contact@artemisyazilim.com'],
            ['name' => 'VeriAkış Teknoloji', 'email' => 'info@veriakis.com'],
            ['name' => 'Omega Bilişim', 'email' => 'info@omegabilişim.com'],
            ['name' => 'TechNova Solutions','email' => 'contact@technova.com'],
        ];

        foreach ($companies as $company) {
            DB::table('users')->insert([
                'name' => $company['name'],
                'email' => $company['email'],
                'password' => Hash::make('password123'),
                'role' => 'company',
                'email_verified_at' => now(),
                'remember_token' => \Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
