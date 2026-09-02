<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Cart $cart): View|RedirectResponse
    {
        if ($cart->count() === 0) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Agrega productos antes de confirmar un pedido.']);
        }

        return view('checkout.create', ['items' => $cart->items(), 'subtotal' => $cart->subtotal()]);
    }

    public function store(StoreOrderRequest $request, Cart $cart): RedirectResponse
    {
        $cartItems = $cart->items();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'El carrito está vacío.']);
        }

        $order = DB::transaction(function () use ($request, $cartItems): Order {
            $preparedItems = collect();

            foreach ($cartItems as $cartItem) {
                $product = Product::query()->lockForUpdate()->find($cartItem->id);

                if (! $product || ! $product->activo || $product->stock < $cartItem->cart_quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "El stock de {$cartItem->nombre} cambió. Revisa el carrito.",
                    ]);
                }

                $preparedItems->push([$product, $cartItem->cart_quantity]);
            }

            $subtotal = $preparedItems->sum(fn (array $item) => (float) $item[0]->precio * $item[1]);
            $order = Order::create([
                ...$request->validated(),
                'user_id' => $request->user()->id,
                'order_number' => $this->orderNumber(),
                'status' => Order::STATUS_PENDING,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'payment_method' => 'demo',
            ]);

            foreach ($preparedItems as [$product, $quantity]) {
                $lineTotal = (float) $product->precio * $quantity;
                $order->items()->create([
                    'product_id' => $product->id,
                    'sku' => $product->sku,
                    'product_name' => $product->nombre,
                    'unit_price' => $product->precio,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ]);
                $product->decrement('stock', $quantity);
            }

            return $order;
        });

        $cart->clear();

        return redirect()->route('customer.orders.show', $order)->with('status', 'Pedido registrado correctamente.');
    }

    private function orderNumber(): string
    {
        do {
            $number = 'WEP-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
