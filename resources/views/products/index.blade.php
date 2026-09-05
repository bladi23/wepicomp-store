<x-layouts::app title="Productos">
    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div><p class="text-sm font-medium text-blue-600 dark:text-blue-400">Inventario</p><h1 class="mt-1 text-2xl font-semibold text-zinc-950 dark:text-white">Productos</h1><p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Administra precios, existencias, características e imágenes.</p></div>
            <flux:button :href="route('products.create')" variant="primary" icon="plus" wire:navigate>Nuevo producto</flux:button>
        </div>
        @if (session('status'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200">{{ session('status') }}</div>@endif
        <section class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="overflow-x-auto"><table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-800/60 dark:text-zinc-400"><tr><th class="px-5 py-3">Producto</th><th class="px-5 py-3">Categoría</th><th class="px-5 py-3">Precio</th><th class="px-5 py-3">Stock</th><th class="px-5 py-3">Estado</th><th class="px-5 py-3 text-right">Acciones</th></tr></thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">@forelse ($products as $product)
                    <tr><td class="px-5 py-4"><div class="font-medium text-zinc-900 dark:text-white">{{ $product->nombre }}</div><div class="text-xs text-zinc-500">{{ $product->brand ?: 'Sin marca' }} · <span class="font-mono">{{ $product->sku }}</span></div></td><td class="px-5 py-4 text-zinc-600 dark:text-zinc-300">{{ $product->category?->name ?? 'Sin categoría' }}</td><td class="px-5 py-4"><div class="font-semibold text-zinc-900 dark:text-white">${{ number_format($product->cashPrice(), 2) }}</div>@if($product->isOnSale())<span class="mt-1 inline-flex rounded bg-orange-100 px-2 py-1 text-xs font-bold text-orange-700">-{{ number_format((float) $product->discount_percent, 0) }}%</span>@endif</td><td class="px-5 py-4"><span @class(['font-medium', 'text-red-600' => $product->stock <= 0, 'text-zinc-700 dark:text-zinc-200' => $product->stock > 0])>{{ $product->stock }}</span></td><td class="px-5 py-4"><span @class(['inline-flex rounded-full px-2.5 py-1 text-xs font-medium', 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' => $product->activo, 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300' => ! $product->activo])>{{ $product->activo ? 'Publicado' : 'Oculto' }}</span></td><td class="px-5 py-4"><div class="flex justify-end gap-2"><flux:button :href="route('products.edit', $product)" size="sm" variant="ghost" wire:navigate>Editar</flux:button><form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('¿Eliminar este producto?')">@csrf @method('DELETE')<flux:button type="submit" size="sm" variant="danger">Eliminar</flux:button></form></div></td></tr>
                @empty <tr><td colspan="6" class="px-5 py-12 text-center text-zinc-500">Todavía no hay productos registrados.</td></tr>@endforelse</tbody>
            </table></div>
            <div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-700">{{ $products->links() }}</div>
        </section>
    </div>
</x-layouts::app>
