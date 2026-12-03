<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Provider;
use App\Models\Criterion;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SpkSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Setup Admin (Wajib dipertahankan untuk login Breeze)
        User::updateOrCreate(
            ['email' => 'admin@spk.local'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password')
            ]
        );



        // 2. Setup Alternatif (Providers)
        $providers = [
            ['code' => 'A1', 'name' => 'Telkomsel', 'description' => 'Jangkauan terluas'],
            ['code' => 'A2', 'name' => 'Indosat', 'description' => 'Paket kuota besar'],
            ['code' => 'A3', 'name' => 'XL', 'description' => 'Kecepatan stabil'],
            ['code' => 'A4', 'name' => 'Tri', 'description' => 'Harga mahasiswa'],
            ['code' => 'A5', 'name' => 'Smartfren', 'description' => 'Unlimited kuota'],
        ];
        
        foreach ($providers as $p) {
            Provider::updateOrCreate(['code' => $p['code']], $p);
        }

        // 3. Setup Kriteria (Semua tipe benefit, bobot rata 0.2 sesuai kesepakatan)
        $criteria = [
            ['code' => 'C1', 'name' => 'Kualitas Sinyal', 'type' => 'benefit', 'weight' => 0.2],
            ['code' => 'C2', 'name' => 'Harga Paket', 'type' => 'benefit', 'weight' => 0.2],
            ['code' => 'C3', 'name' => 'Kuota Data', 'type' => 'benefit', 'weight' => 0.2],
            ['code' => 'C4', 'name' => 'Kecepatan Internet', 'type' => 'benefit', 'weight' => 0.2],
            ['code' => 'C5', 'name' => 'Layanan Pelanggan', 'type' => 'benefit', 'weight' => 0.2],
        ];

        foreach ($criteria as $c) {
            Criterion::updateOrCreate(['code' => $c['code']], $c);
        }
    }
}