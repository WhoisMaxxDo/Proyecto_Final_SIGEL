<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;



class VerCalendarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    protected $redirectRoute = 'calendario.index';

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
            'semana' => ['nullable', 'date_format:Y-m-d'],
            'buscar' => ['nullable', 'string', 'max:150'],
        ];
    }
}
