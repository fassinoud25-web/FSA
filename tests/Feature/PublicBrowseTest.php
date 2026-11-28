<?php

namespace Tests\Feature;

use App\Enums\Niveau;
use App\Models\Epreuve;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\Matiere;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PublicBrowseTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_hides_filieres_when_no_level_is_chosen(): void
    {
        $filiere = Filiere::factory()->create([
            'nom' => 'Génie informatique',
            'slug' => 'genie-informatique',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Licences')
            ->assertSee('Masters')
            ->assertDontSee('Génie informatique')
            ->assertDontSee(route('filieres.show', $filiere));
    }

    public function test_home_shows_filieres_and_hides_the_cycle_selector_for_a_chosen_level(): void
    {
        $filiere = Filiere::factory()->create([
            'nom' => 'Génie informatique',
            'slug' => 'genie-informatique',
        ]);
        $association = FiliereMatiere::factory()->for($filiere)->create();
        Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'niveau' => Niveau::L1,
        ]);

        $this->get(route('home', ['niveau' => 'L1']))
            ->assertOk()
            ->assertSee('Filières — Licence 1')
            ->assertSee('Génie informatique')
            ->assertSee(route('filieres.show', ['filiere' => $filiere, 'niveau' => 'L1']))
            ->assertDontSee('Choisir un niveau')
            ->assertDontSee('data-bs-target="#cycle-licences"', false);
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

    public function test_home_renders_cycle_chevrons_and_level_links(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Licences')
            ->assertSee('Masters')
            ->assertSee('data-bs-toggle="collapse"', false)
            ->assertSee(route('home', ['niveau' => 'L1']))
            ->assertSee(route('home', ['niveau' => 'M2']));
    }

    public function test_home_filters_filieres_and_counts_by_level(): void
    {
        $filiereL1 = Filiere::factory()->create(['nom' => 'Filière L1', 'slug' => 'filiere-l1']);
        $filiereM1 = Filiere::factory()->create(['nom' => 'Filière M1', 'slug' => 'filiere-m1']);
        $matiere = Matiere::factory()->create(['code' => 'TEST1']);
        $associationL1 = FiliereMatiere::factory()->for($filiereL1)->for($matiere)->create();
        $associationM1 = FiliereMatiere::factory()->for($filiereM1)->for($matiere)->create();

        Epreuve::factory()->create(['filiere_matiere_id' => $associationL1->id, 'niveau' => Niveau::L1]);
        Epreuve::factory()->create(['filiere_matiere_id' => $associationM1->id, 'niveau' => Niveau::M1]);

        $this->get(route('home', ['niveau' => 'L1']))
            ->assertOk()
            ->assertSee('Filière L1')
            ->assertSee(route('filieres.show', ['filiere' => $filiereL1, 'niveau' => 'L1']))
            ->assertDontSee('Filière M1');
    }

    public function test_home_returns_not_found_for_an_invalid_level(): void
    {
        $this->get(route('home', ['niveau' => 'L9']))
            ->assertNotFound();
    }

    public function test_filiere_page_hides_matieres_without_epreuves_at_the_level(): void
    {
        $filiere = Filiere::factory()->create(['slug' => 'genie-informatique']);
        $matiereL1 = Matiere::factory()->create(['nom' => 'Algorithmique', 'code' => 'ALGO1']);
        $matiereM1 = Matiere::factory()->create(['nom' => 'Réseaux', 'code' => 'RES1']);
        $associationL1 = FiliereMatiere::factory()->for($filiere)->for($matiereL1)->create();
        $associationM1 = FiliereMatiere::factory()->for($filiere)->for($matiereM1)->create();

        Epreuve::factory()->create(['filiere_matiere_id' => $associationL1->id, 'niveau' => Niveau::L1]);
        Epreuve::factory()->create(['filiere_matiere_id' => $associationM1->id, 'niveau' => Niveau::M1]);

        $this->get(route('filieres.show', ['filiere' => $filiere, 'niveau' => 'L1']))
            ->assertOk()
            ->assertSee('Algorithmique')
            ->assertDontSee('Réseaux')
            ->assertSee(route('home', ['niveau' => 'L1']));
    }

    public function test_matiere_page_shows_only_the_requested_level_and_keeps_it_in_links(): void
    {
        $filiere = Filiere::factory()->create(['slug' => 'genie-informatique']);
        $matiere = Matiere::factory()->create(['code' => 'ALGO1']);
        $association = FiliereMatiere::factory()->for($filiere)->for($matiere)->create();

        Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'titre' => 'Sujet L1',
            'annee' => 2024,
            'niveau' => Niveau::L1,
        ]);
        Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'titre' => 'Sujet M1',
            'annee' => 2024,
            'niveau' => Niveau::M1,
        ]);

        $this->get(route('filieres.matieres.show', [$filiere, $matiere, 'niveau' => 'L1']))
            ->assertOk()
            ->assertSee('Sujet L1')
            ->assertDontSee('Sujet M1')
            ->assertSee('L1')
            ->assertSee(route('filieres.show', ['filiere' => $filiere, 'niveau' => 'L1']));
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
