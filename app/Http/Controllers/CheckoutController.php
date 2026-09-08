<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Mail\BankTransferReceiptMail;
use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function create(Cart $cart): View|RedirectResponse
    {
        if ($cart->count() === 0) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Agrega productos antes de confirmar un pedido.']);
        }

        return view('checkout.create', [
            'items' => $cart->items(),
            'subtotal' => $cart->subtotal(),
            'shippingStandard' => $cart->shippingCost(),
            'shippingWithMonitor' => $cart->hasMonitor(),
        ]);
    }

    public function store(StoreOrderRequest $request, Cart $cart): RedirectResponse
    {
        $cartItems = $cart->items();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'El carrito está vacío.']);
        }

        if ($request->string('payment_method')->toString() === 'paypal_sandbox') {
            throw ValidationException::withMessages([
                'payment_method' => 'PayPal Sandbox se habilitará cuando se configuren sus credenciales seguras.',
            ]);
        }

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('payment-receipts');
        }

        try {
            $order = DB::transaction(function () use ($request, $cartItems, $cart, $receiptPath): Order {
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

                $subtotal = $preparedItems->sum(fn (array $item) => $item[0]->cashPrice() * $item[1]);
                $paymentMethod = $request->string('payment_method')->toString();
                $surchargeRate = in_array($paymentMethod, ['card_demo', 'paypal_sandbox'], true)
                    ? (float) config('company.pricing.card_surcharge_percent', 17)
                    : 0;
                $surcharge = round($subtotal * ($surchargeRate / 100), 2);
                $promotionCode = strtoupper(trim((string) $request->input('promotion_code')));
                $shipping = $cart->shippingCost($promotionCode);
                $address = collect([
                    $request->string('address_line1')->toString(),
                    $request->string('address_line2')->toString(),
                    $request->string('parish')->toString(),
                    $request->string('city')->toString(),
                    $request->string('province')->toString(),
                ])->filter()->implode(', ');
                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'order_number' => $this->orderNumber(),
                    'status' => Order::STATUS_PENDING,
                    'subtotal' => $subtotal,
                    'total' => $subtotal + $surcharge + $shipping,
                    'customer_name' => $request->string('customer_name')->toString(),
                    'customer_email' => $request->string('customer_email')->toString(),
                    'customer_phone' => $request->string('customer_phone')->toString(),
                    'alternate_phone' => $request->string('alternate_phone')->toString() ?: null,
                    'identification_type' => $request->string('identification_type')->toString(),
                    'identification_number' => $request->string('identification_number')->toString(),
                    'company' => $request->string('company')->toString() ?: null,
                    'province' => $request->string('province')->toString(),
                    'city' => $request->string('city')->toString(),
                    'parish' => $request->string('parish')->toString(),
                    'address_line1' => $request->string('address_line1')->toString(),
                    'address_line2' => $request->string('address_line2')->toString() ?: null,
                    'address_reference' => $request->string('address_reference')->toString(),
                    'recipient_name' => $request->string('recipient_name')->toString(),
                    'delivery_address' => $address,
                    'notes' => $request->string('notes')->toString() ?: null,
                    'delivery_method' => 'tramaco',
                    'carrier' => config('company.shipping.carrier'),
                    'shipping_cost' => $shipping,
                    'free_shipping' => $shipping === 0.0,
                    'promotion_code' => $promotionCode ?: null,
                    'payment_method' => $paymentMethod,
                    'payment_surcharge' => $surcharge,
                    'payment_surcharge_rate' => $surchargeRate,
                    'payment_status' => match ($paymentMethod) {
                        'bank_transfer' => 'pending_review',
                        'card_demo' => 'approved',
                        default => 'pending',
                    },
                    'payment_reference' => $request->string('payment_reference')->toString() ?: null,
                    'receipt_path' => $receiptPath,
                    'receipt_original_name' => $request->file('receipt')?->getClientOriginalName(),
                ]);

                foreach ($preparedItems as [$product, $quantity]) {
                    $cashUnitPrice = $product->cashPrice();
                    $unitPrice = round($cashUnitPrice * (1 + ($surchargeRate / 100)), 2);
                    $lineTotal = $unitPrice * $quantity;
                    $order->items()->create([
                        'product_id' => $product->id,
                        'sku' => $product->sku,
                        'product_name' => $product->nombre,
                        'unit_price' => $unitPrice,
                        'cash_unit_price' => $cashUnitPrice,
                        'quantity' => $quantity,
                        'line_total' => $lineTotal,
                    ]);
                    $product->decrement('stock', $quantity);
                }

                return $order;
            });
        } catch (Throwable $exception) {
            if ($receiptPath) {
                Storage::disk('local')->delete($receiptPath);
            }

            throw $exception;
        }

        $status = 'Pedido registrado correctamente.';

        if ($order->payment_method === 'bank_transfer' && $order->receipt_path) {
            try {
                Mail::to(config('company.order_notifications_email'))->send(new BankTransferReceiptMail($order));
                $status .= ' El comprobante fue enviado al correo de WEPI COMP para revisión.';
            } catch (Throwable $exception) {
                report($exception);
                $status .= ' El comprobante quedó guardado de forma privada, pero el correo no pudo enviarse en este momento.';
            }
        }

        $cart->clear();

        return redirect()->route('customer.orders.show', $order)->with('status', $status);
    }

    private function orderNumber(): string
    {
        do {
            $number = 'WEP-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
