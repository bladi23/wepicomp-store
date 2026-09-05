<!DOCTYPE html>
<html lang="es">
<head>@include('partials.head')<title>Carrito - WepiComp Store</title></head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 dark:bg-zinc-950 dark:text-white">
    <x-store-header />
    <main class="mx-auto max-w-6xl px-5 py-10">
        <div class="flex items-end justify-between"><div><p class="text-sm font-semibold uppercase tracking-widest text-blue-600">Compra local</p><h1 class="mt-2 text-3xl font-bold">Tu carrito</h1></div>@if ($items->isNotEmpty())<form method="POST" action="{{ route('cart.clear') }}">@csrf @method('DELETE')<button class="text-sm font-medium text-red-600">Vaciar carrito</button></form>@endif</div>
        @if (session('status'))<div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>@endif

        @if ($items->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-zinc-300 bg-white p-12 text-center dark:border-zinc-700 dark:bg-zinc-900"><div class="text-4xl">◇</div><h2 class="mt-3 text-xl font-semibold">Tu carrito está vacío</h2><a href="{{ route('catalogo') }}" class="mt-5 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Explorar catálogo</a></div>
        @else
            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
                <section class="space-y-4">@foreach ($items as $item)
                    <article class="flex flex-col gap-4 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-900 text-2xl text-white">◈</div>
                        <div class="min-w-0 flex-1"><p class="font-mono text-xs text-zinc-400">{{ $item->sku }}</p><h2 class="font-semibold">{{ $item->nombre }}</h2>@if($item->isOnSale())<p class="mt-1 text-xs font-bold text-orange-600">Oferta -{{ number_format((float) $item->discount_percent, 0) }}% · <span class="font-normal text-zinc-400 line-through">${{ number_format((float) $item->precio, 2) }}</span></p>@endif<p class="mt-1 text-sm text-zinc-500">Efectivo ${{ number_format($item->cashPrice(), 2) }} · Tarjeta ${{ number_format($item->cardPrice(), 2) }} · Stock {{ $item->stock }}</p><p class="text-xs text-zinc-400">Tarjeta con impuestos e intereses incluidos.</p></div>
                        <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-end gap-2">@csrf @method('PATCH')<label class="text-xs text-zinc-500">Cantidad<input name="quantity" type="number" min="1" max="{{ $item->stock }}" value="{{ $item->cart_quantity }}" class="mt-1 block w-20 rounded-lg border border-zinc-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800"></label><button class="rounded-lg bg-zinc-100 px-3 py-2 text-sm font-medium dark:bg-zinc-800">Actualizar</button></form>
                        <div class="text-right"><p class="font-semibold">${{ number_format($item->cart_line_total, 2) }}</p><form method="POST" action="{{ route('cart.destroy', $item) }}" class="mt-2">@csrf @method('DELETE')<button class="text-xs font-medium text-red-600">Retirar</button></form></div>
                    </article>
                @endforeach</section>
                <aside class="h-fit rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900"><h2 class="font-semibold">Resumen</h2><div class="mt-5 flex justify-between text-sm"><span class="text-zinc-500">Subtotal efectivo</span><span class="font-semibold">${{ number_format($subtotal, 2) }}</span></div><div class="mt-3 flex justify-between text-sm"><span class="text-zinc-500">Subtotal tarjeta/PayPal</span><span>${{ number_format($subtotal * 1.17, 2) }}</span></div><div class="mt-3 flex justify-between text-sm"><span class="text-zinc-500">Envío Tramaco</span><span>Se calcula al confirmar</span></div><div class="mt-5 border-t border-zinc-200 pt-5 dark:border-zinc-700"><p class="text-xs text-zinc-500">El total final depende de la forma de pago, monitor y promociones.</p></div>
                    @auth
                        @if (auth()->user()->isCustomer())<a href="{{ route('checkout.create') }}" class="mt-6 block rounded-xl bg-blue-600 px-4 py-3 text-center text-sm font-semibold text-white">Confirmar pedido</a>@else<div class="mt-6 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">El checkout está disponible para cuentas de cliente.</div>@endif
                    @else
                        <a href="{{ route('login', ['checkout' => 1]) }}" class="mt-6 block rounded-xl bg-blue-600 px-4 py-3 text-center text-sm font-semibold text-white">Ingresar y continuar el pedido</a><p class="mt-3 text-center text-xs text-zinc-500">¿No tienes cuenta? <a href="{{ route('register', ['checkout' => 1]) }}" class="text-blue-600">Regístrate para continuar</a></p>
                    @endauth
                    <p class="mt-4 text-xs leading-relaxed text-zinc-500">Esta entrega registra un pedido local. No procesa tarjetas ni emite facturas tributarias.</p>
                </aside>
            </div>
        @endif
    </main>
    <x-store-footer />
</body>
</html>
