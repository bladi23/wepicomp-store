<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductAdminController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => Product::query()->with('category')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('products.create', [
            'product' => new Product,
            'categories' => Category::query()->where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $this->productData($request->validated());

        if ($request->hasFile('imagen')) {
            $data['imagen_path'] = $request->file('imagen')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('status', 'Producto creado correctamente.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::query()->where('active', true)->orWhereKey($product->category_id)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->productData($request->validated());

        if ($request->boolean('remove_image') && $product->imagen_path) {
            Storage::disk('public')->delete($product->imagen_path);
            $data['imagen_path'] = null;
        }

        if ($request->hasFile('imagen')) {
            if ($product->imagen_path) {
                Storage::disk('public')->delete($product->imagen_path);
            }
            $data['imagen_path'] = $request->file('imagen')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('status', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->imagen_path) {
            Storage::disk('public')->delete($product->imagen_path);
        }
        $product->delete();

        return redirect()->route('products.index')->with('status', 'Producto eliminado correctamente.');
    }

    private function productData(array $validated): array
    {
        unset($validated['imagen'], $validated['remove_image']);
        $validated['activo'] = (bool) ($validated['activo'] ?? false);
        $validated['discount_percent'] = $validated['discount_percent'] ?? 0;
        $validated['brand'] = $this->canonicalBrand($validated['brand'] ?? null);
        $categorySlug = Category::findOrFail($validated['category_id'])->slug;
        $validated['categoria'] = $categorySlug;

        $technicalFields = [
            'socket', 'tipo_ram', 'ram_slots', 'ram_max_capacity_gb', 'ram_module_capacity_gb',
            'formato', 'potencia_w', 'certificacion_fuente', 'modularidad_fuente',
            'potencia_recomendada_w', 'incluye_cooler', 'cooler_incluido',
            'tipo_refrigeracion', 'tamano_radiador_mm', 'capacidad_gb',
            'tipo_almacenamiento', 'interfaz', 'frecuencia_mhz', 'nucleos',
            'frecuencia_base_ghz', 'graficos_integrados', 'vram_gb',
            'pantalla_pulgadas', 'resolucion', 'frecuencia_monitor_hz',
        ];
        $allowedFields = match ($categorySlug) {
            'procesador' => ['socket', 'tipo_ram', 'incluye_cooler', 'cooler_incluido', 'nucleos', 'frecuencia_base_ghz', 'graficos_integrados'],
            'placa-madre' => ['socket', 'tipo_ram', 'ram_slots', 'ram_max_capacity_gb', 'formato'],
            'memoria-ram' => ['tipo_ram', 'ram_module_capacity_gb', 'frecuencia_mhz'],
            'almacenamiento' => ['capacidad_gb', 'tipo_almacenamiento', 'interfaz'],
            'tarjeta-grafica' => ['potencia_recomendada_w', 'vram_gb'],
            'gabinete' => ['formato'],
            'fuente-poder' => ['potencia_w', 'certificacion_fuente', 'modularidad_fuente'],
            'refrigeracion' => ['socket', 'tipo_refrigeracion', 'tamano_radiador_mm'],
            'monitor' => ['pantalla_pulgadas', 'resolucion', 'frecuencia_monitor_hz'],
            default => [],
        };

        foreach ($technicalFields as $field) {
            if (! in_array($field, $allowedFields, true)) {
                $validated[$field] = in_array($field, ['incluye_cooler', 'graficos_integrados'], true) ? false : null;
            }
        }

        if ($categorySlug === 'procesador') {
            $validated['incluye_cooler'] = (bool) ($validated['incluye_cooler'] ?? false);
            $validated['graficos_integrados'] = (bool) ($validated['graficos_integrados'] ?? false);

            if (! $validated['incluye_cooler']) {
                $validated['cooler_incluido'] = null;
            }
        }

        if ($categorySlug === 'refrigeracion' && ($validated['tipo_refrigeracion'] ?? null) !== 'liquida') {
            $validated['tamano_radiador_mm'] = null;
        }

        return $validated;
    }

    private function canonicalBrand(?string $brand): ?string
    {
        $brand = trim((string) $brand);

        if ($brand === '') {
            return null;
        }

        foreach (['ASUS', 'AMD', 'MSI', 'ADATA', 'HP', 'XFX', 'EVGA', 'Cougar', 'DeepCool', 'Gigabyte', 'Kingston', 'Logitech', 'Lenovo', 'Razer', 'TP-Link'] as $knownBrand) {
            if (strcasecmp($brand, $knownBrand) === 0) {
                return $knownBrand;
            }
        }

        return Str::title($brand);
    }
}
