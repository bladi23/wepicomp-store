<?php

namespace App\Http\Requests;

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
            'socket' => ['nullable', 'string', 'max:50'],
            'tipo_ram' => ['nullable', 'string', 'max:50'],
            'ram_slots' => ['nullable', 'integer', Rule::in([2, 4, 8])],
            'ram_max_capacity_gb' => ['nullable', 'integer', 'min:1', 'max:2048'],
            'ram_module_capacity_gb' => ['nullable', 'integer', 'min:1', 'max:512'],
            'formato' => ['nullable', 'string', 'max:50'],
            'potencia_w' => ['nullable', 'integer', 'min:0', 'max:5000'],
            'potencia_recomendada_w' => ['nullable', 'integer', 'min:0', 'max:5000'],
            'incluye_cooler' => ['nullable', 'boolean'],
            'cooler_incluido' => ['nullable', 'string', 'max:150'],
            'tipo_refrigeracion' => ['nullable', Rule::in(['aire', 'liquida'])],
            'tamano_radiador_mm' => ['nullable', 'integer', Rule::in([120, 240, 280, 360, 420])],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'activo' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }
}
