<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CategoryValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_are_paginated_in_groups_of_eight(): void
    {
        $user = User::factory()->create();
        $categories = collect(range(1, 9))->map(fn ($number) => Category::create(['name' => "Categoría $number"]));

        $this->actingAs($user)->get(route('categories.index'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->has('categories.data', 8)
                ->where('categories.per_page', 8)
                ->where('categories.last_page', 2)
                ->where('categories.data.0.id', $categories[0]->id)
                ->where('categories.prev_page_url', null)
                ->where('categories.next_page_url', route('categories.index', ['page' => 2])));

        $this->actingAs($user)->get(route('categories.index', ['page' => 2]))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->has('categories.data', 1)
                ->where('categories.data.0.id', $categories[8]->id)
                ->where('categories.next_page_url', null));
    }

    public function test_category_names_respect_database_length_when_created_and_updated(): void
    {
        $user = User::factory()->create();
        $validName = str_repeat('a', 100);
        $longName = str_repeat('b', 101);

        $this->actingAs($user)->post(route('categories.store'), ['name' => $validName])
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasNoErrors();

        $category = Category::where('name', $validName)->firstOrFail();

        $this->actingAs($user)->post(route('categories.store'), ['name' => $longName])
            ->assertSessionHasErrors('name');

        $this->actingAs($user)->put(route('categories.update', $category), ['name' => $longName])
            ->assertSessionHasErrors('name');

        $this->assertSame($validName, $category->fresh()->name);
        $this->assertDatabaseMissing('categories', ['name' => $longName]);
    }
}
