<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Level;
use App\Models\User;
use Database\Seeders\CourseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CourseCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_are_paginated_in_groups_of_eight(): void
    {
        $user = User::factory()->create();
        $courses = collect(range(1, 9))->map(fn ($number) => Course::create(['name' => "Curso $number"]));

        $this->actingAs($user)->get(route('courses.index'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->has('courses.data', 8)
                ->where('courses.per_page', 8)
                ->where('courses.last_page', 2)
                ->where('courses.data.0.id', $courses[0]->id)
                ->where('courses.prev_page_url', null)
                ->where('courses.next_page_url', route('courses.index', ['page' => 2])));

        $this->actingAs($user)->get(route('courses.index', ['page' => 2]))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->has('courses.data', 1)
                ->where('courses.data.0.id', $courses[8]->id)
                ->where('courses.next_page_url', null));
    }

    public function test_create_page_receives_categories_and_levels(): void
    {
        $category = Category::create(['name' => 'Programación']);
        $level = Level::create(['name' => 'Principiante']);

        $this->actingAs(User::factory()->create())
            ->get(route('courses.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('categories.0.id', $category->id)
                ->where('levels.0.id', $level->id));
    }

    public function test_courses_can_share_a_category_and_multiple_levels(): void
    {
        $category = Category::create(['name' => 'Programación']);
        $beginner = Level::create(['name' => 'Principiante']);
        $advanced = Level::create(['name' => 'Avanzado']);
        $user = User::factory()->create();

        foreach (['Curso uno', 'Curso dos'] as $name) {
            $this->actingAs($user)->post(route('courses.store'), [
                'name' => $name,
                'category_id' => $category->id,
                'level_ids' => [$beginner->id, $advanced->id],
            ])->assertRedirect(route('courses.index'))->assertSessionHasNoErrors();
        }

        $course = Course::where('name', 'Curso uno')->firstOrFail();
        $this->assertSame($category->id, $course->category->id);
        $this->assertCount(2, $category->courses);
        $this->assertCount(2, $course->levels);
        $this->assertCount(2, $beginner->courses);
    }

    public function test_category_is_optional_and_invalid_levels_are_rejected(): void
    {
        $level = Level::create(['name' => 'Principiante']);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('courses.store'), [
            'name' => 'Sin categoría',
            'category_id' => null,
            'level_ids' => [$level->id],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('courses', ['name' => 'Sin categoría', 'category_id' => null]);

        $this->actingAs($user)->post(route('courses.store'), [
            'name' => 'Nivel inválido',
            'level_ids' => [999],
        ])->assertSessionHasErrors('level_ids.0');

        $this->assertDatabaseMissing('courses', ['name' => 'Nivel inválido']);
    }

    public function test_deleting_a_category_keeps_its_courses(): void
    {
        $category = Category::create(['name' => 'Programación']);
        $course = Course::create(['name' => 'Curso', 'category_id' => $category->id]);

        $category->delete();

        $this->assertNull($course->fresh()->category_id);
    }

    public function test_course_seeder_associates_levels_without_duplicates(): void
    {
        $this->seed(CourseSeeder::class);
        $this->seed(CourseSeeder::class);

        $course = Course::where('name', 'Desarrollo Web')->firstOrFail();
        $this->assertCount(1, $course->levels);
        $this->assertSame('Principiante', $course->levels->first()->name);
    }

    public function test_course_seeder_associates_categories(): void
    {
        $this->seed(CourseSeeder::class);

        $course = Course::where('name', 'Desarrollo Web')->firstOrFail();
        $this->assertSame('Programación y Testing', $course->category->name);
    }
}
