<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarCategoriaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('nombre'))) {
            $this->merge(['nombre' => trim($this->input('nombre'))]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')->ignore($this->route('categoria')),
            ],
            'dias_max_prestamo' => ['required', 'integer', 'between:1,3650'],
        ];
    }

    public function messages(): array
    {
        $nombre = 'El nombre debe tener entre 1 y 100 caracteres.';
        $dias = 'Los dias deben ser un entero entre 1 y 3650.';

        return [
            'nombre.required' => $nombre,
            'nombre.string' => $nombre,
            'nombre.max' => $nombre,
            'nombre.unique' => 'Ya existe una categoria con ese nombre.',
            'dias_max_prestamo.required' => $dias,
            'dias_max_prestamo.integer' => $dias,
            'dias_max_prestamo.between' => $dias,
        ];
    }
}
