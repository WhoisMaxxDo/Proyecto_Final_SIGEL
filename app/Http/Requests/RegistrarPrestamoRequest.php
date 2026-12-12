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
        ];
    }
}
