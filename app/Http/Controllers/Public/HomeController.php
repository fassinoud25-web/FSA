<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('public.home', [
            'filieres' => Filiere::withCount(['matieres', 'epreuves'])
                ->orderBy('nom')
                ->get(),
        ]);
    }
}
