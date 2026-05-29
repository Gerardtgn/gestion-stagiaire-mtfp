{{--
    Header — Plateforme GestiStage
    Contient : bouton menu mobile, titre page, alertes, profil utilisateur
--}}

<header class="sticky top-0 z-10 flex items-center justify-between
               h-24 px-4 sm:px-6 lg:px-8
               bg-white border-b border-slate-200 shadow-sm shrink-0">

    {{-- ── Gauche : bouton burger + titre de page ── --}}
    <div class="flex items-center gap-4">

        {{-- Bouton menu mobile (masqué sur lg) --}}
        <button onclick="toggleSidebar()"
                class="lg:hidden p-2 -ml-1 rounded-md text-slate-500 hover:text-primary-600 hover:bg-primary-50 transition"
                aria-label="Ouvrir le menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        {{-- Titre dynamique de la page --}}
        <div>
            <h1 class="font-display text-lg font-bold text-base text-slate-800 leading-tight">
                @yield('page-title', 'Tableau de bord')
            </h1>
            <p class="text-[14px] text-slate-400 hidden sm:block">
                @yield('page-subtitle', 'Vue d\'ensemble de la plateforme')
            </p>
        </div>
    </div>

    {{-- ── Droite : alertes + profil ── --}}
    <div class="flex items-center gap-2 sm:gap-3">

        {{-- ── Bouton Alertes ── --}}
        <div class="relative">
            <button id="alertes-btn"
                    onclick="toggleAlertes()"
                    class="relative p-2 rounded-md text-slate-500 hover:text-primary-600 hover:bg-primary-50 transition"
                    aria-label="Voir les alertes">
                {{-- Icône cloche --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
                {{-- Badge compteur alertes --}}
                @if($alertesHeader->count() > 0)
                <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                @endif
            </button>

            {{-- Panel alertes --}}
            <div id="alertes-panel"
                 class="hidden absolute right-[-2rem] mt-2 w-64 md:w-72 max-w-sm bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">

                <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
                    <p class="font-semibold text-lg text-slate-800">Alertes</p>
                    @if($alertesHeader->count() > 0)
                    <span class="text-sm font-bold px-2 py-0.5 rounded-full bg-red-100 text-red-600">{{ $alertesHeader->count() }} {{ $alertesHeader->count() > 1 ? 'alertes' : 'alerte' }}</span>
                    @else
                    <span class="text-sm font-bold px-2 py-0.5 rounded-full bg-green-100 text-green-600">Aucune</span>
                    @endif
                </div>

                <div class="divide-y divide-slate-50 max-h-64 overflow-y-auto">

                    @if($alertesHeader->count() > 0)
                        @forelse($alertesHeader as $alerte)
                        @php
                            $bgColors = [
                                'red' => 'bg-red-100',
                                'amber' => 'bg-amber-100',
                                'blue' => 'bg-blue-100',
                            ];
                            $textColors = [
                                'red' => 'text-red-600',
                                'amber' => 'text-amber-600',
                                'blue' => 'text-blue-600',
                            ];
                            $bg = $bgColors[$alerte['couleur']] ?? 'bg-slate-100';
                            $text = $textColors[$alerte['couleur']] ?? 'text-slate-600';
                        @endphp
                        {{-- Alerte --}}
                        <div class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition cursor-pointer">
                            <div class="w-8 h-8 rounded-full {{ $bg }} flex items-center justify-center shrink-0 mt-0.5">
                                @if($alerte['icon'] === 'urgent')
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $text }}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                </svg>
                                @elseif($alerte['icon'] === 'warning')
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $text }}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-7.5a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 {{ $text }}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25.75 2.25A.75.75 0 0 1 2.25.75h19.5a.75.75 0 0 1 .75.75v18a.75.75 0 0 1-.75.75H2.25a.75.75 0 0 1-.75-.75V11.25Z" />
                                </svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-md font-semibold text-slate-800">{{ $alerte['titre_alerte'] }}</p>
                                <p class="text-sm text-slate-500 mt-0.5"><strong>{{ $alerte['stagiaire_nom'] }}</strong> — {{ $alerte['message'] }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ $alerte['date_fin'] }}</p>
                            </div>
                            <div class="w-2 h-2 rounded-full bg-red-500 shrink-0 mt-2"></div>
                        </div>
                        @empty
                        @endforelse
                    @else
                    <div class="px-4 py-8 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-green-200 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <p class="text-sm font-semibold text-slate-400">Aucune alerte</p>
                        <p class="text-xs text-slate-300 mt-1">Tous les stages sont à jour</p>
                    </div>
                    @endif
                </div>

                <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50">
                    <a href="{{ route('alertes.index') }}" class="text-sm font-medium text-primary-600 hover:text-primary-700 transition">
                        Voir toutes les alertes →
                    </a>
                </div>
            </div>
        </div>

        {{-- ── Séparateur ── --}}
        <div class="w-px h-6 bg-slate-200 hidden sm:block"></div>

        {{-- ── Profil utilisateur ── --}}
        <div class="relative">
            <button id="user-btn"
                    onclick="toggleUserMenu()"
                    class="flex items-center gap-2.5 px-2 py-1.5 rounded-md hover:bg-slate-100 transition"
                    aria-label="Menu utilisateur">

                {{-- Avatar avec initiales --}}
               <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-white text-sm font-bold shrink-0">
                    {{ strtoupper(
                        substr(auth()->user()->nom ?? 'A', 0, 1) .
                        substr(explode(' ', auth()->user()->nom ?? ' A')[1] ?? '', 0, 1)
                    ) }}
                </div>

                {{-- Nom & rôle (masqué sur mobile) --}}
                <div class="hidden sm:block text-left">
                    <p class="text-md font-semibold text-slate-800 leading-tight">
                        {{ auth()->user()->nom ?? 'Administrateur' }}
                    </p>
                    <p class="text-[10px] text-primary-600 font-medium leading-tight">
                        {{ auth()->user()->role ?? 'Admin' }}
                    </p>
                </div>

                {{-- Chevron --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400 hidden sm:block" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            {{-- Dropdown menu utilisateur --}}
            <div id="user-menu"
                 class="hidden absolute right-0 mt-2 w-52 lg:w-64 bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">

                {{-- En-tête dropdown --}}
                <div class="px-4 py-3 bg-slate-50 border-b border-slate-100">
                    <p class="text-md font-bold text-slate-800">{{ auth()->user()->nom ?? 'Administrateur' }}</p>
                    <p class="text-sm text-slate-500 mt-0.5">{{ auth()->user()->email ?? 'admin@gestistage.com' }}</p>
                    <span class="inline-flex items-center mt-1.5 px-2 py-0.5 rounded-full text-xs font-semibold bg-primary-100 text-primary-700">
                        {{ auth()->user()->role ?? 'Admin' }}
                    </span>
                </div>

                {{-- Actions --}}
                <div class="py-1">
                    <a href="{{ route('profile.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        Mon profil
                    </a>
                    <a href="#" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Paramètres
                    </a>
                </div>

                <div class="border-t border-slate-100 py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</header>





