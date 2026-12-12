<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdukTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_produk_bisa_diakses(): void
    {
        $response = $this->get('/produk');

        $response->assertStatus(200);
    }

    public function test_admin_bisa_tambah_produk(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        // kategori harus ada dulu, karena validasi exists:kategoris,id
        $kategori = Kategori::create(['nama' => 'Tas']);

        $response = $this->actingAs($admin)->post('/produk/simpan', [
            'nama'        => 'Produk Test',
            'harga'       => 50000,
            'stok'        => 10,
            'kategori_id' => $kategori->id,
        ]);

        $response->assertRedirect('/produk');
        $this->assertDatabaseHas('produks', ['nama' => 'Produk Test']);
    }

    public function test_customer_tidak_bisa_akses_admin(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer)->get('/admin');

        $response->assertRedirect('/');
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }
}