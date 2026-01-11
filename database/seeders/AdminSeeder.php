<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admin')->insert([
            [
                'username'     => 'reza_admin',
                'password'     => Hash::make('password123'),
                'email'        => 'reza@example.com',
                'nama_lengkap' => 'Reza',
                'role'         => 'super',
                'status'       => 'aktif',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'username'     => 'rayhan_admin',
                'password'     => Hash::make('password123'),
                'email'        => 'rayhan@example.com',
                'nama_lengkap' => 'Rayhan',
                'role'         => 'editor',
                'status'       => 'aktif',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
