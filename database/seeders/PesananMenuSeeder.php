<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\PesananMenu;
use Illuminate\Database\Seeder;


class PesananMenuSeeder extends Seeder
{
    public function run()
    {
        // Asumsikan kita punya pesanan dengan ID 1 dan menu dengan ID 1 dan 2
        PesananMenu::create([
            'pesanan_id' => 1,
            'menu_id' => 1, // ID untuk Nasi Goreng
            'kuantitas' => 1,
            'harga' => 20000, // Harga saat dipesan
        ]);

        PesananMenu::create([
            'pesanan_id' => 1,
            'menu_id' => 2, // ID untuk Es Teh Manis
            'kuantitas' => 2,
            'harga' => 5000,
        ]);
    }
}

