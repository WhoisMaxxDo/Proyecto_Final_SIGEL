<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegistrarPrestamoRequest extends FormRequest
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
            'fecha_inicio' => ['required', 'date_format:Y-m-d\TH:i'],
            'fecha_fin' => ['required', 'date_format:Y-m-d\TH:i', 'after:fecha_inicio'],
            'usuario_id' => ['bail', 'required', 'integer', 'exists:users,id'],
            'equipo_ids' => ['bail', 'required', 'array'],
            'equipo_ids.*' => ['bail', 'required', 'integer', 'min:1', 'distinct'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha_inicio.required' => 'Indicá la fecha y hora de inicio.',
            'fecha_inicio.date_format' => 'La fecha y hora de inicio no tienen el formato correcto.',
            'fecha_fin.required' => 'Indicá la fecha y hora de fin.',
            'fecha_fin.date_format' => 'La fecha y hora de fin no tienen el formato correcto.',
            'fecha_fin.after' => 'El fin del préstamo debe ser después del inicio.',
            'usuario_id.required' => 'Seleccioná la persona que recibe los equipos.',
            'usuario_id.integer' => 'La persona seleccionada no es válida.',
            'usuario_id.exists' => 'La persona seleccionada no existe.',
            'equipo_ids.required' => 'Seleccioná al menos un equipo.',
            'equipo_ids.array' => 'La lista de equipos no es válida.',
            'equipo_ids.*.required' => 'Hay un equipo sin seleccionar.',
            'equipo_ids.*.integer' => 'Uno de los equipos seleccionados no es válido.',
            'equipo_ids.*.min' => 'Uno de los equipos seleccionados no es válido.',
            'equipo_ids.*.distinct' => 'No podés seleccionar el mismo equipo dos veces.',
        ];
    }
}
