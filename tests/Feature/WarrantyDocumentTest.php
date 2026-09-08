<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WarrantyDocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_warranty_page_works_without_a_published_document(): void
    {
        Storage::fake('public');

        $this->get(route('warranty.show'))
            ->assertOk()
            ->assertSee('Garantías y servicio postventa')
            ->assertSee('se publicará próximamente');

        $this->get(route('warranty.document'))->assertNotFound();
    }

    public function test_staff_can_publish_the_warranty_pdf(): void
    {
        Storage::fake('public');
        $employee = User::factory()->employee()->create();

        $this->actingAs($employee)
            ->post(route('warranty.admin.update'), [
                'document' => UploadedFile::fake()->create('garantias.pdf', 120, 'application/pdf'),
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        Storage::disk('public')->assertExists('documents/garantias-wepicomp.pdf');
        $this->get(route('warranty.show'))->assertOk()->assertSee('Consultar garantías en PDF');
        $this->get(route('warranty.document'))->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_customer_cannot_manage_the_warranty_document(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)->get(route('warranty.admin.edit'))->assertForbidden();
    }

    public function test_guest_must_log_in_to_manage_the_warranty_document(): void
    {
        $this->get(route('warranty.admin.edit'))->assertRedirect(route('login'));
    }
}
