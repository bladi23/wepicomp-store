<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isEmployee();
    }

    public function rules(): array
    {
        $categorySlug = Category::query()->whereKey($this->input('category_id'))->value('slug');
        $requiredFor = fn (array $categories) => Rule::requiredIf(in_array($categorySlug, $categories, true));

        return [
            'category_id' => ['required', Rule::exists('categories', 'id')->where('active', true)],
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($this->route('product'))],
            'brand' => ['nullable', 'string', 'max:80'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'precio' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:90'],
            'promotion_starts_at' => ['nullable', 'date'],
            'promotion_ends_at' => ['nullable', 'date', Rule::when($this->filled('promotion_starts_at'), ['after_or_equal:promotion_starts_at'])],
            'stock' => ['required', 'integer', 'min:0', 'max:999999'],
            'socket' => [$requiredFor(['procesador', 'placa-madre', 'refrigeracion']), 'nullable', 'string', 'max:50'],
            'tipo_ram' => [$requiredFor(['placa-madre', 'memoria-ram']), 'nullable', Rule::in(['DDR4', 'DDR5'])],
            'ram_slots' => [$requiredFor(['placa-madre']), 'nullable', 'integer', Rule::in([2, 4, 8])],
            'ram_max_capacity_gb' => [$requiredFor(['placa-madre']), 'nullable', 'integer', 'min:1', 'max:2048'],
            'ram_module_capacity_gb' => [$requiredFor(['memoria-ram']), 'nullable', 'integer', 'min:1', 'max:512'],
            'formato' => [$requiredFor(['placa-madre', 'gabinete']), 'nullable', 'string', 'max:50'],
            'potencia_w' => [$requiredFor(['fuente-poder']), 'nullable', 'integer', 'min:1', 'max:5000'],
            'certificacion_fuente' => [$requiredFor(['fuente-poder']), 'nullable', Rule::in(['Sin certificación', '80 PLUS White', '80 PLUS Bronze', '80 PLUS Silver', '80 PLUS Gold', '80 PLUS Platinum', '80 PLUS Titanium'])],
            'modularidad_fuente' => [$requiredFor(['fuente-poder']), 'nullable', Rule::in(['No modular', 'Semimodular', 'Modular'])],
            'potencia_recomendada_w' => [$requiredFor(['tarjeta-grafica']), 'nullable', 'integer', 'min:1', 'max:5000'],
            'incluye_cooler' => ['nullable', 'boolean'],
            'cooler_incluido' => ['nullable', 'string', 'max:150'],
            'tipo_refrigeracion' => [$requiredFor(['refrigeracion']), 'nullable', Rule::in(['aire', 'liquida'])],
            'tamano_radiador_mm' => [Rule::requiredIf($categorySlug === 'refrigeracion' && $this->input('tipo_refrigeracion') === 'liquida'), 'nullable', 'integer', Rule::in([120, 240, 280, 360, 420])],
            'capacidad_gb' => [$requiredFor(['almacenamiento']), 'nullable', 'integer', 'min:1', 'max:100000'],
            'tipo_almacenamiento' => [$requiredFor(['almacenamiento']), 'nullable', Rule::in(['SSD', 'HDD'])],
            'interfaz' => [$requiredFor(['almacenamiento']), 'nullable', 'string', 'max:60'],
            'frecuencia_mhz' => [$requiredFor(['memoria-ram']), 'nullable', 'integer', 'min:1', 'max:20000'],
            'nucleos' => ['nullable', 'integer', 'min:1', 'max:512'],
            'frecuencia_base_ghz' => ['nullable', 'numeric', 'min:0.1', 'max:20'],
            'graficos_integrados' => ['nullable', 'boolean'],
            'vram_gb' => [$requiredFor(['tarjeta-grafica']), 'nullable', 'integer', 'min:1', 'max:512'],
            'pantalla_pulgadas' => [$requiredFor(['monitor']), 'nullable', 'numeric', 'min:5', 'max:200'],
            'resolucion' => [$requiredFor(['monitor']), 'nullable', 'string', 'max:40'],
            'frecuencia_monitor_hz' => [$requiredFor(['monitor']), 'nullable', 'integer', 'min:20', 'max:1000'],
            'especificaciones_adicionales' => ['nullable', 'string', 'max:3000'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'activo' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'socket.required' => 'El socket es obligatorio para esta categoría.',
            'tipo_ram.required' => 'El tipo de RAM es obligatorio para esta categoría.',
            'ram_slots.required' => 'Indica cuántos slots de RAM tiene la placa madre.',
            'ram_max_capacity_gb.required' => 'Indica la capacidad máxima de RAM de la placa madre.',
            'ram_module_capacity_gb.required' => 'Indica la capacidad del módulo de memoria.',
            'formato.required' => 'El formato es obligatorio para esta categoría.',
            'potencia_w.required' => 'Indica la potencia de la fuente.',
            'certificacion_fuente.required' => 'Selecciona la certificación de la fuente.',
            'modularidad_fuente.required' => 'Selecciona la modularidad de la fuente.',
            'potencia_recomendada_w.required' => 'Indica la potencia recomendada para la tarjeta gráfica.',
            'tipo_refrigeracion.required' => 'Selecciona el tipo de refrigeración.',
            'tamano_radiador_mm.required' => 'Selecciona el tamaño del radiador.',
            'capacidad_gb.required' => 'Indica la capacidad de almacenamiento.',
            'tipo_almacenamiento.required' => 'Selecciona el tipo de almacenamiento.',
            'interfaz.required' => 'Indica la interfaz de almacenamiento.',
            'frecuencia_mhz.required' => 'Indica la frecuencia de la memoria RAM.',
            'vram_gb.required' => 'Indica la memoria VRAM de la tarjeta gráfica.',
            'pantalla_pulgadas.required' => 'Indica el tamaño del monitor.',
            'resolucion.required' => 'Indica la resolución del monitor.',
            'frecuencia_monitor_hz.required' => 'Indica la frecuencia del monitor.',
            'tipo_ram.in' => 'Selecciona DDR4 o DDR5.',
            'certificacion_fuente.in' => 'Selecciona una certificación válida.',
            'modularidad_fuente.in' => 'Selecciona el tipo de modularidad de la fuente.',
        ];
    }
}
