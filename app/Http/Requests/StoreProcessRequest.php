<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProcessRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'studentId' => 'required|exists:students,id',
            'modality' => 'required|string',
            'folio' => 'required|numeric|digits:9',
            'aplicationDate' => 'required|date|before:today',
            'curp' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'studentId.required' => 'La matrícula del estudiante es obligatoria.',
            'studentId.exists' => 'No se encontró un estudiante con la matrícula proporcionada.',

            'modality.required' => 'La modalidad es obligatoria.',

            'folio.required' => 'El folio es obligatorio.',
            'folio.numeric' => 'El folio debe ser un número.',
            'folio.digits' => 'El folio debe contener exactamente 9 dígitos.',
            
            'dateAplication.required' => 'La fecha de aplicación es obligatoria.',
            'dateAplication.date' => 'La fecha de aplicación debe ser una fecha válida.',
            'dateAplication.before' => 'La fecha de aplicación debe ser una fecha anterior a hoy.',

            'curp.required' => 'La CURP es obligatoria.',
        ];
    }

    public function attributes(): array
    {
        return [
            'studentId' => 'Matrícula',
            'modality' => 'Modalidad',
            'folio' => 'Folio',
            'dateAplication' => 'Fecha de Aplicación',
            'curp' => 'CURP',
        ];
    }
}
