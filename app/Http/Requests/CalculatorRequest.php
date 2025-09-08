<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalculatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Si más adelante querés auth, cambiás esto.
    }

    public function rules(): array
    {
        return [
            'a' => ['required', 'numeric'],
            'b' => ['required', 'numeric'],
        ];
    }

    public function messages(): array
    {
        return [
            'a.required' => 'El operando "a" es requerido.',
            'a.numeric'  => 'El operando "a" debe ser numérico.',
            'b.required' => 'El operando "b" es requerido.',
            'b.numeric'  => 'El operando "b" debe ser numérico.',
        ];
    }
}
