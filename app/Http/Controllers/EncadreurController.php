<?php

namespace App\Http\Controllers;

use App\Models\Encadreur;
use Illuminate\Http\Request;

class EncadreurController extends Controller
{
    /**
     * Crée un encadreur via AJAX.
     */
    public function storeAjax(Request $request)
    {
        $request->validate([
            'nom'       => ['required', 'string', 'max:255'],
            'email'     => ['nullable', 'email', 'unique:encadreurs,email'],
            'telephone' => ['nullable', 'string', 'max:20'],
        ]);

        $encadreur = Encadreur::create([
            'nom'       => $request->nom,
            'email'     => $request->email,
            'telephone' => $request->telephone,
        ]);

        return response()->json([
            'success'   => true,
            'encadreur' => $encadreur,
        ]);
    }
}