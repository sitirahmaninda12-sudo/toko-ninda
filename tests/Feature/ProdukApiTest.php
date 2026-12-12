<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdukApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_produk_mengembalikan_json(): void
    {
        $kategori = Kategori::create(['nama' => 'Tas']);
        Produk::create([
            'nama'        => 'Tas Rajut',
            'harga'       => 85000,
            'stok'        => 12,
            'kategori_id' => $kategori->id,
        ]);

        $response = $this->getJson('/api/produks');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonFragment(['nama' => 'Tas Rajut']);
    }

    public function test_api_produk_tidak_ditemukan(): void
    {
        $this->getJson('/api/produks/999')->assertStatus(404);
    }
}