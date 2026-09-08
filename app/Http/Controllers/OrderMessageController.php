<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class OrderMessageController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'send_email' => ['nullable', 'boolean'],
        ]);

        $message = $order->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        if ($request->boolean('send_email')) {
            try {
                Mail::raw($validated['body'], function ($mail) use ($order): void {
                    $mail->to($order->customer_email, $order->customer_name)
                        ->subject("Actualización de tu pedido {$order->order_number} - WEPI COMP");
                });
                $message->update(['email_sent_at' => now()]);
            } catch (Throwable $exception) {
                report($exception);

                return back()->with('status', 'Mensaje guardado en la cuenta del cliente, pero el correo no pudo enviarse.');
            }
        }

        return back()->with('status', 'Mensaje enviado a la cuenta del cliente.');
    }
}
