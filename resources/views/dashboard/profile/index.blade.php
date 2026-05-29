{{-- ============================================
     PAGE PROFIL UTILISATEUR
============================================ --}}
@extends('layouts.app')

@section('title', 'Mon Profil')
@section('page-title', 'Mon Profil')
@section('page-subtitle', 'Gérez vos informations personnelles')

@section('content')

<!-- Utilisateur connecté -->
@php

$user = auth()->user();
@endphp

{{-- ── Loader overlay ── --}}
<div id="loader-overlay" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl p-6 shadow-xl flex flex-col items-center gap-3">
        <div class="animate-spin rounded-full h-10 w-10 border-4 border-primary-500 border-t-transparent"></div>
        <p id="loader-text" class="text-sm font-semibold text-slate-600">Mise à jour en cours...</p>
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
        <p id="success-title" class="text-sm font-semibold text-emerald-800">Profil mis à jour</p>
        <p id="success-text" class="text-xs text-emerald-600">Les modifications ont été enregistrées avec succès</p>
    </div>
    <button onclick="hideSuccessMessage()" class="ml-4 text-emerald-400 hover:text-emerald-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
    </button>
</div>

{{-- ── Message d'erreur ── --}}
<div id="error-message" class="hidden fixed top-4 right-4 z-50 bg-red-50 border border-red-200 rounded-xl p-4 shadow-lg flex items-center gap-3 animate-slide-in">
    <div class="w-8 h-8 rounded-full bg-red-500 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
    </div>
    <div>
        <p class="text-sm font-semibold text-red-800">Erreur</p>
        <p id="error-text" class="text-xs text-red-600">Une erreur est survenue</p>
    </div>
    <button onclick="hideErrorMessage()" class="ml-4 text-red-400 hover:text-red-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
    </button>
</div>

<div class="max-w-4xl mx-auto space-y-6">
    
    {{-- ════════════════════════════
         CARTE D'IDENTITÉ
    ════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        {{-- Bannière dégradée --}}
        <div class="relative h-32 bg-gradient-to-br from-primary-500 via-primary-600 to-primary-700">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.08"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
            
            {{-- Bouton modifier photo --}}
            <button onclick="document.getElementById('avatar-input').click()"
                    class="absolute top-4 right-4 p-2 rounded-xl bg-white/20 hover:bg-white/30 text-white transition backdrop-blur-sm"
                    title="Changer la photo">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                </svg>
            </button>
            <input type="file" id="avatar-input" class="hidden" accept="image/*" onchange="handleAvatarChange(event)">
            
            {{-- Avatar --}}
            <div class="absolute -bottom-10 left-6">
                <div class="relative">
                    <div id="avatar-container" class="w-20 h-20 rounded-2xl bg-primary-500 flex items-center justify-center text-white text-2xl font-bold shadow-lg ring-4 ring-white">
                        {{ strtoupper(
                        substr(auth()->user()->nom ?? 'A', 0, 1) .
                        substr(explode(' ', auth()->user()->nom ?? ' A')[1] ?? '', 0, 1)
                    ) }}
                    </div>
                    <div class="absolute bottom-0 right-0 w-5 h-5 rounded-full bg-emerald-500 ring-2 ring-white" title="En ligne"></div>
                </div>
            </div>
        </div>

        {{-- Infos --}}
        <div class="pt-12 pb-6 px-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">{{ $user->nom }}</h2>
                    <p class="text-sm text-slate-500">{{ $user->email }}</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-primary-100 text-primary-700 ring-1 ring-primary-200 w-fit">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                    {{ $user->role }}
                </span>
            </div>
            
            {{-- Métadonnées --}}
            <div class="flex flex-wrap items-center gap-4 mt-4 text-xs text-slate-400">
                <div class="flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 9v7.5" />
                    </svg>
                    Membre depuis {{ $user->created_at?->format('d M Y') ?? '-' }}
                </div>
                <div class="flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Dernière connexion : {{ '-' }}
                </div>
                @if($user->contact)
                <div class="flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                    </svg>
                    {{ $user->contact }}
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ════════════════════════════
         FORMULAIRES DE MODIFICATION
    ════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- ── Informations du profil ── --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    Informations du profil
                </h3>
                <p class="text-xs text-slate-500 mt-1">Modifiez votre nom et votre adresse email</p>
            </div>
            
            <form id="form-profil" class="p-6 space-y-4" action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- Nom complet --}}
                <div>
                    <label for="nom" class="block text-sm font-semibold text-slate-700 mb-1">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </span>
                        <input type="text" id="nom" name="nom" value="{{ $user['nom'] }}" required
                               class="w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 transition"
                               placeholder="Votre nom complet">
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">
                        Adresse email <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" value="{{ $user['email'] }}" required
                               class="w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 transition"
                               placeholder="votre@email.com">
                    </div>
                </div>

                {{-- Téléphone --}}
                <div>
                    <label for="telephone" class="block text-sm font-semibold text-slate-700 mb-1">
                        Téléphone
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                        </span>
                        <input type="text" id="contact" name="contact" value="{{ $user['contact'] }}"
                               class="w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 transition"
                               placeholder="+229 97 11 22 33">
                    </div>
                </div>

                {{-- Bouton --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 text-white text-sm font-semibold
                                   hover:bg-primary-700 active:scale-[0.98] transition-all shadow-md shadow-primary-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                        </svg>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

        {{-- ── Changement de mot de passe ── --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    Changer le mot de passe
                </h3>
                <p class="text-xs text-slate-500 mt-1">Assurez-vous d'utiliser un mot de passe sécurisé</p>
            </div>
            
            <form id="form-password" class="p-6 space-y-4" action="{{ route('profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- Mot de passe actuel --}}
                <div>
                    <label for="password_actuel" class="block text-sm font-semibold text-slate-700 mb-1">
                        Mot de passe actuel <span class="text-red-500">*</span>
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </span>
                        <input type="password" id="password_actuel" name="password_actuel" required
                               class="w-full pl-9 pr-12 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 transition"
                               placeholder="••••••••">
                        <button type="button" onclick="togglePassword('password_actuel', this)"
                                class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Nouveau mot de passe --}}
                <div>
                    <label for="password_new" class="block text-sm font-semibold text-slate-700 mb-1">
                        Nouveau mot de passe <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                            </svg>
                        </span>
                        <input type="password" id="password_new" name="password_new" required minlength="8"
                               class="w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 transition"
                               placeholder="Minimum 8 caractères"
                               oninput="checkPasswordStrength()">
                    </div>
                    
                    {{-- Indicateur de force --}}
                    <div class="mt-2 space-y-1" id="password-strength">
                        <div class="flex gap-1">
                            <div id="strength-bar-1" class="h-1 flex-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                            <div id="strength-bar-2" class="h-1 flex-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                            <div id="strength-bar-3" class="h-1 flex-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                            <div id="strength-bar-4" class="h-1 flex-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                        </div>
                        <p id="strength-text" class="text-xs text-slate-400">Force du mot de passe</p>
                    </div>
                </div>

                {{-- Confirmation --}}
                <div>
                    <label for="password_new_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                        Confirmer le mot de passe <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        <input type="password" id="password_new_confirmation" name="password_new_confirmation" required
                               class="w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent text-slate-700 transition"
                               placeholder="Répéter le mot de passe">
                    </div>
                    <p id="password-match-message" class="text-xs mt-1 hidden"></p>
                </div>

                {{-- Conseils --}}
                <div class="bg-slate-50 rounded-xl p-3">
                    <p class="text-xs font-semibold text-slate-600 mb-2">Votre mot de passe doit contenir :</p>
                    <ul class="space-y-1">
                        <li class="flex items-center gap-2 text-xs text-slate-500">
                            <span id="check-length" class="w-4 h-4 rounded-full bg-slate-200 flex items-center justify-center transition-all duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-white hidden" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            Au moins 8 caractères
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-500">
                            <span id="check-uppercase" class="w-4 h-4 rounded-full bg-slate-200 flex items-center justify-center transition-all duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-white hidden" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            Une lettre majuscule
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-500">
                            <span id="check-number" class="w-4 h-4 rounded-full bg-slate-200 flex items-center justify-center transition-all duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-white hidden" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            Un chiffre
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-500">
                            <span id="check-special" class="w-4 h-4 rounded-full bg-slate-200 flex items-center justify-center transition-all duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-white hidden" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            Un caractère spécial (@, #, $, etc.)
                        </li>
                    </ul>
                </div>

                {{-- Bouton --}}
                <div class="pt-2">
                    <button type="submit" id="btn-password"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary-600 text-white text-sm font-semibold
                                   hover:bg-primary-700 active:scale-[0.98] transition-all shadow-md shadow-primary-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        Mettre à jour le mot de passe
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- ════════════════════════════
     MODAL CONFIRMATION SUPPRESSION COMPTE
════════════════════════════ --}}
<div id="modal-delete-account" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeDeleteAccountModal()"></div>
    <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 text-center transform transition-all duration-300 scale-95 opacity-0" id="modal-delete-account-panel">
        <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-2">Supprimer votre compte ?</h3>
        <p class="text-sm text-slate-500 mb-2">Cette action est <span class="font-bold text-red-600">irréversible</span>. Toutes vos données seront définitivement supprimées.</p>
        <p class="text-xs text-slate-400 mb-6">Veuillez entrer votre mot de passe pour confirmer.</p>
        
        <form id="delete-account-form" onsubmit="deleteAccount(event)" class="space-y-4">
            @csrf
            <input type="password" id="delete-password" placeholder="Votre mot de passe" required
                   class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent text-slate-700 text-center">
            
            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteAccountModal()"
                        class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Annuler
                </button>
                <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                    Supprimer définitivement
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ═══════════════════════════════
//  Avatar
// ═══════════════════════════════
function handleAvatarChange(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    // Vérifier le type de fichier
    if (!file.type.startsWith('image/')) {
        showError('Veuillez sélectionner une image valide');
        return;
    }
    
    // Vérifier la taille (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
        showError('L\'image ne doit pas dépasser 2 Mo');
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        const container = document.getElementById('avatar-container');
        container.innerHTML = `<img src="${e.target.result}" alt="Avatar" class="w-full h-full rounded-2xl object-cover">`;
        container.classList.remove('bg-primary-500');
    };
    reader.readAsDataURL(file);
    
    // Simuler l'upload
    showLoader('Téléchargement de l\'image...');
    setTimeout(() => {
        hideLoader();
        showSuccess('Photo mise à jour', 'Votre photo de profil a été modifiée');
    }, 1500);
}

// ═══════════════════════════════
//  FORM PROFIL
// ═══════════════════════════════
const formProfil = document.getElementById('form-profil');
const btnProfil = formProfil.querySelector('button[type="submit"]');

formProfil.addEventListener('submit', () => {
    btnProfil.disabled = true;
    btnProfil.classList.add('opacity-80');

    btnProfil.innerHTML = `
        <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
        Enregistrement...
    `;
});


// ═══════════════════════════════
//  FORM PASSWORD
// ═══════════════════════════════
const formPassword = document.getElementById('form-password');
const btnPassword = document.getElementById('btn-password');

formPassword.addEventListener('submit', () => {
    btnPassword.disabled = true;
    btnPassword.classList.add('opacity-80');

    btnPassword.innerHTML = `
        <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
        Mise à jour...
    `;
});


// ═══════════════════════════════
//  Force du mot de passe
// ═══════════════════════════════
function checkPasswordStrength() {
    const password = document.getElementById('password_new').value;
    
    // Critères
    const hasLength = password.length >= 8;
    const hasUpper = /[A-Z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
    
    // Mise à jour des vérificateurs
    updateCheck('check-length', hasLength);
    updateCheck('check-uppercase', hasUpper);
    updateCheck('check-number', hasNumber);
    updateCheck('check-special', hasSpecial);
    
    // Calcul de la force (0-4)
    let strength = 0;
    if (hasLength) strength++;
    if (hasUpper) strength++;
    if (hasNumber) strength++;
    if (hasSpecial) strength++;
    
    // Mise à jour des barres
    const bars = [
        document.getElementById('strength-bar-1'),
        document.getElementById('strength-bar-2'),
        document.getElementById('strength-bar-3'),
        document.getElementById('strength-bar-4'),
    ];
    
    const colors = ['bg-red-400', 'bg-orange-400', 'bg-amber-400', 'bg-emerald-400'];
    const text = ['Faible', 'Moyen', 'Bon', 'Excellent'];
    
    bars.forEach((bar, index) => {
        if (index < strength) {
            bar.className = `h-1 flex-1 rounded-full ${colors[strength - 1]} transition-all duration-300`;
        } else {
            bar.className = 'h-1 flex-1 rounded-full bg-slate-200 transition-all duration-300';
        }
    });
    
    const strengthText = document.getElementById('strength-text');
    if (strength > 0) {
        strengthText.textContent = `Force : ${text[strength - 1]}`;
        strengthText.className = `text-xs font-semibold ${strength >= 3 ? 'text-emerald-600' : strength === 2 ? 'text-amber-600' : 'text-red-600'}`;
    } else {
        strengthText.textContent = 'Force du mot de passe';
        strengthText.className = 'text-xs text-slate-400';
    }
}

function updateCheck(id, valid) {
    const element = document.getElementById(id);
    const icon = element.querySelector('svg');
    if (valid) {
        element.classList.remove('bg-slate-200');
        element.classList.add('bg-emerald-500');
        if (icon) icon.classList.remove('hidden');
    } else {
        element.classList.remove('bg-emerald-500');
        element.classList.add('bg-slate-200');
        if (icon) icon.classList.add('hidden');
    }
}

function resetPasswordStrength() {
    ['check-length', 'check-uppercase', 'check-number', 'check-special'].forEach(id => {
        updateCheck(id, false);
    });
    
    ['strength-bar-1', 'strength-bar-2', 'strength-bar-3', 'strength-bar-4'].forEach(id => {
        document.getElementById(id).className = 'h-1 flex-1 rounded-full bg-slate-200 transition-all duration-300';
    });
    
    document.getElementById('strength-text').textContent = 'Force du mot de passe';
    document.getElementById('strength-text').className = 'text-xs text-slate-400';
}

function isPasswordStrong(password) {
    return password.length >= 8 && 
           /[A-Z]/.test(password) && 
           /[0-9]/.test(password) && 
           /[!@#$%^&*(),.?":{}|<>]/.test(password);
}

// ═══════════════════════════════
//  Vérification correspondance
// ═══════════════════════════════
document.getElementById('password_confirm').addEventListener('input', function() {
    const newPass = document.getElementById('password_new').value;
    const confirmPass = this.value;
    const message = document.getElementById('password-match-message');
    
    if (!confirmPass) {
        message.classList.add('hidden');
        return;
    }
    
    message.classList.remove('hidden');
    if (newPass === confirmPass) {
        message.textContent = '✓ Les mots de passe correspondent';
        message.className = 'text-xs text-emerald-600 font-semibold mt-1';
    } else {
        message.textContent = '✗ Les mots de passe ne correspondent pas';
        message.className = 'text-xs text-red-600 font-semibold mt-1';
    }
});

// ═══════════════════════════════
//  Toggle visibilité mot de passe
// ═══════════════════════════════
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const svg = button.querySelector('svg');
    
    if (input.type === 'password') {
        input.type = 'text';
        svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />';
    } else {
        input.type = 'password';
        svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />';
    }
}

// ═══════════════════════════════
//  Modal suppression compte
// ═══════════════════════════════
function confirmDeleteAccount() {
    showModal('modal-delete-account', 'modal-delete-account-panel');
}

function closeDeleteAccountModal() {
    hideModal('modal-delete-account', 'modal-delete-account-panel');
}

function deleteAccount(event) {
    event.preventDefault();
    const password = document.getElementById('delete-password').value;
    
    if (!password) {
        showError('Veuillez entrer votre mot de passe');
        return;
    }
    
    closeDeleteAccountModal();
    showLoader('Suppression du compte en cours...');
    
    setTimeout(() => {
        hideLoader();
        showSuccess('Compte supprimé', 'Votre compte a été définitivement supprimé');
        
        // Redirection après 2 secondes
        setTimeout(() => {
            window.location.href = '{{ route("login") }}';
        }, 2000);
    }, 2500);
}

// ═══════════════════════════════
//  Utilitaires
// ═══════════════════════════════
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function showLoader(text = 'Chargement...') {
    document.getElementById('loader-text').textContent = text;
    const loader = document.getElementById('loader-overlay');
    loader.classList.remove('hidden');
    loader.classList.add('flex');
}

function hideLoader() {
    const loader = document.getElementById('loader-overlay');
    loader.classList.add('hidden');
    loader.classList.remove('flex');
}

function showSuccess(title, text) {
    document.getElementById('success-title').textContent = title;
    document.getElementById('success-text').textContent = text;
    const message = document.getElementById('success-message');
    message.classList.remove('hidden');
    setTimeout(() => hideSuccessMessage(), 4000);
}

function hideSuccessMessage() {
    document.getElementById('success-message').classList.add('hidden');
}

function showError(text) {
    document.getElementById('error-text').textContent = text;
    const message = document.getElementById('error-message');
    message.classList.remove('hidden');
    setTimeout(() => hideErrorMessage(), 5000);
}

function hideErrorMessage() {
    document.getElementById('error-message').classList.add('hidden');
}

function showModal(modalId, panelId) {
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

function hideModal(modalId, panelId) {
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

// Fermer modals avec Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeDeleteAccountModal();
    }
});

// ═══════════════════════════════
//  Animation CSS
// ═══════════════════════════════
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    .animate-slide-in { animation: slideIn 0.3s ease-out; }
`;
document.head.appendChild(style);
</script>
@endpush