<?php

namespace Tests\Feature\Admin;

use App\Enums\Niveau;
use App\Models\Epreuve;
use App\Models\FiliereMatiere;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_dashboard_displays_cycles_and_links_to_filtered_levels(): void
    {
        $this->actingAs(User::factory()->create());

        $association = FiliereMatiere::factory()->create();
        Epreuve::factory()->count(2)->create([
            'filiere_matiere_id' => $association->id,
            'niveau' => Niveau::L1,
        ]);
        Epreuve::factory()->create([
            'filiere_matiere_id' => $association->id,
            'niveau' => Niveau::M2,
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Licences')
            ->assertSee('Masters')
            ->assertSee('Licence 1')
            ->assertSee('Master 2')
            ->assertSee('2 épreuves')
            ->assertSee('1 épreuve')
            ->assertSee(route('admin.epreuves.index', ['niveau' => 'L1']))
            ->assertSee(route('admin.epreuves.index', ['niveau' => 'M2']));
    }
}
