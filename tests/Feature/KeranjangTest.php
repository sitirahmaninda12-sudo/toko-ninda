<?php

namespace Tests\Feature;

use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeranjangTest extends TestCase
{
    use RefreshDatabase;

    public function test_produk_bisa_ditambahkan_ke_keranjang(): void
    {
        $produk = Produk::factory()->create(['stok' => 10]);

        $this->post(route('keranjang.tambah', $produk), ['jumlah' => 2])
            ->assertSessionHas('keranjang.' . $produk->id, 2);
    }

    public function test_jumlah_dibatasi_oleh_stok(): void
    {
        $produk = Produk::factory()->create(['stok' => 3]);

        $this->post(route('keranjang.tambah', $produk), ['jumlah' => 5])
            ->assertSessionHas('keranjang.' . $produk->id, 3);
    }

    public function test_produk_stok_habis_tidak_bisa_ditambahkan(): void
    {
        $produk = Produk::factory()->create(['stok' => 0]);

        $this->post(route('keranjang.tambah', $produk), ['jumlah' => 1])
            ->assertSessionHas('error');
    }

    public function test_halaman_keranjang_menampilkan_ongkir_dan_pembayaran(): void
    {
        config([
            'toko.ongkir' => ['dekat' => ['label' => 'Zona Dekat', 'biaya' => 12000]],
            'toko.pembayaran' => ['tf' => ['label' => 'Transfer Tes', 'keterangan' => 'BRI 111']],
        ]);
        $produk = Produk::factory()->create(['stok' => 5]);
        $this->post(route('keranjang.tambah', $produk), ['jumlah' => 1]);

        $this->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Zona Dekat')
            ->assertSee('Transfer Tes')
            ->assertSee('Pesan via WhatsApp');
    }

    public function test_jumlah_bisa_diubah_dan_keranjang_bisa_dikosongkan(): void
    {
        $produk = Produk::factory()->create(['stok' => 10]);
        $this->post(route('keranjang.tambah', $produk), ['jumlah' => 1]);

        $this->patch(route('keranjang.update', $produk), ['jumlah' => 4])
            ->assertSessionHas('keranjang.' . $produk->id, 4);

        $this->delete(route('keranjang.kosongkan'));
        $this->assertEmpty(session('keranjang', []));
    }
}