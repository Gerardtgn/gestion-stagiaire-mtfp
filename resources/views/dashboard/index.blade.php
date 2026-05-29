@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble — Avril 2026')

@section('content')

{{-- ── Cartes statistiques ── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">

    {{-- Stagiaires actifs --}}
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-16 h-16 rounded-xl bg-primary-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
            </div>
            <span class="text-[11px] font-semibold text-green-600 bg-green-100 px-2 py-0.5 rounded-full">Actifs</span>
        </div>
        <p class="text-2xl font-display font-bold text-slate-800">{{ $stagiaires }}</p>
        <p class="text-sm text-slate-500 mt-1">Stagiaires actifs</p>
    </div>

    {{-- Stages terminés --}}
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-16 h-16 rounded-xl bg-emerald-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <span class="text-[11px] font-semibold text-emerald-600 bg-emerald-100 px-2 py-0.5 rounded-full">Total</span>
        </div>
        <p class="text-2xl font-display font-bold text-slate-800">{{ $finishedStagiaires }}</p>
        <p class="text-sm text-slate-500 mt-1">Stages terminés</p>
    </div>

    {{-- Stagiaires suspendus --}}
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-16 h-16 rounded-xl bg-red-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zm-5 0a4 4 0 1 1-8 0 4 4 0 0 1 8 0z" />
                </svg>
            </div>
            <span class="text-[11px] font-semibold text-red-600 bg-red-100 px-2 py-0.5 rounded-full">Suspendu</span>
        </div>
        <p class="text-2xl font-display font-bold text-slate-800">{{ $suspendedStagiaires }}</p>
        <p class="text-sm text-slate-500 mt-1">Stagiaires suspendus</p>
    </div>

    {{-- Archivés --}}
    <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-16 h-16 rounded-xl bg-slate-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
            </div>
            <span class="text-[11px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">Total</span>
        </div>
        <p class="text-2xl font-display font-bold text-slate-800">{{ $archivedStagiaires }}</p>
        <p class="text-sm text-slate-500 mt-1">Dossiers archivés</p>
    </div>
</div>

{{-- ── Section inférieure ── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Stagiaires récents --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-lg text-slate-800">Stagiaires récents</h2>
            <a href="{{ route('stagiaires.index') }}" class="text-md text-primary-600 hover:text-primary-700 font-medium transition">
                Voir tout →
            </a>
        </div>
        <div class="divide-y divide-slate-50">
            @forelse ($recentStagiaires as $s)
            @php
                $initiale = strtoupper(substr($s->nom, 0, 1));
                $colors = ['A' => 'bg-blue-500', 'B' => 'bg-emerald-500', 'C' => 'bg-violet-500', 'D' => 'bg-amber-500', 'E' => 'bg-pink-500', 'F' => 'bg-cyan-500', 'G' => 'bg-rose-500', 'H' => 'bg-indigo-500', 'I' => 'bg-teal-500', 'J' => 'bg-primary-500'];
                $bg = $colors[$initiale] ?? 'bg-primary-500';
            @endphp
            <div class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition">
                <div class="w-10 h-10 rounded-full {{ $bg }} flex items-center justify-center text-white text-sm font-bold shrink-0">
                    {{ $initiale }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-md font-semibold text-slate-800 truncate">{{ $s->nom }}</p>
                    <p class="text-[13px] text-slate-500 truncate">{{ $s->departement->nom ?? 'N/A' }} · {{ optional($s->date_debut)->format('d M Y') }} → {{ optional($s->date_fin)->format('d M Y') }}</p>
                </div>
                <span class="shrink-0 text-[12px] font-semibold px-2 py-0.5 rounded-full
                    {{ in_array($s->statut, ['Actif', 'en cours', 'En cours']) ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                    {{ $s->statut }}
                </span>
            </div>
            @empty
            <div class="px-5 py-8 text-center">
                <p class="text-sm text-slate-500">Aucun stagiaire récent</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Alertes récentes --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-lg text-slate-800">Alertes actives</h2>
            <a href="{{ route('alertes.index') }}" class="text-xs text-primary-600 hover:text-primary-700 font-medium">Voir tout →</a>
        </div>
        <div class="p-4 space-y-3 max-h-96 overflow-y-auto">
            @forelse ($alertesHeader as $alerte)
            @php
                $bgClasses = [
                    'red' => 'bg-red-50 border-red-100',
                    'amber' => 'bg-amber-50 border-amber-100',
                    'blue' => 'bg-blue-50 border-blue-100',
                ];
                $textClasses = [
                    'red' => 'text-red-800',
                    'amber' => 'text-amber-800',
                    'blue' => 'text-blue-800',
                ];
                $subTextClasses = [
                    'red' => 'text-red-600',
                    'amber' => 'text-amber-600',
                    'blue' => 'text-blue-600',
                ];
                $iconClasses = [
                    'red' => 'text-red-600',
                    'amber' => 'text-amber-600',
                    'blue' => 'text-blue-600',
                ];
                $bg = $bgClasses[$alerte['couleur']] ?? 'bg-slate-50 border-slate-100';
                $textClass = $textClasses[$alerte['couleur']] ?? 'text-slate-800';
                $subTextClass = $subTextClasses[$alerte['couleur']] ?? 'text-slate-600';
                $iconClass = $iconClasses[$alerte['couleur']] ?? 'text-slate-600';
            @endphp
            <div class="flex items-start gap-3 p-3 rounded-xl border {{ $bg }}">
                @if($alerte['icon'] === 'urgent')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $iconClass }} mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
                @elseif($alerte['icon'] === 'warning')
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $iconClass }} mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-7.5a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                @else
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $iconClass }} mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                </svg>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="text-[13px] font-semibold {{ $textClass }}">{{ $alerte['titre_alerte'] }}</p>
                    <p class="text-[12px] {{ $subTextClass }} mt-0.5"><strong>{{ $alerte['stagiaire_nom'] }}</strong> — {{ $alerte['message'] }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $alerte['date_fin'] }}</p>
                </div>
            </div>
            @empty
            <div class="px-5 py-8 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-green-200 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <p class="text-sm font-semibold text-slate-400">Aucune alerte</p>
                <p class="text-xs text-slate-300 mt-1">Tous les stages sont à jour</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection