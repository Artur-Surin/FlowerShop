<?php

use App\Models\Flower;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Support\Facades\Session;

it('successfully places an order', function () {
    // Arrange
    $flower = Flower::factory()->create(['price' => 500, 'stock_quantity' => 10]);
    
    // Fill cart
    $cartService = app(CartService::class);
    $cartService->add($flower, 2);

    $data = [
        'customer_name' => 'Artur Test',
        'customer_phone' => '+380991234567',
        'delivery_address' => 'Kyiv, Ukraine',
        'delivery_date' => '2026-05-01',
        'delivery_time' => '12:00',
        'notes' => 'Test order',
    ];

    // Act
    $response = $this->post(route('cart.place'), $data);

    // Assert
    $response->assertRedirect(route('home'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('orders', [
        'customer_name' => 'Artur Test',
        'total_price' => 1000,
        'status' => 'pending',
    ]);

    $order = Order::latest()->first();
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'flower_id' => $flower->id,
        'quantity' => 2,
        'price' => 500,
        'total' => 1000,
    ]);

    // Check stock
    expect($flower->fresh()->stock_quantity)->toBe(8);

    // Check cart is empty
    expect(Session::get('shopping_cart'))->toBeEmpty();
});

it('fails to place an order if cart is empty', function () {
    // Arrange
    $data = [
        'customer_name' => 'Artur Test',
        'customer_phone' => '+380991234567',
        'delivery_address' => 'Kyiv, Ukraine',
        'delivery_date' => '2026-05-01',
        'delivery_time' => '12:00',
    ];

    // Act
    $response = $this->from(route('cart.checkout'))->post(route('cart.place'), $data);

    // Assert
    $response->assertRedirect(route('cart.checkout'));
    $response->assertSessionHas('error', 'Ваш кошик порожній.');
    $this->assertDatabaseEmpty('orders');
});

it('validates required fields for order placement', function ($field) {
    // Arrange
    $flower = Flower::factory()->create();
    $cartService = app(CartService::class);
    $cartService->add($flower, 1);

    $data = [
        'customer_name' => 'Artur Test',
        'customer_phone' => '+380991234567',
        'delivery_address' => 'Kyiv, Ukraine',
        'delivery_date' => '2026-05-01',
        'delivery_time' => '12:00',
    ];

    unset($data[$field]);

    // Act
    $response = $this->post(route('cart.place'), $data);

    // Assert
    $response->assertSessionHasErrors($field);
    $this->assertDatabaseEmpty('orders');
})->with([
    'customer_name',
    'customer_phone',
    'delivery_address',
    'delivery_date',
    'delivery_time',
]);
