<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalEmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_user_can_verify_email_in_demo_mode(): void
    {
        config(['wepicomp.local_email_verification' => true]);
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verificar correo localmente');

        $this->actingAs($user)
            ->post(route('verification.local'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_local_verification_route_is_hidden_when_disabled(): void
    {
        config(['wepicomp.local_email_verification' => false]);
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->post(route('verification.local'))->assertNotFound();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}
