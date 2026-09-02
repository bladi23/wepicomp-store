<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.head')
    <title>WepiComp Store - Catálogo</title>
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 dark:bg-zinc-950 dark:text-white">
    <header class="border-b border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
            <a href="{{ route('home') }}" class="text-lg font-bold text-blue-600">WepiComp Store</a>
            <nav class="flex items-center gap-3 text-sm">
                <a href="{{ route('cart.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 font-medium text-zinc-700 dark:border-zinc-700 dark:text-zinc-200">Carrito ({{ array_sum(session('cart', [])) }})</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white">Panel</a>
                @else
                    <a href="{{ route('login') }}" class="font-medium text-zinc-600 dark:text-zinc-300">Ingresar</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white">Crear cuenta</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-10">
        @if (session('status'))<div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ $errors->first() }}</div>@endif
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-widest text-blue-600">Catálogo tecnológico</p>
            <h1 class="mt-2 text-4xl font-bold tracking-tight sm:text-5xl">Componentes para tu próxima PC</h1>
            <p class="mt-4 text-zinc-600 dark:text-zinc-400">Consulta precios, características y disponibilidad actual del inventario de WepiComp.</p>
        </div>

        @if($productos->isEmpty())
            <div class="mt-10 rounded-2xl border border-dashed border-zinc-300 bg-white p-10 text-center text-zinc-600 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300">No hay productos disponibles en el catálogo.</div>
        @else
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($productos as $producto)
                    <article class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-zinc-800 dark:bg-zinc-900">
                        @if ($producto->imagen_path)
                            <img src="{{ Storage::url($producto->imagen_path) }}" alt="{{ $producto->nombre }}" class="h-52 w-full object-cover">
                        @else
                            <div class="flex h-52 items-center justify-center bg-gradient-to-br from-blue-600 to-indigo-900 text-white"><div class="text-center"><div class="text-5xl">◈</div><div class="mt-2 text-xs font-semibold uppercase tracking-[0.25em]">WepiComp</div></div></div>
                        @endif
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">{{ $producto->category->name }}</span><span class="font-mono text-xs text-zinc-400">{{ $producto->sku }}</span></div>
                            <h2 class="mt-4 text-xl font-semibold">{{ $producto->nombre }}</h2>
                            @if ($producto->descripcion)<p class="mt-2 line-clamp-2 text-sm text-zinc-500 dark:text-zinc-400">{{ $producto->descripcion }}</p>@endif
                            <div class="mt-4 flex flex-wrap gap-2 text-xs text-zinc-600 dark:text-zinc-300">@if ($producto->socket)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">Socket {{ $producto->socket }}</span>@endif @if ($producto->tipo_ram)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">RAM {{ $producto->tipo_ram }}</span>@endif</div>
                            <div class="mt-5 flex items-end justify-between"><span class="text-3xl font-bold text-blue-600">${{ number_format((float) $producto->precio, 2) }}</span><span @class(['text-sm font-medium', 'text-emerald-600' => $producto->stock > 0, 'text-red-600' => $producto->stock <= 0])>{{ $producto->stock > 0 ? $producto->stock.' disponibles' : 'Agotado' }}</span></div>
                            <form method="POST" action="{{ route('cart.store', $producto) }}" class="mt-5">
                                @csrf
                                <button type="submit" @disabled($producto->stock <= 0) @class(['w-full rounded-xl px-4 py-3 text-sm font-semibold text-white transition', 'bg-blue-600 hover:bg-blue-700' => $producto->stock > 0, 'cursor-not-allowed bg-zinc-400' => $producto->stock <= 0])>{{ $producto->stock > 0 ? 'Añadir al carrito' : 'Producto agotado' }}</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
