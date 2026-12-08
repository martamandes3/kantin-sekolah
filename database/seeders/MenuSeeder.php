<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run()
    {
        DB::table('menu')->insert([
            ['nama_menu' => 'Nasi Goreng', 'kategori' => 'makanan', 'harga' => 12000, 'stok' => 20, 'tersedia' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Es Teh', 'kategori' => 'minuman', 'harga' => 3000, 'stok' => 50, 'tersedia' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama_menu' => 'Mie Ayam', 'kategori' => 'makanan', 'harga' => 10000, 'stok' => 0, 'tersedia' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
