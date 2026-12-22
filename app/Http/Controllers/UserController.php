<?php

namespace App\Http\Controllers;

use App\Concerns\PasswordValidationRules;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use PasswordValidationRules;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $actor = $request->user();
        $users = User::with('roles.permissions', 'permissions')->orderBy('name')->paginate(25);
        $users->getCollection()->each(function (User $user) use ($actor) {
            $canManage = $this->canManageUser($actor, $user);
            $user->setAttribute('can_edit', $canManage && $actor->can('edit user') && $actor->can('update user'));
            $user->setAttribute('can_delete', $this->canDeleteUser($actor, $user));
        });
        return inertia('User/Index', [
            'users' => $users,
            'canCreateUser' => $actor->hasRole('admin', 'web'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'web'), 403);

        $roles = Role::where('guard_name', 'web')->with('permissions')->orderBy('name')->get()
            ->filter(fn (Role $role) => $this->canAssignRole($request->user(), $role))
            ->map(fn (Role $role) => $role->only('id', 'name'))->values();

        return inertia('User/CreateRoleUser', ['roles' => $roles]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'web'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users')],
            'password' => $this->passwordRules(),
            'role_id' => ['nullable', 'integer', Rule::exists('roles', 'id')->where('guard_name', 'web')],
        ]);

        $role = isset($validated['role_id']) ? Role::with('permissions')->findOrFail($validated['role_id']) : null;
        abort_if($role && ! $this->canAssignRole($request->user(), $role), 403);

        DB::transaction(function () use ($validated, $role) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);
            if ($role) {
                $user->assignRole($role);
            }
        });

        return redirect()->route('users.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, User $user)
    {
        abort_unless($this->canManageUser($request->user(), $user), 403);

        return inertia('User/UserEdit', ['user' => $user->only('id', 'name', 'email')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        abort_unless($this->canManageUser($request->user(), $user), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
        ]);

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }
        $user->fill($validated)->save();

        return redirect()->route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user)
    {
        abort_unless($this->canDeleteUser($request->user(), $user), 403);

        $user->delete();

        return redirect()->route('users.index');
    }

    private function canManageUser(User $actor, User $user): bool
    {
        return $user->getAllPermissions()->every(fn ($permission) => $actor->can($permission->name));
    }

    private function canDeleteUser(User $actor, User $user): bool
    {
        return ! $actor->is($user)
            && $actor->can('delete user')
            && (! $user->hasRole('editor', 'web') || $actor->hasRole('admin', 'web'))
            && $this->canManageUser($actor, $user);
    }

    private function canAssignRole(User $actor, Role $role): bool
    {
        return $role->permissions->every(fn ($permission) => $actor->can($permission->name));
    }
}
