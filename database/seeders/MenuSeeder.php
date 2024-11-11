<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run()
    {
        Menu::create([
            'nama_menu' => 'Nasi Goreng',
            'kategori' => 'makanan',
            'harga' => 20000,
            'deskripsi' => 'Nasi goreng khas restoran kami dengan bumbu spesial.',
            'gambar' => 'nasi_goreng.jpg', // path gambar (jika ada)
        ]);

        Menu::create([
            'nama_menu' => 'Es Teh Manis',
            'kategori' => 'minuman',
            'harga' => 5000,
            'deskripsi' => 'Es teh manis segar.',
            'gambar' => 'es_teh_manis.jpg', // path gambar (jika ada)
        ]);

        Menu::create([
            'nama_menu' => 'Ayam Bakar',
            'kategori' => 'makanan',
            'harga' => 25000,
            'deskripsi' => 'Ayam bakar dengan bumbu khas yang menggugah selera.',
            'gambar' => 'ayam_bakar.jpg',
        ]);
    }
}