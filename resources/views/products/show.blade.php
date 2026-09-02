<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.head')
    <title>{{ $product->nombre }} - WepiComp Store</title>
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 dark:bg-zinc-950 dark:text-white">
    <header class="border-b border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-4 sm:flex-row">
            <a href="{{ route('home') }}" aria-label="Inicio de WEPI COMP"><x-brand-logo class="h-10 w-40" /></a>
            <nav class="flex flex-wrap items-center justify-center gap-3 text-sm sm:justify-end"><a href="{{ route('pc-builder.index') }}" class="font-semibold text-blue-600">Arma tu PC</a><a href="{{ route('catalogo') }}" class="font-medium text-zinc-600 dark:text-zinc-300">Catálogo</a><a href="{{ route('cart.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 font-medium dark:border-zinc-700">Carrito ({{ array_sum(session('cart', [])) }})</a></nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-8">
        @if (session('status'))<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>@endif
        <nav class="text-sm text-zinc-500" aria-label="Migas de pan"><a href="{{ route('catalogo') }}" class="hover:text-blue-600">Catálogo</a><span class="mx-2">/</span><span>{{ $product->category->name }}</span></nav>

        <article class="mt-5 overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="grid lg:grid-cols-2">
                <div class="min-h-80 bg-zinc-100 dark:bg-zinc-800">
                    @if ($product->imagen_path)
                        <img src="{{ Storage::url($product->imagen_path) }}" alt="{{ $product->nombre }}" class="h-full max-h-[560px] w-full object-contain p-6">
                    @else
                        <div class="flex min-h-96 items-center justify-center bg-gradient-to-br from-blue-600 to-indigo-900 text-white"><div class="text-center"><div class="text-7xl">◈</div><div class="mt-3 text-sm font-semibold uppercase tracking-[0.3em]">WepiComp</div></div></div>
                    @endif
                </div>
                <div class="p-6 sm:p-10">
                    <div class="flex flex-wrap items-center gap-3"><span class="rounded-full bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">{{ $product->category->name }}</span><span class="font-mono text-sm text-zinc-400">{{ $product->sku }}</span></div>
                    <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">{{ $product->nombre }}</h1>
                    <p class="mt-5 text-4xl font-bold text-blue-600">${{ number_format((float) $product->precio, 2) }}</p>
                    <p class="mt-1 text-xs text-zinc-500">Precio referencial para la demostración local.</p>
                    <div class="mt-6 flex items-center gap-3"><span @class(['h-2.5 w-2.5 rounded-full', 'bg-emerald-500' => $product->stock > 0, 'bg-red-500' => $product->stock <= 0])></span><span @class(['font-medium', 'text-emerald-700 dark:text-emerald-400' => $product->stock > 0, 'text-red-600' => $product->stock <= 0])>{{ $product->stock > 0 ? 'Disponible: '.$product->stock.' unidades' : 'Producto agotado' }}</span></div>
                    @if ($product->descripcion)<p class="mt-6 leading-7 text-zinc-600 dark:text-zinc-300">{{ $product->descripcion }}</p>@endif
                    <dl class="mt-7 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Código SKU</dt><dd class="mt-1 font-semibold">{{ $product->sku }}</dd></div>
                        <div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Categoría</dt><dd class="mt-1 font-semibold">{{ $product->category->name }}</dd></div>
                        @if ($product->socket)<div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Socket</dt><dd class="mt-1 font-semibold">{{ $product->socket }}</dd></div>@endif
                        @if ($product->tipo_ram)<div class="rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><dt class="text-zinc-500">Memoria compatible</dt><dd class="mt-1 font-semibold">{{ $product->tipo_ram }}</dd></div>@endif
                    </dl>
                    <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-8">@csrf<button type="submit" @disabled($product->stock <= 0) @class(['w-full rounded-xl px-5 py-4 font-semibold text-white transition', 'bg-blue-600 hover:bg-blue-700' => $product->stock > 0, 'cursor-not-allowed bg-zinc-400' => $product->stock <= 0])>{{ $product->stock > 0 ? 'Añadir al carrito' : 'Producto agotado' }}</button></form>
                </div>
            </div>
        </article>
    </main>
</body>
</html>
