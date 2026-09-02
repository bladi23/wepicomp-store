<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_add_update_and_remove_a_product_from_the_cart(): void
    {
        $product = $this->product();

        $this->post(route('cart.store', $product))->assertRedirect()->assertSessionHas('cart.'.$product->id, 1);
        $this->patch(route('cart.update', $product), ['quantity' => 3])->assertSessionHas('cart.'.$product->id, 3);
        $this->delete(route('cart.destroy', $product))->assertSessionMissing('cart.'.$product->id);
    }

    public function test_cart_does_not_allow_more_units_than_available_stock(): void
    {
        $product = $this->product(['stock' => 2]);

        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('cart.store', $product))
            ->assertSessionHasErrors('cart');

        $this->patch(route('cart.update', $product), ['quantity' => 3])->assertSessionHasErrors('quantity');
    }

    public function test_guest_must_log_in_before_checkout(): void
    {
        $product = $this->product();

        $this->withSession(['cart' => [$product->id => 1]])
            ->get(route('checkout.create'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_can_confirm_an_order_and_stock_is_discounted(): void
    {
        $product = $this->product(['stock' => 5]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $response = $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Cliente Demo',
                'customer_email' => 'cliente@example.com',
                'customer_phone' => '0999999999',
                'delivery_address' => 'Santo Domingo, Ecuador',
                'notes' => 'Llamar antes de entregar',
            ]);

        $order = Order::with('items')->firstOrFail();
        $response->assertRedirect(route('customer.orders.show', $order))->assertSessionMissing('cart');
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertEquals(900, $order->total);
    }

    public function test_checkout_fails_safely_if_stock_changed(): void
    {
        $product = $this->product(['stock' => 1]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Cliente Demo',
                'customer_email' => 'cliente@example.com',
                'customer_phone' => '0999999999',
                'delivery_address' => 'Santo Domingo, Ecuador',
            ])->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_customers_cannot_open_staff_order_management(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)->get(route('orders.index'))->assertForbidden();
    }

    public function test_staff_can_cancel_an_order_and_stock_is_restored_once(): void
    {
        $product = $this->product(['stock' => 8]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'WEP-TEST-001',
            'status' => Order::STATUS_PENDING,
            'subtotal' => 900,
            'total' => 900,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => '0999999999',
            'delivery_address' => 'Santo Domingo',
            'payment_method' => 'demo',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'sku' => $product->sku,
            'product_name' => $product->nombre,
            'unit_price' => 450,
            'quantity' => 2,
            'line_total' => 900,
        ]);

        $employee = User::factory()->employee()->create();
        $this->actingAs($employee)->patch(route('orders.status', $order), ['status' => Order::STATUS_CANCELLED])->assertSessionHasNoErrors();

        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock);

        $this->patch(route('orders.status', $order), ['status' => Order::STATUS_CANCELLED]);
        $this->assertSame(10, $product->fresh()->stock);
    }

    private function product(array $attributes = []): Product
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'sku' => 'CPU-001',
            'nombre' => 'Ryzen 7',
            'precio' => 450,
            'stock' => 10,
            'categoria' => $category->slug,
            'activo' => true,
        ], $attributes));
    }
}
