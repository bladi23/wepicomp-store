<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateAdminCommand extends Command
{
    protected $signature = 'wepicomp:create-admin
        {email? : Correo electrónico del administrador}
        {--name= : Nombre completo}
        {--employee-code= : Código interno opcional}
        {--password= : Contraseña; omitirla para escribirla de forma segura}';

    protected $description = 'Crea de forma segura una cuenta administradora de WepiComp Store';

    public function handle(): int
    {
        $email = mb_strtolower((string) ($this->argument('email') ?: $this->ask('Correo electrónico')));
        $name = (string) ($this->option('name') ?: $this->ask('Nombre completo'));
        $employeeCode = $this->option('employee-code') ?: null;
        $password = (string) ($this->option('password') ?: $this->secret('Contraseña'));

        $validated = Validator::make([
            'email' => $email,
            'name' => $name,
            'employee_code' => $employeeCode,
            'password' => $password,
        ], [
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'name' => ['required', 'string', 'max:255'],
            'employee_code' => ['nullable', 'string', 'max:50', Rule::unique('users', 'employee_code')],
            'password' => ['required', 'string', Password::defaults()],
        ])->validate();

        User::create([
            'employee_code' => $validated['employee_code'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'email_verified_at' => now(),
            'password' => $validated['password'],
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->components->info("Administrador {$validated['email']} creado correctamente.");

        return self::SUCCESS;
    }
}
