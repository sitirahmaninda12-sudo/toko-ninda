<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $totalStok = (int) Produk::sum('stok');
        $nilaiInventaris = (int) (Produk::selectRaw('SUM(harga * stok) as total')->value('total') ?? 0);
        $produkTerbaru = Produk::with('kategori')->latest('id')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalStok',
            'nilaiInventaris',
            'produkTerbaru'
        ));
    }
}