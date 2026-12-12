<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('produks')->insert([
            [
                'nama' => 'Tas Rajut',
                'deskripsi' => 'Tas rajut handmade dengan motif unik yang dikerjakan satu per satu dengan penuh ketelitian. Ringan, kuat, dan muat untuk kebutuhan harian, cocok menemani gaya santai maupun kasual Anda.',
                'harga' => 85000,
                'stok' => 12,
                'kategori_id' => 1,
                'created_at' => 'Mama Frince',
                'updated_at' => 'Ninda',
            ],
            [
                'nama' => 'Selimut Rajut',
                'deskripsi' => 'Selimut rajut berbahan lembut yang memberi kehangatan sepanjang malam. Teksturnya nyaman di kulit, cantik sebagai penghias sofa, dan bisa jadi hadiah penuh perhatian untuk orang tersayang.',
                'harga' => 250000,
                'stok' => 5,
                'kategori_id' => 2,
                'created_at' => 'Mama Frince',
                'updated_at' => 'Ninda',
            ],
            [
                'nama' => 'Sarung Bantal Rajut',
                'deskripsi' => 'Sarung bantal rajut yang membuat kamar dan ruang tamu terasa lebih hangat dan berkarakter. Mudah dipasang, nyaman dipeluk, dan memberi sentuhan handmade yang manis di setiap sudut rumah.',
                'harga' => 45000,
                'stok' => 20,
                'kategori_id' => 2,
                'created_at' => 'Mama Frince',
                'updated_at' => 'Ninda',
            ],
            [
                'nama' => 'Alas Meja Rajut',
                'deskripsi' => 'Alas meja rajut dengan pola cantik yang mengubah meja biasa menjadi sudut yang menawan. Melindungi permukaan meja sekaligus menambah kesan hangat dan elegan di rumah Anda.',
                'harga' => 35000,
                'stok' => 25,
                'kategori_id' => 2,
                'created_at' => 'Mama Frince',
                'updated_at' => 'Ninda',
            ],
            [
                'nama' => 'Sarung Botol Minum Rajut',
                'deskripsi' => 'Sarung rajut mungil yang melindungi botol minum dari benturan dan menjaga genggaman tetap nyaman. Praktis dibawa ke kampus, kantor, atau bepergian, dan membuat botol Anda tampil lebih lucu.',
                'harga' => 25000,
                'stok' => 30,
                'kategori_id' => 4,
                'created_at' => 'Mama Frince',
                'updated_at' => 'Ninda',
            ],
            [
                'nama' => 'Jaket Rajut',
                'deskripsi' => 'Jaket rajut hangat dengan potongan nyaman dan tampilan modis. Tersedia dalam beberapa ukuran, pas dipadukan dengan berbagai gaya, dan siap menemani Anda tampil stylish di cuaca sejuk.',
                'harga' => 180000,
                'stok' => 8,
                'kategori_id' => 3,
                'created_at' => 'Mama Frince',
                'updated_at' => 'Ninda',
            ],
            [
                'nama' => 'Gantungan Kunci Rajut',
                'deskripsi' => 'Gantungan kunci rajut berukuran mungil dengan bentuk menggemaskan. Pas untuk menghiasi tas, kunci, atau ransel, dan cocok dijadikan suvenir maupun hadiah kecil yang berkesan.',
                'harga' => 10000,
                'stok' => 50,
                'kategori_id' => 4,
                'created_at' => 'Mama Frince',
                'updated_at' => 'Ninda',
            ],
        ]);
    }
}