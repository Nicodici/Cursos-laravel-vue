<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_admin_can_view_users_when_permission_cache_was_populated(): void
    {
        Permission::saved(function (Permission $permission) {
            if ($permission->name === 'update user') {
                app(PermissionRegistrar::class)->getPermissions();
            }
        });

        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->get(route('users.index'))->assertOk();
    }

    private function manager(array $permissions): User
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
        $user = User::factory()->create();
        $user->givePermissionTo($permissions);

        return $user;
    }

    public function test_users_are_paginated_in_groups_of_eight_with_stable_ordering(): void
    {
        $actor = $this->manager(['view user']);
        $actor->update(['name' => 'Mismo nombre']);
        $users = User::factory()->count(8)->create(['name' => 'Mismo nombre']);

        $this->actingAs($actor)->get(route('users.index'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->has('users.data', 8)
                ->where('users.per_page', 8)
                ->where('users.last_page', 2)
                ->where('users.data.0.id', $actor->id)
                ->where('users.prev_page_url', null)
                ->where('users.next_page_url', route('users.index', ['page' => 2])));

        $this->actingAs($actor)->get(route('users.index', ['page' => 2]))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->has('users.data', 1)
                ->where('users.data.0.id', $users[7]->id)
                ->where('users.next_page_url', null));
    }

    public function test_admin_can_open_form_and_create_user_with_allowed_role(): void
    {
        $actor = $this->manager(['view user']);
        $admin = Role::findOrCreate('admin', 'web');
        $admin->givePermissionTo('view user');
        $actor->assignRole($admin);
        $role = Role::findOrCreate('editor', 'web');
        $role->givePermissionTo('view user');

        $this->actingAs($actor)->get(route('users.create'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page->component('User/CreateRoleUser', false)->has('roles', 2));

        $this->actingAs($actor)->post(route('users.store'), [
            'name' => 'Nuevo usuario', 'email' => 'nuevo@example.com', 'role_id' => $role->id,
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('users.index'))->assertSessionHasNoErrors();

        $created = User::where('email', 'nuevo@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('password123', $created->password));
        $this->assertTrue($created->hasRole('editor'));
    }

    public function test_non_admin_cannot_create_users(): void
    {
        $actor = $this->manager(['view user', 'edit user']);
        $this->actingAs($actor)->get(route('users.create'))->assertForbidden();
        $this->actingAs($actor)->post(route('users.store'), [
            'name' => 'Nuevo usuario', 'email' => 'nuevo@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'nuevo@example.com']);
    }

    public function test_admin_cannot_assign_role_with_permissions_they_lack(): void
    {
        $actor = $this->manager(['view user']);
        $actor->assignRole(Role::findOrCreate('admin', 'web'));
        $role = Role::findOrCreate('supervisor', 'web');
        $role->givePermissionTo(Permission::findOrCreate('sensitive permission', 'web'));
        $this->actingAs($actor)->get(route('users.create'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page->component('User/CreateRoleUser', false)->has('roles', 1));
        $this->actingAs($actor)->post(route('users.store'), [
            'name' => 'Nuevo usuario', 'email' => 'nuevo@example.com', 'role_id' => $role->id,
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'nuevo@example.com']);
    }

    public function test_create_validates_password_and_unique_email(): void
    {
        $actor = $this->manager(['view user']);
        $actor->assignRole(Role::findOrCreate('admin', 'web'));
        $this->actingAs($actor)->post(route('users.store'), [
            'name' => 'Nuevo usuario', 'email' => $actor->email,
            'password' => 'password123', 'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_authorized_user_can_edit_and_update_another_user(): void
    {
        $manager = $this->manager(['view user', 'edit user', 'update user']);
        $target = User::factory()->create();

        $this->actingAs($manager)->get(route('users.edit', $target))
            ->assertOk()->assertInertia(fn (Assert $page) => $page->component('User/UserEdit', false)->where('user.id', $target->id));

        $this->actingAs($manager)->put(route('users.update', $target), [
            'name' => 'Nuevo nombre', 'email' => 'nuevo@example.com',
        ])->assertRedirect(route('users.index'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => 'Nuevo nombre', 'email' => 'nuevo@example.com', 'email_verified_at' => null]);
    }

    public function test_index_shows_action_permissions_and_protects_more_privileged_users(): void
    {
        $actor = $this->manager(['view user', 'edit user', 'update user', 'delete user']);
        $actor->update(['name' => 'Actor']);
        $target = User::factory()->create(['name' => 'Zed']);
        $role = Role::findOrCreate('administrator', 'web');
        $permission = Permission::findOrCreate('view role', 'web');
        $role->givePermissionTo($permission);
        $target->assignRole($role);

        $this->actingAs($actor)->get(route('users.index'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->component('User/Index', false)
                ->where('users.data.1.id', $target->id)
                ->where('users.data.1.can_edit', false)
                ->where('users.data.1.can_delete', false));
    }

    public function test_users_cannot_edit_or_delete_without_permission(): void
    {
        $actor = User::factory()->create();
        $target = User::factory()->create();
        $this->actingAs($actor)->get(route('users.edit', $target))->assertForbidden();
        $this->actingAs($actor)->put(route('users.update', $target), ['name' => 'No', 'email' => 'no@example.com'])->assertForbidden();
        $this->actingAs($actor)->delete(route('users.destroy', $target))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'email' => $target->email]);
    }

    public function test_user_with_more_permissions_cannot_be_managed(): void
    {
        $actor = $this->manager(['edit user', 'update user', 'delete user']);
        $target = $this->manager(['view role']);
        $this->actingAs($actor)->get(route('users.edit', $target))->assertForbidden();
        $this->actingAs($actor)->put(route('users.update', $target), ['name' => 'No', 'email' => 'no@example.com'])->assertForbidden();
        $this->actingAs($actor)->delete(route('users.destroy', $target))->assertForbidden();
    }

    public function test_authorized_user_can_delete_another_user_but_not_themselves(): void
    {
        $actor = $this->manager(['delete user']);
        $target = User::factory()->create();
        $this->actingAs($actor)->delete(route('users.destroy', $actor))->assertForbidden();
        $this->actingAs($actor)->delete(route('users.destroy', $target))->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
        $this->assertDatabaseHas('users', ['id' => $actor->id]);
    }

    public function test_editor_cannot_delete_another_editor_with_the_same_permissions(): void
    {
        $role = Role::findOrCreate('editor', 'web');
        $role->givePermissionTo([
            Permission::findOrCreate('view user', 'web'),
            Permission::findOrCreate('delete user', 'web'),
        ]);
        $actor = User::factory()->create(['name' => 'Actor']);
        $target = User::factory()->create(['name' => 'Zed']);
        $actor->assignRole($role);
        $target->assignRole($role);

        $this->actingAs($actor)->get(route('users.index'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->where('users.data.1.id', $target->id)
                ->where('users.data.1.can_delete', false));
        $this->actingAs($actor)->delete(route('users.destroy', $target))
            ->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id]);
        $this->assertDatabaseHas('users', ['id' => $actor->id]);
    }

    public function test_admin_with_permissions_can_delete_an_editor(): void
    {
        $actor = $this->manager(['view user', 'delete user']);
        $actor->update(['name' => 'Actor']);
        $actor->assignRole(Role::findOrCreate('admin', 'web'));
        $role = Role::findOrCreate('editor', 'web');
        $role->givePermissionTo(['view user', 'delete user']);
        $target = User::factory()->create(['name' => 'Zed']);
        $target->assignRole($role);

        $this->actingAs($actor)->get(route('users.index'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
                ->where('users.data.1.id', $target->id)
                ->where('users.data.1.can_delete', true));
        $this->actingAs($actor)->delete(route('users.destroy', $target))
            ->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_non_admin_with_delete_permission_cannot_delete_an_editor(): void
    {
        $actor = $this->manager(['delete user']);
        $target = User::factory()->create();
        $target->assignRole(Role::findOrCreate('editor', 'web'));

        $this->actingAs($actor)->delete(route('users.destroy', $target))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_duplicate_email_cannot_be_used(): void
    {
        $actor = $this->manager(['update user']);
        $target = User::factory()->create();
        $this->actingAs($actor)->put(route('users.update', $target), [
            'name' => 'Nombre', 'email' => $actor->email,
        ])->assertSessionHasErrors('email');
        $this->assertDatabaseHas('users', ['id' => $target->id, 'email' => $target->email]);
    }
}
