<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ListarEquiposRequest extends FormRequest
{
    protected $redirectRoute = 'equipos.index';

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
            'buscar' => ['nullable', 'string', 'max:100'],
            'pagina' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'buscar.string' => 'Los parametros no son validos.',
            'buscar.max' => 'La busqueda es demasiado larga.',
            'pagina.integer' => 'La pagina no es valida.',
            'pagina.min' => 'La pagina no es valida.',
            'pagina.max' => 'La pagina no es valida.',
        ];
    }

    public function busqueda(): string
    {
        return (string) ($this->validated('buscar') ?? '');
    }

    public function pagina(): int
    {
        return (int) ($this->validated('pagina') ?? 1);
    }
}
