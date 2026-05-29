<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'GestiStage') — Plateforme de gestion des stagiaires</title>

    {{-- Tailwind CSS via CDN (remplacer par Vite en production) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50:  '#f0f4ff',
                            100: '#dde6ff',
                            200: '#c3d1ff',
                            300: '#9ab2ff',
                            400: '#6b88ff',
                            500: '#4461f2',
                            600: '#2d44e8',
                            700: '#2433cc',
                            800: '#222ca6',
                            900: '#212c84',
                            950: '#161b50',
                        },
                        surface: '#f8fafc',
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        display: ['Sora', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Sora:wght@600;700&display=swap" rel="stylesheet">

    {{-- Heroicons via CDN --}}
    <script src="https://unpkg.com/heroicons@2.0.18/dist/umd/heroicons.js" defer></script>

    @stack('styles')
</head>
<body class="font-sans bg-surface text-slate-800 antialiased">

{{-- Messages flash --}}
@if(session('success'))
    <div id="flash-message" class="mb-6">
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <p class="text-sm font-semibold text-emerald-800 flex-1">{{ session('success') }}</p>
            <button onclick="this.parentElement.parentElement.remove()" class="text-emerald-400 hover:text-emerald-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
@endif
    {{-- Overlay mobile sidebar --}}
    <div id="sidebar-overlay"
         class="fixed inset-0 z-20 bg-black/40 backdrop-blur-sm hidden lg:hidden"
         onclick="toggleSidebar()">
    </div>

    <div class="flex h-screen overflow-hidden">

        {{-- ===== SIDEBAR ===== --}}
        @include('components.sidebar')

        {{-- ===== CONTENU PRINCIPAL ===== --}}
        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

            {{-- ===== HEADER ===== --}}
            @include('components.header')

            {{-- ===== PAGE CONTENT ===== --}}
            <main class="flex-1 overflow-y-auto bg-surface px-4 py-6 sm:px-6 lg:px-8">
                @yield('content')
            </main>

        </div>
    </div>

    {{-- ===== SCRIPT SIDEBAR MOBILE ===== --}}
    <script>
        function toggleSidebar() {
            const sidebar  = document.getElementById('sidebar');
            const overlay  = document.getElementById('sidebar-overlay');
            const isHidden = sidebar.classList.contains('-translate-x-full');

            sidebar.classList.toggle('-translate-x-full', !isHidden);
            overlay.classList.toggle('hidden', !isHidden);
        }

        // Ferme la sidebar si la fenêtre est redimensionnée vers desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                document.getElementById('sidebar-overlay').classList.add('hidden');
            }
        });

        // Gestion du dropdown alertes
        function toggleAlertes() {
            const panel = document.getElementById('alertes-panel');
            panel.classList.toggle('hidden');
        }

        // Gestion du dropdown utilisateur
        function toggleUserMenu() {
            const menu = document.getElementById('user-menu');
            menu.classList.toggle('hidden');
        }

        // Fermer dropdowns en cliquant ailleurs
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#alertes-btn') && !e.target.closest('#alertes-panel')) {
                document.getElementById('alertes-panel')?.classList.add('hidden');
            }
            if (!e.target.closest('#user-btn') && !e.target.closest('#user-menu')) {
                document.getElementById('user-menu')?.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>