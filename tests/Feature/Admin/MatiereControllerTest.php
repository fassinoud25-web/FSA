<?php

namespace Tests\Feature\Admin;

use App\Models\Epreuve;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MatiereControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_from_matiere_management(): void
    {
        $this->get(route('admin.matieres.index'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.matieres.store'), [])
            ->assertRedirect(route('admin.login'));
    }

    public function test_administrator_can_create_a_matiere_with_its_filieres(): void
    {
        $this->actingAs(User::factory()->create());

        $filiere = Filiere::factory()->create();
        $autreFiliere = Filiere::factory()->create();

        $this->post(route('admin.matieres.store'), [
            'nom' => 'Algorithmique',
            'code' => 'ALGO1',
            'filieres' => [$filiere->id],
        ])->assertRedirect(route('admin.matieres.index'));

        $matiere = Matiere::where('code', 'ALGO1')->firstOrFail();

        $this->assertDatabaseHas('filiere_matiere', [
            'filiere_id' => $filiere->id,
            'matiere_id' => $matiere->id,
        ]);
        $this->assertDatabaseMissing('filiere_matiere', [
            'filiere_id' => $autreFiliere->id,
            'matiere_id' => $matiere->id,
        ]);
    }

    public function test_duplicate_code_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        Matiere::factory()->create(['code' => 'ALGO1']);

        $this->post(route('admin.matieres.store'), [
            'nom' => 'Autre matière',
            'code' => 'ALGO1',
        ])->assertSessionHasErrors('code');

        $this->assertDatabaseCount('matieres', 1);
    }

    public function test_updating_a_matiere_synchronizes_its_filieres(): void
    {
        $this->actingAs(User::factory()->create());

        $matiere = Matiere::factory()->create(['code' => 'ALGO1']);
        $filiereInitiale = Filiere::factory()->create();
        $nouvelleFiliere = Filiere::factory()->create();
        FiliereMatiere::factory()->for($filiereInitiale)->for($matiere)->create();

        $this->put(route('admin.matieres.update', $matiere), [
            'nom' => $matiere->nom,
            'code' => 'ALGO1',
            'filieres' => [$nouvelleFiliere->id],
        ])->assertRedirect(route('admin.matieres.index'));

        $this->assertDatabaseMissing('filiere_matiere', [
            'filiere_id' => $filiereInitiale->id,
            'matiere_id' => $matiere->id,
        ]);
        $this->assertDatabaseHas('filiere_matiere', [
            'filiere_id' => $nouvelleFiliere->id,
            'matiere_id' => $matiere->id,
        ]);
    }

    public function test_matiere_with_epreuves_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());

        $matiere = Matiere::factory()->create();
        $association = FiliereMatiere::factory()->for($matiere)->create();
        Epreuve::factory()->create(['filiere_matiere_id' => $association->id]);

        $this->delete(route('admin.matieres.destroy', $matiere))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('matieres', ['id' => $matiere->id]);
    }

    public function test_empty_matiere_can_be_deleted_with_its_associations(): void
    {
        $this->actingAs(User::factory()->create());

        $matiere = Matiere::factory()->create();
        $association = FiliereMatiere::factory()->for($matiere)->create();

        $this->delete(route('admin.matieres.destroy', $matiere))
            ->assertRedirect(route('admin.matieres.index'));

        $this->assertDatabaseMissing('matieres', ['id' => $matiere->id]);
        $this->assertDatabaseMissing('filiere_matiere', ['id' => $association->id]);
    }
}
