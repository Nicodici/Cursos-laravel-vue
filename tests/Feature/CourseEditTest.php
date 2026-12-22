<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Level;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CourseEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_page_receives_course_relationships_and_options(): void
    {
        $category = Category::create(['name' => 'Programación']);
        $level = Level::create(['name' => 'Principiante']);
        $course = Course::create(['name' => 'Curso original', 'category_id' => $category->id]);
        $course->levels()->attach($level);

        $this->actingAs(User::factory()->create())
            ->get(route('courses.edit', $course))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Courses/CourseEdit', false)
                ->where('course.id', $course->id)
                ->where('course.levels.0.id', $level->id)
                ->where('categories.0.id', $category->id)
                ->where('levels.0.id', $level->id));
    }

    public function test_course_category_and_levels_can_be_updated(): void
    {
        $original = Level::create(['name' => 'Principiante']);
        $replacement = Level::create(['name' => 'Avanzado']);
        $category = Category::create(['name' => 'Programación']);
        $course = Course::create(['name' => 'Curso original']);
        $course->levels()->attach($original);

        $this->actingAs(User::factory()->create())
            ->put(route('courses.update', $course), [
                'name' => 'Curso actualizado',
                'description' => 'Descripción nueva',
                'category_id' => $category->id,
                'level_ids' => [$replacement->id],
            ])->assertRedirect(route('courses.index'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Curso actualizado',
            'category_id' => $category->id,
        ]);
        $this->assertDatabaseMissing('course_level', ['course_id' => $course->id, 'level_id' => $original->id]);
        $this->assertDatabaseHas('course_level', ['course_id' => $course->id, 'level_id' => $replacement->id]);
    }

    public function test_invalid_course_data_does_not_change_relationships(): void
    {
        $level = Level::create(['name' => 'Principiante']);
        $course = Course::create(['name' => 'Curso original']);
        $course->levels()->attach($level);

        $this->actingAs(User::factory()->create())
            ->put(route('courses.update', $course), [
                'name' => '',
                'description' => str_repeat('a', 401),
                'level_ids' => [],
            ])->assertSessionHasErrors(['name', 'description', 'level_ids']);

        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Curso original']);
        $this->assertDatabaseHas('course_level', ['course_id' => $course->id, 'level_id' => $level->id]);
    }
}
