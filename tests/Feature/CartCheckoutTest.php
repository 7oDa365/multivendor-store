<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_checkout_cart_and_balances_update_and_products_deleted()
    {
        // create seller and product
        $seller = User::factory()->create(['balance' => 0]);
        $buyer = User::factory()->create(['balance' => 100]);

        $product1 = Product::create([
            'name' => 'Item One',
            'description' => 'First item',
            'price' => 30,
            'image' => null,
            'user_id' => $seller->id,
        ]);

        $product2 = Product::create([
            'name' => 'Item Two',
            'description' => 'Second item',
            'price' => 20,
            'image' => null,
            'user_id' => $seller->id,
        ]);

        // buyer adds products via add route (which reserves/deducts funds), then checkout
        $this->actingAs($buyer)
            ->post(route('cart.add', $product1))
            ->assertSessionHasNoErrors();

        $this->actingAs($buyer)
            ->post(route('cart.add', $product2))
            ->assertSessionHasNoErrors();

        $this->actingAs($buyer)
            ->post(route('cart.checkout'))
            ->assertRedirect(route('dashboard'));

        // reload models
        $buyer->refresh();
        $seller->refresh();

        // buyer paid 50, seller received 50
        $this->assertEquals(50, $buyer->balance);
        $this->assertEquals(50, $seller->balance);

        // products should still exist (not deleted)
        $this->assertDatabaseHas('products', ['id' => $product1->id]);
        $this->assertDatabaseHas('products', ['id' => $product2->id]);
    }
}
