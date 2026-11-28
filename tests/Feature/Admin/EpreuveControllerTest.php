<?php

namespace Tests\Feature\Admin;

use App\Enums\Niveau;
use App\Models\Epreuve;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EpreuveControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_upload_an_epreuve(): void
    {
        $association = $this->association();

        $this->post(route('admin.epreuves.store'), [
            'filiere_matiere_id' => $association->id,
            'titre' => 'Sujet interdit',
            'annee' => 2024,
            'niveau' => 'L1',
            'fichier' => UploadedFile::fake()->create('sujet.pdf', 10, 'application/pdf'),
        ])->assertRedirect(route('admin.login'));

        $this->assertDatabaseCount('epreuves', 0);
    }

    public function test_administrator_sees_epreuve_with_its_filiere_and_matiere_in_list(): void
    {
        $this->actingAs(User::factory()->create());

        $filiere = Filiere::factory()->create(['nom' => 'Génie informatique']);
        $matiere = Matiere::factory()->create(['nom' => 'Algorithmique']);
        $association = FiliereMatiere::factory()->for($filiere)->for($matiere)->create();
        Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'titre' => 'Sujet algo 2024',
        ]);

        $this->get(route('admin.epreuves.index'))
            ->assertOk()
            ->assertSee('Sujet algo 2024')
            ->assertSee('Génie informatique')
            ->assertSee('Algorithmique');
    }

    public function test_administrator_can_upload_a_pdf(): void
    {
        Storage::fake(config('epreuves.disk'));
        $this->actingAs(User::factory()->create());

        $association = $this->association();

        $this->post(route('admin.epreuves.store'), [
            'filiere_matiere_id' => $association->id,
            'titre' => 'Épreuve de test',
            'annee' => 2024,
            'niveau' => 'M1',
            'fichier' => UploadedFile::fake()->create('sujet.pdf', 20, 'application/pdf'),
        ])->assertRedirect(route('admin.epreuves.index'));

        $epreuve = Epreuve::where('titre', 'Épreuve de test')->firstOrFail();

        $this->assertDatabaseHas('epreuves', [
            'id' => $epreuve->id,
            'filiere_matiere_id' => $association->id,
            'annee' => 2024,
            'niveau' => 'M1',
            'nom_original' => 'sujet.pdf',
        ]);
        Storage::disk(config('epreuves.disk'))->assertExists($epreuve->fichier);
    }

    public function test_non_pdf_upload_is_rejected(): void
    {
        Storage::fake(config('epreuves.disk'));
        $this->actingAs(User::factory()->create());

        $association = $this->association();

        $this->post(route('admin.epreuves.store'), [
            'filiere_matiere_id' => $association->id,
            'titre' => 'Faux PDF',
            'annee' => 2024,
            'niveau' => 'L1',
            'fichier' => UploadedFile::fake()->create('sujet.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('fichier');

        $this->assertDatabaseCount('epreuves', 0);
        Storage::disk(config('epreuves.disk'))->assertEmpty();
    }

    public function test_replacing_pdf_deletes_the_previous_file(): void
    {
        Storage::fake(config('epreuves.disk'));
        $this->actingAs(User::factory()->create());

        $association = $this->association();
        $ancienChemin = 'epreuves/2023/ancien.pdf';
        Storage::disk(config('epreuves.disk'))->put($ancienChemin, 'ancien contenu');

        $epreuve = Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'fichier' => $ancienChemin,
            'nom_original' => 'ancien.pdf',
            'annee' => 2023,
        ]);

        $this->put(route('admin.epreuves.update', $epreuve), [
            'filiere_matiere_id' => $association->id,
            'titre' => 'Titre modifié',
            'annee' => 2024,
            'niveau' => 'L1',
            'fichier' => UploadedFile::fake()->create('nouveau.pdf', 10, 'application/pdf'),
        ])->assertRedirect(route('admin.epreuves.index'));

        $epreuve->refresh();

        $this->assertSame('nouveau.pdf', $epreuve->nom_original);
        Storage::disk(config('epreuves.disk'))->assertMissing($ancienChemin);
        Storage::disk(config('epreuves.disk'))->assertExists($epreuve->fichier);
    }

    public function test_deleting_an_epreuve_removes_its_file(): void
    {
        Storage::fake(config('epreuves.disk'));
        $this->actingAs(User::factory()->create());

        $association = $this->association();
        $chemin = 'epreuves/2024/asupprimer.pdf';
        Storage::disk(config('epreuves.disk'))->put($chemin, 'contenu');

        $epreuve = Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'fichier' => $chemin,
            'nom_original' => 'asupprimer.pdf',
            'annee' => 2024,
        ]);

        $this->delete(route('admin.epreuves.destroy', $epreuve))
            ->assertRedirect(route('admin.epreuves.index'));

        $this->assertDatabaseMissing('epreuves', ['id' => $epreuve->id]);
        Storage::disk(config('epreuves.disk'))->assertMissing($chemin);
    }

    public function test_create_form_offers_every_level(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.epreuves.create'))
            ->assertOk()
            ->assertSee('name="niveau"', false)
            ->assertSee('Licence 1')
            ->assertSee('Master 2');
    }

    public function test_edit_form_offers_every_level(): void
    {
        $this->actingAs(User::factory()->create());

        $epreuve = Epreuve::factory()->create(['niveau' => Niveau::M2]);

        $this->get(route('admin.epreuves.edit', $epreuve))
            ->assertOk()
            ->assertSee('name="niveau"', false)
            ->assertSee('Licence 1')
            ->assertSee('Master 2');
    }

    public function test_store_rejects_a_missing_level(): void
    {
        Storage::fake(config('epreuves.disk'));
        $this->actingAs(User::factory()->create());

        $association = $this->association();

        $this->post(route('admin.epreuves.store'), [
            'filiere_matiere_id' => $association->id,
            'titre' => 'Sans niveau',
            'annee' => 2024,
            'fichier' => UploadedFile::fake()->create('sujet.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('niveau');

        $this->assertDatabaseCount('epreuves', 0);
        Storage::disk(config('epreuves.disk'))->assertEmpty();
    }

    public function test_store_rejects_an_unknown_level(): void
    {
        Storage::fake(config('epreuves.disk'));
        $this->actingAs(User::factory()->create());

        $association = $this->association();

        $this->post(route('admin.epreuves.store'), [
            'filiere_matiere_id' => $association->id,
            'titre' => 'Niveau invalide',
            'annee' => 2024,
            'niveau' => 'L9',
            'fichier' => UploadedFile::fake()->create('sujet.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors(['niveau' => 'Ce niveau n’est pas valide.']);

        $this->assertDatabaseCount('epreuves', 0);
        Storage::disk(config('epreuves.disk'))->assertEmpty();
    }

    public function test_administrator_can_filter_epreuves_by_level(): void
    {
        $this->actingAs(User::factory()->create());

        $association = $this->association();

        Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'titre' => 'Sujet L1',
            'niveau' => Niveau::L1,
        ]);
        Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'titre' => 'Sujet M1',
            'niveau' => Niveau::M1,
        ]);

        $this->get(route('admin.epreuves.index', ['niveau' => 'M1']))
            ->assertOk()
            ->assertSee('Sujet M1')
            ->assertDontSee('Sujet L1');
    }

    public function test_update_changes_the_level(): void
    {
        $this->actingAs(User::factory()->create());

        $association = $this->association();
        $epreuve = Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'niveau' => Niveau::L1,
        ]);

        $this->put(route('admin.epreuves.update', $epreuve), [
            'filiere_matiere_id' => $association->id,
            'titre' => 'Niveau modifié',
            'annee' => 2024,
            'niveau' => 'M2',
        ])->assertRedirect(route('admin.epreuves.index'));

        $this->assertDatabaseHas('epreuves', ['id' => $epreuve->id, 'niveau' => 'M2']);
    }

    private function association(): FiliereMatiere
    {
        return FiliereMatiere::factory()->create();
    }
}
