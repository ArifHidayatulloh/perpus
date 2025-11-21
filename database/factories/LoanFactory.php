<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Book;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Loan>
 */
class LoanFactory extends Factory
{
    protected $model = \App\Models\Loan::class;

    public function definition(): array
    {
        $book = Book::factory()->create();
        $tanggalPinjam = Carbon::today()->subDays(10)->toDateString();
        $tanggalKembali = Carbon::today()->addDays(7)->toDateString();

        return [
            'kode_peminjaman' => strtoupper(Str::random(8)),
            'nama_lengkap' => $this->faker->name(),
            'nis' => $this->faker->numerify('########'),
            'kelas' => 'X',
            'no_hp' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
            'book_id' => $book->id,
            'tanggal_pinjam' => $tanggalPinjam,
            'tanggal_kembali' => $tanggalKembali,
            'status' => 'Dipinjam',
            'hari_terlambat' => 0,
            'denda' => 0,
        ];
    }
}
