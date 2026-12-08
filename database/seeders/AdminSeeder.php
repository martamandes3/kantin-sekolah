<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        DB::table('pengguna')->insert([
            'nama' => 'Bu Tika',
            'login' => 'butika',
            'password' => Hash::make('password123'),
            'peran' => 'penjual',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
