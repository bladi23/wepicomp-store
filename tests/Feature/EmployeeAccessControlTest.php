<?php

namespace Tests\Feature;

use App\Models\AccessLog;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EmployeeAccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_an_employee(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('employees.store'), [
            'employee_code' => 'EMP-001',
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'role' => 'employee',
        ]);

        $response->assertSessionHasNoErrors();
        $employee = User::where('email', 'ana@example.com')->firstOrFail();

        $this->assertTrue($employee->is_active);
        $this->assertNotNull($employee->email_verified_at);
        $this->assertSame('EMP-001', $employee->employee_code);
        Notification::assertSentTo($employee, ResetPassword::class);
    }

    public function test_employee_cannot_open_employee_management(): void
    {
        $employee = User::factory()->employee()->create();

        $this->actingAs($employee)
            ->get(route('employees.index'))
            ->assertForbidden();
    }

    public function test_inactive_employee_cannot_log_in(): void
    {
        $employee = User::factory()->employee()->inactive()->create();

        $this->post(route('login.store'), [
            'email' => $employee->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_and_logout_are_recorded(): void
    {
        $employee = User::factory()->employee()->create();

        $this->post(route('login.store'), [
            'email' => $employee->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('access_logs', [
            'user_id' => $employee->id,
            'event' => 'login',
        ]);

        $this->post(route('logout'));

        $this->assertDatabaseHas('access_logs', [
            'user_id' => $employee->id,
            'event' => 'logout',
        ]);
        $this->assertSame(2, AccessLog::where('user_id', $employee->id)->count());
    }

    public function test_admin_can_deactivate_an_employee_but_not_self(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = User::factory()->employee()->create();

        $this->actingAs($admin)
            ->patch(route('employees.status', $employee), ['is_active' => false])
            ->assertSessionHasNoErrors();

        $this->assertFalse($employee->fresh()->is_active);

        $this->patch(route('employees.status', $admin), ['is_active' => false])
            ->assertSessionHasErrors('employee');

        $this->assertTrue($admin->fresh()->is_active);
    }
}
