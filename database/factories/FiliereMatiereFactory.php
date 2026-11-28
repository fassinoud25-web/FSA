<?php

namespace Database\Factories;

use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\Matiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FiliereMatiere>
 */
class FiliereMatiereFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'filiere_id' => Filiere::factory(),
            'matiere_id' => Matiere::factory(),
        ];
    }
}
