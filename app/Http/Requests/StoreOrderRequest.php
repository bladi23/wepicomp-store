<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer();
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'identification_type' => ['required', Rule::in(['cedula', 'ruc'])],
            'identification_number' => ['required', 'digits_between:10,13'],
            'company' => ['nullable', 'string', 'max:150'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'parish' => ['required', 'string', 'max:100'],
            'address_line1' => ['required', 'string', 'max:200'],
            'address_line2' => ['nullable', 'string', 'max:200'],
            'address_reference' => ['required', 'string', 'max:300'],
            'recipient_name' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(['cash', 'bank_transfer', 'card_demo', 'paypal_sandbox'])],
            'promotion_code' => ['nullable', 'string', 'max:50'],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'receipt' => [Rule::requiredIf(fn () => $this->input('payment_method') === 'bank_transfer'), 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'identification_number.digits_between' => 'La cédula o RUC debe tener entre 10 y 13 dígitos.',
            'receipt.required' => 'Sube el comprobante del depósito o transferencia.',
            'receipt.uploaded' => 'El comprobante no llegó completo al servidor. Guárdalo primero en Descargas o Escritorio, vuelve a seleccionarlo e inténtalo nuevamente.',
            'receipt.mimes' => 'El comprobante debe ser JPG, PNG o PDF.',
            'receipt.max' => 'El comprobante no puede pesar más de 5 MB.',
            'terms.accepted' => 'Debes aceptar los términos para registrar el pedido.',
        ];
    }
}
