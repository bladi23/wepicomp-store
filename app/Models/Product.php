<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'sku', 'nombre', 'descripcion', 'precio', 'stock',
        'categoria', 'socket', 'tipo_ram', 'formato', 'potencia_w',
        'potencia_recomendada_w', 'imagen_url', 'imagen_path', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
            'potencia_w' => 'integer',
            'potencia_recomendada_w' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
