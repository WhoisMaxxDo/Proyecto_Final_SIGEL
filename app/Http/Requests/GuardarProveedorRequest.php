<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GuardarProveedorRequest extends FormRequest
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
            'nombre' => ['required', 'string', 'max:150'],
            'correo' => ['nullable', 'required_without:telefono', 'email', 'max:254'],
            'telefono' => ['nullable', 'required_without:correo', 'string', 'max:30'],
            'informacion' => ['nullable', 'string', 'max:2000'],
        ];
    }
    
    
    
    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribi el nombre del proveedor.',
            'correo.required_without' => 'Escribi un correo o un telefono.',
            'correo.email' => 'Revisa el formato del correo.',
            'telefono.required_without' => 'Escribi un telefono o un correo.',
            'informacion.max' => 'La informacion no puede pasar de 2000 caracteres.',
        ];
    }
}
