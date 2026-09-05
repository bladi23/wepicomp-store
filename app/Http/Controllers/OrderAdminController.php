<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderAdminController extends Controller
{
    public function index(): View
    {
        return view('orders.admin-index', [
            'orders' => Order::query()->with('user')->withCount('items')->latest()->paginate(15),
            'statuses' => Order::statuses(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('orders.show', ['order' => $order->load(['items', 'user', 'messages.sender']), 'staffView' => true]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required', Rule::in(array_keys(Order::statuses()))]]);

        if ($order->status === Order::STATUS_CANCELLED && $validated['status'] !== Order::STATUS_CANCELLED) {
            return back()->withErrors(['status' => 'Un pedido cancelado no puede reactivarse.']);
        }

        DB::transaction(function () use ($order, $validated): void {
            if ($validated['status'] === Order::STATUS_CANCELLED && $order->status !== Order::STATUS_CANCELLED) {
                $order->load('items');
                foreach ($order->items as $item) {
                    $item->product?->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => $validated['status']]);
        });

        return back()->with('status', 'Estado del pedido actualizado.');
    }

    public function updatePayment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::in(array_keys(Order::paymentStatuses()))],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        $order->update($validated);

        return back()->with('status', 'Pago y datos de envío actualizados.');
    }

    public function receipt(Order $order)
    {
        abort_unless($order->receipt_path && Storage::disk('local')->exists($order->receipt_path), 404);

        return Storage::disk('local')->download($order->receipt_path, $order->receipt_original_name ?: 'comprobante');
    }
}
