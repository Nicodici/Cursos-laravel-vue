<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));
        $response->assertOk();
    }

    public function test_dashboard_shows_bounded_summaries_for_authorized_users(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $user = User::factory()->create();
        foreach (['view user', 'view role', 'view category', 'view course'] as $name) {
            $user->givePermissionTo(Permission::findOrCreate($name, 'web'));
        }

        foreach (range(1, 4) as $number) {
            User::factory()->create(['name' => "Usuario {$number}"]);
            Role::create(['name' => "Rol {$number}", 'guard_name' => 'web']);
            Category::create(['name' => "Categoría {$number}"]);
            Course::create(['name' => "Curso {$number}"]);
        }
        Role::create(['name' => 'API', 'guard_name' => 'api']);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('usersSummary.total', 5)
                ->has('usersSummary.recent', 3)
                ->where('usersSummary.recent.0.name', 'Usuario 4')
                ->has('usersSummary.recent.0', fn (Assert $user) => $user->has('id')->has('name'))
                ->where('rolesSummary.total', 4)
                ->has('rolesSummary.recent', 3)
                ->where('rolesSummary.recent.0.name', 'Rol 4')
                ->where('categoriesSummary.total', 4)
                ->has('categoriesSummary.recent', 3)
                ->where('categoriesSummary.recent.0.name', 'Categoría 4')
                ->where('coursesSummary.total', 4)
                ->has('coursesSummary.recent', 3)
                ->where('coursesSummary.recent.0.name', 'Curso 4'));
    }

    public function test_dashboard_only_returns_summaries_the_user_can_view(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('view course', 'web'));

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('usersSummary', null)
                ->where('rolesSummary', null)
                ->where('categoriesSummary', null)
                ->where('coursesSummary.total', 0)
                ->has('coursesSummary.recent', 0));
    }
}
