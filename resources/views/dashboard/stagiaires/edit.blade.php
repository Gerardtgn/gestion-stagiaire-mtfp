{{-- resources/views/dashboard/stagiaires/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier le stagiaire')
@section('page-title', 'Modifier le stagiaire')
@section('page-subtitle', 'Mettre à jour les informations du stagiaire')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Carte d'édition --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        {{-- En-tête --}}
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-8">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center text-white text-2xl font-bold">
                    {{ strtoupper(substr($stagiaire->nom, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">{{ $stagiaire->nom }}</h2>
                    <p class="text-white/80">{{ $stagiaire->niveau }} · {{ $stagiaire->ecole }}</p>
                </div>
            </div>
        </div>

        {{-- Formulaire --}}
        <form action="{{ route('stagiaires.update', $stagiaire) }}" method="POST" class="p-6 space-y-8">
            @csrf
            @method('PUT')

            {{-- Informations personnelles --}}
            <div>
                <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    Informations personnelles
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Nom --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nom <span class="text-red-500">*</span></label>
                        <input type="text" name="nom" value="{{ old('nom', $stagiaire->nom) }}"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('nom') border-red-500 @enderror"
                            required>
                        @error('nom')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $stagiaire->email) }}"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('email') border-red-500 @enderror"
                            required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Téléphone --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Téléphone <span class="text-red-500">*</span></label>
                        <input type="tel" name="telephone" value="{{ old('telephone', $stagiaire->telephone) }}"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('telephone') border-red-500 @enderror"
                            required>
                        @error('telephone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Sexe --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Sexe <span class="text-red-500">*</span></label>
                        <select name="sexe"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('sexe') border-red-500 @enderror"
                            required>
                            <option value="">Sélectionner le sexe</option>
                            <option value="M" {{ old('sexe', $stagiaire->sexe) === 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('sexe', $stagiaire->sexe) === 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Informations académiques --}}
            <div class="border-t border-slate-200 pt-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                    Informations académiques
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- École --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">École <span class="text-red-500">*</span></label>
                        <input type="text" name="ecole" value="{{ old('ecole', $stagiaire->ecole) }}"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('ecole') border-red-500 @enderror"
                            required>
                        @error('ecole')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Filière --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Filière <span class="text-red-500">*</span></label>
                        <input type="text" name="filiere" value="{{ old('filiere', $stagiaire->filiere) }}"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('filiere') border-red-500 @enderror"
                            required>
                        @error('filiere')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Niveau --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Niveau <span class="text-red-500">*</span></label>
                        <input type="text" name="niveau" value="{{ old('niveau', $stagiaire->niveau) }}"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('niveau') border-red-500 @enderror"
                            required>
                        @error('niveau')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Département --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Département <span class="text-red-500">*</span></label>
                        <select name="departement_id"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('departement_id') border-red-500 @enderror"
                            required>
                            <option value="">Sélectionner un département</option>
                            @foreach($departements as $dept)
                                <option value="{{ $dept->id }}" {{ old('departement_id', $stagiaire->departement_id) == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('departement_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Encadrement et dates --}}
            <div class="border-t border-slate-200 pt-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    Encadrement et dates
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Encadreur --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Encadreur <span class="text-red-500">*</span></label>
                        <select name="encadreur_id"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('encadreur_id') border-red-500 @enderror"
                            required>
                            <option value="">Sélectionner un encadreur</option>
                            @foreach($encadreurs as $enc)
                                <option value="{{ $enc->id }}" {{ old('encadreur_id', $stagiaire->encadreur_id) == $enc->id ? 'selected' : '' }}>
                                    {{ $enc->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('encadreur_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Statut --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Statut <span class="text-red-500">*</span></label>
                        <select name="statut"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('statut') border-red-500 @enderror"
                            required>
                            <option value="">Sélectionner un statut</option>
                            <option value="en cours" {{ old('statut', $stagiaire->statut) === 'en cours' ? 'selected' : '' }}>En cours</option>
                            <option value="terminé" {{ old('statut', $stagiaire->statut) === 'terminé' ? 'selected' : '' }}>Terminé</option>
                            <option value="suspendu" {{ old('statut', $stagiaire->statut) === 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                        </select>
                        @error('statut')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Date début --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Date de début <span class="text-red-500">*</span></label>
                        <input type="date" name="date_debut" value="{{ old('date_debut', $stagiaire->date_debut->format('Y-m-d')) }}"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('date_debut') border-red-500 @enderror"
                            required>
                        @error('date_debut')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Date fin --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Date de fin <span class="text-red-500">*</span></label>
                        <input type="date" name="date_fin" value="{{ old('date_fin', $stagiaire->date_fin->format('Y-m-d')) }}"
                            class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('date_fin') border-red-500 @enderror"
                            required>
                        @error('date_fin')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Certificat --}}
            <div class="border-t border-slate-200 pt-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Certificat
                </h3>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Certificat obtenu</label>
                    <input type="text" name="certificat" value="{{ old('certificat', $stagiaire->certificat) }}"
                        placeholder="Ex: Certificat d'internship, Attestation de stage..."
                        class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-lg focus:border-primary-500 focus:ring-0 transition @error('certificat') border-red-500 @enderror">
                    @error('certificat')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Boutons d'action --}}
            <div class="border-t border-slate-200 pt-6 flex gap-3">
                <button type="submit" class="flex-1 px-6 py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Enregistrer les modifications
                </button>
                <a href="{{ route('stagiaires.index') }}" class="flex-1 px-6 py-3 bg-slate-100 text-slate-900 font-semibold rounded-lg hover:bg-slate-200 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
