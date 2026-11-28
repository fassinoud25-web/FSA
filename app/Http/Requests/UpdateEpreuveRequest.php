<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class UpdateEpreuveRequest extends StoreEpreuveRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['fichier'] = [
            'nullable', 'file', 'mimes:pdf',
            'max:'.config('epreuves.max_file_size_kb'),
        ];

        return $rules;
    }
}
