<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Livewire\Orders\ManageOrders;
use App\Livewire\Orders\ViewOrder;
use App\Models\Order;
use App\Models\User;
use Livewire\Livewire;

test('orders page is protected by auth', function () {
    $this->get(route('orders.index'))->assertRedirect(route('login'));
});

test('orders page can be displayed to authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('orders.index'))
        ->assertOk();
});

test('user can search for orders', function () {
    $user = User::factory()->create();
    $order1 = Order::factory()->create(['order_number' => 'ORD-000001']);
    $order2 = Order::factory()->create(['order_number' => 'ORD-000002']);

    $this->actingAs($user);

    Livewire::test(ManageOrders::class)
        ->set('search', 'ORD-000001')
        ->assertSee('ORD-000001')
        ->assertDontSee('ORD-000002');
});

test('user can filter orders by status', function () {
    $user = User::factory()->create();
    $pending = Order::factory()->create(['order_number' => 'ORD-000003', 'status' => OrderStatus::Pending]);
    $shipped = Order::factory()->create(['order_number' => 'ORD-000004', 'status' => OrderStatus::Shipped]);

    $this->actingAs($user);

    Livewire::test(ManageOrders::class)
        ->set('status', OrderStatus::Shipped->value)
        ->assertSee('ORD-000004')
        ->assertDontSee('ORD-000003');
});

test('user can sort orders', function () {
    $user = User::factory()->create();
    Order::factory()->create(['total' => 10.00]);
    Order::factory()->create(['total' => 20.00]);

    $this->actingAs($user);

    Livewire::test(ManageOrders::class)
        ->set('sortField', 'total')
        ->set('sortDirection', 'asc')
        ->call('sortBy', 'total')
        ->assertSet('sortDirection', 'desc');
});

test('order detail page can be displayed to authenticated user', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create();

    $this->actingAs($user)
        ->get(route('orders.view', $order))
        ->assertOk()
        ->assertSee($order->order_number);
});

test('user can update order status', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create(['status' => OrderStatus::Pending]);

    $this->actingAs($user);

    Livewire::test(ViewOrder::class, ['order' => $order])
        ->set('selectedStatus', OrderStatus::Shipped->value)
        ->assertHasNoErrors();

    expect($order->fresh()->status)->toBe(OrderStatus::Shipped);
});

test('user can update payment status', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create(['payment_status' => PaymentStatus::Unpaid]);

    $this->actingAs($user);

    Livewire::test(ViewOrder::class, ['order' => $order])
        ->set('selectedPaymentStatus', PaymentStatus::Paid->value)
        ->assertHasNoErrors();

    expect($order->fresh()->payment_status)->toBe(PaymentStatus::Paid);
});
