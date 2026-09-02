@if ($errors->any())<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ $errors->first() }}</div>@endif
<div class="grid gap-5 md:grid-cols-2">
    <flux:input name="sku" label="SKU" :value="old('sku', $product->sku)" placeholder="WEP-00001" required />
    <flux:select name="category_id" label="Categoría" required><option value="">Selecciona una categoría</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach</flux:select>
    <div class="md:col-span-2"><flux:input name="nombre" label="Nombre" :value="old('nombre', $product->nombre)" required /></div>
    <div class="md:col-span-2"><flux:textarea name="descripcion" label="Descripción" rows="3">{{ old('descripcion', $product->descripcion) }}</flux:textarea></div>
    <flux:input name="precio" label="Precio" type="number" min="0" step="0.01" :value="old('precio', $product->precio)" required />
    <flux:input name="stock" label="Stock" type="number" min="0" step="1" :value="old('stock', $product->stock ?? 0)" required />
    <flux:input name="socket" label="Socket (opcional)" :value="old('socket', $product->socket)" placeholder="AM5" />
    <flux:input name="tipo_ram" label="Tipo de RAM (opcional)" :value="old('tipo_ram', $product->tipo_ram)" placeholder="DDR5" />
    <flux:input name="formato" label="Formato (opcional)" :value="old('formato', $product->formato)" placeholder="ATX" />
    <flux:input name="potencia_w" label="Potencia en watts (fuentes)" type="number" min="0" :value="old('potencia_w', $product->potencia_w)" placeholder="750" />
    <flux:input name="potencia_recomendada_w" label="Fuente recomendada en watts (gráficas)" type="number" min="0" :value="old('potencia_recomendada_w', $product->potencia_recomendada_w)" placeholder="650" />
    <div class="md:col-span-2"><label for="imagen" class="mb-2 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Imagen (JPG, PNG o WEBP; máximo 2 MB)</label><input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800">@if ($product->imagen_path)<label class="mt-3 flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300"><input type="checkbox" name="remove_image" value="1"> Eliminar imagen actual</label>@endif</div>
    <label class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-200"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" @checked(old('activo', $product->exists ? $product->activo : true)) class="rounded border-zinc-300"> Publicar en el catálogo</label>
</div>
<div class="mt-7 flex justify-end gap-3"><flux:button :href="route('products.index')" variant="ghost" wire:navigate>Cancelar</flux:button><flux:button type="submit" variant="primary">{{ $submitLabel }}</flux:button></div>
