@if ($errors->any())<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ $errors->first() }}</div>@endif
<div class="grid gap-5 md:grid-cols-2">
    <flux:input name="sku" label="SKU" :value="old('sku', $product->sku)" placeholder="WEP-00001" required />
    <flux:select name="category_id" label="Categoría" required><option value="">Selecciona una categoría</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach</flux:select>
    <flux:input name="brand" label="Marca" :value="old('brand', $product->brand)" placeholder="ASUS, Cougar, DeepCool..." />
    <div class="md:col-span-2"><flux:input name="nombre" label="Nombre" :value="old('nombre', $product->nombre)" required /></div>
    <div class="md:col-span-2"><flux:textarea name="descripcion" label="Descripción" rows="3">{{ old('descripcion', $product->descripcion) }}</flux:textarea></div>
    <flux:input name="precio" label="Precio efectivo o transferencia" type="number" min="0" step="0.01" :value="old('precio', $product->precio)" required />
    <flux:input name="stock" label="Stock" type="number" min="0" step="1" :value="old('stock', $product->stock ?? 0)" required />
    <div class="md:col-span-2 rounded-2xl border border-orange-200 bg-orange-50 p-5 dark:border-orange-900 dark:bg-orange-950/30">
        <h2 class="font-semibold text-orange-900 dark:text-orange-200">Promoción del producto</h2>
        <p class="mt-1 text-sm text-orange-700 dark:text-orange-300">Coloca 0 para precio normal. Las fechas son opcionales; sin fechas, el descuento permanece activo hasta que lo cambies.</p>
        <div class="mt-4 grid gap-5 md:grid-cols-3">
            <flux:input name="discount_percent" label="Descuento (%)" type="number" min="0" max="90" step="0.01" :value="old('discount_percent', $product->discount_percent ?? 0)" />
            <flux:input name="promotion_starts_at" label="Inicio de promoción" type="datetime-local" :value="old('promotion_starts_at', $product->promotion_starts_at?->format('Y-m-d\TH:i'))" />
            <flux:input name="promotion_ends_at" label="Fin de promoción" type="datetime-local" :value="old('promotion_ends_at', $product->promotion_ends_at?->format('Y-m-d\TH:i'))" />
        </div>
    </div>
    <flux:input name="socket" label="Socket (opcional)" :value="old('socket', $product->socket)" placeholder="AM5" />
    <flux:input name="tipo_ram" label="Tipo de RAM (opcional)" :value="old('tipo_ram', $product->tipo_ram)" placeholder="DDR5" />
    <flux:select name="ram_slots" label="Slots de RAM (placas madre)"><option value="">No aplica</option>@foreach([2, 4, 8] as $slots)<option value="{{ $slots }}" @selected((string) old('ram_slots', $product->ram_slots) === (string) $slots)>{{ $slots }} slots</option>@endforeach</flux:select>
    <flux:input name="ram_max_capacity_gb" label="RAM máxima en GB (placas madre)" type="number" min="1" :value="old('ram_max_capacity_gb', $product->ram_max_capacity_gb)" placeholder="128" />
    <flux:input name="ram_module_capacity_gb" label="Capacidad del módulo en GB (memorias)" type="number" min="1" :value="old('ram_module_capacity_gb', $product->ram_module_capacity_gb)" placeholder="16" />
    <flux:input name="formato" label="Formato (opcional)" :value="old('formato', $product->formato)" placeholder="ATX" />
    <flux:input name="potencia_w" label="Potencia en watts (fuentes)" type="number" min="0" :value="old('potencia_w', $product->potencia_w)" placeholder="750" />
    <flux:input name="potencia_recomendada_w" label="Fuente recomendada en watts (gráficas)" type="number" min="0" :value="old('potencia_recomendada_w', $product->potencia_recomendada_w)" placeholder="650" />
    <label class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-200"><input type="hidden" name="incluye_cooler" value="0"><input type="checkbox" name="incluye_cooler" value="1" @checked(old('incluye_cooler', $product->incluye_cooler)) class="rounded border-zinc-300"> El procesador incluye cooler de fábrica</label>
    <flux:input name="cooler_incluido" label="Cooler incluido (procesadores)" :value="old('cooler_incluido', $product->cooler_incluido)" placeholder="AMD Wraith Stealth" />
    <flux:select name="tipo_refrigeracion" label="Tipo de refrigeración"><option value="">No aplica</option><option value="aire" @selected(old('tipo_refrigeracion', $product->tipo_refrigeracion) === 'aire')>Aire</option><option value="liquida" @selected(old('tipo_refrigeracion', $product->tipo_refrigeracion) === 'liquida')>Líquida</option></flux:select>
    <flux:select name="tamano_radiador_mm" label="Tamaño del radiador"><option value="">No aplica</option>@foreach([120, 240, 280, 360, 420] as $size)<option value="{{ $size }}" @selected((string) old('tamano_radiador_mm', $product->tamano_radiador_mm) === (string) $size)>{{ $size }} mm</option>@endforeach</flux:select>
    <div class="md:col-span-2"><label for="imagen" class="mb-2 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Imagen (JPG, PNG o WEBP; máximo 2 MB)</label><input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800">@if ($product->imagen_path)<label class="mt-3 flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300"><input type="checkbox" name="remove_image" value="1"> Eliminar imagen actual</label>@endif</div>
    <label class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-200"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" @checked(old('activo', $product->exists ? $product->activo : true)) class="rounded border-zinc-300"> Publicar en el catálogo</label>
</div>
<div class="mt-7 flex justify-end gap-3"><flux:button :href="route('products.index')" variant="ghost" wire:navigate>Cancelar</flux:button><flux:button type="submit" variant="primary">{{ $submitLabel }}</flux:button></div>
