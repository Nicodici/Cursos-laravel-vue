<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Level;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Level::updateOrCreate(['name' => 'Principiante']);
        Level::updateOrCreate(['name' => 'Intermedio']);
        Level::updateOrCreate(['name' => 'Avanzado']);
    }
}
