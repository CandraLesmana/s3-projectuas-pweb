<?php

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('products are listed through the api', function () {
    Product::factory()->count(3)->create();

    $this->getJson('/api/products')->assertOk()->assertJsonCount(3);
});

test('cart supports create, read, update and delete', function () {
    $product = Product::factory()->create(['price' => 10000]);

    $this->postJson('/api/cart', ['product_id' => $product->id])->assertCreated();
    $this->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 2])->assertCreated();

    $item = CartItem::query()->sole();
    expect($item->quantity)->toBe(3);

    $this->getJson('/api/cart')->assertOk()->assertJsonPath('total', 30000);

    $this->putJson("/api/cart/{$item->id}", ['quantity' => 5])->assertOk()->assertJsonPath('quantity', 5);

    $this->deleteJson("/api/cart/{$item->id}")->assertNoContent();
    expect(CartItem::query()->count())->toBe(0);
});

test('cart rejects unknown products and invalid quantities', function () {
    $this->postJson('/api/cart', ['product_id' => 999])->assertJsonValidationErrors('product_id');

    $item = CartItem::query()->create(['product_id' => Product::factory()->create()->id, 'quantity' => 1]);
    $this->putJson("/api/cart/{$item->id}", ['quantity' => 0])->assertJsonValidationErrors('quantity');
});

test('checkout stores the transaction, empties the cart and renders a printable receipt', function () {
    $coffee = Product::factory()->create(['name' => 'Kopi', 'price' => 18000]);
    $bread = Product::factory()->create(['name' => 'Roti', 'price' => 15000]);
    CartItem::query()->create(['product_id' => $coffee->id, 'quantity' => 2]);
    CartItem::query()->create(['product_id' => $bread->id, 'quantity' => 1]);

    $response = $this->postJson('/api/checkout', ['customer_name' => 'Budi'])
        ->assertCreated()
        ->assertJsonPath('transaction.total', 51000);

    expect(CartItem::query()->count())->toBe(0);

    $this->get($response->json('print_url'))
        ->assertOk()
        ->assertSeeText(['Budi', 'Kopi', 'Roti', 'Rp 51.000']);
});

test('checkout with an empty cart is rejected', function () {
    $this->postJson('/api/checkout', ['customer_name' => 'Budi'])->assertUnprocessable();

    expect(Transaction::query()->count())->toBe(0);
});

test('user can log in and log out', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
    $this->assertAuthenticatedAs($user);

    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});
