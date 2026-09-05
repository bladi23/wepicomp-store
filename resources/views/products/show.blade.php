<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.head')
    <title>{{ $product->nombre }} - WepiComp Store</title>
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 dark:bg-zinc-950 dark:text-white">
    <x-store-header />

    <main class="mx-auto max-w-7xl px-5 py-8">
        @if (session('status'))<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>@endif
        <nav class="text-sm text-zinc-500" aria-label="Migas de pan"><a href="{{ route('catalogo') }}" class="hover:text-blue-600">Catálogo</a><span class="mx-2">/</span><span>{{ $product->category->name }}</span></nav>

        <article class="mt-5 overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="grid lg:grid-cols-2">
                <div class="min-h-80 bg-zinc-100 dark:bg-zinc-800">
                    @if ($product->imageSource())
                        <img src="{{ $product->imageSource() }}" alt="{{ $product->nombre }}" class="h-full max-h-[560px] w-full object-contain p-6">
                    @else
                        <div class="flex min-h-96 items-center justify-center bg-gradient-to-br from-blue-600 to-indigo-900 text-white"><div class="text-center"><div class="text-7xl">◈</div><div class="mt-3 text-sm font-semibold uppercase tracking-[0.3em]">WepiComp</div></div></div>
                    @endif
                </div>
                <div class="p-6 sm:p-10">
                    <div class="flex flex-wrap items-center gap-3"><span class="rounded-full bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">{{ $product->category->name }}</span>@if($product->brand)<a href="{{ route('catalogo', ['marca' => $product->brand]) }}" class="rounded-full bg-zinc-100 px-3 py-1 text-sm font-bold dark:bg-zinc-800">{{ $product->brand }}</a>@endif<span class="font-mono text-sm text-zinc-400">{{ $product->sku }}</span></div>
                    <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">{{ $product->nombre }}</h1>
                    <p class="mt-5 text-sm font-medium text-zinc-500">Efectivo o transferencia</p>@if($product->isOnSale())<div class="flex items-center gap-3"><span class="rounded-lg bg-orange-600 px-3 py-1.5 text-sm font-bold text-white">Oferta -{{ number_format((float) $product->discount_percent, 0) }}%</span><span class="text-lg text-zinc-400 line-through">${{ number_format((float) $product->precio, 2) }}</span></div>@endif<p class="text-4xl font-bold {{ $product->isOnSale() ? 'text-orange-600' : 'text-blue-600' }}">${{ number_format($product->cashPrice(), 2) }}</p><p class="mt-2 text-sm">Tarjeta o PayPal: <strong>${{ number_format($product->cardPrice(), 2) }}</strong> <span class="text-zinc-500">(incluye impuestos e intereses)</span></p>
                    <p class="mt-1 text-xs text-zinc-500">Precio referencial para la demostración local.</p>
                    <div class="mt-6 flex items-center gap-3"><span @class(['h-2.5 w-2.5 rounded-full', 'bg-emerald-500' => $product->stock > 0, 'bg-red-500' => $product->stock <= 0])></span><span @class(['font-medium', 'text-emerald-700 dark:text-emerald-400' => $product->stock > 0, 'text-red-600' => $product->stock <= 0])>{{ $product->stock > 0 ? 'Disponible: '.$product->stock.' unidades' : 'Producto agotado' }}</span></div>
                    @if ($product->descripcion)<p class="mt-6 leading-7 text-zinc-600 dark:text-zinc-300">{{ $product->descripcion }}</p>@endif
                    <dl class="mt-7 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Código SKU</dt><dd class="mt-1 font-semibold">{{ $product->sku }}</dd></div>
                        <div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Categoría</dt><dd class="mt-1 font-semibold">{{ $product->category->name }}</dd></div>
                        @if ($product->socket)<div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Socket</dt><dd class="mt-1 font-semibold">{{ $product->socket }}</dd></div>@endif
                        @if ($product->tipo_ram)<div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Memoria compatible</dt><dd class="mt-1 font-semibold">{{ $product->tipo_ram }}</dd></div>@endif
                        @if ($product->category->slug === 'procesador')<div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Refrigeración de fábrica</dt><dd class="mt-1 font-semibold">{{ $product->incluye_cooler ? ($product->cooler_incluido ?: 'Incluida') : 'No incluida' }}</dd></div>@endif
                        @if ($product->tipo_refrigeracion)<div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Tipo de refrigeración</dt><dd class="mt-1 font-semibold">{{ $product->tipo_refrigeracion === 'liquida' ? 'Líquida' : 'Por aire' }}@if($product->tamano_radiador_mm) · {{ $product->tamano_radiador_mm }} mm @endif</dd></div>@endif
                    </dl>
                    <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-8">@csrf<button type="submit" @disabled($product->stock <= 0) @class(['w-full rounded-xl px-5 py-4 font-semibold text-white transition', 'bg-blue-600 hover:bg-blue-700' => $product->stock > 0, 'cursor-not-allowed bg-zinc-400' => $product->stock <= 0])>{{ $product->stock > 0 ? 'Añadir al carrito' : 'Producto agotado' }}</button></form>
                </div>
            </div>
        </article>
    </main>
    <x-store-footer />
</body>
</html>
