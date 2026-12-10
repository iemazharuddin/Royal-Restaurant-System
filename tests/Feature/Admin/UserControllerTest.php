<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_user_with_selected_role_and_role_dashboard(): void
    {
        Event::fake([Registered::class]);

        $role = Role::create(['name' => 'Customer', 'guard_name' => 'web']);
        $permission = Permission::create([
            'name' => 'orders.view',
            'guard_name' => 'web',
        ]);
        $role->givePermissionTo($permission);
        $role->givePermissionTo(Permission::create([
            'name' => 'dashboard.view',
            'guard_name' => 'web',
        ]));

        $admin = User::factory()->create();
        $admin->givePermissionTo([
            Permission::create(['name' => 'users.create', 'guard_name' => 'web']),
            Permission::create(['name' => 'users.view', 'guard_name' => 'web']),
            Permission::create(['name' => 'staff.view', 'guard_name' => 'web']),
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'id' => 900001,
            'name' => 'New Restaurant User',
            'email' => 'new-user@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'role_id' => $role->id,
        ]);

        $user = User::query()->where('email', 'new-user@example.com')->firstOrFail();

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');
        $this->assertNotSame(900001, $user->id);
        $this->assertSame('New Restaurant User', $user->name);
        $this->assertTrue(Hash::check('StrongPass123!', $user->password));
        $this->assertTrue($user->hasRole('Customer'));
        $this->assertTrue($user->can('orders.view'));
        $this->assertFalse($user->hasVerifiedEmail());
        Event::assertDispatched(Registered::class, fn (Registered $event): bool => $event->user->is($user));

        $this->actingAs($admin)
            ->get(route('admin.staff.index'))
            ->assertOk()
            ->assertDontSee('Users &amp; Assigned Roles');

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('new-user@example.com')
            ->assertSee('Customer')
            ->assertSee('href="' . route('admin.users.index') . '"', false);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Recent Orders')
            ->assertDontSee('Recent Reservations');
    }

    public function test_user_without_create_permission_cannot_add_accounts(): void
    {
        $role = Role::create(['name' => 'Customer', 'guard_name' => 'web']);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.users.store'), [
            'name' => 'Blocked User',
            'email' => 'blocked@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'role_id' => $role->id,
        ]);

        $response->assertForbidden();
        $response->assertSee('Access restricted');
        $response->assertSee('You do not have permission to perform this action.');
        $this->assertDatabaseMissing('users', ['email' => 'blocked@example.com']);
    }

    public function test_non_super_admin_cannot_assign_the_super_admin_role(): void
    {
        $superAdminRole = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->givePermissionTo(Permission::create([
            'name' => 'users.create',
            'guard_name' => 'web',
        ]));

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Unexpected Super Admin',
            'email' => 'unexpected-admin@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'role_id' => $superAdminRole->id,
        ]);

        $response->assertSessionHasErrors('role_id');
        $this->assertDatabaseMissing('users', ['email' => 'unexpected-admin@example.com']);
    }

    public function test_user_with_edit_permission_can_change_another_users_role(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo([
            Permission::create(['name' => 'users.view', 'guard_name' => 'web']),
            Permission::create(['name' => 'users.edit', 'guard_name' => 'web']),
        ]);
        $currentRole = Role::create(['name' => 'Cashier', 'guard_name' => 'web']);
        $newRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($currentRole);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee(route('admin.users.edit', $user));
        $this->actingAs($admin)
            ->get(route('admin.users.edit', $user))
            ->assertOk()
            ->assertSee('Edit User Role')
            ->assertSee('Cashier');

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'role_id' => $newRole->id,
        ]);

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success', 'User role updated successfully.');
        $user->refresh();
        $this->assertTrue($user->hasRole('Manager'));
        $this->assertFalse($user->hasRole('Cashier'));
    }

    public function test_user_without_edit_permission_cannot_change_an_account_role(): void
    {
        $admin = User::factory()->create();
        $currentRole = Role::create(['name' => 'Cashier', 'guard_name' => 'web']);
        $newRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($currentRole);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'role_id' => $newRole->id,
        ]);

        $response->assertForbidden();
        $this->assertTrue($user->fresh()->hasRole('Cashier'));
        $this->assertFalse($user->fresh()->hasRole('Manager'));
    }

    public function test_non_super_admin_cannot_assign_super_admin_role_when_editing_a_user(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(Permission::create([
            'name' => 'users.edit',
            'guard_name' => 'web',
        ]));
        $currentRole = Role::create(['name' => 'Cashier', 'guard_name' => 'web']);
        $superAdminRole = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($currentRole);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'role_id' => $superAdminRole->id,
        ]);

        $response->assertSessionHasErrors('role_id');
        $this->assertTrue($user->fresh()->hasRole('Cashier'));
        $this->assertFalse($user->fresh()->hasRole('Super Admin'));
    }

    public function test_user_cannot_change_their_own_role(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(Permission::create([
            'name' => 'users.edit',
            'guard_name' => 'web',
        ]));
        $currentRole = Role::create(['name' => 'Cashier', 'guard_name' => 'web']);
        $newRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
        $admin->assignRole($currentRole);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'role_id' => $newRole->id,
        ]);

        $response->assertForbidden();
        $this->assertTrue($admin->fresh()->hasRole('Cashier'));
        $this->assertFalse($admin->fresh()->hasRole('Manager'));
    }

    public function test_non_super_admin_cannot_change_a_super_admin_account_role(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(Permission::create([
            'name' => 'users.edit',
            'guard_name' => 'web',
        ]));
        $superAdminRole = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($superAdminRole);
        $newRole = Role::create(['name' => 'Cashier', 'guard_name' => 'web']);

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'role_id' => $newRole->id,
        ]);

        $response->assertForbidden();
        $this->assertTrue($user->fresh()->hasRole('Super Admin'));
        $this->assertFalse($user->fresh()->hasRole('Cashier'));
    }

    public function test_user_with_delete_permission_can_delete_an_account(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(Permission::create([
            'name' => 'users.delete',
            'guard_name' => 'web',
        ]));
        $admin->givePermissionTo(Permission::create([
            'name' => 'users.view',
            'guard_name' => 'web',
        ]));
        $role = Role::create(['name' => 'Cashier', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee(route('admin.users.destroy', $user));

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $user));

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success', 'User deleted successfully.');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_user_without_delete_permission_cannot_delete_an_account(): void
    {
        $admin = User::factory()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $user));

        $response->assertForbidden();
        $this->assertModelExists($user);
    }

    public function test_user_cannot_delete_their_own_account(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(Permission::create([
            'name' => 'users.delete',
            'guard_name' => 'web',
        ]));

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

        $response->assertForbidden();
        $this->assertModelExists($admin);
    }

    public function test_super_admin_account_cannot_be_deleted(): void
    {
        $admin = User::factory()->create();
        $admin->givePermissionTo(Permission::create([
            'name' => 'users.delete',
            'guard_name' => 'web',
        ]));
        $superAdminRole = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole($superAdminRole);

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $superAdmin));

        $response->assertForbidden();
        $this->assertModelExists($superAdmin);
    }
}
