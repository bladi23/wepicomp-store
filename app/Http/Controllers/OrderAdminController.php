<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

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
            'body' => ['nullable', 'string', 'max:1000'],
            'send_email' => ['nullable', 'boolean'],
        ]);

        $previousPaymentStatus = $order->payment_status;
        $previousTrackingNumber = $order->tracking_number;
        $message = null;

        DB::transaction(function () use ($request, $order, $validated, $previousPaymentStatus, $previousTrackingNumber, &$message): void {
            $orderChanges = [
                'payment_status' => $validated['payment_status'],
                'tracking_number' => $validated['tracking_number'] ?: null,
            ];

            if ($validated['payment_status'] === 'approved' && $order->status === Order::STATUS_PENDING) {
                $orderChanges['status'] = Order::STATUS_CONFIRMED;
            }

            $order->update($orderChanges);

            $detailsChanged = $previousPaymentStatus !== $order->payment_status
                || $previousTrackingNumber !== $order->tracking_number;
            $customMessage = trim((string) ($validated['body'] ?? ''));

            if ($customMessage !== '' || $detailsChanged) {
                $parts = array_filter([
                    $customMessage,
                    'Estado del pago: '.(Order::paymentStatuses()[$order->payment_status] ?? $order->payment_status).'.',
                    $order->tracking_number ? "Guía de Tramaco: {$order->tracking_number}." : null,
                ]);

                $message = $order->messages()->create([
                    'sender_id' => $request->user()->id,
                    'body' => implode(PHP_EOL.PHP_EOL, $parts),
                ]);
            }
        });

        $status = $message
            ? 'Revisión actualizada y notificación guardada en la cuenta del cliente.'
            : 'Pago y datos de envío actualizados.';

        if ($message && $request->boolean('send_email')) {
            try {
                Mail::raw($message->body, function ($mail) use ($order): void {
                    $mail->to($order->customer_email, $order->customer_name)
                        ->subject("Actualización de tu pedido {$order->order_number} - WEPI COMP");
                });
                $message->update(['email_sent_at' => now()]);
                $status .= ' También se envió por correo.';
            } catch (Throwable $exception) {
                report($exception);
                $status .= ' El correo no pudo enviarse, pero el mensaje sí quedó visible para el cliente.';
            }
        }

        return back()->with('status', $status);
    }

    public function receipt(Order $order)
    {
        abort_unless($order->receipt_path && Storage::disk('local')->exists($order->receipt_path), 404);

        return Storage::disk('local')->download($order->receipt_path, $order->receipt_original_name ?: 'comprobante');
    }
}
