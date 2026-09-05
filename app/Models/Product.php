<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'sku', 'brand', 'nombre', 'descripcion', 'precio', 'discount_percent',
        'promotion_starts_at', 'promotion_ends_at', 'stock',
        'categoria', 'socket', 'tipo_ram', 'ram_slots', 'ram_max_capacity_gb',
        'ram_module_capacity_gb', 'formato', 'potencia_w',
        'potencia_recomendada_w', 'incluye_cooler', 'cooler_incluido',
        'tipo_refrigeracion', 'tamano_radiador_mm', 'imagen_url', 'imagen_path', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'promotion_starts_at' => 'datetime',
            'promotion_ends_at' => 'datetime',
            'stock' => 'integer',
            'potencia_w' => 'integer',
            'potencia_recomendada_w' => 'integer',
            'ram_slots' => 'integer',
            'ram_max_capacity_gb' => 'integer',
            'ram_module_capacity_gb' => 'integer',
            'incluye_cooler' => 'boolean',
            'tamano_radiador_mm' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function cardPrice(): float
    {
        return round($this->cashPrice() * 1.17, 2);
    }

    public function cashPrice(): float
    {
        if (! $this->isOnSale()) {
            return (float) $this->precio;
        }

        return round((float) $this->precio * (1 - ((float) $this->discount_percent / 100)), 2);
    }

    public function isOnSale(): bool
    {
        if ((float) $this->discount_percent <= 0) {
            return false;
        }

        $now = now();

        return (! $this->promotion_starts_at || $this->promotion_starts_at->lte($now))
            && (! $this->promotion_ends_at || $this->promotion_ends_at->gte($now));
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query
            ->where('discount_percent', '>', 0)
            ->where(fn (Builder $query) => $query->whereNull('promotion_starts_at')->orWhere('promotion_starts_at', '<=', now()))
            ->where(fn (Builder $query) => $query->whereNull('promotion_ends_at')->orWhere('promotion_ends_at', '>=', now()));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function imageSource(): ?string
    {
        if ($this->imagen_path) {
            return Storage::disk('public')->url($this->imagen_path);
        }

        if (! $this->imagen_url) {
            return null;
        }

        if (str_starts_with($this->imagen_url, 'http://') || str_starts_with($this->imagen_url, 'https://')) {
            return $this->imagen_url;
        }

        return asset(ltrim($this->imagen_url, '/'));
    }
}
