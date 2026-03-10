<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'matricula' => 'required|regex:/^[0-9]{1,9}$/|unique:students,id',
            'name' => 'required|string',
            'lastName' => 'required|string',
            'career' => 'required|exists:degrees,name',
            'average' => 'nullable|numeric|min:0|max:10',
            'tel' => 'nullable|regex:/^[0-9]{10}$/',
            'email' => 'required|email|unique:students,email',
        ];
    }

    public function messages(): array
    {
        return [
            'matricula.required' => 'La matrícula es obligatoria.',
            'matricula.regex' => 'La matrícula debe contener solo números con longitud de 1 y 9 dígitos.',
            'matricula.unique' => 'La matrícula ya está registrada.',

            'name.required' => 'El nombre es obligatorio.',
            'lastName.required' => 'El apellido es obligatorio.',

            'career.required' => 'Debes seleccionar una licenciatura.',
            'career.exists' => 'La licenciatura seleccionada no es válida.',

            'average.numeric' => 'El promedio debe ser un número.',
            'average.min' => 'El promedio no puede ser menor a 0.',
            'average.max' => 'El promedio no puede ser mayor a 10.',

            'tel.regex' => 'El número de teléfono debe contener exactamente 10 dígitos.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser una dirección de correo válida.',
            'email.unique' => 'El correo electrónico ya está registrado.',
        ];
    }

    public function attributes(): array
    {
        return [
            'matricula' => 'Matrícula',
            'name' => 'Nombre',
            'lastName' => 'Apellido',
            'career' => 'Licenciatura',
            'average' => 'Promedio',
            'tel' => 'Teléfono',
            'email' => 'Correo electrónico',
        ];
    }
}
