<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Stagiaire;
use Illuminate\Support\Facades\Hash;
use App\Models\Departement;
use App\Models\Encadreur;
use Illuminate\Validation\Rule;
//Exception
use Exception;
class StagiaireController extends Controller
{
    public function index()
    {
            $stagiaires = Stagiaire::with(['departement', 'encadreur'])
            ->where('statut', '!=', 'archivé')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            // dd($stagiaires);

        // return view('stagiaires.index', compact('stagiaires'));
        return view('dashboard.stagiaires.index', compact('stagiaires'));
    }

    public function create()
    {
        $departements = Departement::orderBy('nom')->get();
        $encadreurs = Encadreur::orderBy('nom')->get();

        // return view('stagiaires.create', compact('departements', 'encadreurs'));
        return view('dashboard.stagiaires.create', compact('departements', 'encadreurs'));
    }


    /**
     * Enregistre un nouveau stagiaire.
     */
    public function store(Request $request)
    {
       try{
         // dd($request->all());
        $validated = $request->validate([
            'nom'            => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'unique:stagiaires,email'],
            'telephone'      => ['nullable', 'string', 'max:20'],
            'sexe'           => ['required', 'in:M,F'],
            'ecole'          => ['required', 'string', 'max:255'],
            'filiere'        => ['required', 'string', 'max:255'],
            'niveau'         => ['required', 'string', 'max:50'],
            'date_debut'     => ['required', 'date'],
            'duree'       => ['required', 'integer', 'min:1'],
            'departement_id' => ['required', 'exists:departements,id'],
            'encadreur_id'   => ['required', 'exists:encadreurs,id'],
        ]);
        

        // Générer le nom du certificat
       // Pas ici
       $validated['date_fin'] = \Carbon\Carbon::parse($validated['date_debut'])->addMonths((int)$validated['duree'])->format('Y-m-d');

        $validated['statut'] = 'en cours';
        // dd($validated);

        Stagiaire::create($validated);

        return redirect()
            ->route('stagiaires.index')
            ->with('success', 'Stagiaire créé avec succès.');
       }
       catch(Exception $e){
        return back()->withErrors(['error' => 'Une erreur est survenue lors de la création du stagiaire.']);
       }
    }


        /**
     * Affiche le formulaire de modification.
     */
    public function edit(Stagiaire $stagiaire)
    {
        $departements = Departement::orderBy('nom')->get();
        $encadreurs = Encadreur::orderBy('nom')->get();

        return view('dashboard.stagiaires.edit', compact('stagiaire', 'departements', 'encadreurs'));
    }


    public function archive()
    {
        $stagiaires = Stagiaire::archived()
            ->with(['departement', 'encadreur'])
            ->orderBy('archived_at', 'desc')
            ->paginate(10);

        return view('dashboard.stagiaires.archive', compact('stagiaires'));
    }
    public function archiver(Stagiaire $stagiaire)
    {
        $stagiaire->update(['statut' => 'archivé', 'archived_at' => now()]);
        return redirect()->route('stagiaires.index')->with('success', 'Stagiaire archivé avec succès.');
    }
/**
     * Met à jour un stagiaire.
     */
    public function update(Request $request, Stagiaire $stagiaire)
    {
        try{
            $validated = $request->validate([
            'nom'            => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'unique:stagiaires,email,' . $stagiaire->id],
            'telephone'      => ['nullable', 'string', 'max:20'],
            'sexe'           => ['required', 'in:M,F'],
            'ecole'          => ['required', 'string', 'max:255'],
            'filiere'        => ['required', 'string', 'max:255'],
            'niveau'         => ['required', 'string', 'max:50'],
            'date_debut'     => ['required', 'date'],
            'date_fin'       => ['required', 'date', 'after:date_debut'],
            'statut'         => ['required', Rule::in(['en cours', 'terminé', 'suspendu']),],
            'departement_id' => ['required', 'exists:departements,id'],
            'encadreur_id'   => ['required', 'exists:encadreurs,id'],
        ]);

        $stagiaire->update($validated);

        return redirect()
            ->route('stagiaires.index')
            ->with('success', 'Stagiaire mis à jour avec succès.');
        }
        catch(Exception $e){
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour du stagiaire.']);
        }
    }

    /**
     * Supprime un stagiaire.
     */
    public function destroy(Stagiaire $stagiaire)
    {
        $stagiaire->delete();

        return redirect()
            ->route('stagiaires.index')
            ->with('success', 'Stagiaire supprimé avec succès.');
    }

    public function restorer(Stagiaire $stagiaire)
    {
        $stagiaire->update(['archived_at' => null]);
        $stagiaire->update(['statut' => 'restoré']);

        return redirect()
            ->route('stagiaires.index')
            ->with('success', 'Stagiaire restauré avec succès.');
    }
}