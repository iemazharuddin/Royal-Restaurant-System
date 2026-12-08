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
