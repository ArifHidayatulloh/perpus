<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('settings')->upsert([
            ['key' => 'FINE_PER_DAY', 'value' => '1000', 'type' => 'integer', 'description' => 'Nominal denda per hari', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'MAX_LOAN_DAYS', 'value' => '7', 'type' => 'integer', 'description' => 'Maksimum hari pinjaman (default 7)', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'MAX_LOANS_PER_STUDENT', 'value' => '3', 'type' => 'integer', 'description' => 'Maksimum jumlah pinjaman per siswa', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'SCHOOL_NAME', 'value' => 'SMA Negeri 1', 'type' => 'string', 'description' => 'Nama sekolah', 'created_at' => $now, 'updated_at' => $now],
        ], ['key'], ['value', 'type', 'description', 'updated_at']);
    }
}
