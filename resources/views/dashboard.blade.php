<x-layouts::app title="Mi panel">
    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6">
        @if(auth()->user()->isCustomer())
            <section class="overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-blue-600 p-7 text-white shadow-lg sm:p-9">
                <p class="text-sm font-semibold uppercase tracking-widest text-blue-200">Mi cuenta WepiComp</p>
                <h1 class="mt-2 text-3xl font-bold">¡Hola, {{ auth()->user()->name }}! 👋</h1>
                <p class="mt-2 max-w-2xl text-blue-100">Desde aquí puedes continuar tus compras, revisar pedidos y leer los mensajes de nuestro equipo.</p>
                <div class="mt-6 flex flex-wrap gap-3"><a href="{{ route('pc-builder.index') }}" class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-brand-700">Armar mi PC</a><a href="{{ route('catalogo') }}" class="rounded-xl border border-white/40 bg-white/10 px-5 py-3 text-sm font-semibold">Explorar catálogo</a>@if(array_sum(session('cart', [])) > 0)<a href="{{ route('checkout.create') }}" class="rounded-xl bg-emerald-500 px-5 py-3 text-sm font-bold text-white">Continuar pedido ({{ array_sum(session('cart', [])) }})</a>@endif</div>
            </section>

            <section class="grid gap-4 sm:grid-cols-3">
                <a href="{{ route('customer.orders.index') }}" class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 dark:border-zinc-700 dark:bg-zinc-900"><span class="text-3xl">📦</span><p class="mt-3 text-sm text-zinc-500">Todos mis pedidos</p><p class="text-3xl font-bold">{{ $ordersCount }}</p></a>
                <a href="{{ route('customer.orders.index') }}" class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 dark:border-zinc-700 dark:bg-zinc-900"><span class="text-3xl">🚚</span><p class="mt-3 text-sm text-zinc-500">Pedidos en proceso</p><p class="text-3xl font-bold text-blue-600">{{ $activeOrdersCount }}</p></a>
                <a href="{{ route('customer.orders.index') }}" class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 dark:border-zinc-700 dark:bg-zinc-900"><span class="text-3xl">🔔</span><p class="mt-3 text-sm text-zinc-500">Avisos nuevos</p><p class="text-3xl font-bold text-red-600">{{ $unreadMessagesCount }}</p></a>
            </section>

            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['🛍️', 'Catálogo', 'Revisa productos y disponibilidad.', route('catalogo')],
                    ['🖥️', 'Arma tu PC', 'Crea una configuración compatible.', route('pc-builder.index')],
                    ['🛒', 'Mi carrito', 'Continúa los productos seleccionados.', route('cart.index')],
                    ['🛡️', 'Garantías', 'Consulta cobertura y postventa.', route('warranty.show')],
                    ['📋', 'Mis pedidos', 'Revisa estados, pagos y mensajes.', route('customer.orders.index')],
                    ['💳', 'Formas de pago', 'Efectivo, transferencia y tarjeta.', route('cart.index')],
                    ['👤', 'Mi información', 'Actualiza tu nombre y correo.', route('profile.edit')],
                    ['💬', 'Atención inmediata', 'Habla con nuestro asesor.', config('company.whatsapp')],
                ] as [$icon, $title, $description, $url])
                    <a href="{{ $url }}" @if(str_starts_with($url, 'http')) target="_blank" rel="noopener" @endif class="rounded-2xl border-t-4 border-brand-600 bg-white p-5 text-center shadow-sm transition hover:-translate-y-1 hover:shadow-md dark:bg-zinc-900"><div class="text-3xl">{{ $icon }}</div><h2 class="mt-3 font-bold">{{ $title }}</h2><p class="mt-1 text-sm text-zinc-500">{{ $description }}</p></a>
                @endforeach
            </section>

            @if($recentOrders->isNotEmpty())
                <section class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900"><div class="flex items-center justify-between"><h2 class="text-lg font-bold">Pedidos recientes</h2><a href="{{ route('customer.orders.index') }}" class="text-sm font-semibold text-blue-600">Ver todos →</a></div><div class="mt-4 grid gap-3">@foreach($recentOrders as $order)<a href="{{ route('customer.orders.show', $order) }}" class="flex flex-col justify-between gap-2 rounded-xl bg-zinc-50 p-4 sm:flex-row sm:items-center dark:bg-zinc-800"><div><p class="font-mono text-sm font-semibold">{{ $order->order_number }}</p><p class="text-xs text-zinc-500">{{ $order->items_count }} productos · {{ $order->created_at->format('d/m/Y') }}</p></div><div class="sm:text-right"><span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-medium text-blue-700">{{ App\Models\Order::statuses()[$order->status] }}</span><p class="mt-1 font-bold">${{ number_format((float) $order->total, 2) }}</p></div></a>@endforeach</div></section>
            @endif
        @else
            <div><p class="text-sm font-medium text-blue-600">Control interno</p><h1 class="mt-1 text-2xl font-semibold">Hola, {{ auth()->user()->name }}</h1><p class="mt-1 text-sm text-zinc-500">Supervisa el inventario, los pedidos y la actividad del equipo.</p></div>
            @if(auth()->user()->isAdmin())<div class="grid gap-4 sm:grid-cols-3"><div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900"><p class="text-sm text-zinc-500">Empleados</p><p class="mt-2 text-3xl font-semibold">{{ $totalEmployees }}</p></div><div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900"><p class="text-sm text-zinc-500">Cuentas activas</p><p class="mt-2 text-3xl font-semibold text-emerald-600">{{ $activeEmployees }}</p></div><div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900"><p class="text-sm text-zinc-500">Ingresos hoy</p><p class="mt-2 text-3xl font-semibold text-blue-600">{{ $loginsToday }}</p></div></div>@endif
            <section class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900"><div class="border-b border-zinc-200 px-5 py-4 dark:border-zinc-700"><h2 class="font-semibold">Actividad reciente</h2><p class="text-sm text-zinc-500">Eventos de autenticación para control interno.</p></div><div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-zinc-50 text-xs uppercase text-zinc-500 dark:bg-zinc-800"><tr>@if(auth()->user()->isAdmin())<th class="px-5 py-3">Empleado</th>@endif<th class="px-5 py-3">Evento</th><th class="px-5 py-3">Fecha y hora</th><th class="px-5 py-3">IP</th></tr></thead><tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">@forelse($recentAccesses as $access)<tr>@if(auth()->user()->isAdmin())<td class="px-5 py-4 font-medium">{{ $access->user?->name ?? $access->email }}</td>@endif<td class="px-5 py-4">{{ ['login' => 'Inicio de sesión', 'logout' => 'Cierre de sesión', 'failed' => 'Intento fallido'][$access->event] ?? $access->event }}</td><td class="px-5 py-4">{{ $access->occurred_at->format('d/m/Y H:i:s') }}</td><td class="px-5 py-4 font-mono text-xs text-zinc-500">{{ $access->ip_address ?? '—' }}</td></tr>@empty<tr><td colspan="4" class="px-5 py-10 text-center text-zinc-500">Todavía no hay actividad registrada.</td></tr>@endforelse</tbody></table></div></section>
        @endif
    </div>
</x-layouts::app>
