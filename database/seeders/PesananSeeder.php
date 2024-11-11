<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Pesanan;
use App\Models\Meja;
use Illuminate\Database\Seeder;

class PesananSeeder extends Seeder
{
    public function run()
    {
        // Asumsikan kita punya meja dengan ID 1
        Pesanan::create([
            'meja_id' => 1, // Sesuaikan ID sesuai dengan data di tabel `mejas`
            'tanggal_pesanan' => now(),
            'total_harga' => 45000, // Sesuai dengan item yang dipesan di PesananMenu
            'status_pesanan' => 'pending',
        ]);
    }
}

