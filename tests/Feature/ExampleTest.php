<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Level;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_a_successful_response()
    {
        $response = $this->get(route('home'));

        $response->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('isAuthenticated', false)
            ->has('courses', 0));
    }

    public function test_public_catalog_lists_every_course_and_only_exposes_course_information(): void
    {
        $category = Category::create(['name' => 'Programación']);
        $level = Level::create(['name' => 'Principiante']);
        $courses = collect(range(1, 9))->map(fn ($number) => Course::create([
            'name' => "Curso $number",
            'description' => 'Descripción del curso',
            'category_id' => $category->id,
            'content_uri' => 'private-content',
            'pdf_uri' => 'private-pdf',
        ]));
        $courses[0]->levels()->attach($level);

        $this->get(route('home'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->has('courses', 9)
                ->has('courses.0', fn (Assert $course) => $course
                    ->where('id', $courses[0]->id)
                    ->where('name', 'Curso 1')
                    ->where('description', 'Descripción del curso')
                    ->where('category', 'Programación')
                    ->where('levels', ['Principiante'])
                    ->missing('content_uri')
                    ->missing('pdf_uri')));
    }

    public function test_authenticated_users_can_visit_the_public_homepage(): void
    {
        $this->actingAs(User::factory()->create())->get(route('home'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->where('isAuthenticated', true));
    }
}
