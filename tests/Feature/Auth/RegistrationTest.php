<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
        $customer = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertTrue($customer->isCustomer());
        $this->assertNull($customer->email_verified_at);
    }

    public function test_public_registration_remains_available_for_customers(): void
    {
        User::factory()->admin()->create();

        $response = $this->post(route('register.store'), [
            'name' => 'Second User',
            'email' => 'second@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasNoErrors();

        $customer = User::where('email', 'second@example.com')->firstOrFail();

        $this->assertTrue($customer->isCustomer());
        $this->assertFalse($customer->isAdmin());
    }

    public function test_duplicate_email_displays_a_clear_message_in_spanish(): void
    {
        User::factory()->create(['email' => 'cliente@example.com']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Cliente repetido',
            'email' => 'cliente@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'email' => 'Este correo electrónico ya está registrado. Inicia sesión con tu cuenta.',
            ]);
    }

    public function test_short_password_displays_a_clear_message_in_spanish(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Cliente de prueba',
            'email' => 'cliente@example.com',
            'password' => '1234',
            'password_confirmation' => '1234',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'password' => 'La contraseña debe tener al menos 8 caracteres.',
            ]);
    }

    public function test_password_confirmation_displays_a_clear_message_in_spanish(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Cliente de prueba',
            'email' => 'cliente@example.com',
            'password' => 'password',
            'password_confirmation' => 'otra-clave',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'password' => 'La confirmación de la contraseña no coincide.',
            ]);
    }
}
