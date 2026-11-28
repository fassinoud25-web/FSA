<?php

namespace App\Http\Controllers;

use App\Models\Epreuve;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    public function __invoke(Epreuve $epreuve): StreamedResponse
    {
        $disque = Storage::disk(config('epreuves.disk'));

        abort_unless($disque->exists($epreuve->fichier), 404);

        return $disque->download(
            $epreuve->fichier,
            $epreuve->nom_original,
            ['Content-Type' => 'application/pdf'],
        );
    }
}
