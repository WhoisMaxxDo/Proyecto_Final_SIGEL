<?php

namespace App\Http\Requests;

use App\Models\Equipo;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardarEquipoRequest extends FormRequest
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
        foreach (['codigo', 'nombre'] as $campo) {
            if (is_string($this->input($campo))) {
                $this->merge([$campo => trim($this->input($campo))]);
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $equipoId = $this->route('equipo');

        $reglas = [
            'codigo' => [
                'bail',
                'required',
                'string',
                'regex:/\A[A-Za-z0-9_-]{1,50}\z/',
                Rule::unique('equipos', 'codigo')->ignore($equipoId),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'estado' => ['required', Rule::in(Equipo::ESTADOS)],
            'categoria_id' => ['required', 'integer', 'min:1'],
        ];

        if ($equipoId !== null) {
            $reglas['version'] = ['required', 'integer', 'min:0'];
        }

        return $reglas;
    }

    public function messages(): array
    {
        $codigo = 'El codigo admite de 1 a 50 letras, numeros, guiones o guiones bajos.';
        $nombre = 'El nombre debe tener entre 1 y 150 caracteres.';
        $categoria = 'La categoria no es valida.';

        return [
            'codigo.required' => $codigo,
            'codigo.string' => $codigo,
            'codigo.regex' => $codigo,
            'codigo.unique' => 'Ya existe un equipo con ese codigo.',
            'nombre.required' => $nombre,
            'nombre.string' => $nombre,
            'nombre.max' => $nombre,
            'estado.required' => 'El estado no es valido.',
            'estado.in' => 'El estado no es valido.',
            'categoria_id.required' => $categoria,
            'categoria_id.integer' => $categoria,
            'categoria_id.min' => $categoria,
            'version.required' => 'Los identificadores no son validos.',
            'version.integer' => 'Los identificadores no son validos.',
            'version.min' => 'Los identificadores no son validos.',
        ];
    }
}
