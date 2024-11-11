<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;
    public function meja()
    {
        return $this->belongsTo(Meja::class);
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'pesanan_menus')->withPivot('kuantitas', 'harga');
    }
}
