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
            'endDate' => 'required|date|after_or_equal:2020-01-01|before_or_equal:today',

            'folio' => 'required|numeric|digits:9',
            'applicationDate' => 'required|date|after_or_equal:2000-01-01|before:today',
            'curp' => 'required|string',

            'director' => 'required|string|exists:professors,name',
            'status_of_dir' => 'required|string|exists:status_formats_assignment,name',
            'date_of_dir' => 'nullable|date|after_or_equal:2020-01-01|before:today',
            'date_vote_dir' => 'nullable|date|after_or_equal:2020-01-01|before:today',
            'lec_1' => 'required|string|exists:professors,name',
            'status_of_lec_1' => 'required|string|exists:status_formats_assignment,name',
            'date_of_lec_1' => 'nullable|date|after_or_equal:2020-01-01|before:today',
            'date_vote_lec_1' => 'nullable|date|after_or_equal:2020-01-01|before:today',
            'lec_2' => 'required|string|exists:professors,name',
            'status_of_lec_2' => 'required|string|exists:status_formats_assignment,name',
            'date_of_lec_2' => 'nullable|date|after_or_equal:2020-01-01|before:today',
            'date_vote_lec_2' => 'nullable|date|after_or_equal:2020-01-01|before:today',
        ];
    }

    public function messages(): array
    {
        return [
            'startDate.required' => 'La fecha de inicio del proceso es obligatoria.',
            'startDate.date' => 'La fecha de aplicación debe ser una fecha válida.',
            'startDate.after_or_equal' => 'La fecha de inicio debe ser despues del 01/01/2020.',
            'startDate.before_or_equal' => 'La fecha de inicio debe ser antes de hoy.',
            'studentId.required' => 'La matrícula del estudiante es obligatoria.',
            'studentId.exists' => 'No se encontró un estudiante con la matrícula proporcionada.',
            'modality.required' => 'La modalidad es obligatoria.',
            'modality.exists' => 'No se encontró una modalidad con el nombre indicado.',
            'numOficioDae.between' => 'El número de oficio de dae deber contener de 6 a 9 caracteres.',
            'numOficioLibrary.between' => 'El número de oficio de biblioteca deber contener de 6 a 9 caracteres.',
            'status.required' => 'El estatus es obligatorio.',
            'status.exists' => 'No se encontró el valor de estatus indicados.',
            'endDate.required' => 'La fecha de inicio del proceso es obligatoria.',
            'endDate.date' => 'La fecha de aplicación debe ser una fecha válida.',
            'endDate.after_or_equal' => 'La fecha de inicio debe ser despues del 01/01/2020.',
            'endDate.before_or_equal' => 'La fecha de inicio debe ser antes de hoy.',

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
            'status_of_dir.required' => 'El valor de estatus de oficio de asignacion de director es obligatorio.',
            'status_of_dir.exists' => 'No se encontró el valor de estatus de oficio del director indicado.',
            'date_of_dir.date' => 'La fecha de envio de oficio de asignacion de director debe ser una fecha válida.',
            'date_of_dir.after_or_equal' => 'La fecha de envio de oficio de director debe ser despues del 01/01/2020.',
            'date_of_dir.before' => 'La fecha de envio de oficio de director debe ser antes de hoy.',
            'date_vote_dir.date' => 'La fecha de voto de director debe ser una fecha válida.',
            'date_vote_dir.after_or_equal' => 'La fecha de voto de director debe ser despues del 01/01/2020.',
            'date_vote_dir.before' => 'La fecha de voto de director debe ser antes de hoy.',

            'lec_1.required' => 'El nombre del lector 1 es obligatorio.' ,
            'lec_1.exists' => 'No se encontró el nombre del lector 1 indicado.' ,
            'status_of_lec_1.required' => 'El valor de estatus de oficio de asignacion de lector 1 es obligatorio.',
            'status_of_lec_1.exists' => 'No se encontró el valor de estatus de oficio del lector 1 indicado.',
            'date_of_lec_1.date' => 'La fecha de envio de oficio de asignacion de lector 1 debe ser una fecha válida.',
            'date_of_lec_1.after_or_equal' => 'La fecha de envio de oficio de lector 1 debe ser despues del 01/01/2020.',
            'date_of_lec_1.before' => 'La fecha de envio de oficio de lector 1 debe ser antes de hoy.',
            'date_vote_lec_1.date' => 'La fecha de voto de lector 1 debe ser una fecha válida.',
            'date_vote_lec_1.after_or_equal' => 'La fecha de voto de lector 1 debe ser despues del 01/01/2020.',
            'date_vote_lec_1.before' => 'La fecha de voto de lector 1 debe ser antes de hoy.',

            'lec_2.required' => 'El nombre del lector 2 es obligatorio.' ,
            'lec_2.exists' => 'No se encontró el nombre del lector 2 indicado.' ,
            'status_of_lec_2.required' => 'El valor de estatus de oficio de asignacion de lector 2 es obligatorio.',
            'status_of_lec_2.exists' => 'No se encontró el valor de estatus de oficio del lector 2 indicado.',
            'date_of_lec_2.date' => 'La fecha de envio de oficio de asignacion de lector 2 debe ser una fecha válida.',
            'date_of_lec_2.after_or_equal' => 'La fecha de envio de oficio de lector 2 debe ser despues del 01/01/2020.',
            'date_of_lec_2.before' => 'La fecha de envio de oficio de lector 2 debe ser antes de hoy.',
            'date_vote_lec_2.date' => 'La fecha de voto de lector 2 debe ser una fecha válida.',
            'date_vote_lec_2.after_or_equal' => 'La fecha de voto de lector 2 debe ser despues del 01/01/2020.',
            'date_vote_lec_2.before' => 'La fecha de voto de lector 2 debe ser antes de hoy.',
        ];
    }

    public function attributes(): array
    {
        return [
            'startDate' => 'Fecha de Inicio.',
            'studentId' => 'Matrícula.',
            'modality' => 'Modalidad.',
            'numOficioDae' => 'Numero de Oficio de DAE.',
            'numOficioLibrary' => 'Numero de Oficio de Biblioteca.',
            'status' => 'Estatus de los oficios de DAE y Biblioteca.',
            'endDate' => 'Fecha de Conclución.',

            'folio' => 'Folio de Examen.',
            'applicationDate' => 'Fecha de Aplicación de Examen.',
            'curp' => 'CURP del Estudiante.',

            'director' => 'Nombre del director.',
            'status_of_dir' => 'Estatus Oficio Asignación Director.',
            'date_of_dir' => 'Fecha Envio Oficio Asignacion Director.',
            'date_vote_dir' => 'Fecha Voto Director.',
            'lec_1' => 'Nombre del Lector 1.',
            'status_of_lec_1' => 'Estatus Oficio Asignación Lector 1.',
            'date_of_lec_1' => 'Fecha Envio Oficio Asignacion Lector 1.',
            'date_vote_lec_1' => 'Fecha Voto Lector 1.',
            'lec_2' => 'Nombre del Lector 2.',
            'status_of_lec_2' => 'Estatus Oficio Asignación Lector 2.',
            'date_of_lec_2' => 'Fecha Envio Oficio Asignacion Lector 2.',
            'date_vote_lec_2' => 'Fecha Voto Lector 2.',
        ];
    }
}
