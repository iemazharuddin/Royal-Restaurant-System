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

    public function test_admin_creates_user_with_generated_id_and_selected_role(): void
    {
        Event::fake([Registered::class]);

        $role = Role::create(['name' => 'Customer', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->givePermissionTo(Permission::create([
            'name' => 'users.create',
            'guard_name' => 'web',
        ]));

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
        $this->assertFalse($user->hasVerifiedEmail());
        Event::assertDispatched(Registered::class, fn (Registered $event): bool => $event->user->is($user));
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
}
