<?php

namespace Tests\Feature\Admin;

use App\Enums\Niveau;
use App\Models\Epreuve;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FiliereControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_from_filiere_management(): void
    {
        $this->get(route('admin.filieres.index'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.filieres.store'), [])
            ->assertRedirect(route('admin.login'));
    }

    public function test_administrator_can_create_a_filiere(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.filieres.store'), [
            'nom' => 'Génie informatique',
            'slug' => 'genie-informatique',
            'description' => 'Parcours de test',
        ])->assertRedirect(route('admin.filieres.index'));

        $this->assertDatabaseHas('filieres', [
            'nom' => 'Génie informatique',
            'slug' => 'genie-informatique',
            'description' => 'Parcours de test',
        ]);
    }

    public function test_filiere_list_shows_epreuves_by_level(): void
    {
        $this->actingAs(User::factory()->create());

        $filiere = Filiere::factory()->create(['nom' => 'Génie informatique']);
        $association = FiliereMatiere::factory()->for($filiere)->create();
        Epreuve::factory()->count(2)->create([
            'filiere_matiere_id' => $association->id,
            'niveau' => Niveau::L1,
        ]);
        Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'niveau' => Niveau::M2,
        ]);

        $this->get(route('admin.filieres.index'))
            ->assertOk()
            ->assertSee('Niveaux')
            ->assertSee('L1 · 2')
            ->assertSee('M2 · 1')
            ->assertSee(route('admin.epreuves.index', ['niveau' => 'L1']))
            ->assertSee(route('admin.epreuves.index', ['niveau' => 'M2']));
    }

    public function test_duplicate_slug_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        Filiere::factory()->create(['slug' => 'genie-informatique']);

        $this->post(route('admin.filieres.store'), [
            'nom' => 'Autre filière',
            'slug' => 'genie-informatique',
        ])->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('filieres', 1);
    }

    public function test_administrator_can_update_a_filiere_without_changing_its_slug(): void
    {
        $this->actingAs(User::factory()->create());

        $filiere = Filiere::factory()->create([
            'nom' => 'Ancien nom',
            'slug' => 'genie-informatique',
        ]);

        $this->put(route('admin.filieres.update', $filiere), [
            'nom' => 'Nouveau nom',
            'slug' => 'genie-informatique',
        ])->assertRedirect(route('admin.filieres.index'));

        $this->assertDatabaseHas('filieres', [
            'id' => $filiere->id,
            'nom' => 'Nouveau nom',
        ]);
    }

    public function test_filiere_with_epreuves_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());

        $filiere = Filiere::factory()->create();
        $association = FiliereMatiere::factory()->for($filiere)->create();
        Epreuve::factory()->create(['filiere_matiere_id' => $association->id]);

        $this->delete(route('admin.filieres.destroy', $filiere))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('filieres', ['id' => $filiere->id]);
    }

    public function test_empty_filiere_can_be_deleted_with_its_associations(): void
    {
        $this->actingAs(User::factory()->create());

        $filiere = Filiere::factory()->create();
        $association = FiliereMatiere::factory()->for($filiere)->create();

        $this->delete(route('admin.filieres.destroy', $filiere))
            ->assertRedirect(route('admin.filieres.index'));

        $this->assertDatabaseMissing('filieres', ['id' => $filiere->id]);
        $this->assertDatabaseMissing('filiere_matiere', ['id' => $association->id]);
    }
}
