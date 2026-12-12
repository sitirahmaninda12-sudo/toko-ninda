<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class ProdukApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data'   => Produk::with('kategori')->get(),
        ]);
    }

    public function show($id)
    {
        $produk = Produk::with('kategori')->find($id);

        if (! $produk) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $produk,
        ]);
    }
}