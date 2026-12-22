<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{

    public function run(): void
    {
        $categories = [
            'Programación y Testing',
            'IA & Datos',
            'Seguridad Informática',
            'Infraestructura y Cloud',
            'Marketing y Negocios',
            'Bases de Datos',
            'Producto y Agilidad',
            'Diseño y Experiencia',
            'Office & Projects',
            'Liderazgo y Talento',
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category]);
        }
    }
}
