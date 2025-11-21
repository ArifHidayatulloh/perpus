<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $books = [
            // Novel (general)
            ['kode_buku' => 'BK-001', 'judul' => 'Roman Remaja - Cerita Inspiratif', 'penerbit' => 'Erlangga', 'tahun_terbit' => '2023', 'jenis' => 'Novel', 'kelas' => null, 'stok_total' => 5, 'stok_tersedia' => 5],
            // LKS for XI
            ['kode_buku' => 'BK-045', 'judul' => 'Matematika LKS XI IPA', 'penerbit' => 'Gramedia', 'tahun_terbit' => '2024', 'jenis' => 'LKS', 'kelas' => json_encode(['XI']), 'stok_total' => 3, 'stok_tersedia' => 3],
            // Paket pelajaran untuk XII
            ['kode_buku' => 'BK-089', 'judul' => 'Sejarah Indonesia (Buku Paket)', 'penerbit' => 'Balai Pustaka', 'tahun_terbit' => '2023', 'jenis' => 'Buku Paket', 'kelas' => json_encode(['XII']), 'stok_total' => 0, 'stok_tersedia' => 0],
            // LKS for X
            ['kode_buku' => 'BK-012', 'judul' => 'Biologi LKS X', 'penerbit' => 'Erlangga', 'tahun_terbit' => '2022', 'jenis' => 'LKS', 'kelas' => json_encode(['X']), 'stok_total' => 4, 'stok_tersedia' => 4],
        ];

        foreach ($books as $b) {
            DB::table('books')->updateOrInsert(['kode_buku' => $b['kode_buku']], array_merge($b, ['created_at' => $now, 'updated_at' => $now]));
        }
    }
}
