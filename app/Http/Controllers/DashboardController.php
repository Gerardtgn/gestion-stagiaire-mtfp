<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stagiaire;

class DashboardController extends Controller
{
    public function index()
    {
        $stagiaires =  Stagiaire::active()->count() ;
        $archivedStagiaires = Stagiaire::archived()->count();
        $finishedStagiaires = Stagiaire::where('statut', 'terminé')->count() + $archivedStagiaires;
        $suspendedStagiaires = Stagiaire::where('statut', 'suspendu')->count();

        $recentStagiaires = Stagiaire::active()
            ->with(['departement'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        return view('dashboard.index', 
        compact(
            'stagiaires',
            'finishedStagiaires',
            'suspendedStagiaires',
            'archivedStagiaires',
            'recentStagiaires'
         ));
    }
}