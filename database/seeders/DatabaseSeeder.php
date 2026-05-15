<?php
// =======================================================
// REPLACE isi database/seeders/DatabaseSeeder.php
// =======================================================

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,    // Fase 1 - sudah ada
            ProjectSeeder::class, // Fase 2A - baru
        ]);
    }
}
