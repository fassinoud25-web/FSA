<?php

namespace Database\Factories;

use App\Enums\Niveau;
use App\Models\Epreuve;
use App\Models\FiliereMatiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Epreuve>
 */
class EpreuveFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'filiere_matiere_id' => FiliereMatiere::factory(),
            'titre' => fake()->sentence(3),
            'annee' => fake()->numberBetween(2000, (int) date('Y')),
            'niveau' => Niveau::L1,
            'fichier' => 'epreuves/'.fake()->uuid().'.pdf',
            'nom_original' => fake()->slug(2).'.pdf',
        ];
    }
}
