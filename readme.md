# Cursos online (Laravel + Vue)

Sistema de cursos online hecho con Laravel, Inertia y Vue 3. La autenticación se resuelve con Jetstream y los roles y permisos con Spatie Laravel Permission.

## Estado del proyecto

| Módulo | Estado |
| --- | --- |
| Autenticación (login, registro, perfil, 2FA) | Listo (Jetstream) |
| Roles y permisos (seeders) | Listo |
| Modelos y migraciones (cursos, categorías, niveles) | Listo |
| Menú y botones según permisos | Listo |
| Listado de categorías | Listado básico |
| Listado de cursos | Listado básico |
| Listado de roles | En desarrollo |
| Alta, edición y baja (ABM) de cursos, categorías y roles | Pendiente |
| Suscripciones y pagos de alumnos | Pendiente |

## Usuarios y roles

Roles que crea hoy `RoleSeeder`:

- **admin**: acceso a todos los permisos (roles, cursos, categorías y usuarios).
- **editor**: permisos sobre cursos, categorías y usuarios (sin gestión de roles).

Rol previsto, todavía no implementado:

- **alumno**: podrá registrarse en cursos, acceder a su perfil y a la documentación de los cursos a los que esté suscripto (requiere membresía paga).

## Entidades

- **User**: usuarios del sistema, con roles y permisos.
- **Course** (cursos) ↔ **Category** (categorías): relación muchos a muchos mediante la tabla `category_course`.
- **Level** (niveles): un curso pertenece a un nivel y un nivel tiene muchos cursos. Los niveles se cargan con `LevelSeeder`: Principiante, Intermedio y Avanzado.

## Requisitos

- PHP 8.3 o superior
- Composer
- Node.js y npm
- MySQL (el proyecto está configurado con MySQL; `.env.example` trae SQLite por defecto)

## Instalación

