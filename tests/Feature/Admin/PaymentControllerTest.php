<?php

namespace Tests\Feature\Admin;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_show_permission_can_view_payment_and_related_order_details(): void
    {
        $customer = Customer::create([
            'name' => 'Dining Guest <script>alert(1)</script>',
            'email' => 'guest@example.com',
            'phone' => '555-0123',
        ]);
        $order = Order::create([
            'order_number' => 'ORD-DETAIL-100',
            'customer_id' => $customer->id,
            'items' => [],
            'total' => 1250.50,
            'status' => 'confirmed',
        ]);
        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_number' => 'PAY-DETAIL-100',
            'amount' => 1250.50,
            'payment_method' => 'bank_transfer',
            'status' => 'completed',
            'transaction_id' => 'TXN-DETAIL-100',
        ]);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::create([
            'name' => 'payments.show',
            'guard_name' => 'web',
        ]));

        $response = $this->actingAs($user)->get(route('admin.payments.show', $payment));

        $response->assertOk()
            ->assertSee('PAY-DETAIL-100')
            ->assertSee('Rs. 1,250.50')
            ->assertSee('TXN-DETAIL-100')
            ->assertSee('ORD-DETAIL-100')
            ->assertSee('Dining Guest &lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('555-0123')
            ->assertDontSee('View Order');
    }

    public function test_payment_list_links_to_payment_details_for_authorized_users(): void
    {
        $payment = Payment::create([
            'payment_number' => 'PAY-LINK-100',
            'amount' => 500,
            'payment_method' => 'cash',
            'status' => 'pending',
        ]);
        $user = User::factory()->create();
        $user->givePermissionTo([
            Permission::create(['name' => 'payments.view', 'guard_name' => 'web']),
            Permission::create(['name' => 'payments.show', 'guard_name' => 'web']),
        ]);

        $response = $this->actingAs($user)->get(route('admin.payments.index'));

        $response->assertOk()
            ->assertSee(route('admin.payments.show', $payment), false);
    }

    public function test_user_without_show_permission_cannot_view_payment_details(): void
    {
        $payment = Payment::create([
            'payment_number' => 'PAY-PRIVATE-100',
            'amount' => 500,
            'payment_method' => 'cash',
            'status' => 'pending',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('admin.payments.show', $payment));

        $response->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_when_viewing_payment_details(): void
    {
        $payment = Payment::create([
            'payment_number' => 'PAY-GUEST-100',
            'amount' => 500,
            'payment_method' => 'cash',
            'status' => 'pending',
        ]);

        $response = $this->get(route('admin.payments.show', $payment));

        $response->assertRedirect(route('login'));
    }
}
