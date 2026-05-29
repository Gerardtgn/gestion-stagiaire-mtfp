

{{-- resources/views/dashboard/stagiaires/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Liste des stagiaires')
@section('page-title', 'Liste des stagiaires')
@section('page-subtitle', 'Gestion et suivi de tous les stagiaires')

@section('content')

@php
// Palette de couleurs pour les départements (générée dynamiquement)
$couleursDepartements = [
    'bg-blue-100 text-blue-700',
    'bg-emerald-100 text-emerald-700',
    'bg-violet-100 text-violet-700',
    'bg-amber-100 text-amber-700',
    'bg-pink-100 text-pink-700',
    'bg-cyan-100 text-cyan-700',
    'bg-rose-100 text-rose-700',
    'bg-indigo-100 text-indigo-700',
    'bg-teal-100 text-teal-700',
    'bg-orange-100 text-orange-700',
];

// Palette de couleurs pour les avatars (basée sur la première lettre)
$couleursAvatars = [
    'A' => 'bg-blue-500', 'B' => 'bg-emerald-500', 'C' => 'bg-violet-500',
    'D' => 'bg-amber-500', 'E' => 'bg-pink-500',   'F' => 'bg-cyan-500',
    'G' => 'bg-rose-500', 'H' => 'bg-indigo-500',  'I' => 'bg-teal-500',
    'J' => 'bg-primary-500', 'K' => 'bg-orange-500', 'L' => 'bg-blue-600',
    'M' => 'bg-emerald-600', 'N' => 'bg-violet-600', 'O' => 'bg-amber-600',
    'P' => 'bg-pink-600',   'Q' => 'bg-cyan-600',    'R' => 'bg-rose-600',
    'S' => 'bg-indigo-600', 'T' => 'bg-teal-600',    'U' => 'bg-orange-600',
    'V' => 'bg-blue-700',   'W' => 'bg-emerald-700', 'X' => 'bg-violet-700',
    'Y' => 'bg-amber-700',  'Z' => 'bg-pink-700',
];

// Statuts et leurs couleurs
$statutClass = [
    'en cours'   => 'bg-green-100 text-green-700 ring-green-200',
    'terminé'    => 'bg-slate-100 text-slate-500 ring-slate-200',
    'suspendu'   => 'bg-yellow-100 text-yellow-700 ring-yellow-200',
];

// Index pour alterner les couleurs des départements
$deptColorIndex = 0;
$deptColorMap = [];

// Assigner une couleur unique à chaque département
foreach ($stagiaires as $stagiaire) {
    $deptNom = $stagiaire->departement->nom ?? 'Inconnu';
    if (!isset($deptColorMap[$deptNom])) {
        $deptColorMap[$deptNom] = $couleursDepartements[$deptColorIndex % count($couleursDepartements)];
        $deptColorIndex++;
    }
}
@endphp

{{-- ── Loader overlay ── --}}
<div id="loader-overlay" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl p-6 shadow-xl flex flex-col items-center gap-3">
        <div class="animate-spin rounded-full h-10 w-10 border-4 border-primary-500 border-t-transparent"></div>
        <p id="loader-text" class="text-sm font-semibold text-slate-600">Archivage en cours...</p>
    </div>
</div>

{{-- ── Message de succès ── --}}
<div id="success-message" class="hidden fixed top-4 right-4 z-50 bg-emerald-50 border border-emerald-200 rounded-xl p-4 shadow-lg flex items-center gap-3 animate-slide-in">
    <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
        </svg>
    </div>
    <div>
        <p class="text-sm font-semibold text-emerald-800">Archivé avec succès</p>
        <p class="text-xs text-emerald-600">Le stagiaire a été archivé</p>
    </div>
    <button onclick="hideSuccessMessage()" class="ml-4 text-emerald-400 hover:text-emerald-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
    </button>
</div>

{{-- ── Barre d'actions ── --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">

    {{-- Recherche --}}
    <div class="relative flex-1 max-w-sm">
        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
        </span>
        <input type="text" id="search-input" placeholder="Rechercher un stagiaire…"
               class="w-full pl-9 pr-4 py-2.5 text-lg bg-white border border-slate-200 rounded-xl
                      focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent
                      placeholder:text-slate-400 text-slate-700 shadow-sm transition">
    </div>

    {{-- Filtres + bouton ajout --}}
    <div class="flex items-center gap-2 flex-wrap">

        <select id="filter-statut"
                class="text-lg bg-white border border-slate-200 rounded-xl px-3 py-2.5
                       focus:outline-none focus:ring-2 focus:ring-primary-400 text-slate-600 shadow-sm cursor-pointer">
            <option value="">Tous les statuts</option>
            <option value="en cours">En cours</option>
            <option value="terminé">Terminé</option>
            <option value="suspendu">Suspendu</option>
            <option value="restoré">Restauré</option>
        </select>

        <select id="filter-dept"
                class="text-lg bg-white border border-slate-200 rounded-xl px-3 py-2.5
                       focus:outline-none focus:ring-2 focus:ring-primary-400 text-slate-600 shadow-sm cursor-pointer">
            <option value="">Tous les départements</option>
            @foreach($deptColorMap as $nom => $color)
                <option value="{{ $nom }}">{{ $nom }}</option>
            @endforeach
        </select>

        {{-- Toggle Vue --}}
        <div class="flex items-center bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
            <button id="btn-table" onclick="setView('table')"
                    class="p-2.5 text-primary-600 bg-primary-50 transition" title="Vue tableau">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c-.621 0-1.125.504-1.125 1.125v1.5m2.25-2.625h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m7.5-2.625c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-7.5 0h7.5" />
                </svg>
            </button>
            <button id="btn-cards" onclick="setView('cards')"
                    class="p-2.5 text-slate-400 hover:text-primary-600 transition" title="Vue cartes">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                </svg>
            </button>
        </div>

        <a href="{{ route('stagiaires.create') }}"
           class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 text-white text-lg font-semibold
                  hover:bg-primary-700 active:scale-95 transition-all shadow-md shadow-primary-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span class="hidden sm:inline">Nouveau stagiaire</span>
            <span class="sm:hidden">Ajouter</span>
        </a>
    </div>
</div>

{{-- Compteur --}}
<div class="flex items-center gap-2 mb-4">
    <p class="text-xs text-slate-500">
        <span id="result-count" class="font-semibold text-slate-700">{{ $stagiaires->total() }}</span>
        stagiaires trouvés
    </p>
</div>

{{-- ════════════════════════════
     VUE TABLEAU
════════════════════════════ --}}
<div id="vue-table" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="stagiaires-table">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left text-[14px] font-semibold text-slate-500 uppercase tracking-wider px-5 py-3.5">Stagiaire</th>
                    <th class="text-left text-[14px] font-semibold text-slate-500 uppercase tracking-wider px-4 py-3.5 hidden md:table-cell">Département</th>
                    <th class="text-left text-[14px] font-semibold text-slate-500 uppercase tracking-wider px-4 py-3.5 hidden lg:table-cell">Encadreur</th>
                    <th class="text-left text-[14px] font-semibold text-slate-500 uppercase tracking-wider px-4 py-3.5 hidden xl:table-cell">Période</th>
                    <th class="text-left text-[14px] font-semibold text-slate-500 uppercase tracking-wider px-4 py-3.5 hidden xl:table-cell">Certificats</th>
                    <th class="text-left text-[14px] font-semibold text-slate-500 uppercase tracking-wider px-4 py-3.5">Statut</th>
                    <th class="text-right text-[14px] font-semibold text-slate-500 uppercase tracking-wider px-5 py-3.5">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50" id="table-body">
                @foreach ($stagiaires as $stagiaire)
                @php
                    $initiale = strtoupper(substr($stagiaire->nom, 0, 1));
                    $bg = $couleursAvatars[$initiale] ?? 'bg-primary-500';
                    $deptNom = $stagiaire->departement->nom ?? 'Inconnu';
                    $deptColor = $deptColorMap[$deptNom] ?? 'bg-slate-100 text-slate-600';
                    $statut = $stagiaire->statut;
                    $stat = $statutClass[$statut] ?? 'bg-slate-100 text-slate-500 ring-slate-200';
                @endphp
                <tr class="stagiaire-row hover:bg-slate-50/70 transition-colors"
                    data-nom="{{ strtolower($stagiaire->nom) }}"
                    data-statut="{{ $statut }}"
                    data-dept="{{ $deptNom }}"
                    data-id="{{ $stagiaire->id }}">

                    {{-- Stagiaire --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full {{ $bg }} flex items-center justify-center text-white text-sm font-bold shrink-0">
                                {{ $initiale }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-[16px] font-semibold text-slate-800 truncate">{{ $stagiaire->nom }}</p>
                                <p class="text-[14px] text-slate-400 truncate">{{ $stagiaire->email }}</p>
                                <p class="text-[14px] text-slate-400 mt-0.5 md:hidden">{{ $deptNom }} · {{ $stagiaire->niveau }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Département --}}
                    <td class="px-4 py-4 hidden md:table-cell">
                        <div class="flex flex-col gap-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[14px] font-semibold w-fit {{ $deptColor }}">
                                {{ $deptNom }}
                            </span>
                            <span class="text-[13px] text-slate-400">{{ $stagiaire->niveau }} · {{ $stagiaire->ecole }}</span>
                        </div>
                    </td>

                    {{-- Encadreur --}}
                    <td class="px-4 py-4 hidden lg:table-cell">
                        <p class="text-[14px] text-slate-700 font-medium">{{ $stagiaire->encadreur->nom ?? 'N/A' }}</p>
                        <p class="text-[13px] text-slate-400 mt-0.5">{{ $stagiaire->telephone }}</p>
                    </td>

                    {{-- Période --}}
                    <td class="px-4 py-4 hidden xl:table-cell">
                        <div class="flex items-center gap-1.5 text-[13px] text-slate-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 9v7.5" />
                            </svg>
                            <span>{{ $stagiaire->date_debut->format('d M Y') }} → {{ $stagiaire->date_fin->format('d M Y') }}</span>
                        </div>
                    </td>

                    {{-- Certificats --}}
                    <td class="px-4 py-4 hidden xl:table-cell">
                        @if($stagiaire->certificat)
                            <span class="inline-flex items-center gap-1 text-[13px] text-indigo-600 font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                                </svg>
                                {{ $stagiaire->certificat }}
                            </span>
                        @else
                            <span class="text-[13px] text-slate-300 italic">Non généré</span>
                        @endif
                    </td>

                    {{-- Statut --}}
                    <td class="px-4 py-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold ring-1 {{ $stat }}">
                            <span class="w-1.5 h-1.5 rounded-full
                                {{ in_array($statut, ['Actif', 'En cours', 'en cours']) ? 'bg-green-500' : 'bg-slate-400' }}">
                            </span>
                            {{ $statut }}
                        </span>
                    </td>

                    {{-- Actions --}}
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button type="button"
                                    onclick="openModal({{ $stagiaire->id }})"
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-primary-600 hover:bg-primary-50 transition" title="Voir le dossier">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                            <a href="{{ route('stagiaires.edit', $stagiaire->id) }}"
                               class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition" title="Modifier">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                </svg>
                            </a>
                            <button type="button"
                                    onclick="confirmArchive({{ $stagiaire->id }})"
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition" title="Archiver">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                </svg>
                            </button>
                            <button type="button"
                                    onclick="confirmDelete({{ $stagiaire->id }})"
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Supprimer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Empty state --}}
    <div id="empty-state" class="hidden py-16 text-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
        </svg>
        <p class="text-sm font-semibold text-slate-400">Aucun stagiaire trouvé</p>
        <p class="text-xs text-slate-300 mt-1">Essayez de modifier vos filtres</p>
    </div>

    {{-- Pagination --}}
    <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $stagiaires->links() }}
    </div>
</div>

{{-- ════════════════════════════
     VUE CARTES (version compacte avec données réelles)
════════════════════════════ --}}
<div id="vue-cards" class="hidden">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4" id="cards-body">
        @foreach ($stagiaires as $stagiaire)
        @php
            $initiale = strtoupper(substr($stagiaire->nom, 0, 1));
            $bg = $couleursAvatars[$initiale] ?? 'bg-primary-500';
            $deptNom = $stagiaire->departement->nom ?? 'Inconnu';
            $deptColor = $deptColorMap[$deptNom] ?? 'bg-slate-100 text-slate-600';
            $statut = $stagiaire->statut;
            $stat = $statutClass[$statut] ?? 'bg-slate-100 text-slate-500 ring-slate-200';
        @endphp
        <div class="stagiaire-card bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden"
             data-nom="{{ strtolower($stagiaire->nom) }}"
             data-statut="{{ $statut }}"
             data-dept="{{ $deptNom }}"
             data-id="{{ $stagiaire->id }}">

            <div class="h-1.5 w-full {{ $bg }} opacity-70"></div>
            <div class="p-5">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl {{ $bg }} flex items-center justify-center text-white text-base font-bold shadow-md shrink-0">
                            {{ $initiale }}
                        </div>
                        <div>
                            <p class="font-semibold text-slate-800 text-lg">{{ $stagiaire->nom }}</p>
                            <p class="text-[13px] text-slate-400">{{ $stagiaire->niveau }} · {{ $stagiaire->ecole }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[13px] font-semibold ring-1 {{ $stat }} shrink-0 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full {{ in_array($statut, ['Actif', 'En cours', 'en cours']) ? 'bg-green-500' : 'bg-slate-400' }}"></span>
                        {{ $statut }}
                    </span>
                </div>

                <div class="space-y-2.5">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[13px] font-semibold {{ $deptColor }}">{{ $deptNom }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-[13px] text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span>{{ $stagiaire->encadreur->nom ?? 'N/A' }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-[13px] text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 9v7.5" />
                        </svg>
                        <span>{{ $stagiaire->date_debut->format('d M Y') }} → {{ $stagiaire->date_fin->format('d M Y') }}</span>
                    </div>
                    @if($stagiaire->certificat)
                    <div class="flex items-center gap-1 text-[13px] text-primary-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                        </svg>
                        {{ $stagiaire->certificat }}
                    </div>
                    @else
                    <span class="text-[13px] text-slate-300 italic">Non généré</span>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 mt-4 pt-4 border-t border-slate-100">
                    <button type="button" onclick="openModal({{ $stagiaire->id }})"
                            class="py-2 px-3 rounded-xl text-xs font-semibold text-primary-700 bg-primary-50 hover:bg-primary-100 transition flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Voir
                    </button>
                    <a href="{{ route('stagiaires.edit', $stagiaire->id) }}"
                       class="py-2 px-3 rounded-xl text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 transition flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                        Modifier
                    </a>
                    <button type="button" onclick="confirmArchive({{ $stagiaire->id }})"
                            class="py-2 px-3 rounded-lg text-slate-600 bg-slate-100 hover:bg-slate-200 transition" title="Archiver">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                    </button>
                    <button type="button" onclick="confirmDelete({{ $stagiaire->id }})"
                            class="py-2 px-3 rounded-xl text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition" title="Supprimer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Visualisation Stagiaire -->
<div id="modal-stagiaire" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div id="modal-panel" class="bg-white rounded-2xl shadow-2xl max-w-lg w-full scale-95 opacity-0 transition-all duration-200">
        <div class="relative bg-gradient-to-r from-primary-500 to-primary-600 px-6 pt-6 pb-16 rounded-t-2xl">
            <button onclick="closeModal()" class="absolute top-4 right-4 p-2 hover:bg-white/20 rounded-lg transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
            <div id="modal-avatar" class="absolute -bottom-7 left-6 w-14 h-14 rounded-2xl bg-primary-500 flex items-center justify-center text-white text-xl font-bold shadow-lg ring-4 ring-white"></div>
        </div>

        <div class="px-6 pt-10 pb-6">
            <h2 id="modal-nom" class="text-2xl font-bold text-slate-900 mb-1"></h2>
            <p id="modal-niveau-ecole" class="text-sm text-slate-500 mb-4"></p>

            <div class="space-y-3 mb-6">
                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.008v.008H6.75V6.75Zm12 0h.008v.008h-.008V6.75ZM6.75 12h.008v.008H6.75V12Zm12 0h.008v.008h-.008V12Zm0 5.25h.008v.008h-.008v-.008Zm-12 0h.008v.008H6.75v-.008Z" />
                    </svg>
                    <div>
                        <p class="text-xs text-slate-500">Département</p>
                        <p id="modal-dept" class="font-semibold text-slate-900"></p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    <div>
                        <p class="text-xs text-slate-500">Encadreur</p>
                        <p id="modal-encadreur" class="font-semibold text-slate-900"></p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v-2.25A2.25 2.25 0 0 0 19.5 2.25h-15A2.25 2.25 0 0 0 2.25 4.5v2.25" />
                    </svg>
                    <div>
                        <p class="text-xs text-slate-500">Email</p>
                        <p id="modal-email" class="font-semibold text-slate-900 break-all"></p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-4.5a2.25 2.25 0 0 0-2.25-2.25h-3.192a3.75 3.75 0 0 1 0-7.5H19.5a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-2.25A15.014 15.014 0 0 0 2.25 6.75Z" />
                    </svg>
                    <div>
                        <p class="text-xs text-slate-500">Téléphone</p>
                        <p id="modal-telephone" class="font-semibold text-slate-900"></p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        <div>
                            <p class="text-xs text-slate-500">Début</p>
                            <p id="modal-debut" class="font-semibold text-slate-900"></p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        <div>
                            <p class="text-xs text-slate-500">Fin</p>
                            <p id="modal-fin" class="font-semibold text-slate-900"></p>
                        </div>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-200">
                    <p class="text-xs text-slate-500 mb-2">Statut</p>
                    <div id="modal-statut" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold"></div>
                </div>

                <div class="pt-2">
                    <p class="text-xs text-slate-500 mb-2">Certificat</p>
                    <div id="modal-certificats" class="hidden"></div>
                    <p id="modal-no-certificats" class="text-sm text-slate-500 italic">Aucun certificat</p>
                </div>
            </div>

            <div class="flex gap-3">
                <a id="modal-edit-link" href="#" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition text-center">
                    Modifier
                </a>
                <button onclick="closeModal()" class="flex-1 px-4 py-2 bg-slate-100 text-slate-900 rounded-lg font-medium hover:bg-slate-200 transition">
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Suppression -->
<div id="modal-delete" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div id="modal-delete-panel" class="bg-white rounded-2xl shadow-2xl max-w-md w-full scale-95 opacity-0 transition-all duration-200">
        <div class="px-6 py-8 text-center">
            <div class="flex justify-center mb-4">
                <div class="p-3 bg-red-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                </div>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">Confirmer la suppression</h3>
            <p class="text-slate-600 mb-6">Êtes-vous sûr de vouloir supprimer ce stagiaire ? Cette action est irréversible.</p>

            <form id="delete-form" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>

            <form id="archive-form" method="POST" class="hidden">
                @csrf
                @method('PUT')
            </form>

            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2 bg-slate-100 text-slate-900 rounded-lg font-medium hover:bg-slate-200 transition">
                    Annuler
                </button>
                <button onclick="document.getElementById('delete-form').submit()" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition">
                    Supprimer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Archivage -->
<div id="modal-archive" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div id="modal-archive-panel" class="bg-white rounded-2xl shadow-2xl max-w-md w-full scale-95 opacity-0 transition-all duration-200">
        <div class="px-6 py-8 text-center">
            <div class="flex justify-center mb-4">
                <div class="p-3 bg-amber-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.50625c-.012.115-.022.231-.033.346m0 0a20.226 20.226 0 0 0-1.884-1.463 15.13 15.13 0 0 0-2.906-1.62c-2.716-.766-5.50-.966-8.154-.409C5.124 2.1 2.797 3.6 1.969 5.149m20.625 1.357c.041.52.083 1.04.111 1.562m0 0a24.556 24.556 0 0 1-1.460 6.437c-.369.85-.75 1.253-1.157 1.643m21.365-7.641a6.001 6.001 0 0 0-1.66-5.333m0 0a20.2 20.2 0 0 0-2.288-3.336" />
                    </svg>
                </div>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">Archiver ce stagiaire ?</h3>
            <p class="text-slate-600 mb-6">Le stagiaire sera déplacé dans les archives et n'apparaîtra plus dans la liste active.</p>

            <div class="flex gap-3">
                <button onclick="closeArchiveModal()" class="flex-1 px-4 py-2 bg-slate-100 text-slate-900 rounded-lg font-medium hover:bg-slate-200 transition">
                    Annuler
                </button>
                <button onclick="submitArchive()" class="flex-1 px-4 py-2 bg-amber-600 text-white rounded-lg font-medium hover:bg-amber-700 transition">
                    Archiver
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Données stagiaires (JSON pour le modal)
const stagiairesData = {!! json_encode(
    $stagiaires->map(function ($s) {
        return [
            'id' => $s->id,
            'nom' => $s->nom,
            'email' => $s->email,
            'telephone' => $s->telephone,
            'sexe' => $s->sexe,
            'ecole' => $s->ecole,
            'filiere' => $s->filiere,
            'niveau' => $s->niveau,
            'departement' => $s->departement->nom ?? 'Inconnu',
            'encadreur' => $s->encadreur->nom ?? 'N/A',
            'debut' => optional($s->date_debut)->format('d M Y'),
            'fin' => optional($s->date_fin)->format('d M Y'),
            'statut' => $s->statut,
            'certificats' => $s->certificat,
        ];
    })->values(),
    JSON_UNESCAPED_UNICODE
) !!};

// ═══════════════════════════════
//  Gestion vue tableau / cartes
// ═══════════════════════════════
let currentView = 'table';

function setView(view) {
    currentView = view;
    const tableEl  = document.getElementById('vue-table');
    const cardsEl  = document.getElementById('vue-cards');
    const btnTable = document.getElementById('btn-table');
    const btnCards = document.getElementById('btn-cards');

    if (view === 'table') {
        tableEl.classList.remove('hidden');
        cardsEl.classList.add('hidden');
        btnTable.classList.add('text-primary-600', 'bg-primary-50');
        btnTable.classList.remove('text-slate-400');
        btnCards.classList.remove('text-primary-600', 'bg-primary-50');
        btnCards.classList.add('text-slate-400');
    } else {
        cardsEl.classList.remove('hidden');
        tableEl.classList.add('hidden');
        btnCards.classList.add('text-primary-600', 'bg-primary-50');
        btnCards.classList.remove('text-slate-400');
        btnTable.classList.remove('text-primary-600', 'bg-primary-50');
        btnTable.classList.add('text-slate-400');
    }
    filterData();
}

// ═══════════════════════════════
//  Filtrage
// ═══════════════════════════════
function filterData() {
    const search = document.getElementById('search-input').value.toLowerCase().trim();
    const statut = document.getElementById('filter-statut').value;
    const dept   = document.getElementById('filter-dept').value;

    const rows  = document.querySelectorAll('.stagiaire-row');
    const cards = document.querySelectorAll('.stagiaire-card');
    let visibleCount = 0;

    function matches(el) {
        const nom    = el.dataset.nom    || '';
        const elStat = el.dataset.statut || '';
        const elDept = el.dataset.dept   || '';
        return (!search || nom.includes(search))
            && (!statut || elStat === statut)
            && (!dept   || elDept === dept);
    }

    rows.forEach(row => {
        const show = matches(row);
        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });
    cards.forEach(card => {
        const show = matches(card);
        card.style.display = show ? '' : 'none';
    });

    const emptyTable = document.getElementById('empty-state');
    const emptyCards = document.getElementById('empty-cards');

    if (currentView === 'table') {
        emptyTable?.classList.toggle('hidden', [...rows].some(r => r.style.display !== 'none'));
    } else {
        emptyCards?.classList.toggle('hidden', [...cards].some(c => c.style.display !== 'none'));
    }

    document.getElementById('result-count').textContent = visibleCount;
}

document.getElementById('search-input').addEventListener('input', filterData);
document.getElementById('filter-statut').addEventListener('change', filterData);
document.getElementById('filter-dept').addEventListener('change', filterData);

// ═══════════════════════════════
//  Modal Visualisation
// ═══════════════════════════════
const statutColors = {
    'Actif':      'bg-green-100 text-green-700 ring-green-200',
    'En cours':   'bg-green-100 text-green-700 ring-green-200',
    'en cours':   'bg-green-100 text-green-700 ring-green-200',
    'Terminé':    'bg-slate-100 text-slate-500 ring-slate-200',
};
const statutDots = {
    'Actif':      'bg-green-500',
    'En cours':   'bg-green-500',
    'en cours':   'bg-green-500',
    'Terminé':    'bg-slate-400',
};
const avatarBg = {
    'A': 'bg-blue-500', 'B': 'bg-emerald-500', 'C': 'bg-violet-500',
    'D': 'bg-amber-500', 'E': 'bg-pink-500', 'F': 'bg-cyan-500',
    'G': 'bg-rose-500', 'H': 'bg-indigo-500', 'I': 'bg-teal-500',
    'J': 'bg-primary-500', 'K': 'bg-orange-500', 'L': 'bg-blue-600',
    'M': 'bg-emerald-600', 'N': 'bg-violet-600', 'O': 'bg-amber-600',
    'P': 'bg-pink-600', 'Q': 'bg-cyan-600', 'R': 'bg-rose-600',
    'S': 'bg-indigo-600', 'T': 'bg-teal-600', 'U': 'bg-orange-600',
    'V': 'bg-blue-700', 'W': 'bg-emerald-700', 'X': 'bg-violet-700',
    'Y': 'bg-amber-700', 'Z': 'bg-pink-700',
};

function openModal(id) {
    const s = stagiairesData.find(x => x.id === id);
    if (!s) return;

    const initiale = s.nom.charAt(0).toUpperCase();
    const bg = avatarBg[initiale] || 'bg-primary-500';

    document.getElementById('modal-avatar').className = `absolute -bottom-7 left-6 w-14 h-14 rounded-2xl ${bg} flex items-center justify-center text-white text-xl font-bold shadow-lg ring-4 ring-white`;
    document.getElementById('modal-avatar').textContent = initiale;

    document.getElementById('modal-nom').textContent = s.nom;
    document.getElementById('modal-niveau-ecole').textContent = `${s.niveau} · ${s.ecole}`;
    document.getElementById('modal-dept').textContent = s.departement;
    document.getElementById('modal-encadreur').textContent = s.encadreur;
    document.getElementById('modal-email').textContent = s.email;
    document.getElementById('modal-telephone').textContent = s.telephone;
    document.getElementById('modal-debut').textContent = s.debut;
    document.getElementById('modal-fin').textContent = s.fin;

    const statutEl = document.getElementById('modal-statut');
    statutEl.className = `inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold ring-1 ${statutColors[s.statut] || 'bg-slate-100 text-slate-500 ring-slate-200'} mt-1`;
    statutEl.innerHTML = `<span class="w-1.5 h-1.5 rounded-full ${statutDots[s.statut] || 'bg-slate-400'}"></span> ${s.statut}`;

    const certsContainer = document.getElementById('modal-certificats');
    const noCerts = document.getElementById('modal-no-certificats');
    certsContainer.innerHTML = '';

    if (s.certificats) {
        noCerts.classList.add('hidden');
        certsContainer.classList.remove('hidden');
        const span = document.createElement('span');
        span.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-indigo-50 text-indigo-700 ring-1 ring-indigo-100';
        span.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>${s.certificats}`;
        certsContainer.appendChild(span);
    } else {
        certsContainer.classList.add('hidden');
        noCerts.classList.remove('hidden');
    }

    document.getElementById('modal-edit-link').href = `/stagiaires/${s.id}/edit`;

    const modal = document.getElementById('modal-stagiaire');
    const panel = document.getElementById('modal-panel');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';

    requestAnimationFrame(() => {
        panel.classList.remove('scale-95', 'opacity-0');
        panel.classList.add('scale-100', 'opacity-100');
    });
}

function closeModal() {
    const modal = document.getElementById('modal-stagiaire');
    const panel = document.getElementById('modal-panel');
    panel.classList.remove('scale-100', 'opacity-100');
    panel.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }, 200);
}

// ═══════════════════════════════
//  Modal Suppression
// ═══════════════════════════════
function confirmDelete(id) {
    const form = document.getElementById('delete-form');
    form.action = `/stagiaires/${id}`;

    const modal = document.getElementById('modal-delete');
    const panel = document.getElementById('modal-delete-panel');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';

    requestAnimationFrame(() => {
        panel.classList.remove('scale-95', 'opacity-0');
        panel.classList.add('scale-100', 'opacity-100');
    });
}

function closeDeleteModal() {
    const modal = document.getElementById('modal-delete');
    const panel = document.getElementById('modal-delete-panel');
    panel.classList.remove('scale-100', 'opacity-100');
    panel.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }, 200);
}

// Fermer avec Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeModal();
        closeDeleteModal();
        closeArchiveModal();
    }
});


// ═══════════════════════════════
//  Archivage avec loader
// ═══════════════════════════════
function confirmArchive(id) {
    // Stocker l'ID du stagiaire à archiver
    window.archiveId = id;
    
    const modal = document.getElementById('modal-archive');
    const panel = document.getElementById('modal-archive-panel');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';

    requestAnimationFrame(() => {
        panel.classList.remove('scale-95', 'opacity-0');
        panel.classList.add('scale-100', 'opacity-100');
    });
}

function closeArchiveModal() {
    const modal = document.getElementById('modal-archive');
    const panel = document.getElementById('modal-archive-panel');
    panel.classList.remove('scale-100', 'opacity-100');
    panel.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }, 200);
}

function submitArchive() {
    closeArchiveModal();
    archiveStagiaire(window.archiveId);
}

function archiveStagiaire(id) {
    const form = document.getElementById('archive-form');
    form.action = `/archives/${id}`;
    
    const loader = document.getElementById('loader-overlay');
    const loaderText = document.getElementById('loader-text');
    
    // Afficher le loader
    loader.classList.remove('hidden');
    loader.classList.add('flex');
    loaderText.textContent = 'Archivage en cours...';
    
    // Soumettre le formulaire vers la route d'archivage
    form.submit();
}


function hideSuccessMessage() {
    const successMessage = document.getElementById('success-message');
    successMessage.classList.add('hidden');
    successMessage.classList.remove('animate-slide-in');
}
</script>
@endpush