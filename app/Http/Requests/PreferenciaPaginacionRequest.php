<?php

namespace App\Http\Requests;

use App\Support\PreferenciaPaginacion;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PreferenciaPaginacionRequest extends FormRequest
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
            'por_pagina' => ['required', Rule::in(PreferenciaPaginacion::OPCIONES)],
        ];
    }

    public function messages(): array
    {
        $mensaje = 'La cantidad de registros no es valida.';

        return [
            'por_pagina.required' => $mensaje,
            'por_pagina.in' => $mensaje,
        ];
    }

    public function cantidad(): int
    {
        return (int) $this->validated('por_pagina');
    }
}
