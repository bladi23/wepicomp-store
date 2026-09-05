<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PcBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_builder_only_offers_motherboards_compatible_with_selected_cpu(): void
    {
        $cpu = $this->product('procesador', ['sku' => 'CPU-AM5', 'socket' => 'AM5']);
        $compatible = $this->product('placa-madre', ['sku' => 'MB-AM5', 'nombre' => 'Placa compatible', 'socket' => 'AM5']);
        $incompatible = $this->product('placa-madre', ['sku' => 'MB-INTEL', 'nombre' => 'Placa incompatible', 'socket' => 'LGA1700']);

        $this->post(route('pc-builder.select', $cpu), ['step' => 'procesador'])->assertSessionHasNoErrors();
        $this->get(route('pc-builder.index', ['paso' => 2]))
            ->assertOk()
            ->assertSee($compatible->nombre)
            ->assertDontSee($incompatible->nombre);
    }

    public function test_changing_cpu_removes_later_selections(): void
    {
        $firstCpu = $this->product('procesador', ['sku' => 'CPU-1', 'socket' => 'AM5']);
        $secondCpu = $this->product('procesador', ['sku' => 'CPU-2', 'socket' => 'LGA1700']);
        $board = $this->product('placa-madre', ['sku' => 'MB-1', 'socket' => 'AM5']);

        $this->withSession(['pc_builder' => ['procesador' => $firstCpu->id, 'placa-madre' => $board->id]])
            ->post(route('pc-builder.select', $secondCpu), ['step' => 'procesador'])
            ->assertSessionHas('pc_builder.procesador', $secondCpu->id)
            ->assertSessionMissing('pc_builder.placa-madre');
    }

    public function test_case_can_support_more_than_one_motherboard_format(): void
    {
        $cpu = $this->product('procesador', ['sku' => 'CPU-AM5', 'socket' => 'AM5']);
        $board = $this->product('placa-madre', ['sku' => 'MB-MATX', 'socket' => 'AM5', 'formato' => 'Micro-ATX']);
        $ram = $this->product('memoria-ram', ['sku' => 'RAM-DDR5']);
        $storage = $this->product('almacenamiento', ['sku' => 'SSD-NVME']);
        $gpu = $this->product('tarjeta-grafica', ['sku' => 'GPU-TEST']);
        $compatible = $this->product('gabinete', ['sku' => 'CASE-MULTI', 'nombre' => 'Gabinete compatible', 'formato' => 'ATX,Micro-ATX,ITX']);
        $incompatible = $this->product('gabinete', ['sku' => 'CASE-ATX', 'nombre' => 'Gabinete incompatible', 'formato' => 'ATX']);

        $this->withSession(['pc_builder' => [
            'procesador' => $cpu->id,
            'placa-madre' => $board->id,
            'memoria-ram' => $ram->id,
            'almacenamiento' => $storage->id,
            'tarjeta-grafica' => $gpu->id,
        ]])->get(route('pc-builder.index', ['paso' => 6]))
            ->assertOk()
            ->assertSee($compatible->nombre)
            ->assertDontSee($incompatible->nombre);
    }

    public function test_complete_compatible_build_can_be_added_to_cart(): void
    {
        $products = collect([
            'procesador' => $this->product('procesador', ['sku' => 'CPU-1', 'socket' => 'AM5', 'tipo_ram' => 'DDR5']),
            'placa-madre' => $this->product('placa-madre', ['sku' => 'MB-1', 'socket' => 'AM5', 'tipo_ram' => 'DDR5', 'formato' => 'ATX']),
            'memoria-ram' => $this->product('memoria-ram', ['sku' => 'RAM-1', 'tipo_ram' => 'DDR5']),
            'almacenamiento' => $this->product('almacenamiento', ['sku' => 'SSD-1']),
            'tarjeta-grafica' => $this->product('tarjeta-grafica', ['sku' => 'GPU-1', 'potencia_recomendada_w' => 650]),
            'gabinete' => $this->product('gabinete', ['sku' => 'CASE-1', 'formato' => 'ATX']),
            'fuente-poder' => $this->product('fuente-poder', ['sku' => 'PSU-1', 'potencia_w' => 750]),
            'refrigeracion' => $this->product('refrigeracion', ['sku' => 'COOL-1', 'socket' => 'AM5,LGA1700']),
        ]);

        $this->withSession([
            'pc_builder' => $products->map->id->all(),
            'pc_builder_quantities' => ['memoria-ram' => 2, 'almacenamiento' => 2],
        ])
            ->post(route('pc-builder.cart'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionMissing('pc_builder')
            ->assertSessionMissing('pc_builder_quantities');

        foreach ($products as $slug => $product) {
            $this->assertSame(in_array($slug, ['memoria-ram', 'almacenamiento'], true) ? 2 : 1, session('cart.'.$product->id));
        }
    }

    public function test_incomplete_build_cannot_be_added_to_cart(): void
    {
        $cpu = $this->product('procesador', ['sku' => 'CPU-1']);

        $this->withSession(['pc_builder' => ['procesador' => $cpu->id]])
            ->post(route('pc-builder.cart'))
            ->assertSessionHasErrors('builder')
            ->assertSessionMissing('cart');
    }

    public function test_cpu_with_factory_cooler_can_skip_separate_cooling(): void
    {
        $cpu = $this->product('procesador', [
            'sku' => 'CPU-COOLER',
            'socket' => 'AM5',
            'incluye_cooler' => true,
            'cooler_incluido' => 'Cooler de fábrica',
        ]);

        $this->withSession(['pc_builder' => ['procesador' => $cpu->id]])
            ->post(route('pc-builder.cooling.skip'))
            ->assertRedirect(route('pc-builder.index', ['paso' => 9]))
            ->assertSessionHas('pc_builder.refrigeracion', 0);
    }

    public function test_cpu_without_factory_cooler_cannot_skip_cooling(): void
    {
        $cpu = $this->product('procesador', ['sku' => 'CPU-NO-COOLER', 'incluye_cooler' => false]);

        $this->withSession(['pc_builder' => ['procesador' => $cpu->id]])
            ->post(route('pc-builder.cooling.skip'))
            ->assertSessionHasErrors('builder');
    }

    public function test_memory_quantity_respects_motherboard_slots_and_capacity(): void
    {
        $board = $this->product('placa-madre', [
            'sku' => 'MB-2-SLOTS',
            'ram_slots' => 2,
            'ram_max_capacity_gb' => 32,
        ]);
        $memory = $this->product('memoria-ram', [
            'sku' => 'RAM-16',
            'ram_module_capacity_gb' => 16,
        ]);

        $session = ['pc_builder' => ['placa-madre' => $board->id, 'memoria-ram' => $memory->id]];
        $this->withSession($session)
            ->patch(route('pc-builder.quantity', 'memoria-ram'), ['quantity' => 2])
            ->assertSessionHas('pc_builder_quantities.memoria-ram', 2);

        $this->withSession($session)
            ->patch(route('pc-builder.quantity', 'memoria-ram'), ['quantity' => 3])
            ->assertSessionHasErrors('builder');
    }

    public function test_memory_capacity_can_limit_quantity_before_slots_are_full(): void
    {
        $board = $this->product('placa-madre', [
            'sku' => 'MB-4-SLOTS',
            'ram_slots' => 4,
            'ram_max_capacity_gb' => 32,
        ]);
        $memory = $this->product('memoria-ram', [
            'sku' => 'RAM-16-CAP',
            'ram_module_capacity_gb' => 16,
        ]);

        $this->withSession(['pc_builder' => ['placa-madre' => $board->id, 'memoria-ram' => $memory->id]])
            ->patch(route('pc-builder.quantity', 'memoria-ram'), ['quantity' => 3])
            ->assertSessionHasErrors('builder');
    }

    public function test_storage_quantity_has_a_maximum_of_two(): void
    {
        $storage = $this->product('almacenamiento', ['sku' => 'SSD-QTY', 'stock' => 5]);
        $session = ['pc_builder' => ['almacenamiento' => $storage->id]];

        $this->withSession($session)
            ->patch(route('pc-builder.quantity', 'almacenamiento'), ['quantity' => 2])
            ->assertSessionHas('pc_builder_quantities.almacenamiento', 2);

        $this->withSession($session)
            ->patch(route('pc-builder.quantity', 'almacenamiento'), ['quantity' => 3])
            ->assertSessionHasErrors('builder');
    }

    public function test_complete_build_can_open_a_final_summary(): void
    {
        $products = collect([
            'procesador' => $this->product('procesador', ['sku' => 'CPU-SUMMARY', 'socket' => 'AM5', 'tipo_ram' => 'DDR5']),
            'placa-madre' => $this->product('placa-madre', ['sku' => 'MB-SUMMARY', 'socket' => 'AM5', 'tipo_ram' => 'DDR5', 'formato' => 'ATX']),
            'memoria-ram' => $this->product('memoria-ram', ['sku' => 'RAM-SUMMARY', 'tipo_ram' => 'DDR5']),
            'almacenamiento' => $this->product('almacenamiento', ['sku' => 'SSD-SUMMARY']),
            'tarjeta-grafica' => $this->product('tarjeta-grafica', ['sku' => 'GPU-SUMMARY', 'potencia_recomendada_w' => 650]),
            'gabinete' => $this->product('gabinete', ['sku' => 'CASE-SUMMARY', 'formato' => 'ATX']),
            'fuente-poder' => $this->product('fuente-poder', ['sku' => 'PSU-SUMMARY', 'potencia_w' => 750]),
            'refrigeracion' => $this->product('refrigeracion', ['sku' => 'COOL-SUMMARY', 'socket' => 'AM5']),
        ]);

        $this->withSession(['pc_builder' => $products->map->id->all()])
            ->get(route('pc-builder.index', ['resumen' => 1]))
            ->assertOk()
            ->assertSee('Resumen de tu build')
            ->assertSee('Agregar al carrito')
            ->assertSee('Continuar sin monitor');
    }

    private function product(string $categorySlug, array $attributes = []): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => $categorySlug],
            ['name' => str($categorySlug)->replace('-', ' ')->title(), 'active' => true],
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'sku' => strtoupper($categorySlug).'-001',
            'nombre' => 'Producto '.$category->name,
            'precio' => 100,
            'stock' => 5,
            'categoria' => $categorySlug,
            'activo' => true,
        ], $attributes));
    }
}
