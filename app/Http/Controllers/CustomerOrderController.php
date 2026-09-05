<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.customer-index', [
            'orders' => $request->user()->orders()
                ->withCount('items')
                ->withCount(['messages as unread_messages_count' => fn ($query) => $query->whereNull('customer_read_at')])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->messages()->whereNull('customer_read_at')->update(['customer_read_at' => now()]);

        return view('orders.show', ['order' => $order->load(['items', 'messages.sender'])]);
    }
}
