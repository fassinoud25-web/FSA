<?php

namespace Database\Seeders;

use App\Enums\Niveau;
use App\Models\Epreuve;
use App\Models\Filiere;
use App\Models\FiliereMatiere;
use App\Models\Matiere;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    use WithoutModelEvents;

    private const FILIERES = [
        ['nom' => 'Filière A', 'slug' => 'filiere-a'],
        ['nom' => 'Filière 2', 'slug' => 'filiere-2'],
        ['nom' => 'Filière 3', 'slug' => 'filiere-3'],
    ];

    private const NOMBRE_MATIERES = 3;

    private const ANNEE = 2024;

    /**
     * Seed the application's database with a predictable demo catalog.
     */
    public function run(): void
    {
        $disk = Storage::disk(config('epreuves.disk'));

        $matieres = collect(range(1, self::NOMBRE_MATIERES))->mapWithKeys(function (int $numero): array {
            $matiere = Matiere::updateOrCreate(
                ['code' => sprintf('MAT%d', $numero)],
                [
                    'nom' => "Matière {$numero}",
                    'description' => "Matière de démonstration n°{$numero}.",
                ],
            );

            return [$numero => $matiere];
        });

        foreach (self::FILIERES as $index => $filiereDemo) {
            $numeroFiliere = $index + 1;

            $filiere = Filiere::updateOrCreate(
                ['slug' => $filiereDemo['slug']],
                [
                    'nom' => $filiereDemo['nom'],
                    'description' => "Filière de démonstration n°{$numeroFiliere}.",
                ],
            );

            foreach ($matieres as $numeroMatiere => $matiere) {
                $association = FiliereMatiere::firstOrCreate([
                    'filiere_id' => $filiere->id,
                    'matiere_id' => $matiere->id,
                ]);

                foreach (Niveau::cases() as $niveau) {
                    $this->ensureEpreuve(
                        $disk,
                        $niveau,
                        $matiere,
                        $association,
                        $numeroFiliere,
                        $numeroMatiere,
                    );
                }
            }
        }
    }

    /**
     * Create the demo PDF only when the associated record or the file is missing.
     */
    private function ensureEpreuve(
        Filesystem $disk,
        Niveau $niveau,
        Matiere $matiere,
        FiliereMatiere $association,
        int $numeroFiliere,
        int $numeroMatiere,
    ): void {
        $titre = sprintf('Épreuve Filière %d — %s %d', $numeroFiliere, $matiere->nom, self::ANNEE);
        $nomFichier = $niveau === Niveau::L1
            ? sprintf('demo-f%d-m%d.pdf', $numeroFiliere, $numeroMatiere)
            : sprintf('demo-%s-f%d-m%d.pdf', strtolower($niveau->value), $numeroFiliere, $numeroMatiere);
        $fichier = sprintf(
            '%s/%d/%s',
            config('epreuves.directory'),
            self::ANNEE,
            $nomFichier,
        );

        $epreuve = Epreuve::firstOrCreate(
            [
                'filiere_matiere_id' => $association->id,
                'niveau' => $niveau,
                'annee' => self::ANNEE,
            ],
            [
                'titre' => $titre,
                'fichier' => $fichier,
                'nom_original' => $nomFichier,
            ],
        );

        if (! $disk->exists($epreuve->fichier)) {
            $libelle = sprintf('%s — Epreuve F%d M%d %d', $niveau->value, $numeroFiliere, $numeroMatiere, self::ANNEE);
            $disk->put($epreuve->fichier, $this->pdf($libelle));
        }
    }

    /**
     * Build a minimal valid one-page PDF for the demo.
     */
    private function pdf(string $libelle): string
    {
        $stream = 'BT /F1 12 Tf 72 720 Td ('.$libelle.') Tj ET';

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= 'xref'."\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf."trailer\n<< /Root 1 0 R /Size ".(count($objects) + 1)." >>\nstartxref\n{$xrefOffset}\n%%EOF\n";
    }
}
