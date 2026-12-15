<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ListarCategoriasRequest extends FormRequest
{
    protected $redirectRoute = 'categorias.index';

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
            'buscar.string' => 'Los parametros de busqueda no son validos.',
            'buscar.max' => 'La busqueda es demasiado larga.',
            'pagina.integer' => 'El numero de pagina no es valido.',
            'pagina.min' => 'El numero de pagina no es valido.',
            'pagina.max' => 'El numero de pagina no es valido.',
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
