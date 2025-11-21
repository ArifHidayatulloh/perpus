<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Core seeders
        $this->call([
            \Database\Seeders\SettingSeeder::class,
            \Database\Seeders\AdminSeeder::class,
            \Database\Seeders\BookSeeder::class,
        ]);
    }
}
