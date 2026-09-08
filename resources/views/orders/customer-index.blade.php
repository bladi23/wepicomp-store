<x-layouts::app title="Mis pedidos">
    <div class="mx-auto flex w-full max-w-6xl flex-1 flex-col gap-6">
        <div><p class="text-sm font-medium text-blue-600">Compras y notificaciones</p><h1 class="mt-1 text-2xl font-semibold">Mis pedidos</h1><p class="mt-1 text-sm text-zinc-500">Consulta el estado y los mensajes enviados por WepiComp.</p></div>
        <section class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-zinc-50 text-xs uppercase text-zinc-500 dark:bg-zinc-800"><tr><th class="px-5 py-3">Pedido</th><th class="px-5 py-3">Fecha</th><th class="px-5 py-3">Productos</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Estado</th><th></th></tr></thead><tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse ($orders as $order)
                    <tr><td class="px-5 py-4 font-mono text-xs">{{ $order->order_number }}</td><td class="px-5 py-4">{{ $order->created_at->format('d/m/Y H:i') }}</td><td class="px-5 py-4">{{ $order->items_count }}</td><td class="px-5 py-4 font-semibold">${{ number_format((float) $order->total, 2) }}</td><td class="px-5 py-4">{{ App\Models\Order::statuses()[$order->status] }}</td><td class="px-5 py-4 text-right">@if($order->unread_messages_count)<span class="mr-2 rounded-full bg-red-100 px-2 py-1 text-xs font-bold text-red-700">{{ $order->unread_messages_count }} nuevo</span>@endif<a href="{{ route('customer.orders.show', $order) }}" class="font-medium text-blue-600">Ver detalle</a></td></tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-zinc-500">Todavía no tienes pedidos.</td></tr>
                @endforelse
            </tbody></table></div><div class="border-t border-zinc-200 px-5 py-4">{{ $orders->links() }}</div>
        </section>
    </div>
</x-layouts::app>
