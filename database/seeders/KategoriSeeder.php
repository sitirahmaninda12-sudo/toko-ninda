<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('kategoris')->insert([
            ['nama' => 'Tas', 'deskripsi' => 'Tas rajut untuk kebutuhan harian', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Dekorasi Rumah', 'deskripsi' => 'Selimut, sarung bantal, dan alas meja rajut', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Fashion', 'deskripsi' => 'Pakaian rajut yang hangat dan modis', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Aksesoris', 'deskripsi' => 'Pelengkap kecil yang manis dan praktis', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}