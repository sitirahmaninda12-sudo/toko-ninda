<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = $this->items();

        $nomor = preg_replace('/\D/', '', (string) config('toko.whatsapp'));
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        return view('keranjang.index', [
            'items' => $items,
            'subtotal' => $items->sum('subtotal'),
            'ongkir' => config('toko.ongkir', []),
            'pembayaran' => config('toko.pembayaran', []),
            'gratisMin' => (int) config('toko.gratis_ongkir_min', 0),
            'nomorWa' => $nomor,
            'igUser' => ltrim((string) config('toko.instagram'), '@'),
        ]);
    }

    public function tambah(Request $request, Produk $produk)
    {
        $jumlah = max(1, (int) $request->input('jumlah', 1));

        if ($produk->stok < 1) {
            return back()->with('error', 'Maaf, stok produk ini habis.');
        }

        $keranjang = session('keranjang', []);
        $keranjang[$produk->id] = min(($keranjang[$produk->id] ?? 0) + $jumlah, $produk->stok);
        session(['keranjang' => $keranjang]);

        return back()->with('sukses', "{$produk->nama} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Produk $produk)
    {
        $jumlah = (int) $request->input('jumlah', 1);
        $keranjang = session('keranjang', []);

        if (isset($keranjang[$produk->id])) {
            if ($jumlah < 1) {
                unset($keranjang[$produk->id]);
            } else {
                $keranjang[$produk->id] = min($jumlah, max($produk->stok, 1));
            }
            session(['keranjang' => $keranjang]);
        }

        return redirect()->route('keranjang.index')->with('sukses', 'Keranjang diperbarui.');
    }

    public function hapus(Produk $produk)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$produk->id]);
        session(['keranjang' => $keranjang]);

        return redirect()->route('keranjang.index')->with('sukses', 'Produk dihapus dari keranjang.');
    }

    public function kosongkan()
    {
        session()->forget('keranjang');

        return redirect()->route('keranjang.index')->with('sukses', 'Keranjang dikosongkan.');
    }

    /** Isi keranjang dengan harga dan stok terbaru dari database. */
    private function items(): Collection
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return collect();
        }

        return Produk::whereIn('id', array_keys($keranjang))
            ->get()
            ->map(function (Produk $produk) use ($keranjang) {
                $jumlah = min((int) $keranjang[$produk->id], (int) $produk->stok);

                return (object) [
                    'produk' => $produk,
                    'jumlah' => $jumlah,
                    'subtotal' => $produk->harga * $jumlah,
                ];
            })
            ->filter(fn ($item) => $item->jumlah > 0)
            ->values();
    }
}