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
        'ram_module_capacity_gb', 'capacidad_gb', 'tipo_almacenamiento', 'interfaz',
        'frecuencia_mhz', 'nucleos', 'frecuencia_base_ghz', 'graficos_integrados',
        'vram_gb', 'pantalla_pulgadas', 'resolucion', 'frecuencia_monitor_hz',
        'especificaciones_adicionales', 'formato', 'potencia_w',
        'certificacion_fuente', 'modularidad_fuente',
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
            'capacidad_gb' => 'integer',
            'frecuencia_mhz' => 'integer',
            'nucleos' => 'integer',
            'frecuencia_base_ghz' => 'decimal:2',
            'graficos_integrados' => 'boolean',
            'vram_gb' => 'integer',
            'pantalla_pulgadas' => 'decimal:1',
            'frecuencia_monitor_hz' => 'integer',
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

    public function keySpecifications(): array
    {
        $specifications = match ($this->categoria) {
            'procesador' => [
                'Socket' => $this->socket,
                'Núcleos' => $this->nucleos,
                'Frecuencia base' => $this->frecuencia_base_ghz ? $this->frecuencia_base_ghz.' GHz' : null,
                'Memoria compatible' => $this->tipo_ram,
                'Gráficos integrados' => $this->graficos_integrados === null ? null : ($this->graficos_integrados ? 'Sí' : 'No'),
                'Refrigeración de fábrica' => $this->incluye_cooler ? ($this->cooler_incluido ?: 'Incluida') : 'No incluida',
            ],
            'placa-madre' => [
                'Socket' => $this->socket,
                'Tipo de RAM' => $this->tipo_ram,
                'Slots de RAM' => $this->ram_slots,
                'RAM máxima' => $this->ram_max_capacity_gb ? $this->ram_max_capacity_gb.' GB' : null,
                'Formato' => $this->formato,
            ],
            'memoria-ram' => [
                'Tipo de RAM' => $this->tipo_ram,
                'Capacidad por módulo' => $this->ram_module_capacity_gb ? $this->ram_module_capacity_gb.' GB' : null,
                'Frecuencia' => $this->frecuencia_mhz ? $this->frecuencia_mhz.' MHz' : null,
            ],
            'almacenamiento' => [
                'Tipo' => $this->tipo_almacenamiento,
                'Capacidad' => $this->capacidad_gb ? $this->capacidad_gb.' GB' : null,
                'Interfaz' => $this->interfaz,
            ],
            'tarjeta-grafica' => [
                'Memoria gráfica' => $this->vram_gb ? $this->vram_gb.' GB' : null,
                'Fuente recomendada' => $this->potencia_recomendada_w ? $this->potencia_recomendada_w.' W' : null,
            ],
            'gabinete' => ['Formatos compatibles' => $this->formato],
            'fuente-poder' => [
                'Potencia' => $this->potencia_w ? $this->potencia_w.' W' : null,
                'Certificación' => $this->certificacion_fuente,
                'Modularidad' => $this->modularidad_fuente,
            ],
            'refrigeracion' => [
                'Tipo' => $this->tipo_refrigeracion === 'liquida' ? 'Líquida' : ($this->tipo_refrigeracion === 'aire' ? 'Por aire' : null),
                'Sockets compatibles' => $this->socket,
                'Radiador' => $this->tamano_radiador_mm ? $this->tamano_radiador_mm.' mm' : null,
            ],
            'monitor' => [
                'Tamaño' => $this->pantalla_pulgadas ? $this->pantalla_pulgadas.' pulgadas' : null,
                'Resolución' => $this->resolucion,
                'Frecuencia' => $this->frecuencia_monitor_hz ? $this->frecuencia_monitor_hz.' Hz' : null,
            ],
            default => [],
        };

        return array_filter($specifications, fn ($value) => $value !== null && $value !== '');
    }
}
