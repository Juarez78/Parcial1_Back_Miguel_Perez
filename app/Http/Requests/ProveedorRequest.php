<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;                                                                                                                                                          
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class ProveedorRequest extends FormRequest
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
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|min:8|max:20',
            'estado' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es requerido.',
            'nombre.string' => 'El nombre del proveedor debe ser una string.',
            'nombre.max' => 'El nombre debe tener maximo 255 caracteres.',
            'telefono.string' => 'El teléfono del proveedor debe ser una cadena de texto.',
            'telefono.min' => 'El teléfono del proveedor debe tener al menos 8 caracteres.',
            'telefono.max' => 'El teléfono del proveedor no puede exceder los 20 caracteres.',
            'estado.boolean' => 'El estado del proveedor debe ser un valor booleano (true o false).',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        $errors = $validator->errors();
        $firstKey = $errors->first()[0];
        $firstMessage = $errors->first();


        throw validationException::withMessages([
            $firstKey => [$firstMessage]
        ]);
    }
}
