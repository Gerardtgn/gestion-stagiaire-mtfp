<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Http\Request;

class DepartementController extends Controller
{
    /**
     * Crée un département via AJAX.
     */
    public function storeAjax(Request $request)
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:departements,nom'],
        ]);

        $departement = Departement::create([
            'nom' => $request->nom,
        ]);

        return response()->json([
            'success'     => true,
            'departement' => $departement,
        ]);
    }
}