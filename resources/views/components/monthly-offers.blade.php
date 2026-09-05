@props(['products'])

<section class="bg-gradient-to-b from-orange-50 to-white py-16 dark:from-orange-950/20 dark:to-zinc-950" aria-labelledby="monthly-offers-title">
    <div class="mx-auto max-w-7xl px-5">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-orange-600">Promociones WepiComp</p>
                <h2 id="monthly-offers-title" class="mt-2 text-3xl font-bold">Ofertas del mes</h2>
                <p class="mt-2 text-sm text-zinc-500">Precios especiales por tiempo limitado y sujetos a disponibilidad.</p>
            </div>
            <a href="{{ route('catalogo', ['oferta' => 1, 'orden' => 'precio_asc']) }}" class="text-sm font-semibold text-orange-600">Ver todas las ofertas →</a>
        </div>

        @if($products->isEmpty())
            <div class="mt-7 rounded-2xl border border-dashed border-orange-300 bg-white p-8 text-center text-zinc-600 dark:bg-zinc-900">Estamos preparando nuevas promociones. Vuelve pronto para descubrirlas.</div>
        @else
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($products as $product)
                    <article class="group relative overflow-hidden rounded-2xl border border-orange-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-orange-900 dark:bg-zinc-900">
                        <span class="absolute left-3 top-3 z-10 rounded-lg bg-orange-600 px-3 py-1.5 text-xs font-black text-white shadow">-{{ number_format((float) $product->discount_percent, 0) }}%</span>
                        @if($product->imageSource())
                            <img src="{{ $product->imageSource() }}" alt="{{ $product->nombre }}" class="h-48 w-full bg-white object-contain p-5 transition group-hover:scale-105" loading="lazy">
                        @else
                            <div class="flex h-48 items-center justify-center bg-gradient-to-br from-orange-500 to-red-700 text-5xl text-white">◇</div>
                        @endif
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-2"><span class="text-xs font-bold uppercase text-orange-600">{{ $product->brand ?: 'WepiComp' }}</span><span class="text-xs text-zinc-400">{{ $product->category->name }}</span></div>
                            <h3 class="mt-3 line-clamp-2 min-h-12 font-bold"><a href="{{ route('catalogo.show', $product) }}" class="hover:text-orange-600">{{ $product->nombre }}</a></h3>
                            <div class="mt-4"><span class="text-sm text-zinc-400 line-through">${{ number_format((float) $product->precio, 2) }}</span><p class="text-2xl font-black text-orange-600">${{ number_format($product->cashPrice(), 2) }}</p><p class="text-xs text-zinc-500">Efectivo o transferencia</p></div>
                            <form method="POST" action="{{ route('cart.store', $product) }}" class="mt-4">@csrf<button type="submit" @disabled($product->stock <= 0) class="w-full rounded-xl bg-orange-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-orange-700 disabled:cursor-not-allowed disabled:bg-zinc-400">{{ $product->stock > 0 ? 'Aprovechar oferta' : 'Agotado' }}</button></form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
