<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMatiereRequest extends FormRequest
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
            'nom' => ['required', 'string', 'max:255'],
            'code' => [
                'required', 'string', 'max:20', 'uppercase',
                'regex:/^[A-Z0-9-]+$/',
                Rule::unique('matieres', 'code'),
            ],
            'description' => ['nullable', 'string'],
            'filieres' => ['array'],
            'filieres.*' => ['integer', Rule::exists('filieres', 'id')],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la matière est obligatoire.',
            'code.required' => 'Le code de la matière est obligatoire.',
            'code.regex' => 'Le code ne doit contenir que des lettres majuscules, des chiffres et des tirets.',
            'code.unique' => 'Ce code est déjà utilisé par une autre matière.',
        ];
    }
}
