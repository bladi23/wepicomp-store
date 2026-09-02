<x-layouts::app title="Categorías">
    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6">
        <div><p class="text-sm font-medium text-blue-600 dark:text-blue-400">Inventario</p><h1 class="mt-1 text-2xl font-semibold text-zinc-950 dark:text-white">Categorías</h1><p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Organiza los productos del catálogo.</p></div>
        @if (session('status'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ $errors->first() }}</div>@endif
        <div class="grid items-start gap-6 lg:grid-cols-[360px_1fr]">
            <section class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Nueva categoría</h2>
                <form method="POST" action="{{ route('categories.store') }}" class="mt-5 space-y-4">@csrf<flux:input name="name" label="Nombre" :value="old('name')" required /><flux:textarea name="description" label="Descripción" rows="3">{{ old('description') }}</flux:textarea><label class="flex items-center gap-2 text-sm"><input type="hidden" name="active" value="0"><input type="checkbox" name="active" value="1" checked> Activa</label><flux:button type="submit" variant="primary" class="w-full">Crear categoría</flux:button></form>
            </section>
            <section class="space-y-4">
                @forelse ($categories as $category)
                    <form method="POST" action="{{ route('categories.update', $category) }}" class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">@csrf @method('PUT')
                        <div class="grid gap-4 md:grid-cols-[1fr_2fr_auto] md:items-end"><flux:input name="name" label="Nombre" :value="$category->name" required /><flux:input name="description" label="Descripción" :value="$category->description" /><label class="flex h-10 items-center gap-2 text-sm"><input type="hidden" name="active" value="0"><input type="checkbox" name="active" value="1" @checked($category->active)> Activa</label></div>
                        <div class="mt-4 flex items-center justify-between"><span class="text-sm text-zinc-500">{{ $category->products_count }} productos · {{ $category->slug }}</span><div class="flex gap-2"><flux:button type="submit" size="sm" variant="primary">Guardar</flux:button>@if ($category->products_count === 0)<flux:button type="submit" size="sm" variant="danger" form="delete-category-{{ $category->id }}">Eliminar</flux:button>@endif</div></div>
                    </form>
                    @if ($category->products_count === 0)<form id="delete-category-{{ $category->id }}" method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('¿Eliminar esta categoría?')">@csrf @method('DELETE')</form>@endif
                @empty
                    <div class="rounded-2xl border border-dashed border-zinc-300 p-8 text-center text-zinc-500 dark:border-zinc-700">Todavía no hay categorías.</div>
                @endforelse
            </section>
        </div>
    </div>
</x-layouts::app>
