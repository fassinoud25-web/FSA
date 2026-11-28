<?php

namespace App\Http\Requests;

use App\Enums\Niveau;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEpreuveRequest extends FormRequest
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
            'filiere_matiere_id' => ['required', 'integer', Rule::exists('filiere_matiere', 'id')],
            'titre' => ['required', 'string', 'max:255'],
            'annee' => [
                'required', 'integer', 'digits:4',
                'between:1900,'.(now()->year + 1),
            ],
            'niveau' => ['required', Rule::enum(Niveau::class)],
            'fichier' => [
                'required', 'file', 'mimes:pdf',
                'max:'.config('epreuves.max_file_size_kb'),
            ],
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
            'filiere_matiere_id.required' => 'Choisissez une association filière-matière.',
            'filiere_matiere_id.exists' => 'Cette association n’existe pas.',
            'titre.required' => 'Le titre de l’épreuve est obligatoire.',
            'annee.required' => 'L’année est obligatoire.',
            'annee.digits' => 'L’année doit comporter 4 chiffres.',
            'annee.between' => 'L’année doit être comprise entre 1900 et l’année prochaine.',
            'niveau.required' => 'Choisissez un niveau.',
            'niveau.enum' => 'Ce niveau n’est pas valide.',
            'fichier.required' => 'Le fichier PDF est obligatoire.',
            'fichier.uploaded' => 'Le téléversement du fichier a échoué. Veuillez réessayer.',
            'fichier.mimes' => 'Le fichier doit être au format PDF.',
            'fichier.max' => 'Le fichier ne doit pas dépasser 20 Mo.',
        ];
    }
}
