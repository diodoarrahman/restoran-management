<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Meja;
use App\Models\Menu;

class PemesananController extends Controller
{
    public function index()
    {
        $mejas = Meja::where('status', 'tersedia')->get();
        $menus = Menu::all();

        return view('pemesanan.index', compact('mejas', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'meja_id' => 'required|exists:mejas,id',
            'menu_id' => 'required|exists:menus,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        Pesanan::create([
            'meja_id' => $request->meja_id,
            'menu_id' => $request->menu_id,
            'jumlah' => $request->jumlah,
            'status_pesanan' => 'pending',
            'total_harga' => Menu::find($request->menu_id)->harga * $request->jumlah,
        ]);

        return redirect()->back()->with('success', 'Pesanan berhasil dibuat.');
    }
}
