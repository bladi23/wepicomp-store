<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.head')
    <title>WepiComp Store - Catálogo</title>
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 dark:bg-zinc-950 dark:text-white">
    <header class="border-b border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-4 sm:flex-row">
            <a href="{{ route('home') }}" aria-label="Inicio de WEPI COMP"><x-brand-logo class="h-10 w-40" /></a>
            <nav class="flex flex-wrap items-center justify-center gap-3 text-sm sm:justify-end">
                <a href="{{ route('pc-builder.index') }}" class="font-semibold text-blue-600">Arma tu PC</a>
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
        <section class="grid items-center gap-6 overflow-hidden rounded-3xl bg-gradient-to-br from-brand-900 via-brand-700 to-blue-600 px-6 py-8 text-white shadow-lg sm:px-10 lg:grid-cols-[1fr_320px] lg:py-4">
            <div class="max-w-2xl py-4"><p class="text-sm font-semibold uppercase tracking-widest text-blue-200">Catálogo tecnológico</p><h1 class="mt-2 text-4xl font-bold tracking-tight sm:text-5xl">Componentes para tu próxima PC</h1><p class="mt-4 text-blue-100">Consulta precios, características y disponibilidad actual del inventario de WEPI COMP.</p><a href="{{ route('pc-builder.index') }}" class="mt-6 inline-flex rounded-xl bg-white px-5 py-3 text-sm font-bold text-brand-700 shadow-sm transition hover:bg-blue-50">Arma tu PC</a></div>
            <img src="{{ asset('images/brand/wepi-mascot.png') }}" alt="Mascota tecnológica de WEPI COMP" class="mx-auto hidden max-h-64 w-full object-contain drop-shadow-2xl sm:block" fetchpriority="high">
        </section>

        <form method="GET" action="{{ route('catalogo') }}" class="mt-8 grid gap-3 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:grid-cols-[minmax(0,1fr)_220px_220px_auto]">
            <div>
                <label for="buscar" class="sr-only">Buscar productos</label>
                <input id="buscar" name="buscar" type="search" value="{{ request('buscar') }}" placeholder="Buscar por nombre, código o descripción" class="w-full rounded-xl border border-zinc-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 dark:border-zinc-700 dark:bg-zinc-950 dark:focus:ring-blue-950">
            </div>
            <div>
                <label for="categoria" class="sr-only">Categoría</label>
                <select id="categoria" name="categoria" class="w-full rounded-xl border border-zinc-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 dark:border-zinc-700 dark:bg-zinc-950">
                    <option value="">Todas las categorías</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected((string) request('categoria') === (string) $categoria->id)>{{ $categoria->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="orden" class="sr-only">Ordenar productos</label>
                <select id="orden" name="orden" class="w-full rounded-xl border border-zinc-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 dark:border-zinc-700 dark:bg-zinc-950">
                    <option value="nombre_asc" @selected(request('orden', 'nombre_asc') === 'nombre_asc')>Nombre: A–Z</option>
                    <option value="nombre_desc" @selected(request('orden') === 'nombre_desc')>Nombre: Z–A</option>
                    <option value="precio_asc" @selected(request('orden') === 'precio_asc')>Precio: menor a mayor</option>
                    <option value="precio_desc" @selected(request('orden') === 'precio_desc')>Precio: mayor a menor</option>
                    <option value="recientes" @selected(request('orden') === 'recientes')>Más recientes</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Aplicar</button>
                @if (request()->hasAny(['buscar', 'categoria', 'orden']))
                    <a href="{{ route('catalogo') }}" class="inline-flex items-center rounded-xl border border-zinc-300 px-4 py-3 text-sm font-medium text-zinc-600 dark:border-zinc-700 dark:text-zinc-300" aria-label="Limpiar filtros">Limpiar</a>
                @endif
            </div>
        </form>

        <div class="mt-5 flex items-center justify-between gap-4 text-sm text-zinc-500">
            <p>{{ $productos->total() }} {{ $productos->total() === 1 ? 'producto encontrado' : 'productos encontrados' }}</p>
            @if (request('buscar'))<p class="truncate">Resultados para “{{ request('buscar') }}”</p>@endif
        </div>

        @if($productos->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-zinc-300 bg-white p-10 text-center text-zinc-600 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300"><p class="text-lg font-semibold text-zinc-900 dark:text-white">No encontramos productos</p><p class="mt-2 text-sm">Prueba con otra palabra o limpia los filtros seleccionados.</p><a href="{{ route('catalogo') }}" class="mt-5 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white">Ver todo el catálogo</a></div>
        @else
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($productos as $producto)
                    <article class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-zinc-800 dark:bg-zinc-900">
                        @if ($producto->imagen_path)
                            <img src="{{ Storage::url($producto->imagen_path) }}" alt="{{ $producto->nombre }}" class="h-52 w-full object-cover">
                        @else
                            <div class="flex h-52 items-center justify-center bg-gradient-to-br from-blue-600 to-indigo-900 text-white"><div class="text-center"><div class="text-5xl">◈</div><div class="mt-2 text-xs font-semibold uppercase tracking-[0.25em]">WepiComp</div></div></div>
                        @endif
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">{{ $producto->category->name }}</span><span class="font-mono text-xs text-zinc-400">{{ $producto->sku }}</span></div>
                            <h2 class="mt-4 text-xl font-semibold"><a href="{{ route('catalogo.show', $producto) }}" class="transition hover:text-blue-600">{{ $producto->nombre }}</a></h2>
                            @if ($producto->descripcion)<p class="mt-2 line-clamp-2 text-sm text-zinc-500 dark:text-zinc-400">{{ $producto->descripcion }}</p>@endif
                            <div class="mt-4 flex flex-wrap gap-2 text-xs text-zinc-600 dark:text-zinc-300">@if ($producto->socket)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">Socket {{ $producto->socket }}</span>@endif @if ($producto->tipo_ram)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">RAM {{ $producto->tipo_ram }}</span>@endif</div>
                            <div class="mt-5 flex items-end justify-between"><span class="text-3xl font-bold text-blue-600">${{ number_format((float) $producto->precio, 2) }}</span><span @class(['text-sm font-medium', 'text-emerald-600' => $producto->stock > 0, 'text-red-600' => $producto->stock <= 0])>{{ $producto->stock > 0 ? $producto->stock.' disponibles' : 'Agotado' }}</span></div>
                            <div class="mt-5 grid grid-cols-2 gap-2"><a href="{{ route('catalogo.show', $producto) }}" class="inline-flex items-center justify-center rounded-xl border border-zinc-300 px-4 py-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Ver detalles</a><form method="POST" action="{{ route('cart.store', $producto) }}">@csrf<button type="submit" @disabled($producto->stock <= 0) @class(['h-full w-full rounded-xl px-4 py-3 text-sm font-semibold text-white transition', 'bg-blue-600 hover:bg-blue-700' => $producto->stock > 0, 'cursor-not-allowed bg-zinc-400' => $producto->stock <= 0])>{{ $producto->stock > 0 ? 'Añadir' : 'Agotado' }}</button></form></div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $productos->links() }}</div>
        @endif
    </main>
</body>
</html>
