<?php

namespace Tests\Feature;

use App\Mail\BankTransferReceiptMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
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
            ->post(route('checkout.store'), $this->orderData());

        $order = Order::with('items')->firstOrFail();
        $response->assertRedirect(route('customer.orders.show', $order))->assertSessionMissing('cart');
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertEquals(915, $order->total);
        $this->assertEquals(15, $order->shipping_cost);
    }

    public function test_checkout_fails_safely_if_stock_changed(): void
    {
        $product = $this->product(['stock' => 1]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), $this->orderData())->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_customers_cannot_open_staff_order_management(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)->get(route('orders.index'))->assertForbidden();
    }

    public function test_card_price_has_seventeen_percent_surcharge_and_monitor_shipping(): void
    {
        $monitor = $this->product(['precio' => 100]);
        $monitor->category->update(['slug' => 'monitor']);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$monitor->id => 1]])
            ->post(route('checkout.store'), $this->orderData(['payment_method' => 'card_demo']))
            ->assertSessionHasNoErrors();

        $order = Order::firstOrFail();
        $this->assertEquals(17, $order->payment_surcharge);
        $this->assertEquals(20, $order->shipping_cost);
        $this->assertEquals(137, $order->total);
        $this->assertSame('approved', $order->payment_status);
    }

    public function test_current_product_discount_is_preserved_in_cart_and_order(): void
    {
        $product = $this->product(['precio' => 100, 'discount_percent' => 10]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 1]])
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Oferta -10%')
            ->assertSee('Efectivo $90.00');

        $this->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), $this->orderData())
            ->assertSessionHasNoErrors();

        $order = Order::with('items')->firstOrFail();
        $this->assertEquals(90, $order->subtotal);
        $this->assertEquals(105, $order->total);
        $this->assertEquals(90, $order->items->first()->cash_unit_price);
    }

    public function test_transfer_requires_and_privately_stores_receipt(): void
    {
        Mail::fake();
        Storage::fake('local');
        $product = $this->product(['precio' => 100]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), $this->orderData([
                'payment_method' => 'bank_transfer',
                'receipt' => UploadedFile::fake()->image('comprobante.jpg')->size(4000),
            ]))->assertSessionHasNoErrors();

        $order = Order::firstOrFail();
        $this->assertSame('pending_review', $order->payment_status);
        Storage::disk('local')->assertExists($order->receipt_path);
        Mail::assertSent(BankTransferReceiptMail::class, function (BankTransferReceiptMail $mail) use ($order): bool {
            return $mail->hasTo(config('company.order_notifications_email'))
                && $mail->order->is($order)
                && count($mail->attachments()) === 1;
        });
    }

    public function test_oversized_receipt_displays_a_clear_message(): void
    {
        $product = $this->product(['precio' => 100]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), $this->orderData([
                'payment_method' => 'bank_transfer',
                'receipt' => UploadedFile::fake()->image('comprobante.jpg')->size(6000),
            ]))
            ->assertSessionHasErrors([
                'receipt' => 'El comprobante no puede pesar más de 5 MB.',
            ]);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_free_shipping_coupon_removes_tramaco_cost(): void
    {
        $product = $this->product(['precio' => 100]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), $this->orderData(['promotion_code' => 'enviogratis']))
            ->assertSessionHasNoErrors();

        $order = Order::firstOrFail();
        $this->assertTrue($order->free_shipping);
        $this->assertEquals(0, $order->shipping_cost);
        $this->assertEquals(100, $order->total);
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

    public function test_staff_message_is_visible_to_customer_and_marked_as_read(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $employee = User::factory()->employee()->create();
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'WEP-MESSAGE-001',
            'status' => Order::STATUS_PENDING,
            'subtotal' => 100,
            'total' => 115,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => '0999999999',
            'delivery_address' => 'Santo Domingo',
            'payment_method' => 'cash',
        ]);

        $this->actingAs($employee)
            ->post(route('orders.messages.store', $order), ['body' => 'Todo aprobado.'])
            ->assertSessionHasNoErrors();

        $message = $order->messages()->firstOrFail();
        $this->assertNull($message->customer_read_at);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order))
            ->assertOk()
            ->assertSee('Todo aprobado.');

        $this->assertNotNull($message->fresh()->customer_read_at);
    }

    public function test_payment_review_sends_message_status_and_tracking_to_customer(): void
    {
        Mail::fake();
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $employee = User::factory()->employee()->create();
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'WEP-REVIEW-001',
            'status' => Order::STATUS_PENDING,
            'subtotal' => 100,
            'total' => 115,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => '0999999999',
            'delivery_address' => 'Santo Domingo',
            'payment_method' => 'bank_transfer',
            'payment_status' => 'pending_review',
        ]);

        $this->actingAs($employee)
            ->patch(route('orders.payment', $order), [
                'payment_status' => 'approved',
                'tracking_number' => 'TRAMACO-12345',
                'body' => 'Todo aprobado. Tu pedido llegará en 3 días.',
                'send_email' => '1',
            ])
            ->assertSessionHasNoErrors();

        $order->refresh();
        $message = $order->messages()->firstOrFail();

        $this->assertSame('approved', $order->payment_status);
        $this->assertSame(Order::STATUS_CONFIRMED, $order->status);
        $this->assertSame('TRAMACO-12345', $order->tracking_number);
        $this->assertStringContainsString('Todo aprobado. Tu pedido llegará en 3 días.', $message->body);
        $this->assertStringContainsString('Estado del pago: Aprobado.', $message->body);
        $this->assertStringContainsString('Guía de Tramaco: TRAMACO-12345.', $message->body);
        $this->assertNotNull($message->email_sent_at);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order))
            ->assertOk()
            ->assertSee('Todo aprobado. Tu pedido llegará en 3 días.')
            ->assertSee('TRAMACO-12345');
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

    private function orderData(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Cliente Demo',
            'customer_email' => 'cliente@example.com',
            'customer_phone' => '0999999999',
            'identification_type' => 'cedula',
            'identification_number' => '1712345678',
            'province' => 'Santo Domingo de los Tsáchilas',
            'city' => 'Santo Domingo',
            'parish' => 'Bombolí',
            'address_line1' => 'Av. Chone km 2',
            'address_reference' => 'Cerca del centro comercial',
            'recipient_name' => 'Cliente Demo',
            'notes' => 'Llamar antes de entregar',
            'payment_method' => 'cash',
            'terms' => '1',
        ], $overrides);
    }
}
