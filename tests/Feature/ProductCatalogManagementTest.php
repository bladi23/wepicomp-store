<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_only_published_catalog_content(): void
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $hiddenCategory = Category::create(['name' => 'Categoría privada', 'slug' => 'privada', 'active' => false]);
        $this->product($category, ['nombre' => 'Producto publicado', 'sku' => 'CPU-HOME-1']);
        $this->product($category, ['nombre' => 'Producto oculto', 'sku' => 'CPU-HOME-2', 'activo' => false]);
        $this->product($hiddenCategory, ['nombre' => 'Producto privado', 'sku' => 'CPU-HOME-3']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Transformando tu mundo con tecnología innovadora')
            ->assertSee('099 100 4204')
            ->assertSee('wepicomp@hotmail.com')
            ->assertSee('Av. Esmeraldas')
            ->assertSee('Producto publicado')
            ->assertSee('Procesadores')
            ->assertDontSee('Producto oculto')
            ->assertDontSee('Producto privado')
            ->assertDontSee('Categoría privada');
    }

    public function test_public_catalog_only_shows_active_products_from_active_categories(): void
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $hiddenCategory = Category::create(['name' => 'Oculta', 'slug' => 'oculta', 'active' => false]);
        $this->product($category, ['nombre' => 'Ryzen visible', 'sku' => 'CPU-001']);
        $this->product($category, ['nombre' => 'Producto oculto', 'sku' => 'CPU-002', 'activo' => false]);
        $this->product($hiddenCategory, ['nombre' => 'Categoría oculta', 'sku' => 'CPU-003']);

        $this->get(route('catalogo'))->assertOk()->assertSee('Ryzen visible')->assertDontSee('Producto oculto')->assertDontSee('Categoría oculta');
    }

    public function test_catalog_displays_a_bundled_product_image(): void
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $this->product($category, ['imagen_url' => 'images/products/amd-ryzen-5-5600gt.png']);

        $this->get(route('catalogo'))
            ->assertOk()
            ->assertSee(asset('images/products/amd-ryzen-5-5600gt.png'));
    }

    public function test_catalog_can_search_filter_sort_and_paginate_products(): void
    {
        $processors = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $memory = Category::create(['name' => 'Memorias', 'slug' => 'memorias', 'active' => true]);
        $this->product($processors, ['nombre' => 'Ryzen económico', 'sku' => 'CPU-100', 'precio' => 150]);
        $this->product($processors, ['nombre' => 'Ryzen potente', 'sku' => 'CPU-200', 'precio' => 450]);
        $this->product($memory, ['nombre' => 'Memoria DDR5', 'sku' => 'RAM-100', 'precio' => 90]);

        $response = $this->get(route('catalogo', [
            'buscar' => 'Ryzen',
            'categoria' => $processors->id,
            'orden' => 'precio_desc',
        ]));

        $response->assertOk()
            ->assertSeeInOrder(['Ryzen potente', 'Ryzen económico'])
            ->assertDontSee('Memoria DDR5')
            ->assertViewHas('productos', fn ($products) => $products->total() === 2);
    }

    public function test_brand_banner_links_to_a_filtered_catalog(): void
    {
        $category = Category::create(['name' => 'Gráficas', 'slug' => 'graficas', 'active' => true]);
        $this->product($category, ['nombre' => 'ASUS RTX', 'sku' => 'ASUS-1', 'brand' => 'ASUS']);
        $this->product($category, ['nombre' => 'DeepCool Case', 'sku' => 'DEEP-1', 'brand' => 'DeepCool']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Marcas aliadas')
            ->assertSee('ASUS')
            ->assertSee('Cougar')
            ->assertSee('setInterval(() => show((current + 1) % slides.length), 3000)', false);

        $this->get(route('catalogo', ['marca' => 'ASUS']))
            ->assertOk()
            ->assertSee('Marca: ASUS')
            ->assertSee('ASUS RTX')
            ->assertDontSee('DeepCool Case');
    }

    public function test_home_only_displays_current_promotions(): void
    {
        $category = Category::create(['name' => 'Periféricos', 'slug' => 'perifericos', 'active' => true]);
        $this->product($category, ['nombre' => 'Mouse en oferta', 'sku' => 'SALE-1', 'precio' => 100, 'discount_percent' => 20]);
        $this->product($category, ['nombre' => 'Oferta vencida', 'sku' => 'SALE-2', 'discount_percent' => 25, 'promotion_ends_at' => now()->subDay()]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Ofertas del mes')
            ->assertSee('Mouse en oferta')
            ->assertSee('$80.00')
            ->assertViewHas('ofertas', fn ($offers) => $offers->pluck('sku')->all() === ['SALE-1']);
    }

    public function test_catalog_searches_by_sku_and_description(): void
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $this->product($category, ['nombre' => 'Producto especial', 'sku' => 'ABC-987', 'descripcion' => 'Ideal para edición profesional']);

        $this->get(route('catalogo', ['buscar' => 'ABC-987']))->assertOk()->assertSee('Producto especial');
        $this->get(route('catalogo', ['buscar' => 'edición profesional']))->assertOk()->assertSee('Producto especial');
    }

    public function test_public_product_detail_only_allows_published_products(): void
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $visible = $this->product($category, ['nombre' => 'Ryzen visible', 'sku' => 'CPU-100']);
        $hidden = $this->product($category, ['nombre' => 'Ryzen oculto', 'sku' => 'CPU-200', 'activo' => false]);

        $this->get(route('catalogo.show', $visible))->assertOk()->assertSee('Ryzen visible')->assertSee('Disponible: 10 unidades');
        $this->get(route('catalogo.show', $hidden))->assertNotFound();
    }

    public function test_admin_and_employee_can_open_product_management_but_customer_cannot(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get(route('products.index'))->assertOk();
        $this->actingAs(User::factory()->employee()->create())->get(route('products.index'))->assertOk();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_CUSTOMER]))->get(route('products.index'))->assertForbidden();
    }

    public function test_staff_can_create_a_product_with_an_image(): void
    {
        Storage::fake('public');
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);

        $response = $this->actingAs(User::factory()->employee()->create())->post(route('products.store'), [
            'category_id' => $category->id,
            'sku' => 'CPU-100',
            'nombre' => 'Ryzen 9',
            'descripcion' => 'Procesador de alto rendimiento',
            'brand' => 'asus',
            'precio' => '599.90',
            'discount_percent' => 10,
            'stock' => 4,
            'socket' => 'AM5',
            'tipo_ram' => 'DDR5',
            'activo' => 1,
            'imagen' => UploadedFile::fake()->image('ryzen.jpg'),
        ]);

        $response->assertRedirect(route('products.index'))->assertSessionHasNoErrors();
        $product = Product::where('sku', 'CPU-100')->firstOrFail();
        Storage::disk('public')->assertExists($product->imagen_path);
        $this->assertSame($category->id, $product->category_id);
        $this->assertSame('ASUS', $product->brand);
        $this->assertEquals(10, $product->discount_percent);
        $this->assertEquals(539.91, $product->cashPrice());
    }

    public function test_power_supply_requires_its_important_specs_and_discards_unrelated_data(): void
    {
        $category = Category::create(['name' => 'Fuentes de poder', 'slug' => 'fuente-poder', 'active' => true]);
        $employee = User::factory()->employee()->create();

        $this->actingAs($employee)->post(route('products.store'), [
            'category_id' => $category->id,
            'sku' => 'PSU-INCOMPLETE',
            'nombre' => 'Fuente incompleta',
            'precio' => 100,
            'stock' => 2,
            'activo' => 1,
        ])->assertSessionHasErrors(['potencia_w', 'certificacion_fuente', 'modularidad_fuente']);

        $this->post(route('products.store'), [
            'category_id' => $category->id,
            'sku' => 'PSU-650-GOLD',
            'nombre' => 'Fuente Gigabyte 650W Gold',
            'precio' => 115,
            'stock' => 5,
            'potencia_w' => 650,
            'certificacion_fuente' => '80 PLUS Gold',
            'modularidad_fuente' => 'Modular',
            'socket' => 'AM5',
            'tipo_ram' => 'DDR5',
            'activo' => 1,
        ])->assertRedirect(route('products.index'))->assertSessionHasNoErrors();

        $product = Product::where('sku', 'PSU-650-GOLD')->firstOrFail();
        $this->assertSame(650, $product->potencia_w);
        $this->assertSame('80 PLUS Gold', $product->certificacion_fuente);
        $this->assertSame('Modular', $product->modularidad_fuente);
        $this->assertNull($product->socket);
        $this->assertNull($product->tipo_ram);
    }

    public function test_product_form_has_dynamic_controls_for_each_category(): void
    {
        Category::create(['name' => 'Fuentes de poder', 'slug' => 'fuente-poder', 'active' => true]);
        Category::create(['name' => 'Memorias RAM', 'slug' => 'memoria-ram', 'active' => true]);

        $this->actingAs(User::factory()->employee()->create())
            ->get(route('products.create'))
            ->assertOk()
            ->assertSee('data-category-slug="fuente-poder"', false)
            ->assertSee('data-product-field="fuente-poder"', false)
            ->assertSee('Certificación de eficiencia')
            ->assertSee('Capacidad por módulo');
    }

    public function test_customer_sees_power_supply_key_specifications(): void
    {
        $category = Category::create(['name' => 'Fuentes de poder', 'slug' => 'fuente-poder', 'active' => true]);
        $product = $this->product($category, [
            'sku' => 'PSU-DETAIL',
            'nombre' => 'Fuente profesional',
            'potencia_w' => 850,
            'certificacion_fuente' => '80 PLUS Gold',
            'modularidad_fuente' => 'Modular',
            'especificaciones_adicionales' => 'Ventilador silencioso de 140 mm.',
        ]);

        $this->get(route('catalogo.show', $product))
            ->assertOk()
            ->assertSee('850 W')
            ->assertSee('80 PLUS Gold')
            ->assertSee('Modular')
            ->assertSee('Ventilador silencioso de 140 mm.');
    }

    public function test_product_validation_rejects_duplicate_sku_and_negative_values(): void
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $this->product($category, ['sku' => 'CPU-001']);

        $this->actingAs(User::factory()->admin()->create())->post(route('products.store'), [
            'category_id' => $category->id,
            'sku' => 'CPU-001',
            'nombre' => 'Inválido',
            'precio' => -1,
            'stock' => -2,
            'activo' => 1,
        ])->assertSessionHasErrors(['sku', 'precio', 'stock']);
    }

    public function test_staff_can_update_and_delete_a_product(): void
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $product = $this->product($category);
        $employee = User::factory()->employee()->create();

        $this->actingAs($employee)->put(route('products.update', $product), [
            'category_id' => $category->id,
            'sku' => $product->sku,
            'nombre' => 'Nombre actualizado',
            'precio' => 410,
            'stock' => 9,
            'activo' => 1,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'nombre' => 'Nombre actualizado', 'stock' => 9]);
        $this->delete(route('products.destroy', $product))->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $this->product($category);

        $this->actingAs(User::factory()->admin()->create())->delete(route('categories.destroy', $category))->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    private function product(Category $category, array $attributes = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $category->id,
            'sku' => 'CPU-001',
            'nombre' => 'Ryzen 7',
            'precio' => 450,
            'stock' => 10,
            'categoria' => $category->slug,
            'activo' => true,
        ], $attributes));
    }
}
