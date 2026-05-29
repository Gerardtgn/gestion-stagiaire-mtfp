<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Connexion - GestStagiaire</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .loader {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255,255,255,.3);
            border-top-color: white;
            border-radius: 999px;
            animation: spin .7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">

    <div class="w-full max-w-6xl bg-white rounded-[32px] overflow-hidden shadow-2xl grid lg:grid-cols-2">

        {{-- Partie gauche --}}
        <div class="hidden lg:flex bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900 p-16 text-white flex-col justify-center relative overflow-hidden">

            <div class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative z-10">

                {{-- Logo --}}
                <div class="w-24 h-24 rounded-3xl bg-white flex items-center justify-center shadow-2xl mb-10">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-14 h-14 text-primary-700"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke-width="2"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>

                <h1 class="text-5xl font-black leading-tight mb-6">
                    Gest<span class="text-blue-200">Stagiaire</span>
                </h1>

                <p class="text-xl text-blue-100 leading-relaxed max-w-md">
                    Plateforme moderne de gestion et de suivi des stagiaires.
                </p>

            </div>
        </div>

        {{-- Partie droite --}}
        <div class="flex items-center justify-center p-8 lg:p-16">

            <div class="w-full max-w-md">

                {{-- Mobile logo --}}
                <div class="lg:hidden flex justify-center mb-8">
                    <div class="w-20 h-20 rounded-3xl bg-primary-600 flex items-center justify-center shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-10 h-10 text-white"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="2"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                </div>

                {{-- Titre --}}
                <div class="mb-8">
                    <h2 class="text-3xl font-black text-slate-800 mb-2">
                        Connexion
                    </h2>

                    <p class="text-slate-500 text-base">
                        Connectez-vous à votre espace.
                    </p>
                </div>

                {{-- Erreurs Laravel --}}
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4">
                        <ul class="text-sm text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Formulaire --}}
                <form method="POST"
                      action="{{ route('login.post') }}"
                      id="login-form"
                      class="space-y-6">

                    @csrf

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Adresse email
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               class="w-full px-4 py-4 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 text-base"
                               placeholder="votre@email.com">
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-semibold text-slate-700">
                                Mot de passe
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-sm text-primary-600 hover:text-primary-700 font-semibold">
                                    Mot de passe oublié ?
                                </a>
                            @endif
                        </div>

                        <input type="password"
                               name="password"
                               required
                               class="w-full px-4 py-4 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 text-base"
                               placeholder="••••••••">
                    </div>


                    {{-- Bouton --}}
                    <button type="submit"
                            id="login-button"
                            class="w-full h-14 rounded-2xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-base transition flex items-center justify-center gap-3 shadow-lg shadow-primary-200">

                        <span id="button-text">
                            Se connecter
                        </span>

                        <div id="button-loader" class="loader hidden"></div>
                    </button>

                </form>

                {{-- Footer --}}
                <p class="text-center text-sm text-slate-400 mt-10">
                    © 2026 GestStagiaire
                </p>

            </div>

        </div>

    </div>

    <script>
        const form = document.getElementById('login-form');
        const button = document.getElementById('login-button');
        const buttonText = document.getElementById('button-text');
        const loader = document.getElementById('button-loader');

        form.addEventListener('submit', () => {
            button.disabled = true;

            button.classList.add('opacity-80');

            buttonText.textContent = 'Connexion...';

            loader.classList.remove('hidden');
        });
    </script>

</body>
</html>