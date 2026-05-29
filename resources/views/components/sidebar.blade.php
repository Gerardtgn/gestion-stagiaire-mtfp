{{--
    Sidebar — Plateforme GestiStage
    Responsive : cachée sur mobile (slide depuis la gauche), visible sur lg+
--}}

<aside id="sidebar"
       class="fixed lg:static inset-y-0 left-0 z-30
              w-64 flex flex-col
              bg-primary-950 text-white
              transform -translate-x-full lg:translate-x-0
              transition-transform duration-300 ease-in-out
              shadow-2xl shrink-0">

    {{-- ── Logo / Brand ── --}}
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
        {{-- Icône briefcase stylisée --}}
        <div class="w-9 h-9 rounded-xl bg-primary-500 flex items-center justify-center shadow-lg shadow-primary-500/40">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.073a2.25 2.25 0 0 1-2.25 2.25h-12a2.25 2.25 0 0 1-2.25-2.25v-4.073M16.5 9.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM12 14.25V21" />
            </svg>
        </div>
        <div>
            <p class="font-display font-bold text-base leading-tight tracking-tight">GestiStage</p>
            <p class="text-xs text-primary-300 font-medium tracking-widest uppercase">Gestion stagiaires</p>
        </div>
    </div>

    {{-- ── Navigation ── --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">


        {{-- Tableau de bord --}}
        <a href="{{ route('dashboard') }}"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-lg font-medium transition-all duration-200
                  {{ request()->routeIs('dashboard') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-primary-200 hover:bg-white/10 hover:text-white' }}">
            <span class="w-8 h-8 flex items-center justify-center rounded-lg
                         {{ request()->routeIs('dashboard') ? 'bg-white/20' : 'bg-transparent group-hover:bg-white/10' }} transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                </svg>
            </span>
            Tableau de bord
        </a>

        {{-- Liste des stagiaires --}}
        <a href="{{ route('stagiaires.index') }}"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-lg font-medium transition-all duration-200
                  {{ request()->routeIs('stagiaires.*') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-primary-200 hover:bg-white/10 hover:text-white' }}">
            <span class="w-8 h-8 flex items-center justify-center rounded-lg
                         {{ request()->routeIs('stagiaires.*') ? 'bg-white/20' : 'bg-transparent group-hover:bg-white/10' }} transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
            </span>
            Liste des stagiaires
        </a>

        {{-- Archives --}}
        <a href="{{ route('archives.index') }}"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-lg font-medium transition-all duration-200
                  {{ request()->routeIs('archives.index') ? 'bg-primary-600 text-white shadow-md shadow-primary-600/30' : 'text-primary-200 hover:bg-white/10 hover:text-white' }}">
            <span class="w-8 h-8 flex items-center justify-center rounded-lg
                         {{ request()->routeIs('archives.index') ? 'bg-white/20' : 'bg-transparent group-hover:bg-white/10' }} transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
            </span>
            Archives
        </a>

        <div class="pt-4">
            <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest uppercase text-primary-400">Compte</p>

            {{-- Déconnexion --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="group w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-xl font-medium
                               text-red-300 hover:bg-red-500/15 hover:text-red-200 transition-all duration-200">
                    <span class="w-8 h-8 flex items-center justify-center rounded-lg group-hover:bg-red-500/20 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                    </span>
                    Déconnexion
                </button>
            </form>
        </div>
    </nav>

    {{-- ── Footer sidebar ── --}}
    <div class="px-4 py-4 border-t border-white/10">
        <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-white/5">
            
            <div class="w-8 h-8 rounded-full bg-primary-500 flex items-center justify-center text-sm font-bold shrink-0 text-white">
                @php
                    $parts = explode(' ', auth()->user()->nom ?? 'A');
                    $initials = strtoupper(
                        substr($parts[0] ?? 'A', 0, 1) .
                        substr($parts[1] ?? '', 0, 1)
                    );
                @endphp
                {{ $initials }}
            </div>

            <div class="min-w-0">
                <p class="text-lg font-medium text-white truncate">
                    {{ auth()->user()->nom ?? 'Administrateur' }}
                </p>
                <p class="text-[10px] text-primary-400 truncate">
                    {{ auth()->user()->email ?? 'admin@gestistage.com' }}
                </p>
            </div>

        </div>
    </div>
</aside>