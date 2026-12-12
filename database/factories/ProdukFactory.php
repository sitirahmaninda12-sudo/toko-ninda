<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Produk> */
class ProdukFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->words(2, true),
            'kategori_id' => Kategori::factory(),
            'harga' => fake()->numberBetween(5, 500) * 1000,
            'stok' => fake()->numberBetween(1, 100),
            'deskripsi' => fake()->sentence(),
        ];
    }
}