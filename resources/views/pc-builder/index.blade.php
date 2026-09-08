<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.head')
    <title>Arma tu PC - WepiComp Store</title>
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 dark:bg-zinc-950 dark:text-white">
    <x-store-header />
    <main class="mx-auto max-w-7xl px-5 py-8">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-widest text-blue-600">Configurador compatible</p>
            <h1 class="mt-2 text-4xl font-bold tracking-tight">{{ $showSummary ? 'Resumen de tu PC' : 'Arma tu PC paso a paso' }}</h1>
            <p class="mt-3 text-zinc-600 dark:text-zinc-400">{{ $showSummary ? 'Revisa toda la configuración antes de agregarla al carrito.' : 'Selecciona los componentes y WepiComp filtrará las opciones compatibles disponibles.' }}</p>
        </div>
        @if (session('status'))<div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>@endif

        <div class="mt-8 grid gap-6 lg:grid-cols-[230px_minmax(0,1fr)_300px]">
            <aside class="h-fit rounded-2xl border border-zinc-200 bg-white p-3 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <ol class="space-y-1">
                    @foreach ($steps as $index => $step)
                        <li><a href="{{ route('pc-builder.index', ['paso' => $index + 1]) }}" @class(['flex items-center gap-3 rounded-xl px-3 py-3 text-sm transition', 'bg-blue-600 font-semibold text-white' => ! $showSummary && $currentNumber === $index + 1, 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800' => $showSummary || $currentNumber !== $index + 1])>
                            <span @class(['flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold', 'bg-white/20' => ! $showSummary && $currentNumber === $index + 1, 'bg-emerald-100 text-emerald-700' => $showSummary || ($currentNumber !== $index + 1 && $selected->has($step['slug'])), 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800' => ! $showSummary && $currentNumber !== $index + 1 && ! $selected->has($step['slug'])])>{{ $selected->has($step['slug']) ? '✓' : $index + 1 }}</span>
                            <span>{{ $step['name'] }}@if (! $step['required'])<small class="block font-normal opacity-70">Opcional</small>@endif</span>
                        </a></li>
                    @endforeach
                    <li><a href="{{ $complete ? route('pc-builder.index', ['resumen' => 1]) : '#' }}" @class(['flex items-center gap-3 rounded-xl px-3 py-3 text-sm transition', 'bg-blue-600 font-semibold text-white' => $showSummary, 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800' => ! $showSummary && $complete, 'pointer-events-none text-zinc-400 opacity-60' => ! $complete])><span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-xs font-bold text-zinc-500">10</span><span>Resumen final</span></a></li>
                </ol>
            </aside>

            <section>
                @if ($showSummary)
                    <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="border-b border-zinc-200 p-5 dark:border-zinc-800"><p class="text-sm font-medium text-emerald-600">Configuración compatible completada</p><h2 class="mt-1 text-2xl font-bold">Resumen de tu build</h2></div>
                        <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach ($selected as $slug => $product)
                                <div class="grid gap-2 px-5 py-4 sm:grid-cols-[150px_1fr_auto] sm:items-center"><span class="text-sm font-semibold text-zinc-500">{{ $product->category->name }}</span><span class="font-medium">{{ $product->nombre }}</span><span class="font-semibold text-blue-600">{{ $quantities[$slug] ?? 1 }} × ${{ number_format($product->cashPrice(), 2) }}</span></div>
                            @endforeach
                            @if ($usesIncludedCooler)<div class="grid gap-2 px-5 py-4 sm:grid-cols-[150px_1fr_auto] sm:items-center"><span class="text-sm font-semibold text-zinc-500">Refrigeración</span><span class="font-medium">{{ $selected->get('procesador')?->cooler_incluido ?: 'Cooler incluido con el procesador' }}</span><span class="font-semibold text-emerald-600">Incluido</span></div>@endif
                            @if (! $selected->has('monitor'))<div class="grid gap-2 px-5 py-4 sm:grid-cols-[150px_1fr_auto] sm:items-center"><span class="text-sm font-semibold text-zinc-500">Monitor</span><span class="font-medium">Continuar sin monitor</span><span class="text-zinc-400">Opcional</span></div>@endif
                        </div>
                    </div>
                    <div class="mt-5 rounded-2xl border border-blue-200 bg-blue-50 p-5 text-sm text-blue-950 dark:border-blue-800 dark:bg-blue-950 dark:text-blue-100"><strong>Incluido sin costo adicional:</strong> ensamble profesional e instalación académica de Windows 11 Pro, paquete de Office y controladores.</div>
                @else
                    <div><p class="text-sm font-medium text-blue-600">Paso {{ $currentNumber }} de {{ count($steps) }}</p><h2 class="mt-1 text-2xl font-bold">{{ $currentStep['name'] }}</h2><p class="mt-1 text-sm text-zinc-500">{{ $currentStep['description'] }}</p></div>

                    @if ($currentStep['slug'] === 'refrigeracion' && $selected->get('procesador')?->incluye_cooler)
                        <form method="POST" action="{{ route('pc-builder.cooling.skip') }}" class="mt-5 rounded-2xl border border-amber-300 bg-amber-50 p-5 dark:border-amber-800 dark:bg-amber-950">@csrf
                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"><div><p class="text-xs font-bold uppercase tracking-wide text-amber-700">Opción incluida</p><h3 class="mt-1 font-semibold">Usar {{ $selected->get('procesador')->cooler_incluido ?: 'el cooler de fábrica' }}</h3><p class="mt-1 text-sm text-amber-800 dark:text-amber-200">No agrega costo y es compatible con el procesador seleccionado.</p></div><button class="rounded-xl bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white">Usar cooler incluido</button></div>
                        </form>
                    @endif

                    @if (in_array($currentStep['slug'], ['refrigeracion', 'monitor'], true))
                        <form method="GET" action="{{ route('pc-builder.index') }}" class="mt-5 flex flex-col gap-3 sm:flex-row"><input type="hidden" name="paso" value="{{ $currentNumber }}"><input name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre o SKU" class="min-w-0 flex-1 rounded-xl border border-zinc-300 bg-white px-4 py-2.5 text-sm dark:border-zinc-700 dark:bg-zinc-900">@if ($currentStep['slug'] === 'refrigeracion')<select name="tipo" class="rounded-xl border border-zinc-300 bg-white px-4 py-2.5 text-sm dark:border-zinc-700 dark:bg-zinc-900"><option value="">Aire y líquida</option><option value="aire" @selected(request('tipo') === 'aire')>Por aire</option><option value="liquida" @selected(request('tipo') === 'liquida')>Líquida</option></select>@endif<button class="rounded-xl bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900">Filtrar</button></form>
                    @endif

                    @if (in_array($currentStep['slug'], ['memoria-ram', 'almacenamiento'], true) && ($quantityProduct = $selected->get($currentStep['slug'])))
                        @php($currentQuantity = $quantities[$currentStep['slug']] ?? 1) @php($maximumQuantity = $selectedQuantityLimit)
                        <div class="mt-5 rounded-2xl border border-blue-300 bg-blue-50 p-5 dark:border-blue-800 dark:bg-blue-950"><div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"><div><p class="text-xs font-bold uppercase tracking-wide text-blue-700">Cantidad seleccionada</p><h3 class="mt-1 font-semibold">{{ $quantityProduct->nombre }}</h3><p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">{{ $currentStep['slug'] === 'memoria-ram' ? "La placa permite hasta {$maximumQuantity} módulo(s) de esta capacidad." : 'Puedes instalar como máximo 2 unidades de almacenamiento.' }}</p></div><div class="flex items-center gap-3">
                            <form method="POST" action="{{ route('pc-builder.quantity', $currentStep['slug']) }}">@csrf @method('PATCH')<input type="hidden" name="quantity" value="{{ max(1, $currentQuantity - 1) }}"><button class="flex h-10 w-10 items-center justify-center rounded-xl border border-blue-200 bg-white text-xl font-bold disabled:opacity-40" @disabled($currentQuantity <= 1)>−</button></form>
                            <strong class="w-8 text-center text-xl">{{ $currentQuantity }}</strong>
                            <form method="POST" action="{{ route('pc-builder.quantity', $currentStep['slug']) }}">@csrf @method('PATCH')<input type="hidden" name="quantity" value="{{ min($maximumQuantity, $currentQuantity + 1) }}"><button class="flex h-10 w-10 items-center justify-center rounded-xl border border-blue-200 bg-white text-xl font-bold disabled:opacity-40" @disabled($currentQuantity >= $maximumQuantity)>+</button></form>
                        </div></div></div>
                    @endif

                    @if ($currentStep['slug'] === 'monitor' && ! $selected->has('monitor'))
                        <a href="{{ route('pc-builder.index', ['resumen' => 1]) }}" class="mt-5 flex items-center justify-between rounded-2xl border border-blue-200 bg-blue-50 p-5 font-semibold text-blue-800 hover:border-blue-400"><span><small class="block font-normal text-blue-600">Opción rápida</small>Continuar sin monitor</span><span>→</span></a>
                    @endif

                    @if ($options->isEmpty())
                        <div class="mt-5 rounded-2xl border border-dashed border-zinc-300 bg-white p-8 text-center dark:border-zinc-700 dark:bg-zinc-900"><h3 class="font-semibold">No hay opciones compatibles disponibles</h3><p class="mt-2 text-sm text-zinc-500">Regresa a un paso anterior para cambiar la selección o solicita ayuda al personal.</p></div>
                    @else
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            @foreach ($options as $product)
                                <article @class(['rounded-2xl border bg-white p-4 shadow-sm dark:bg-zinc-900', 'border-blue-500 ring-2 ring-blue-100 dark:ring-blue-950' => $selected->get($currentStep['slug'])?->id === $product->id, 'border-zinc-200 dark:border-zinc-800' => $selected->get($currentStep['slug'])?->id !== $product->id])>
                                    @if ($product->imageSource())<img src="{{ $product->imageSource() }}" alt="{{ $product->nombre }}" class="h-32 w-full rounded-xl bg-white object-contain p-3" loading="lazy">@else<div class="flex h-32 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-900 text-4xl text-white">◈</div>@endif
                                    <p class="mt-3 font-mono text-xs text-zinc-400">{{ $product->sku }}</p><h3 class="mt-1 min-h-12 font-semibold">{{ $product->nombre }}</h3>
                                    <div class="mt-2 flex flex-wrap gap-1 text-xs text-zinc-500">
                                        @if ($product->socket)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">Sockets: {{ $product->socket }}</span>@endif
                                        @if ($product->tipo_ram)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">{{ $product->tipo_ram }}</span>@endif
                                        @if ($product->formato)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">{{ $product->formato }}</span>@endif
                                        @if ($product->potencia_w)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">{{ $product->potencia_w }} W</span>@endif
                                        @if ($product->certificacion_fuente)<span class="rounded bg-amber-50 px-2 py-1 font-medium text-amber-700">{{ $product->certificacion_fuente }}</span>@endif
                                        @if ($product->capacidad_gb)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">{{ $product->capacidad_gb }} GB {{ $product->tipo_almacenamiento }}</span>@endif
                                        @if ($product->vram_gb)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">{{ $product->vram_gb }} GB VRAM</span>@endif
                                        @if ($product->pantalla_pulgadas)<span class="rounded bg-zinc-100 px-2 py-1 dark:bg-zinc-800">{{ $product->pantalla_pulgadas }}″ · {{ $product->frecuencia_monitor_hz }} Hz</span>@endif
                                        @if ($product->tipo_refrigeracion)
                                            <span class="rounded bg-blue-50 px-2 py-1 font-medium text-blue-700">
                                                {{ $product->tipo_refrigeracion === 'liquida' ? 'Líquida' : 'Por aire' }}
                                                @if ($product->tamano_radiador_mm) · {{ $product->tamano_radiador_mm }} mm @endif
                                            </span>
                                        @endif
                                        @if ($currentStep['slug'] === 'procesador')<span class="rounded px-2 py-1 {{ $product->incluye_cooler ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $product->incluye_cooler ? 'Incluye cooler' : 'Requiere cooler' }}</span>@endif
                                    </div>
                                    <div class="mt-4">@if($product->isOnSale())<p class="text-xs text-zinc-400 line-through">${{ number_format((float) $product->precio, 2) }} <span class="ml-1 font-bold text-orange-600 no-underline">-{{ number_format((float) $product->discount_percent, 0) }}%</span></p>@endif<div class="flex items-center justify-between"><span class="text-xl font-bold {{ $product->isOnSale() ? 'text-orange-600' : 'text-blue-600' }}">${{ number_format($product->cashPrice(), 2) }}</span><span class="text-xs text-emerald-600">Stock {{ $product->stock }}</span></div><p class="mt-1 text-xs text-zinc-500">Efectivo/transferencia · Tarjeta ${{ number_format($product->cardPrice(), 2) }}</p></div>
                                    <form method="POST" action="{{ route('pc-builder.select', $product) }}" class="mt-4">@csrf<input type="hidden" name="step" value="{{ $currentStep['slug'] }}"><button class="w-full rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">{{ $selected->get($currentStep['slug'])?->id === $product->id ? 'Seleccionado' : 'Seleccionar' }}</button></form>
                                </article>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-6 flex items-center justify-between gap-3 border-t border-zinc-200 pt-5 dark:border-zinc-800">
                        @if ($currentNumber > 1)<a href="{{ route('pc-builder.index', ['paso' => $currentNumber - 1]) }}" class="rounded-xl border border-zinc-300 bg-white px-5 py-3 text-sm font-semibold hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-900">← Atrás</a>@else<span></span>@endif
                        @if ($selected->has($currentStep['slug']) || ! $currentStep['required'])<a href="{{ $currentNumber === count($steps) ? route('pc-builder.index', ['resumen' => 1]) : route('pc-builder.index', ['paso' => $currentNumber + 1]) }}" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">Siguiente →</a>@endif
                    </div>
                @endif
            </section>

            <aside class="h-fit rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 lg:sticky lg:top-5">
                <div class="flex items-center justify-between"><h2 class="font-bold">{{ $showSummary ? 'Total de la configuración' : 'Tu configuración' }}</h2>@if($selected->isNotEmpty() && ! $showSummary)<form method="POST" action="{{ route('pc-builder.clear') }}">@csrf @method('DELETE')<button class="text-xs font-medium text-red-600">Limpiar todo</button></form>@endif</div>
                @if (! $showSummary)
                    @if($usesIncludedCooler)<div class="mt-4 rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800">✓ Se usará el cooler incluido con el procesador.</div>@endif
                    <div class="mt-4 space-y-3">@forelse($selected as $slug => $product)<div class="rounded-xl bg-zinc-50 p-3 dark:bg-zinc-800"><div class="flex justify-between gap-3"><div class="min-w-0"><p class="text-xs font-medium uppercase text-zinc-400">{{ $product->category->name }}</p><p class="truncate text-sm font-semibold">{{ $product->nombre }}</p><p class="mt-1 text-sm text-blue-600">{{ $quantities[$slug] ?? 1 }} × ${{ number_format($product->cashPrice(), 2) }}</p></div><form method="POST" action="{{ route('pc-builder.remove', $slug) }}">@csrf @method('DELETE')<button class="text-sm text-red-500" aria-label="Quitar {{ $product->nombre }}">×</button></form></div></div>@empty<p class="rounded-xl border border-dashed border-zinc-300 p-4 text-center text-sm text-zinc-500 dark:border-zinc-700">Aún no has seleccionado componentes.</p>@endforelse</div>
                @endif
                <div class="mt-5 space-y-3 border-t border-zinc-200 pt-5 dark:border-zinc-700"><div><span class="text-sm font-semibold">Efectivo o transferencia</span><p class="text-3xl font-bold text-blue-600">${{ number_format($total, 2) }}</p></div><div class="rounded-xl bg-zinc-50 p-3 dark:bg-zinc-800"><span class="text-sm">Tarjeta — pago demo</span><p class="text-xl font-semibold">${{ number_format($total * 1.17, 2) }}</p><small class="text-zinc-500">Incluye impuestos e intereses.</small></div></div>
                @if ($showSummary)
                    <div class="mt-5 grid gap-3"><a href="{{ route('pc-builder.index', ['paso' => count($steps)]) }}" class="rounded-xl border border-blue-300 px-4 py-3 text-center text-sm font-semibold text-blue-700">← Atrás</a><form method="POST" action="{{ route('pc-builder.cart') }}">@csrf<button class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-700">Agregar al carrito</button></form><form method="POST" action="{{ route('pc-builder.clear') }}">@csrf @method('DELETE')<button class="w-full px-4 py-2 text-sm font-medium text-red-600">Limpiar todo</button></form></div>
                @elseif (! $complete)
                    <p class="mt-5 rounded-xl bg-amber-50 p-3 text-xs leading-relaxed text-amber-800">Completa los componentes obligatorios para ver el resumen final.</p>
                @endif
            </aside>
        </div>
    </main>
    <x-store-footer />
</body>
</html>
