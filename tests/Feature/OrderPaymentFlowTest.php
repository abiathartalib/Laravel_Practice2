<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\RiceMenu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderPaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_can_be_created_and_paid(): void
    {
        $user = User::factory()->create();
        $rice = RiceMenu::create([
            'name' => 'Jasmine',
            'price_per_kg' => 45.50,
            'stock' => 100,
            'description' => 'Premium rice',
        ]);

        $this->actingAs($user)
            ->post(route('orders.store'), [
                'rice_menu_id' => $rice->id,
                'quantity' => 5,
            ])
            ->assertRedirect(route('orders.index'));

        $order = Order::first();

        $this->assertNotNull($order);
        $this->assertSame('unpaid', $order->status);
        $this->assertEquals(95, $rice->fresh()->stock);

        $this->actingAs($user)
            ->post(route('payments.store', $order), [
                'amount' => 227.50,
                'payment_method' => 'Cash',
                'paid_at' => now()->format('Y-m-d H:i:s'),
                'notes' => 'Paid in full',
            ])
            ->assertRedirect(route('orders.show', $order));

        $order->refresh();

        $this->assertSame('paid', $order->status);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'amount' => 227.50,
            'payment_method' => 'Cash',
        ]);
    }
}
