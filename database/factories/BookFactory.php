<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    protected $model = \App\Models\Book::class;

    public function definition(): array
    {
        return [
            'kode_buku' => strtoupper($this->faker->bothify('BK-####')),
            'judul' => $this->faker->sentence(3),
            'penerbit' => $this->faker->company(),
            'tahun_terbit' => $this->faker->year(),
            'jenis' => $this->faker->randomElement(['Novel','Komik','LKS','Referensi']),
            'kelas' => json_encode(['X','XI']),
            'stok_total' => 5,
            'stok_tersedia' => 5,
        ];
    }
}
