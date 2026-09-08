<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_an_active_verified_administrator(): void
    {
        $this->artisan('wepicomp:create-admin', [
            'email' => 'admin@wepicomp.test',
            '--name' => 'Administrador WepiComp',
            '--employee-code' => 'ADM-001',
            '--password' => 'password',
        ])->assertSuccessful();

        $admin = User::where('email', 'admin@wepicomp.test')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->is_active);
        $this->assertNotNull($admin->email_verified_at);
        $this->assertSame('ADM-001', $admin->employee_code);
    }
}
