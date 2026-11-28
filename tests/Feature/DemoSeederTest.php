<?php

namespace Tests\Feature;

use App\Enums\Niveau;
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

    public function test_demo_seeder_creates_three_filieres_and_three_matieres(): void
    {
        Storage::fake(config('epreuves.disk'));

        $this->seed(DemoSeeder::class);

        $this->assertSame(3, Filiere::count());
        $this->assertSame(3, Matiere::count());
        $this->assertSame(9, FiliereMatiere::count());
        $this->assertDatabaseHas('filieres', ['nom' => 'Filière A', 'slug' => 'filiere-a']);
        $this->assertDatabaseHas('matieres', ['nom' => 'Matière 3', 'code' => 'MAT3']);
    }

    public function test_demo_seeder_creates_one_valid_pdf_per_association(): void
    {
        Storage::fake(config('epreuves.disk'));

        $this->seed(DemoSeeder::class);

        $epreuves = Epreuve::all();

        $this->assertCount(45, $epreuves);
        $epreuves->each(function (Epreuve $epreuve): void {
            Storage::disk(config('epreuves.disk'))->assertExists($epreuve->fichier);
        });
        $this->assertDatabaseHas('epreuves', ['fichier' => 'epreuves/2024/demo-f1-m1.pdf']);
        $this->assertStringStartsWith(
            '%PDF-',
            Storage::disk(config('epreuves.disk'))->get($epreuves->first()->fichier),
        );
    }

    public function test_demo_seeder_creates_nine_epreuves_for_each_level(): void
    {
        Storage::fake(config('epreuves.disk'));

        $this->seed(DemoSeeder::class);

        foreach (Niveau::cases() as $niveau) {
            $this->assertSame(9, Epreuve::where('niveau', $niveau->value)->count());
        }
    }

    public function test_demo_seeder_keeps_the_same_catalog_on_a_second_run(): void
    {
        Storage::fake(config('epreuves.disk'));

        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertSame(3, Filiere::count());
        $this->assertSame(3, Matiere::count());
        $this->assertSame(9, FiliereMatiere::count());
        $this->assertSame(45, Epreuve::count());
    }

    public function test_seeded_catalog_is_browsable_and_downloadable(): void
    {
        Storage::fake(config('epreuves.disk'));

        $this->seed(DemoSeeder::class);

        $this->get(route('home', ['niveau' => 'L1']))
            ->assertOk()
            ->assertSee('Filière A');
        $this->get(route('filieres.show', 'filiere-a'))
            ->assertOk()
            ->assertSee('Matière 1');
        $this->get(route('filieres.matieres.show', ['filiere-a', 'MAT1']))
            ->assertOk()
            ->assertSee('2024');

        $epreuve = Epreuve::where('fichier', 'epreuves/2024/demo-f1-m1.pdf')->firstOrFail();

        $this->get(route('epreuves.download', $epreuve))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }
}
