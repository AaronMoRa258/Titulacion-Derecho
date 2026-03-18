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
            'idStudent' => 'required|exists:students,id',
            'modality' => 'required|string|exists:modalities,name',

            'folio' => 'required|numeric|digits:9',
            'applicationDate' => 'required|date|after_or_equal:1070-01-01|before:today',
            'curp' => 'required|string',

            'director' => 'required|string|exists:professors,name',
        ];
    }

    public function messages(): array
    {
        return [
            'idStudent.required' => 'La matrícula del estudiante es obligatoria.',
            'idStudent.exists' => 'No se encontró un estudiante con la matrícula proporcionada.',
            'modality.required' => 'La modalidad es obligatoria.',
            'modality.exists' => 'No se encontró una modalidad con el nombre indicado.',

            'folio.required' => 'El folio es obligatorio.',
            'folio.numeric' => 'El folio debe ser un número.',
            'folio.digits' => 'El folio debe contener exactamente 9 dígitos.',
            'applicationDate.required' => 'La fecha de aplicación es obligatoria.',
            'applicationDate.date' => 'La fecha de aplicación debe ser una fecha válida.',
            'applicationDate.after_or_equal' => 'La fecha de aplicación debe ser despues del 01/01/2000.',
            'applicationDate.before' => 'La fecha de aplicación debe ser una fecha anterior a hoy.',
            'curp.required' => 'La CURP es obligatoria.',

            'director.required' => 'El nombre del director es obligatorio.' ,
            'director.exists' => 'No se encontró el nombre del director indicado.' ,
        ];
    }

    public function attributes(): array
    {
        return [
            'studentId' => 'Matrícula.',
            'modality' => 'Modalidad.',

            'folio' => 'Folio de Examen.',
            'applicationDate' => 'Fecha de Aplicación de Examen.',
            'curp' => 'CURP del Estudiante.',

            'director' => 'Nombre del director.',
        ];
    }
}
