<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_role_and_login_account(): void
    {
        Event::fake([Registered::class]);
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->postJson(route('admin.roles.store'), [
            'name' => 'Cashier',
            'user_name' => 'Cashier Account',
            'email' => 'cashier@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ]);

        $role = Role::findByName('Cashier', 'web');
        $user = User::query()->where('email', 'cashier@example.com')->firstOrFail();

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'role' => [
                    'name' => 'Cashier',
                ],
            ]);
        $this->assertTrue($user->hasRole($role));
        $this->assertSame('Cashier Account', $user->name);
        $this->assertTrue(Hash::check('StrongPass123!', $user->password));
        Event::assertDispatched(Registered::class, fn (Registered $event): bool => $event->user->is($user));
    }

    public function test_created_account_can_login(): void
    {
        $role = Role::create(['name' => 'Staff', 'guard_name' => 'web']);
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
    }

    public function test_duplicate_email_does_not_create_role(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->postJson(route('admin.roles.store'), [
            'name' => 'Manager',
            'user_name' => 'Duplicate Manager',
            'email' => 'existing@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('email');
        $this->assertFalse(Role::where('name', 'Manager')->exists());
    }
}
