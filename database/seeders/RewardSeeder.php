<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        Reward::query()->delete();

        Reward::create([
            'name' => 'Tiket Wisata Alam Curug',
            'category' => 'eco_tourism',
            'required_points' => 100,
            'description' => 'Voucher masuk area wisata alam untuk 1 orang.',
        ]);

        Reward::create([
            'name' => 'Voucher Toko Hijau',
            'category' => 'eco_shopping',
            'required_points' => 50,
            'description' => 'Diskon produk ramah lingkungan senilai Rp 25.000.',
        ]);

        Reward::create([
            'name' => 'Paket Snack Organik',
            'category' => 'eco_shopping',
            'required_points' => 75,
            'description' => 'Paket camilan organik dari mitra toko hijau.',
        ]);
    }
}
