<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->with('roles')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(Request $request): View
    {
        $roles = $this->assignableRoles($request);

        return view('admin.users.create', compact('roles'));
    }

    public function edit(Request $request, User $user): View
    {
        abort_if($user->is($request->user()), 403, 'You cannot change your own role.');
        abort_if(
            $user->hasRole('Super Admin') && ! $request->user()->hasRole('Super Admin'),
            403,
            'Only a Super Admin can edit a Super Admin account.'
        );

        $user->load('roles');
        $roles = $this->assignableRoles($request);

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $roles = $this->assignableRoles($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role_id' => ['required', 'integer', Rule::in($roles->modelKeys())],
        ]);

        $role = $roles->firstWhere('id', (int) $validated['role_id']);

        abort_if($role === null, 403, 'You cannot assign this role.');

        $user = DB::transaction(function () use ($validated, $role): User {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $user->assignRole($role);

            return $user;
        });

        event(new Registered($user));

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully. A verification email has been sent.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'You cannot change your own role.');
        abort_if(
            $user->hasRole('Super Admin') && ! $request->user()->hasRole('Super Admin'),
            403,
            'Only a Super Admin can edit a Super Admin account.'
        );

        $roles = $this->assignableRoles($request);

        $validated = $request->validate([
            'role_id' => ['required', 'integer', Rule::in($roles->modelKeys())],
        ]);

        $role = $roles->firstWhere('id', (int) $validated['role_id']);

        abort_if($role === null, 403, 'You cannot assign this role.');

        DB::transaction(function () use ($user, $role): void {
            $user->syncRoles($role);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User role updated successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'You cannot delete your own account.');
        abort_if($user->hasRole('Super Admin'), 403, 'Super Admin accounts cannot be deleted.');

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * @return Collection<int, Role>
     */
    private function assignableRoles(Request $request): Collection
    {
        return Role::query()
            ->where('guard_name', 'web')
            ->when(
                ! $request->user()->hasRole('Super Admin'),
                fn ($query) => $query->where('name', '!=', 'Super Admin')
            )
            ->orderBy('name')
            ->get();
    }
}
