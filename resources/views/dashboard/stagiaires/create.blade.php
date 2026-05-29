@extends('layouts.app')

@section('title', 'Ajouter un stagiaire')
@section('page-title', 'Nouveau stagiaire')
@section('page-subtitle', 'Enregistrer un nouveau stagiaire dans le système')

@section('content')

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <form action="{{ route('stagiaires.store') }}" method="POST">
            @csrf
            
            {{-- Informations personnelles --}}
            <div class="mb-8">
                <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    Informations personnelles
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Nom --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Nom complet <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nom" value="{{ old('nom') }}" required
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700"
                               placeholder="Ex: Jean Dupont">
                    </div>
                    
                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700"
                               placeholder="Ex: jean.dupont@email.com">
                    </div>
                    
                    {{-- Téléphone --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Téléphone
                        </label>
                        <input type="text" name="telephone" value="{{ old('telephone') }}"
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700"
                               placeholder="Ex: +229 97 11 22 33">
                    </div>
                    
                    {{-- Sexe --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Sexe <span class="text-red-500">*</span>
                        </label>
                        <select name="sexe" required
                                class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 cursor-pointer">
                            <option value="">Sélectionner le sexe</option>
                            <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                    </div>
                    
                    {{-- École --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            École / Université <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="ecole" value="{{ old('ecole') }}" required
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700"
                               placeholder="Ex: EPAC">
                    </div>
                    
                    {{-- Filière --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Filière <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="filiere" value="{{ old('filiere') }}" required
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700"
                               placeholder="Ex: Génie Logiciel">
                    </div>
                    
                    {{-- Niveau d'études --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Niveau d'études <span class="text-red-500">*</span>
                        </label>
                        <select name="niveau" required
                                class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 cursor-pointer">
                            <option value="">Sélectionner un niveau</option>
                            <option value="BTS" {{ old('niveau') == 'BTS' ? 'selected' : '' }}>BTS</option>
                            <option value="Licence 1" {{ old('niveau') == 'Licence 1' ? 'selected' : '' }}>Licence 1</option>
                            <option value="Licence 2" {{ old('niveau') == 'Licence 2' ? 'selected' : '' }}>Licence 2</option>
                            <option value="Licence 3" {{ old('niveau') == 'Licence 3' ? 'selected' : '' }}>Licence 3</option>
                            <option value="Master 1" {{ old('niveau') == 'Master 1' ? 'selected' : '' }}>Master 1</option>
                            <option value="Master 2" {{ old('niveau') == 'Master 2' ? 'selected' : '' }}>Master 2</option>
                        </select>
                    </div>
                </div>
            </div>
            
            {{-- Informations de stage --}}
            <div class="mb-8">
                <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387" />
                    </svg>
                    Informations de stage
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Département --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Département <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="departement_id" id="departement-select" required
                                    class="flex-1 px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 cursor-pointer">
                                <option value="">Sélectionner un département</option>
                                @foreach($departements as $departement)
                                    <option value="{{ $departement->id }}" {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
                                        {{ $departement->nom }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" onclick="openCreateDepartementModal()"
                                    class="shrink-0 px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-700 transition"
                                    title="Créer un nouveau département">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    {{-- Encadreur --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Encadreur <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="encadreur_id" id="encadreur-select" required
                                    class="flex-1 px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 cursor-pointer">
                                <option value="">Sélectionner un encadreur</option>
                                @foreach($encadreurs as $encadreur)
                                    <option value="{{ $encadreur->id }}" {{ old('encadreur_id') == $encadreur->id ? 'selected' : '' }}>
                                        {{ $encadreur->nom }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" onclick="openCreateEncadreurModal()"
                                    class="shrink-0 px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-700 transition"
                                    title="Créer un nouvel encadreur">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    {{-- Date de début --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Date de début <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="date_debut" value="{{ old('date_debut') }}" required
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700">
                    </div>
                    
                    {{-- Duree--}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Durée(mois) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="duree" value="{{ old('duree') }}" required
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700">
                    </div>
                    
                </div>
            </div>
            
            {{-- Boutons d'action --}}
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-slate-100">
                <a href="{{ route('stagiaires.index') }}" 
                   class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Annuler
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-primary-600 text-white text-sm font-semibold hover:bg-primary-700 active:scale-95 transition shadow-md shadow-primary-200">
                    Enregistrer le stagiaire
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ════════════════════════════
     MODAL : CRÉER UN DÉPARTEMENT
════════════════════════════ --}}
<div id="modal-create-departement" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeCreateDepartementModal()"></div>
    <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 transform transition-all duration-300 scale-95 opacity-0" id="modal-departement-panel">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-slate-800">Nouveau département</h3>
            <button onclick="closeCreateDepartementModal()" class="p-1.5 rounded-xl hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <form id="form-create-departement" onsubmit="createDepartement(event)">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Nom du département <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nom" id="departement-nom" required
                       class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700"
                       placeholder="Ex: Informatique">
                <p id="departement-error" class="text-xs text-red-500 mt-1 hidden"></p>
            </div>
            
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeCreateDepartementModal()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Annuler
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-primary-600 text-white text-sm font-semibold hover:bg-primary-700 transition flex items-center gap-2">
                    <span id="departement-btn-text">Créer</span>
                    <span id="departement-loader" class="hidden">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ════════════════════════════
     MODAL : CRÉER UN ENCADREUR
════════════════════════════ --}}
<div id="modal-create-encadreur" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeCreateEncadreurModal()"></div>
    <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 transform transition-all duration-300 scale-95 opacity-0" id="modal-encadreur-panel">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-slate-800">Nouvel encadreur</h3>
            <button onclick="closeCreateEncadreurModal()" class="p-1.5 rounded-xl hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <form id="form-create-encadreur" onsubmit="createEncadreur(event)">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nom" id="encadreur-nom" required
                           class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700"
                           placeholder="Ex: M. Koffi Agbo">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" id="encadreur-email"
                           class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700"
                           placeholder="Ex: koffi.agbo@email.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Téléphone</label>
                    <input type="text" name="telephone" id="encadreur-telephone"
                           class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700"
                           placeholder="Ex: +229 97 11 22 33">
                </div>
                <p id="encadreur-error" class="text-xs text-red-500 hidden"></p>
            </div>
            
            <div class="flex gap-3 justify-end mt-6">
                <button type="button" onclick="closeCreateEncadreurModal()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Annuler
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-primary-600 text-white text-sm font-semibold hover:bg-primary-700 transition flex items-center gap-2">
                    <span id="encadreur-btn-text">Créer</span>
                    <span id="encadreur-loader" class="hidden">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ═══════════════════════════════
//  Modals
// ═══════════════════════════════
function openModal(modalId, panelId) {
    const modal = document.getElementById(modalId);
    const panel = document.getElementById(panelId);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    
    requestAnimationFrame(() => {
        panel.classList.remove('scale-95', 'opacity-0');
        panel.classList.add('scale-100', 'opacity-100');
    });
}

function closeModal(modalId, panelId) {
    const modal = document.getElementById(modalId);
    const panel = document.getElementById(panelId);
    panel.classList.remove('scale-100', 'opacity-100');
    panel.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }, 200);
}

// ═══════════════════════════════
//  Création Département
// ═══════════════════════════════
function openCreateDepartementModal() {
    document.getElementById('departement-nom').value = '';
    document.getElementById('departement-error').classList.add('hidden');
    openModal('modal-create-departement', 'modal-departement-panel');
    document.getElementById('departement-nom').focus();
}

function closeCreateDepartementModal() {
    closeModal('modal-create-departement', 'modal-departement-panel');
}

function createDepartement(event) {
    event.preventDefault();
    
    const nom = document.getElementById('departement-nom').value.trim();
    const errorEl = document.getElementById('departement-error');
    const btnText = document.getElementById('departement-btn-text');
    const loader = document.getElementById('departement-loader');
    
    if (!nom) {
        errorEl.textContent = 'Le nom du département est requis.';
        errorEl.classList.remove('hidden');
        return;
    }
    
    // Afficher loader
    btnText.classList.add('hidden');
    loader.classList.remove('hidden');
    
    fetch('{{ route("departements.store-ajax") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: JSON.stringify({ nom: nom })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Ajouter l'option au select
            const select = document.getElementById('departement-select');
            const option = new Option(data.departement.nom, data.departement.id, true, true);
            select.add(option);
            closeCreateDepartementModal();
        } else {
            errorEl.textContent = data.message || 'Une erreur est survenue.';
            errorEl.classList.remove('hidden');
        }
    })
    .catch(error => {
        errorEl.textContent = 'Erreur réseau. Veuillez réessayer.';
        errorEl.classList.remove('hidden');
    })
    .finally(() => {
        btnText.classList.remove('hidden');
        loader.classList.add('hidden');
    });
}

// ═══════════════════════════════
//  Création Encadreur
// ═══════════════════════════════
function openCreateEncadreurModal() {
    document.getElementById('encadreur-nom').value = '';
    document.getElementById('encadreur-email').value = '';
    document.getElementById('encadreur-telephone').value = '';
    document.getElementById('encadreur-error').classList.add('hidden');
    openModal('modal-create-encadreur', 'modal-encadreur-panel');
    document.getElementById('encadreur-nom').focus();
}

function closeCreateEncadreurModal() {
    closeModal('modal-create-encadreur', 'modal-encadreur-panel');
}

function createEncadreur(event) {
    event.preventDefault();
    
    const nom = document.getElementById('encadreur-nom').value.trim();
    const email = document.getElementById('encadreur-email').value.trim();
    const telephone = document.getElementById('encadreur-telephone').value.trim();
    const errorEl = document.getElementById('encadreur-error');
    const btnText = document.getElementById('encadreur-btn-text');
    const loader = document.getElementById('encadreur-loader');
    
    if (!nom) {
        errorEl.textContent = 'Le nom de l\'encadreur est requis.';
        errorEl.classList.remove('hidden');
        return;
    }
    
    // Afficher loader
    btnText.classList.add('hidden');
    loader.classList.remove('hidden');
    
    fetch('{{ route("encadreurs.store-ajax") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: JSON.stringify({ 
            nom: nom,
            email: email,
            telephone: telephone
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Ajouter l'option au select
            const select = document.getElementById('encadreur-select');
            const option = new Option(data.encadreur.nom, data.encadreur.id, true, true);
            select.add(option);
            closeCreateEncadreurModal();
        } else {
            errorEl.textContent = data.message || 'Une erreur est survenue.';
            errorEl.classList.remove('hidden');
        }
    })
    .catch(error => {
        errorEl.textContent = 'Erreur réseau. Veuillez réessayer.';
        errorEl.classList.remove('hidden');
    })
    .finally(() => {
        btnText.classList.remove('hidden');
        loader.classList.add('hidden');
    });
}

// Fermer avec Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeCreateDepartementModal();
        closeCreateEncadreurModal();
    }
});
</script>
@endpush