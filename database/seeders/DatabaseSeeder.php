<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memasukkan kategori bawaan MONEA
        $this->call([
            CategorySeeder::class,
        ]);

        $this->call(MoneaDataSeeder::class);
    }
}