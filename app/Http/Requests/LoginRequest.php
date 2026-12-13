<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:4096'],
            'remember' => ['nullable', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        $mensaje = 'Revise los datos ingresados.';

        return [
            'email.required' => $mensaje,
            'email.string' => $mensaje,
            'email.email' => $mensaje,
            'email.max' => $mensaje,
            'password.required' => $mensaje,
            'password.string' => $mensaje,
            'password.max' => $mensaje,
            'remember.in' => $mensaje,
        ];
    }
}
