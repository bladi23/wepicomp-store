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

    public function test_public_catalog_only_shows_active_products_from_active_categories(): void
    {
        $category = Category::create(['name' => 'Procesadores', 'slug' => 'procesadores', 'active' => true]);
        $hiddenCategory = Category::create(['name' => 'Oculta', 'slug' => 'oculta', 'active' => false]);
        $this->product($category, ['nombre' => 'Ryzen visible', 'sku' => 'CPU-001']);
        $this->product($category, ['nombre' => 'Producto oculto', 'sku' => 'CPU-002', 'activo' => false]);
        $this->product($hiddenCategory, ['nombre' => 'Categoría oculta', 'sku' => 'CPU-003']);

        $this->get(route('catalogo'))->assertOk()->assertSee('Ryzen visible')->assertDontSee('Producto oculto')->assertDontSee('Categoría oculta');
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
            'precio' => '599.90',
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
