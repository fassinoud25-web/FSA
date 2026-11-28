<?php

namespace Tests\Feature;

use App\Models\Epreuve;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\Matiere;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PublicBrowseTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_lists_filieres(): void
    {
        Filiere::factory()->create([
            'nom' => 'Génie informatique',
            'slug' => 'genie-informatique',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Génie informatique')
            ->assertSee(route('filieres.show', 'genie-informatique'));
    }

    public function test_filiere_page_lists_only_its_associated_matieres(): void
    {
        $filiere = Filiere::factory()->create(['slug' => 'genie-informatique']);
        $matiereAssociee = Matiere::factory()->create(['nom' => 'Algorithmique', 'code' => 'ALGO1']);
        FiliereMatiere::factory()->for($filiere)->for($matiereAssociee)->create();

        $matiereEtrangere = Matiere::factory()->create(['nom' => 'Réseaux', 'code' => 'RES1']);
        FiliereMatiere::factory()->for($matiereEtrangere)->create();

        $this->get(route('filieres.show', $filiere))
            ->assertOk()
            ->assertSee('Algorithmique')
            ->assertDontSee('Réseaux');
    }

    public function test_matiere_page_groups_epreuves_by_year_and_exposes_download(): void
    {
        $filiere = Filiere::factory()->create(['slug' => 'genie-informatique']);
        $matiere = Matiere::factory()->create(['code' => 'ALGO1']);
        $association = FiliereMatiere::factory()->for($filiere)->for($matiere)->create();

        $epreuve = Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'titre' => 'Sujet algo',
            'annee' => 2024,
            'nom_original' => 'sujet-algo.pdf',
        ]);

        $this->get(route('filieres.matieres.show', [$filiere, $matiere]))
            ->assertOk()
            ->assertSee('Sujet algo')
            ->assertSee('2024')
            ->assertSee('data-search', false)
            ->assertSee(route('epreuves.download', $epreuve));
    }

    public function test_home_displays_the_fsa_logo(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('alt="Épreuves FSA"', false)
            ->assertSee(asset('images/fsa-uac.png'));
    }

    public function test_unknown_filiere_returns_not_found(): void
    {
        $this->get('/filieres/filiere-inexistante')
            ->assertNotFound();
    }

    public function test_matiere_not_associated_with_filiere_returns_not_found(): void
    {
        $filiere = Filiere::factory()->create(['slug' => 'genie-informatique']);
        $matiere = Matiere::factory()->create(['code' => 'ALGO1']);

        $this->get(route('filieres.matieres.show', [$filiere, $matiere]))
            ->assertNotFound();
    }
}
