<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role; // Importar el modelo Role de Spatie Permission
use Spatie\Permission\Models\Permission; // Importar el modelo Permission de Spatie Permission

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {



        //Creación de roles
        $role_admin = Role::create(['name' => 'admin']);
        $role_editor = Role::create(['name' => 'editor']);

        //Permisos para roles - CRUD
        $permission_create_role = Permission::create(['name' => 'create role']);
        $permission_view_role = Permission::create(['name' => 'view role']);
        $permission_edit_role = Permission::create(['name' => 'edit role']);
        $permission_delete_role = Permission::create(['name' => 'delete role']);
        $permission_update_role = Permission::create(['name' => 'update role']);

        //Permisos para cursos
        $permission_create_course = Permission::create(['name' => 'create course']);
        $permission_view_course = Permission::create(['name' => 'view course']);
        $permission_edit_course = Permission::create(['name' => 'edit course']);
        $permission_delete_course = Permission::create(['name' => 'delete course']);
        $permission_update_course = Permission::create(['name' => 'update course']);

        //Permisos para categorias
        $permission_create_category = Permission::create(['name' => 'create category']);
        $permission_view_category = Permission::create(['name' => 'view category']);
        $permission_edit_category = Permission::create(['name' => 'edit category']);
        $permission_delete_category = Permission::create(['name' => 'delete category']);
        $permission_update_category = Permission::create(['name' => 'update category']);

        //Permisos para usuarios
        $permission_create_user = Permission::create(['name' => 'create user']);
        $permission_view_user = Permission::create(['name' => 'view user']);
        $permission_edit_user = Permission::create(['name' => 'edit user']);
        $permission_delete_user = Permission::create(['name' => 'delete user']);
        $permission_update_user = Permission::create(['name' => 'update user']);

        //Asignación de permisos a roles - El Admin tendrá acceso a todos los permisos

        $permissions_admin = [
            $permission_create_role,
            $permission_view_role,
            $permission_edit_role,
            $permission_delete_role,
            $permission_update_role,
            $permission_create_course,
            $permission_view_course,
            $permission_edit_course,
            $permission_delete_course,
            $permission_update_course,
            $permission_create_category,
            $permission_view_category,
            $permission_edit_category,
            $permission_delete_category,
            $permission_update_category,
            $permission_view_user,
            $permission_edit_user,
            $permission_delete_user,
            $permission_update_user,
        ];

        //Permisos para el editor - El Editor tendrá acceso a permisos de cursos y categorías y usuarios.
        $permissions_editor = [
            $permission_create_course,
            $permission_view_course,
            $permission_edit_course,
            $permission_delete_course,
            $permission_update_course,
            $permission_create_category,
            $permission_view_category,
            $permission_edit_category,
            $permission_delete_category,
            $permission_update_category,
            $permission_create_user,
            $permission_view_user,
            $permission_edit_user,
            $permission_delete_user,
            $permission_update_user
        ];

        //Asignación de permisos a roles
        $role_admin->permissions()->sync($permissions_admin);
        $role_editor->permissions()->sync($permissions_editor);

        //Tambien se podria escribir con syncPermissions
        // $role_admin->syncPermissions($permissions_admin);
        // $role_editor->syncPermissions($permissions_editor);

        //Asignar permisos de a uno con givePermissionTo
        // $role_admin->givePermissionTo($permissions_admin);
    }
}
