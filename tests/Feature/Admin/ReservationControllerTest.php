<?php

namespace Tests\Feature\Admin;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ReservationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirmed_reservation_can_be_marked_completed_and_dashboard_rate_updates(): void
    {
        $reservation = Reservation::create([
            'name' => 'Avery Guest',
            'email' => 'avery@example.com',
            'phone' => '555-0101',
            'reservation_date' => '2026-12-10',
            'reservation_time' => '18:00',
            'guests' => 2,
            'status' => 'confirmed',
        ]);
        $user = User::factory()->create();
        $user->givePermissionTo([
            Permission::create(['name' => 'reservations.edit', 'guard_name' => 'web']),
            Permission::create(['name' => 'dashboard.view', 'guard_name' => 'web']),
            Permission::create(['name' => 'reservations.view', 'guard_name' => 'web']),
        ]);

        $response = $this->actingAs($user)->patch(
            route('admin.reservations.update-status', $reservation),
            ['status' => 'completed']
        );

        $response->assertRedirect(route('admin.reservations.index'));
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'completed',
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('100%')
            ->assertSee('1 of 1 reservations completed');
    }

    public function test_pending_reservation_cannot_be_marked_completed(): void
    {
        $reservation = Reservation::create([
            'name' => 'Avery Guest',
            'email' => 'avery@example.com',
            'phone' => '555-0101',
            'reservation_date' => '2026-12-10',
            'reservation_time' => '18:00',
            'guests' => 2,
            'status' => 'pending',
        ]);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::create([
            'name' => 'reservations.edit',
            'guard_name' => 'web',
        ]));

        $response = $this->actingAs($user)->patch(
            route('admin.reservations.update-status', $reservation),
            ['status' => 'completed']
        );

        $response->assertSessionHasErrors([
            'status' => 'Only confirmed reservations can be marked completed.',
        ]);
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'pending',
        ]);
    }

    public function test_user_without_edit_permission_cannot_complete_a_reservation(): void
    {
        $reservation = Reservation::create([
            'name' => 'Avery Guest',
            'email' => 'avery@example.com',
            'phone' => '555-0101',
            'reservation_date' => '2026-12-10',
            'reservation_time' => '18:00',
            'guests' => 2,
            'status' => 'confirmed',
        ]);

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.reservations.update-status', $reservation), [
                'status' => 'completed',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'confirmed',
        ]);
    }
}
