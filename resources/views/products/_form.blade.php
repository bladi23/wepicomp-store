@if ($errors->any())<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ $errors->first() }}</div>@endif
<div class="grid gap-5 md:grid-cols-2">
    <flux:input name="sku" label="SKU" :value="old('sku', $product->sku)" placeholder="WEP-00001" required />
    <flux:select name="category_id" label="Categoría" required><option value="">Selecciona una categoría</option>@foreach ($categories as $category)<option value="{{ $category->id }}" data-category-slug="{{ $category->slug }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach</flux:select>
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
    <section class="md:col-span-2 rounded-2xl border border-blue-200 bg-blue-50/60 p-5 dark:border-blue-900 dark:bg-blue-950/20">
        <h2 class="font-semibold text-blue-950 dark:text-blue-100">Características técnicas por categoría</h2>
        <p id="technical-fields-help" class="mt-1 text-sm text-blue-700 dark:text-blue-300">Selecciona una categoría para mostrar únicamente los datos que corresponden.</p>
        <div class="mt-5 grid gap-5 md:grid-cols-2">
            <div data-product-field="procesador,placa-madre,refrigeracion" data-required-for="procesador,placa-madre,refrigeracion"><flux:input name="socket" label="Socket o sockets compatibles" :value="old('socket', $product->socket)" placeholder="AM5 o AM4,AM5" /></div>
            <div data-product-field="procesador,placa-madre,memoria-ram" data-required-for="placa-madre,memoria-ram"><flux:select name="tipo_ram" label="Tipo de memoria RAM"><option value="">Selecciona</option>@foreach(['DDR4', 'DDR5'] as $ramType)<option value="{{ $ramType }}" @selected(old('tipo_ram', $product->tipo_ram) === $ramType)>{{ $ramType }}</option>@endforeach</flux:select></div>
            <div data-product-field="placa-madre" data-required-for="placa-madre"><flux:select name="ram_slots" label="Slots físicos de RAM"><option value="">Selecciona</option>@foreach([2, 4, 8] as $slots)<option value="{{ $slots }}" @selected((string) old('ram_slots', $product->ram_slots) === (string) $slots)>{{ $slots }} slots</option>@endforeach</flux:select></div>
            <div data-product-field="placa-madre" data-required-for="placa-madre"><flux:input name="ram_max_capacity_gb" label="RAM máxima (GB)" type="number" min="1" :value="old('ram_max_capacity_gb', $product->ram_max_capacity_gb)" placeholder="128" /></div>
            <div data-product-field="memoria-ram" data-required-for="memoria-ram"><flux:input name="ram_module_capacity_gb" label="Capacidad por módulo (GB)" type="number" min="1" :value="old('ram_module_capacity_gb', $product->ram_module_capacity_gb)" placeholder="16" /></div>
            <div data-product-field="memoria-ram" data-required-for="memoria-ram"><flux:input name="frecuencia_mhz" label="Frecuencia de la memoria (MHz)" type="number" min="1" :value="old('frecuencia_mhz', $product->frecuencia_mhz)" placeholder="3200" /></div>
            <div data-product-field="placa-madre,gabinete" data-required-for="placa-madre,gabinete"><flux:input name="formato" label="Formato compatible" :value="old('formato', $product->formato)" placeholder="ATX o ATX,Micro-ATX,ITX" /></div>
            <div data-product-field="fuente-poder" data-required-for="fuente-poder"><flux:input name="potencia_w" label="Potencia (W)" type="number" min="1" :value="old('potencia_w', $product->potencia_w)" placeholder="650" /></div>
            <div data-product-field="fuente-poder" data-required-for="fuente-poder"><flux:select name="certificacion_fuente" label="Certificación de eficiencia"><option value="">Selecciona</option>@foreach(['Sin certificación', '80 PLUS White', '80 PLUS Bronze', '80 PLUS Silver', '80 PLUS Gold', '80 PLUS Platinum', '80 PLUS Titanium'] as $certification)<option value="{{ $certification }}" @selected(old('certificacion_fuente', $product->certificacion_fuente) === $certification)>{{ $certification }}</option>@endforeach</flux:select></div>
            <div data-product-field="fuente-poder" data-required-for="fuente-poder"><flux:select name="modularidad_fuente" label="Modularidad"><option value="">Selecciona</option>@foreach(['No modular', 'Semimodular', 'Modular'] as $modularity)<option value="{{ $modularity }}" @selected(old('modularidad_fuente', $product->modularidad_fuente) === $modularity)>{{ $modularity }}</option>@endforeach</flux:select></div>
            <div data-product-field="tarjeta-grafica" data-required-for="tarjeta-grafica"><flux:input name="potencia_recomendada_w" label="Fuente recomendada (W)" type="number" min="1" :value="old('potencia_recomendada_w', $product->potencia_recomendada_w)" placeholder="650" /></div>
            <div data-product-field="tarjeta-grafica" data-required-for="tarjeta-grafica"><flux:input name="vram_gb" label="Memoria gráfica VRAM (GB)" type="number" min="1" :value="old('vram_gb', $product->vram_gb)" placeholder="8" /></div>
            <div data-product-field="procesador"><flux:input name="nucleos" label="Núcleos (opcional)" type="number" min="1" :value="old('nucleos', $product->nucleos)" placeholder="6" /></div>
            <div data-product-field="procesador"><flux:input name="frecuencia_base_ghz" label="Frecuencia base GHz (opcional)" type="number" min="0.1" max="20" step="0.01" :value="old('frecuencia_base_ghz', $product->frecuencia_base_ghz)" placeholder="3.80" /></div>
            <div data-product-field="procesador"><label class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-200"><input type="hidden" name="graficos_integrados" value="0"><input type="checkbox" name="graficos_integrados" value="1" @checked(old('graficos_integrados', $product->graficos_integrados)) class="rounded border-zinc-300"> Incluye gráficos integrados</label></div>
            <div data-product-field="procesador"><label class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-200"><input type="hidden" name="incluye_cooler" value="0"><input type="checkbox" name="incluye_cooler" value="1" @checked(old('incluye_cooler', $product->incluye_cooler)) class="rounded border-zinc-300"> Incluye cooler de fábrica</label></div>
            <div data-product-field="procesador"><flux:input name="cooler_incluido" label="Modelo del cooler incluido (opcional)" :value="old('cooler_incluido', $product->cooler_incluido)" placeholder="AMD Wraith Stealth" /></div>
            <div data-product-field="refrigeracion" data-required-for="refrigeracion"><flux:select name="tipo_refrigeracion" label="Tipo de refrigeración"><option value="">Selecciona</option><option value="aire" @selected(old('tipo_refrigeracion', $product->tipo_refrigeracion) === 'aire')>Aire</option><option value="liquida" @selected(old('tipo_refrigeracion', $product->tipo_refrigeracion) === 'liquida')>Líquida</option></flux:select></div>
            <div data-product-field="refrigeracion" data-liquid-cooling><flux:select name="tamano_radiador_mm" label="Tamaño del radiador"><option value="">Selecciona</option>@foreach([120, 240, 280, 360, 420] as $size)<option value="{{ $size }}" @selected((string) old('tamano_radiador_mm', $product->tamano_radiador_mm) === (string) $size)>{{ $size }} mm</option>@endforeach</flux:select></div>
            <div data-product-field="almacenamiento" data-required-for="almacenamiento"><flux:select name="tipo_almacenamiento" label="Tipo de unidad"><option value="">Selecciona</option>@foreach(['SSD', 'HDD'] as $storageType)<option value="{{ $storageType }}" @selected(old('tipo_almacenamiento', $product->tipo_almacenamiento) === $storageType)>{{ $storageType }}</option>@endforeach</flux:select></div>
            <div data-product-field="almacenamiento" data-required-for="almacenamiento"><flux:input name="capacidad_gb" label="Capacidad (GB)" type="number" min="1" :value="old('capacidad_gb', $product->capacidad_gb)" placeholder="1000" /></div>
            <div data-product-field="almacenamiento" data-required-for="almacenamiento"><flux:input name="interfaz" label="Interfaz" :value="old('interfaz', $product->interfaz)" placeholder="M.2 NVMe PCIe 4.0 o SATA III" /></div>
            <div data-product-field="monitor" data-required-for="monitor"><flux:input name="pantalla_pulgadas" label="Tamaño de pantalla (pulgadas)" type="number" min="5" max="200" step="0.1" :value="old('pantalla_pulgadas', $product->pantalla_pulgadas)" placeholder="27" /></div>
            <div data-product-field="monitor" data-required-for="monitor"><flux:input name="resolucion" label="Resolución" :value="old('resolucion', $product->resolucion)" placeholder="1920 × 1080 (Full HD)" /></div>
            <div data-product-field="monitor" data-required-for="monitor"><flux:input name="frecuencia_monitor_hz" label="Frecuencia (Hz)" type="number" min="20" max="1000" :value="old('frecuencia_monitor_hz', $product->frecuencia_monitor_hz)" placeholder="180" /></div>
        </div>
    </section>
    <div class="md:col-span-2"><flux:textarea name="especificaciones_adicionales" label="Detalles adicionales (opcional)" rows="4" placeholder="Una característica por línea. Ejemplo:&#10;Color: Blanco&#10;Garantía: 3 años&#10;Iluminación: ARGB">{{ old('especificaciones_adicionales', $product->especificaciones_adicionales) }}</flux:textarea><p class="mt-1 text-xs text-zinc-500">Úsalo para beneficios o especificaciones que no intervienen en la compatibilidad.</p></div>
    <div class="md:col-span-2"><label for="imagen" class="mb-2 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Imagen (JPG, PNG o WEBP; máximo 2 MB)</label><input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-800">@if ($product->imagen_path)<label class="mt-3 flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300"><input type="checkbox" name="remove_image" value="1"> Eliminar imagen actual</label>@endif</div>
    <label class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-200"><input type="hidden" name="activo" value="0"><input type="checkbox" name="activo" value="1" @checked(old('activo', $product->exists ? $product->activo : true)) class="rounded border-zinc-300"> Publicar en el catálogo</label>
