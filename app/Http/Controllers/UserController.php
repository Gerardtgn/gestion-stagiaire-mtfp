<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

/**
     * Formulaire de création
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Enregistrer un nouvel utilisateur
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|string',
            'contact' => 'nullable|string|max:30',
            'password' => 'required|min:6',
        ]);

        User::create([
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'contact' => $validated['contact'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Formulaire d'édition
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Mise à jour utilisateur
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'contact' => 'nullable|string|max:30',
        ]);

        $user->nom = $validated['nom'];
        $user->email = $validated['email'];
        $user->contact = $validated['contact'] ?? null;


        $user->save();

        return redirect()->route('profile.index')
            ->with('success', 'Profile mis à jour avec succès.');
    }

    /**
     * Modification mot de passe
     */

    public function updatePassword(Request $request)
{
    
    $user = auth()->user();

    $validated = $request->validate([
        'password_actuel' => ['required'],
        'password_new' => [
            'required',
            'min:8',
            'confirmed'
        ],
    ]);

    // Vérification du mot de passe actuel
    if (!Hash::check($validated['password_actuel'], $user->password)) {
        return back()->withErrors([
            'password_actuel' => 'Le mot de passe actuel est incorrect.'
        ])->withInput();
    }

    // Mise à jour du mot de passe
    $user->password = Hash::make($validated['password_new']);
    $user->save();

    return redirect()
        ->route('profile.index')
        ->with('success', 'Mot de passe mis à jour avec succès.');
}

    /**
     * Suppression utilisateur
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur supprimé.');
    }
    public function me()
    {
        return view('dashboard.profile.index');
    }
    // Gerard_2003@
}
