<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(): View
    {
        return view('employees.index', [
            'employees' => User::query()->latest()->paginate(12, ['*'], 'employees'),
            'accessLogs' => AccessLog::query()->with('user')->latest('occurred_at')->paginate(20, ['*'], 'accesses'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code' => ['nullable', 'string', 'max:50', 'unique:users,employee_code'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_EMPLOYEE])],
        ]);

        $user = User::create([
            ...$validated,
            'password' => str()->password(32),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        Password::sendResetLink(['email' => $user->email]);

        return back()->with('status', 'Empleado creado. Se envió un enlace para establecer su contraseña.');
    }

    public function updateStatus(Request $request, User $employee): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        if ($employee->is($request->user()) && ! $validated['is_active']) {
            return back()->withErrors(['employee' => 'No puedes desactivar tu propia cuenta.']);
        }

        $employee->update(['is_active' => $validated['is_active']]);

        return back()->with('status', $employee->is_active ? 'Cuenta activada.' : 'Cuenta desactivada.');
    }

    public function sendPasswordReset(User $employee): RedirectResponse
    {
        Password::sendResetLink(['email' => $employee->email]);

        return back()->with('status', 'Se envió el enlace para restablecer la contraseña.');
    }
}
