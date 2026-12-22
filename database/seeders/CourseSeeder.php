<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Level;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            LevelSeeder::class,
            CategorySeeder::class,
        ]);

        $courses = [
            [
                'name' => 'Desarrollo Web',
                'description' => 'Aprende a desarrollar aplicaciones web modernas con HTML, CSS y JavaScript',
                'category' => 'Programación y Testing',
            ],
            [
                'name' => 'Python',
                'description' => 'Domina Python, uno de los lenguajes más populares para desarrollo y data science',
                'category' => 'IA & Datos',
            ],
            [
                'name' => 'Bases de Datos',
                'description' => 'Aprende sobre diseño, creación y gestión de bases de datos SQL y NoSQL',
                'category' => 'Bases de Datos',
            ],
            [
                'name' => 'DevOps',
                'description' => 'Domina las prácticas y herramientas de DevOps para automatizar y optimizar procesos',
                'category' => 'Infraestructura y Cloud',
            ],
            [
                'name' => 'Machine Learning',
                'description' => 'Sumérgete en el mundo del Machine Learning y la Inteligencia Artificial',
                'category' => 'IA & Datos',
            ],
            [
                'name' => 'Seguridad Informática',
                'description' => 'Aprende sobre ciberseguridad, protección de datos y mejores prácticas de seguridad',
                'category' => 'Seguridad Informática',
            ],
            [
                'name' => 'Mobile Development',
                'description' => 'Desarrolla aplicaciones móviles nativas e híbridas para iOS y Android',
                'category' => 'Programación y Testing',
            ],
            [
                'name' => 'Cloud Computing',
                'description' => 'Domina las plataformas en la nube como AWS, Azure y Google Cloud',
                'category' => 'Infraestructura y Cloud',
            ],
            [
                'name' => 'Programación C++',
                'description' => 'Aprende C++, el lenguaje de programación de alto rendimiento y sistemas',
                'category' => 'Programación y Testing',
            ],
            [
                'name' => 'Desarrollo Full Stack',
                'description' => 'Conviértete en un desarrollador full stack con frontend y backend integrados',
                'category' => 'Programación y Testing',
            ],
        ];

        $levelId = Level::inRandomOrder()->value('id');

        foreach ($courses as $course) {
            $category = Category::where('name', $course['category'])->first();
            unset($course['category']);
            $course['category_id'] = $category?->id;

            $createdCourse = Course::updateOrCreate(
                ['name' => $course['name']],
                $course
            );
            if ($levelId) {
                $createdCourse->levels()->syncWithoutDetaching([$levelId]);
            }
        }
    }
}
