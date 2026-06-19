<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $existing = DB::table('users')->where('email', 'admin@pasargp2.com')->first();

        if ($existing) {
            DB::table('users')->where('email', 'admin@pasargp2.com')->update([
                'role'       => 'admin',
                'is_active'  => true,
                'updated_at' => now(),
            ]);
            $userId = $existing->id;
        } else {
            $userId = DB::table('users')->insertGetId([
                'name'             => 'Admin Lapak Golden Park 2',
                'email'            => 'admin@pasargp2.com',
                'password'         => Hash::make('admin123'),
                'whatsapp_number'  => '628123456789',
                'role'             => 'admin',
                'is_active'        => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }

        if (!DB::table('user_addresses')->where('user_id', $userId)->exists()) {
            DB::table('user_addresses')->insert([
                'user_id'      => $userId,
                'blok'         => 'A',
                'nomor_rumah'  => 1,
                'is_primary'   => true,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }
}
