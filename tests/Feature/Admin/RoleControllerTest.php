<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_role_without_creating_a_login_account(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->postJson(route('admin.roles.store'), [
            'name' => 'Cashier',
        ]);

        $role = Role::findByName('Cashier', 'web');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'role' => [
                    'name' => 'Cashier',
                    'permissions' => [],
                ],
                'message' => 'Role created successfully!',
            ]);
        $this->assertSame(1, User::count());
    }

    public function test_admin_can_open_add_user_from_role_management(): void
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Add User')
            ->assertSee(route('admin.users.create'));
    }

    public function test_default_admin_can_see_user_delete_action_in_user_management(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole(Role::findByName('Admin', 'web'));
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee(route('admin.users.destroy', $user));
    }

    public function test_role_management_does_not_show_the_user_list(): void
    {
        $admin = $this->createAdminUser();
        $role = Role::create(['name' => 'Cashier', 'guard_name' => 'web']);
        $user = User::factory()->create(['name' => 'Restaurant Cashier']);
        $user->assignRole($role);

        $this->actingAs($admin)
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertDontSee('Users &amp; Assigned Roles')
            ->assertDontSee('Restaurant Cashier');
    }

    public function test_user_sees_only_role_permitted_dashboard_sections_after_login(): void
    {
        $role = Role::create(['name' => 'Staff', 'guard_name' => 'web']);
        $role->givePermissionTo(Permission::create([
            'name' => 'dashboard.view',
            'guard_name' => 'web',
        ]));
        $role->givePermissionTo(Permission::create([
            'name' => 'orders.view',
            'guard_name' => 'web',
        ]));

        $user = User::factory()->create([
            'email' => 'staff@example.com',
            'password' => Hash::make('StrongPass123!'),
        ]);
        $user->assignRole($role);

        $response = $this->post(route('login'), [
            'email' => 'staff@example.com',
            'password' => 'StrongPass123!',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee("Welcome, {$user->name}")
            ->assertSee('Recent Orders')
            ->assertDontSee('Recent Reservations');
    }

    public function test_duplicate_role_name_does_not_create_another_role(): void
    {
        Role::create(['name' => 'Manager', 'guard_name' => 'web']);
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->postJson(route('admin.roles.store'), [
            'name' => 'Manager',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('name');
        $this->assertSame(1, Role::where('name', 'Manager')->count());
    }

    public function test_non_admin_role_cannot_access_role_permissions_even_with_roles_view(): void
    {
        $role = Role::create(['name' => 'Staff', 'guard_name' => 'web']);
        $role->syncPermissions([
            Permission::create(['name' => 'dashboard.view', 'guard_name' => 'web']),
            Permission::create(['name' => 'roles.view', 'guard_name' => 'web']),
        ]);
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('admin.roles.index'))
            ->assertForbidden();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Roles & Permissions');
    }

    private function createAdminUser(): User
    {
        $role = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
        $role->givePermissionTo([
            Permission::create(['name' => 'roles.create', 'guard_name' => 'web']),
            Permission::create(['name' => 'roles.view', 'guard_name' => 'web']),
            Permission::create(['name' => 'users.create', 'guard_name' => 'web']),
        ]);
        $admin = User::factory()->create();
        $admin->assignRole($role);

        return $admin;
    }
}
