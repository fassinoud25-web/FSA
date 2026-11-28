<?php

namespace Tests\Feature;

use App\Models\Epreuve;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DownloadControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_any_visitor_can_download_a_pdf_with_its_original_name(): void
    {
        Storage::fake(config('epreuves.disk'));

        $chemin = 'epreuves/2024/sujet.pdf';
        Storage::disk(config('epreuves.disk'))->put($chemin, '%PDF-1.4 contenu de test');

        $epreuve = Epreuve::factory()->create([
            'fichier' => $chemin,
            'nom_original' => 'sujet-2024.pdf',
        ]);

        $this->get(route('epreuves.download', $epreuve))
            ->assertOk()
            ->assertDownload('sujet-2024.pdf')
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_missing_file_returns_not_found(): void
    {
        Storage::fake(config('epreuves.disk'));

        $epreuve = Epreuve::factory()->create([
            'fichier' => 'epreuves/2024/absent.pdf',
        ]);

        $this->get(route('epreuves.download', $epreuve))
            ->assertNotFound();
    }
}
