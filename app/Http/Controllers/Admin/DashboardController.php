<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Epreuve;
use App\Models\Filiere;
use App\Models\Matiere;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'filieresCount' => Filiere::count(),
            'matieresCount' => Matiere::count(),
            'epreuvesCount' => Epreuve::count(),
        ]);
    }
}
