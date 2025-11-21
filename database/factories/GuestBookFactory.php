<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GuestBook> */
class GuestBookFactory extends Factory
{
    public function definition()
    {
        return [
            'nama_lengkap' => $this->faker->name,
            'nis' => $this->faker->randomNumber(8, true),
            'aktivitas' => $this->faker->randomElement(['Baca Buku', 'Pinjam Buku', 'Moving Class']),
            'kelas' => 'X-A',
            'no_hp' => $this->faker->phoneNumber,
            'email' => $this->faker->safeEmail,
            'tanggal' => now()->toDateString(),
            'waktu' => now()->toTimeString(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
