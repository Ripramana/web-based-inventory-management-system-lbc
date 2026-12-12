<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Mandor menyuruh spesialis UserSeeder untuk bekerja
        $this->call([
            UserSeeder::class,
        ]);
    }
}