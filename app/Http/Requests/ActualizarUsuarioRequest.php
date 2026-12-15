<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActualizarUsuarioRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore((int) $this->route('usuario')),
            ],
            'rol_id' => ['required', 'exists:roles,id'],
            'password' => ['nullable', 'string', 'min:8', 'max:72', 'confirmed'],
            'activo' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.string' => 'El nombre no es valido.',
            'name.max' => 'El nombre no puede tener mas de 255 caracteres.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no es valido.',
            'email.max' => 'El correo no puede tener mas de 255 caracteres.',
            'email.unique' => 'Ya existe un usuario con ese correo.',
            'rol_id.required' => 'El rol es obligatorio.',
            'rol_id.exists' => 'El rol no es valido.',
            'password.string' => 'La contrasena no es valida.',
            'password.min' => 'La contrasena debe tener al menos 8 caracteres.',
            'password.max' => 'La contrasena no puede tener mas de 72 caracteres.',
            'password.confirmed' => 'La confirmacion de la contrasena no coincide.',
            'activo.required' => 'El estado es obligatorio.',
            'activo.boolean' => 'El estado no es valido.',
        ];
    }
}
