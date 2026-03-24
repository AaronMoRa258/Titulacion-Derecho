<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProfessorRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', Rule::unique('professors', 'name')->ignore($this->route('name'), 'name')],
            'email' => 'required|email|unique:professors,email,' . $this->route('id'),
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',

            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser una dirección de correo válida.',
            'email.unique' => 'El correo electrónico ya está registrado.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nombre.',
            'email' => 'Correo electrónico.',
        ];
    }
}