</div>
<div class="mt-7 flex justify-end gap-3"><flux:button :href="route('products.index')" variant="ghost" wire:navigate>Cancelar</flux:button><flux:button type="submit" variant="primary">{{ $submitLabel }}</flux:button></div>
<script>
    (() => {
        const initializeProductFields = () => {
            const categorySelect = document.querySelector('select[name="category_id"]');
            if (!categorySelect || categorySelect.dataset.dynamicFieldsReady === 'true') return;
            categorySelect.dataset.dynamicFieldsReady = 'true';

            const fieldGroups = [...document.querySelectorAll('[data-product-field]')];
            const coolingType = document.querySelector('select[name="tipo_refrigeracion"]');
            const help = document.getElementById('technical-fields-help');

            const synchronize = () => {
                const selectedOption = categorySelect.options[categorySelect.selectedIndex];
                const category = selectedOption?.dataset.categorySlug || '';

                fieldGroups.forEach((group) => {
                    const categories = group.dataset.productField.split(',');
                    let visible = categories.includes(category);
                    if (group.hasAttribute('data-liquid-cooling')) {
                        visible = visible && coolingType?.value === 'liquida';
                    }
                    group.hidden = !visible;
                    group.querySelectorAll('input, select, textarea').forEach((field) => {
                        field.disabled = !visible;
                        const requiredCategories = (group.dataset.requiredFor || '').split(',').filter(Boolean);
                        field.required = visible && requiredCategories.includes(category);
                        if (group.hasAttribute('data-liquid-cooling')) field.required = visible;
                    });
                });

                if (help) {
                    help.textContent = category
                        ? `Mostrando únicamente las características correspondientes a ${selectedOption.text}. Los campos marcados son obligatorios.`
                        : 'Selecciona una categoría para mostrar únicamente los datos que corresponden.';
                }
            };

            categorySelect.addEventListener('change', synchronize);
            coolingType?.addEventListener('change', synchronize);
            synchronize();
        };

        document.addEventListener('DOMContentLoaded', initializeProductFields, { once: true });
        document.addEventListener('livewire:navigated', initializeProductFields);
        initializeProductFields();
    })();
</script>
