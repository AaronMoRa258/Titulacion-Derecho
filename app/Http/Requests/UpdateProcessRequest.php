<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProcessRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'startDate' => 'required|date|after_or_equal:2020-01-01|before_or_equal:today',
            'studentId' => 'required|exists:students,id',
            'modality' => 'required|string|exists:modalities,name',
            'numOficioDae' => 'nullable|string|between:6,9',
            'numOficioLibrary' => 'nullable|string|between:6,9',
            'status' => 'required|string|exists:status_formats,name',
            'endDate' => 'required|date|after_or_equal:1070-01-01|before_or_equal:today',

            'folio' => 'required|numeric|digits:9',
            'applicationDate' => 'required|date|after_or_equal:2000-01-01|before:today',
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
            
            'applicationDate.required' => 'La fecha de aplicación es obligatoria.',
            'applicationDate.date' => 'La fecha de aplicación debe ser una fecha válida.',
            'applicationDate.after_or_equal' => 'La fecha de aplicación debe ser una fecha válida. (Despues de 2000-01-01)',
            'applicationDate.before' => 'La fecha de aplicación debe ser una fecha anterior a hoy.',

            'curp.required' => 'La CURP es obligatoria.',
        ];
    }

    public function attributes(): array
    {
        return [
            'studentId' => 'Matrícula',
            'modality' => 'Modalidad',
            'folio' => 'Folio',
            'applicationDate' => 'Fecha de Aplicación',
            'curp' => 'CURP',
        ];
    }
}
