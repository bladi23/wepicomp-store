<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make(
            $input,
            [
                ...$this->profileRules(),
                'password' => $this->passwordRules(),
            ],
            [
                'name.required' => 'Ingresa tu nombre completo.',
                'name.max' => 'El nombre completo no puede superar los 255 caracteres.',
                'email.required' => 'Ingresa tu correo electrónico.',
                'email.email' => 'Ingresa un correo electrónico válido.',
                'email.max' => 'El correo electrónico no puede superar los 255 caracteres.',
                'email.unique' => 'Este correo electrónico ya está registrado. Inicia sesión con tu cuenta.',
                'password.required' => 'Ingresa una contraseña.',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
                'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            ],
        )->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);
    }
}
