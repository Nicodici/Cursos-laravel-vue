<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Importar Hash facade para encriptar contraseñas

use App\Models\User; // Importar el modelo User
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Creacion de admin y editor por defecto

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password')

        ]);
        $admin->assignRole('admin'); // Asignamos el rol 'admin', debe coincidir con el nombre del rol creado en RoleSeeder

        $editor = User::create([
            'name' => 'Editor',
            'email' => 'editor@example.com',
            'password' => Hash::make('password')
        ]);
        $editor->assignRole('editor'); // Asignamos el rol 'editor', debe coincidir con el nombre del rol creado en RoleSeeder
    }
}
