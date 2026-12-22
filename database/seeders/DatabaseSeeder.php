<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamada para que ejecute nuestro seeder de niveles, primero roles y despues usuarios, en ese orden para evitar errores de dependencias
        $this->call([LevelSeeder::class,
            CategorySeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            CourseSeeder::class
        ]);

    }
}
