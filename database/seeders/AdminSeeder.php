<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('admins')->upsert([
            [
                'username' => 'admin',
                'password' => Hash::make('password'),
                'nama_lengkap' => 'Administrator',
                'role' => 'superadmin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['username'], ['password','nama_lengkap','role','updated_at']);
    }
}
