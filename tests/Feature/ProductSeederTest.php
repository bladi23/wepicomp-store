<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_curated_inventory_is_loaded_with_real_prices_and_stock(): void
    {
        $this->seed(ProductSeeder::class);

        $this->assertSame(17, Category::query()->where('active', true)->count());
        $this->assertSame(38, Product::query()->where('activo', true)->count());

        $processor = Product::query()->where('sku', 'AMD/5-5600GT')->firstOrFail();
        $this->assertSame(9, $processor->stock);
        $this->assertSame('234.00', $processor->precio);
        $this->assertSame('AM4', $processor->socket);
        $this->assertSame('images/products/amd-ryzen-5-5600gt.png', $processor->imagen_url);

        $gpu = Product::query()->where('sku', 'TUF-RTX5080-O16G-GAMING')->firstOrFail();
        $this->assertSame(850, $gpu->potencia_recomendada_w);

        $whitePowerSupply = Product::query()->where('sku', 'GP-UD850GM PG5 ICE')->firstOrFail();
        $this->assertSame('images/products/gigabyte-ud850gm-pg5-ice.png', $whitePowerSupply->imagen_url);
        $this->assertSame(38, Product::query()->whereNotNull('imagen_url')->count());

        $motherboard = Product::query()->where('sku', 'PRIME B550M-A AC')->firstOrFail();
        $this->assertSame(4, $motherboard->ram_slots);
        $this->assertSame(128, $motherboard->ram_max_capacity_gb);

        $memory = Product::query()->where('sku', 'AD4U320016G22-SGN')->firstOrFail();
        $this->assertSame(16, $memory->ram_module_capacity_gb);
    }

    public function test_inventory_seeder_is_idempotent(): void
    {
        $this->seed(ProductSeeder::class);
        $this->seed(ProductSeeder::class);

        $this->assertSame(17, Category::query()->count());
        $this->assertSame(38, Product::query()->count());
    }
}
