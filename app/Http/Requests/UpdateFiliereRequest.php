<?php

namespace App\Http\Requests;

use App\Models\Filiere;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFiliereRequest extends FormRequest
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
        /** @var Filiere $filiere */
        $filiere = $this->route('filiere');

        return [
            'nom' => ['required', 'string', 'max:255'],
            'slug' => [
                'required', 'string', 'max:255', 'lowercase',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('filieres', 'slug')->ignore($filiere),
            ],
            'description' => ['nullable', 'string'],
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
            'nom.required' => 'Le nom de la filière est obligatoire.',
            'slug.required' => 'Le slug est obligatoire.',
            'slug.regex' => 'Le slug ne doit contenir que des lettres minuscules, des chiffres et des tirets.',
            'slug.unique' => 'Ce slug est déjà utilisé par une autre filière.',
        ];
    }
}
