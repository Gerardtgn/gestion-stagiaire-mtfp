<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mot de passe oublié - GestStagiaire</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd',
                            400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8',
                            800: '#1e40af', 900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .loader {
            width: 18px; height: 18px;
            border: 2px solid rgba(255,255,255,.3);
            border-top-color: white;
            border-radius: 999px;
            animation: spin .7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">

    <div class="w-full max-w-6xl bg-white rounded-[32px] overflow-hidden shadow-2xl grid lg:grid-cols-2">

        {{-- Partie gauche --}}
        <div class="hidden lg:flex bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900 p-16 text-white flex-col justify-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative z-10">
                <div class="w-24 h-24 rounded-3xl bg-white flex items-center justify-center shadow-2xl mb-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14 text-primary-700" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>

                <h1 class="text-5xl font-black leading-tight mb-6">
                    Mot de passe <span class="text-blue-200">oublié</span>
                </h1>

                <p class="text-xl text-blue-100 leading-relaxed max-w-md">
                    Pas de panique. Nous allons vous aider à réinitialiser votre mot de passe.
                </p>
            </div>
        </div>

        {{-- Partie droite --}}
        <div class="flex items-center justify-center p-8 lg:p-16">
            <div class="w-full max-w-md">

                {{-- Mobile logo --}}
                <div class="lg:hidden flex justify-center mb-8">
                    <div class="w-20 h-20 rounded-3xl bg-primary-600 flex items-center justify-center shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                    </div>
                </div>

                {{-- Titre --}}
                <div class="mb-8">
                    <h2 class="text-3xl font-black text-slate-800 mb-2">
                        Réinitialisation
                    </h2>
                    <p class="text-slate-500 text-base">
                        Entrez votre email pour recevoir un lien de réinitialisation.
                    </p>
                </div>

                {{-- Message de statut (succès) --}}
                @if (session('status'))
                    <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
                        <p class="text-sm text-emerald-700 font-medium">{{ session('status') }}</p>
                    </div>
                @endif

                {{-- Erreurs --}}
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
                <form method="POST" action="{{ route('password.email') }}" id="forgot-form" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                            Adresse email
                        </label>

                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               class="w-full px-4 py-4 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 text-base"
                               placeholder="votre@email.com">
                    </div>

                    <button type="submit"
                            id="submit-button"
                            class="w-full h-14 rounded-2xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-base transition flex items-center justify-center gap-3 shadow-lg shadow-primary-200">

                        <span id="button-text">Envoyer le lien</span>
                        <div id="button-loader" class="loader hidden"></div>
                    </button>
                </form>

                {{-- Retour --}}
                <p class="text-center text-sm text-slate-500 mt-8">
                    <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-semibold inline-flex items-center gap-1">
                        ← Retour à la connexion
                    </a>
                </p>

                <p class="text-center text-sm text-slate-400 mt-10">
                    © 2026 GestStagiaire
                </p>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('forgot-form');
        const button = document.getElementById('submit-button');
        const buttonText = document.getElementById('button-text');
        const loader = document.getElementById('button-loader');

        form.addEventListener('submit', () => {
            button.disabled = true;
            button.classList.add('opacity-80');
            buttonText.textContent = 'Envoi en cours...';
            loader.classList.remove('hidden');
        });
    </script>

</body>
</html>