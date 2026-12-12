<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Toko',
            'email'    => 'admin@rajutninda.com',
            'password' => 'password123',
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Pelanggan Contoh',
            'email'    => 'customer@rajutninda.com',
            'password' => 'password123',
            'role'     => 'customer',
        ]);
    }
}