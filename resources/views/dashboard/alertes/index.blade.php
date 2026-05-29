{{-- ============================================
     PAGE DES ALERTES - STAGES EXPIRANT BIENTÔT
============================================ --}}
@extends('layouts.app')

@section('title', 'Alertes')
@section('page-title', 'Alertes')
@section('page-subtitle', 'Stages expirant bientôt ou déjà terminés')

@section('content')

@php
// Couleurs par niveau d'alerte
$niveauColors = [
    'critical' => [
        'bg'       => 'bg-red-50',
        'border'   => 'border-red-200',
        'iconBg'   => 'bg-red-100',
        'icon'     => 'text-red-600',
        'badge'    => 'bg-red-100 text-red-700',
        'dot'      => 'bg-red-500',
        'hover'    => 'hover:bg-red-100/50',
        'label'    => 'Critique (< 7 jours)',
        'iconeSvg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />',
    ],
    'danger' => [
        'bg'       => 'bg-amber-50',
        'border'   => 'border-amber-200',
        'iconBg'   => 'bg-amber-100',
        'icon'     => 'text-amber-600',
        'badge'    => 'bg-amber-100 text-amber-700',
        'dot'      => 'bg-amber-500',
        'hover'    => 'hover:bg-amber-100/50',
        'label'    => 'Stage expiré',
        'iconeSvg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />',
    ],
    'warning' => [
        'bg'       => 'bg-blue-50',
        'border'   => 'border-blue-200',
        'iconBg'   => 'bg-blue-100',
        'icon'     => 'text-blue-600',
        'badge'    => 'bg-blue-100 text-blue-700',
        'dot'      => 'bg-blue-500',
        'hover'    => 'hover:bg-blue-100/50',
        'label'    => 'Approche (8-30 jours)',
        'iconeSvg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />',
    ],
];
@endphp

{{-- ════════════════════════════
     STATISTIQUES
════════════════════════════ --}}
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    {{-- Total --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-primary-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-slate-800">{{ $totalAlertes }}</p>
                <p class="text-xs text-slate-500">Total alertes</p>
            </div>
        </div>
    </div>

    {{-- Expirés --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-amber-700">{{ $alertesExpirees }}</p>
                <p class="text-xs text-slate-500">Stages expirés</p>
            </div>
        </div>
    </div>

    {{-- Critiques --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-red-700">{{ $alertesCritiques }}</p>
                <p class="text-xs text-slate-500">Moins de 7 jours</p>
            </div>
        </div>
    </div>

    {{-- En approche --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-blue-700">{{ $alertesApproche }}</p>
                <p class="text-xs text-slate-500">8 à 30 jours</p>
            </div>
        </div>
    </div>
</div>

{{-- ════════════════════════════
     LISTE DES ALERTES
════════════════════════════ --}}
<div class="space-y-3">
    @forelse ($alertes as $alerte)
    @php
        $niveau = $alerte['niveau'];
        $colors = $niveauColors[$niveau] ?? $niveauColors['warning'];
    @endphp
    <div class="alerte-item bg-white rounded-2xl border {{ $colors['border'] }} shadow-sm transition-all duration-300 {{ $colors['hover'] }}"
         data-niveau="{{ $niveau }}"
         data-jours="{{ $alerte['jours_restants'] }}">

        <div class="p-5">
            <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                {{-- Icône --}}
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-xl {{ $colors['iconBg'] }} flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 {{ $colors['icon'] }}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            {!! $colors['iconeSvg'] !!}
                        </svg>
                    </div>
                </div>

                {{-- Contenu --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-2">
                        <h3 class="text-base font-bold text-slate-800">{{ $alerte['titre_alerte'] }}</h3>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $colors['badge'] }}">
                            {{ $colors['label'] }}
                        </span>
                    </div>

                    <p class="text-sm text-slate-600 mb-3">{{ $alerte['message'] }}</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <span class="text-sm text-slate-700 font-medium">{{ $alerte['stagiaire_nom'] }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                            </svg>
                            <span class="text-sm text-slate-600">{{ $alerte['departement'] }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $colors['icon'] }} shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span class="text-sm font-semibold {{ $colors['icon'] }}">
                                @if($alerte['jours_restants'] < 0)
                                    Expiré depuis {{ abs($alerte['jours_restants']) }} jours
                                @elseif($alerte['jours_restants'] === 0)
                                    Expire aujourd'hui
                                @elseif($alerte['jours_restants'] === 1)
                                    Expire demain
                                @else
                                    Expire dans {{ $alerte['jours_restants'] }} jours
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex sm:flex-col items-center gap-2 shrink-0">
                    <a href="{{ route('stagiaires.edit', $alerte['stagiaire_id']) }}"
                       class="w-full sm:w-auto flex items-center justify-center gap-1 px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:border-slate-300 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <span class="hidden sm:inline">Voir stagiaire</span>
                    </a>
                    
                    @if($alerte['jours_restants'] < 0)
                    <button type="button"
                            onclick="confirmArchive({{ $alerte['stagiaire_id'] }})"
                            class="w-full sm:w-auto flex items-center justify-center gap-1 px-4 py-2.5 rounded-xl bg-amber-50 text-amber-700 text-xs font-semibold hover:bg-amber-100 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                        <span>Archiver</span>
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="py-16 text-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <p class="text-lg font-semibold text-slate-400">Aucune alerte</p>
        <p class="text-sm text-slate-300 mt-1">Tous les stages sont à jour</p>
    </div>
    @endforelse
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

            <form id="archive-form" method="POST" class="hidden">
                @csrf
                @method('PUT')
            </form>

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

<!-- Loader overlay -->
<div id="loader-overlay" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl p-6 shadow-xl flex flex-col items-center gap-3">
        <div class="animate-spin rounded-full h-10 w-10 border-4 border-amber-500 border-t-transparent"></div>
        <p id="loader-text" class="text-sm font-semibold text-slate-600">Archivage en cours...</p>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ═══════════════════════════════
//  Modal Archivage
// ═══════════════════════════════
function confirmArchive(id) {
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
    
    loader.classList.remove('hidden');
    loader.classList.add('flex');
    loaderText.textContent = 'Archivage en cours...';
    
    form.submit();
}

// Fermer avec Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeArchiveModal();
    }
});
</script>
@endpush