```bash
composer install
npm install
cp .env.example .env        # en Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Configurar la base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cursos
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

Crear la base de datos vacía y ejecutar las migraciones y los seeders:

```bash
php artisan migrate
php artisan db:seed --class=LevelSeeder
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=UserSeeder
```

Respetar el orden: `RoleSeeder` debe ejecutarse antes que `UserSeeder`, porque este último asigna roles. Los seeders no verifican si los datos ya existen, por lo que ejecutarlos dos veces genera errores por duplicados. Por eso conviene ejecutarlos de forma individual si alguno ya fue cargado.

`php artisan db:seed` sin `--class` ejecuta `DatabaseSeeder`, que llama a los tres seeders.

Usuarios de desarrollo creados por `UserSeeder`:

| Rol | Email | Contraseña |
| --- | --- | --- |
| admin | admin@example.com | password |
| editor | editor@example.com | password |

Estas credenciales son solo para desarrollo: cambiarlas o eliminar los usuarios antes de publicar el sistema.

## Ejecución

En dos terminales:

```bash
php artisan serve
npm run dev
```

La página pública `/` presenta la academia y muestra todos los cursos en un catálogo de ocho por página. El catálogo no incluye las rutas internas del contenido. La sección About Us queda pendiente.

## Pruebas

Las pruebas usan la base MySQL exclusiva `cursos_laravel_testing`, con la conexión y las credenciales configuradas en `.env`. Creala vacía antes de ejecutar `php artisan test`.

**No guardes datos en esa base:** las pruebas pueden borrar todas sus tablas. Si hay configuración de Laravel en caché, ejecutá `php artisan config:clear` antes de correrlas.

## Comandos útiles

| Comando | Descripción |
| --- | --- |
| `php artisan migrate` | Ejecuta las migraciones pendientes |
| `php artisan migrate:status` | Muestra qué migraciones se ejecutaron |
| `php artisan migrate:fresh` | Borra **todas** las tablas y las vuelve a crear. **Elimina todos los datos** |
| `php artisan make:seed NombreSeeder` | Crea un seeder |
| `php artisan db:seed` | Ejecuta `DatabaseSeeder` |
| `php artisan db:seed --class=NombreSeeder` | Ejecuta un seeder en particular |
| `php artisan route:list` | Lista las rutas registradas |

---

# Guía paso a paso de cómo se construyó el proyecto

## 1. Crear el proyecto

```bash
laravel new nombre-proyecto
cd nombre-proyecto
```

## 2. Modelos y migraciones

```bash
php artisan make:model Course --migration
php artisan make:model Category --migration
php artisan make:model Level --migration
php artisan make:migration create_category_course_table
```

Completar las migraciones con las columnas y sus referencias (claves foráneas) y migrar con `php artisan migrate`.

Si se declaran claves foráneas, hay que respetar el orden de las migraciones: la tabla referenciada debe crearse antes que la que la referencia. De lo contrario la migración falla.

En cada modelo se declaran, mediante métodos, las relaciones con las otras entidades (`belongsToMany`, `belongsTo` y `hasMany`).

> Si hay que corregir una migración que ya se ejecutó y se quieren conservar los datos, es preferible crear una nueva migración (por ejemplo, para renombrar una tabla) en lugar de usar `migrate:fresh`.

## 3. Seeders

Para el modelo `Level` se crea un seeder que completa la tabla en la base de datos:

```bash
php artisan make:seed LevelSeeder
php artisan db:seed --class=LevelSeeder
```

## 4. Jetstream e Inertia

Jetstream agiliza la parte de autenticación. Se instala con Inertia para poder trabajar con Vue:

```bash
composer require laravel/jetstream
php artisan jetstream:install inertia
```

## 5. Roles y permisos con Spatie

Se instala el paquete para manejar roles y permisos, tanto en el backend como en las vistas:

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

El comando `vendor:publish` copia al proyecto la configuración (`config/permission.php`) y la migración con las tablas de roles y permisos. No instala el paquete: eso lo hace `composer require`.

### RoleSeeder

Con los modelos `Role` y `Permission` de Spatie se define la configuración de roles y permisos.

Primero se crea cada rol:

```php
$role_admin = Role::create(['name' => 'admin']);
$role_editor = Role::create(['name' => 'editor']);
```

Después se crean los permisos:

```php
$permission_create_role = Permission::create(['name' => 'create role']);
```

Por último se asignan los permisos a cada rol:

```php
$role_admin->permissions()->sync($permissions_admin);
$role_editor->permissions()->sync($permissions_editor);
```

### UserSeeder

Crea dos usuarios por defecto: un admin y un editor. Cada uno recibe su rol con `assignRole()`, y el nombre debe coincidir con el rol creado en `RoleSeeder`.

## 6. Compartir roles y permisos con Vue

Si Inertia se instaló correctamente, en `app/Http/Middleware` aparece `HandleInertiaRequests`. Este archivo permite definir las *props* que se comparten por defecto con todas las páginas.

Se comparten los roles y permisos del usuario autenticado para que la aplicación decida qué mostrar según el rol:

```php
// Si hay un usuario autenticado se comparten sus roles y permisos; si no, arrays vacíos.
'user.roles' => $request->user() ? $request->user()->roles->pluck('name') : [],
'user.permissions' => $request->user() ? $request->user()->getPermissionsViaRoles()->pluck('name') : [],
```

Inertia interpreta las claves con punto como anidadas, por lo que en Vue quedan disponibles como `$page.props.user.roles` y `$page.props.user.permissions`:

```vue
<button v-if="$page.props.user.permissions.includes('create role')">Manage Roles</button>
```

> Ocultar un botón o un enlace en la vista no protege la ruta. Los permisos también deben validarse en el backend (middleware o políticas).

## 7. CRUD del panel de administración

Se crea un controlador de recursos por cada entidad que se administra (cursos, categorías y roles):

```bash
php artisan make:controller NombreController --resource
```

Luego se vinculan en `routes/web.php`. Para mantener limpio el archivo de rutas, la lógica de la ruta inicial se mueve a un `DashboardController`:

```php
Route::get('/', [DashboardController::class, 'index']);
```

Lo mismo se hace con el grupo de rutas protegidas por middleware: se crea la ruta `/dashboard` y un método `dashboard` en el controlador.

Una vez hecho esto se registran las rutas de recursos:

```php
Route::resource('/roles', RoleController::class);
Route::resource('/categories', CategoryController::class);
Route::resource('/courses', CourseController::class);
```

`Route::resource` genera automáticamente las rutas del CRUD (`index`, `create`, `store`, `show`, `edit`, `update` y `destroy`) y sus nombres (`courses.index`, `courses.create`, etc.). Solo hace falta `->names()` para personalizarlos.

### Páginas con Inertia

Desde el controlador se renderiza una página Vue con `inertia()`:

```php
return inertia('Categories/Index', ['categories' => $categories]);
```

- El primer parámetro es la ruta de la página dentro de `resources/js/pages` (en este caso `resources/js/pages/Categories/Index.vue`).
- El segundo son los datos que la página recibe como *props*.

Los nombres de las rutas distinguen mayúsculas y minúsculas: en Vue se usa `route('categories.index')`, no `route('Categories.index')`.
