<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    /**
     * Keranjang disimpan di session dengan bentuk [id_produk => jumlah].
     * Harga dan stok selalu diambil dari database agar tidak basi.
     */
    private function ambilItem(): array
    {
        $keranjang = session('keranjang', []);
        $produks = Produk::with('kategori')
            ->whereIn('id', array_keys($keranjang))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($keranjang as $id => $qty) {
            $p = $produks[$id] ?? null;

            // lewati produk yang sudah dihapus atau stoknya habis
            if (! $p || $p->stok < 1) {
                continue;
            }

            $qty = min((int) $qty, $p->stok);
            $subtotal = $p->harga * $qty;

            $items[] = ['produk' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        return [$items, $total];
    }

    private function buatPesan(array $items, int $total): string
    {
        $baris = ['Halo Toko Rajut Ninda, saya ingin memesan:', ''];

        foreach ($items as $i => $item) {
            $baris[] = ($i + 1).'. '.$item['produk']->nama
                .' x'.$item['qty']
                .' = Rp '.number_format($item['subtotal'], 0, ',', '.');
        }

        $baris[] = '';
        $baris[] = 'Total: Rp '.number_format($total, 0, ',', '.');
        $baris[] = '';
        $baris[] = 'Mohon info ketersediaan, ongkos kirim, dan cara pembayarannya. Terima kasih.';

        return implode("\n", $baris);
    }

    public function index()
    {
        [$items, $total] = $this->ambilItem();

        $pesan = $this->buatPesan($items, $total);
        $linkWa = 'https://wa.me/'.config('toko.whatsapp').'?text='.rawurlencode($pesan);
        $linkIg = 'https://ig.me/m/'.config('toko.instagram');

        return view('keranjang.index', compact('items', 'total', 'pesan', 'linkWa', 'linkIg'));
    }

    public function tambah(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->stok < 1) {
            return back()->with('error', 'Maaf, stok '.$produk->nama.' sedang habis.');
        }

        $jumlah = max(1, (int) $request->input('jumlah', 1));
        $keranjang = session('keranjang', []);
        $sekarang = (int) ($keranjang[$produk->id] ?? 0);

        $diminta = $sekarang + $jumlah;
        $baru = min($diminta, $produk->stok);

        $keranjang[$produk->id] = $baru;
        session(['keranjang' => $keranjang]);

        $pesan = $baru < $diminta
            ? 'Jumlah disesuaikan dengan stok yang tersedia ('.$produk->stok.').'
            : $produk->nama.' ditambahkan ke keranjang.';

        return back()->with('sukses', $pesan);
    }

    public function ubah(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $jumlah = (int) $request->input('jumlah', 1);
        $keranjang = session('keranjang', []);

        if ($jumlah < 1) {
            unset($keranjang[$produk->id]);
        } else {
            $keranjang[$produk->id] = min($jumlah, max(1, $produk->stok));
        }

        session(['keranjang' => $keranjang]);

        return redirect()->route('keranjang.index')
            ->with('sukses', 'Keranjang diperbarui.');
    }

    public function hapus($id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[(int) $id]);
        session(['keranjang' => $keranjang]);

        return redirect()->route('keranjang.index')
            ->with('sukses', 'Produk dihapus dari keranjang.');
    }

    public function kosongkan()
    {
        session()->forget('keranjang');

        return redirect()->route('keranjang.index')
            ->with('sukses', 'Keranjang dikosongkan.');
    }
}
