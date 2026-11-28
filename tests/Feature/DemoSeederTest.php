<?php

namespace Tests\Feature;

use App\Models\Epreuve;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\Matiere;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_demo_seeder_creates_ten_filieres_and_ten_matieres(): void
    {
        Storage::fake(config('epreuves.disk'));

        $this->seed(DemoSeeder::class);

        $this->assertSame(10, Filiere::count());
        $this->assertSame(10, Matiere::count());
        $this->assertSame(100, FiliereMatiere::count());
        $this->assertDatabaseHas('filieres', ['nom' => 'Filière 1', 'slug' => 'filiere-1']);
        $this->assertDatabaseHas('matieres', ['nom' => 'Matière 10', 'code' => 'MAT10']);
    }

    public function test_demo_seeder_creates_one_valid_pdf_per_association(): void
    {
        Storage::fake(config('epreuves.disk'));

        $this->seed(DemoSeeder::class);

        $epreuves = Epreuve::all();

        $this->assertCount(100, $epreuves);
        $epreuves->each(function (Epreuve $epreuve): void {
            Storage::disk(config('epreuves.disk'))->assertExists($epreuve->fichier);
        });
        $this->assertDatabaseHas('epreuves', ['fichier' => 'epreuves/2024/demo-f1-m1.pdf']);
        $this->assertStringStartsWith(
            '%PDF-',
            Storage::disk(config('epreuves.disk'))->get($epreuves->first()->fichier),
        );
    }

    public function test_demo_seeder_keeps_the_same_catalog_on_a_second_run(): void
    {
        Storage::fake(config('epreuves.disk'));

        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertSame(10, Filiere::count());
        $this->assertSame(10, Matiere::count());
        $this->assertSame(100, FiliereMatiere::count());
        $this->assertSame(100, Epreuve::count());
    }

    public function test_seeded_catalog_is_browsable_and_downloadable(): void
    {
        Storage::fake(config('epreuves.disk'));

        $this->seed(DemoSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Filière 1');
        $this->get(route('filieres.show', 'filiere-1'))
            ->assertOk()
            ->assertSee('Matière 1');
        $this->get(route('filieres.matieres.show', ['filiere-1', 'MAT1']))
            ->assertOk()
            ->assertSee('2024');

        $epreuve = Epreuve::where('fichier', 'epreuves/2024/demo-f1-m1.pdf')->firstOrFail();

        $this->get(route('epreuves.download', $epreuve))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }
}
