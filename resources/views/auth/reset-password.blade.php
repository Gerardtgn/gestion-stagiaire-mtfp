<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Réinitialiser le mot de passe - GestStagiaire</title>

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
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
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
                <div class="w-24 h-24 rounded-3xl bg-white flex items-center justify-center shadow-2xl mb-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14 text-primary-700" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                    </svg>
                </div>

                <h1 class="text-5xl font-black leading-tight mb-6">
                    Nouveau <span class="text-blue-200">départ</span>
                </h1>

                <p class="text-xl text-blue-100 leading-relaxed max-w-md">
                    Choisissez un mot de passe sécurisé pour votre compte.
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
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                        </svg>
                    </div>
                </div>

                {{-- Titre --}}
                <div class="mb-8">
                    <h2 class="text-3xl font-black text-slate-800 mb-2">
                        Nouveau mot de passe
                    </h2>
                    <p class="text-slate-500 text-base">
                        Créez un mot de passe sécurisé pour votre compte.
                    </p>
                </div>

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
                <form method="POST" action="{{ route('password.update') }}" id="reset-form" class="space-y-6">
                    @csrf

                    {{-- Token caché --}}
                    <input type="hidden" name="token" value="{{ $token }}">

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                            Adresse email
                        </label>

                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email', request()->email) }}"
                               required
                               autofocus
                               class="w-full px-4 py-4 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 text-base"
                               placeholder="votre@email.com">
                    </div>

                    {{-- Nouveau mot de passe --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                            Nouveau mot de passe
                        </label>

                        <input type="password"
                               name="password"
                               id="password"
                               required
                               minlength="8"
                               class="w-full px-4 py-4 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 text-base"
                               placeholder="Minimum 8 caractères"
                               oninput="checkPasswordStrength()">

                        {{-- Indicateur de force --}}
                        <div class="mt-3 space-y-2" id="password-strength">
                            <div class="flex gap-1.5">
                                <div id="bar1" class="h-1.5 flex-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                                <div id="bar2" class="h-1.5 flex-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                                <div id="bar3" class="h-1.5 flex-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                                <div id="bar4" class="h-1.5 flex-1 rounded-full bg-slate-200 transition-all duration-300"></div>
                            </div>
                            <p id="strength-text" class="text-xs text-slate-400">Force du mot de passe</p>
                        </div>

                        {{-- Conseils --}}
                        <div class="mt-3 bg-slate-50 rounded-2xl p-3 space-y-1.5">
                            <p class="text-xs font-semibold text-slate-600 mb-2">Votre mot de passe doit contenir :</p>
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <span id="check-length" class="w-4 h-4 rounded-full bg-slate-200 flex items-center justify-center transition-all duration-300">
                                    <svg class="w-2.5 h-2.5 text-white hidden" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                Au moins 8 caractères
                            </div>
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <span id="check-uppercase" class="w-4 h-4 rounded-full bg-slate-200 flex items-center justify-center transition-all duration-300">
                                    <svg class="w-2.5 h-2.5 text-white hidden" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                Une lettre majuscule
                            </div>
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <span id="check-number" class="w-4 h-4 rounded-full bg-slate-200 flex items-center justify-center transition-all duration-300">
                                    <svg class="w-2.5 h-2.5 text-white hidden" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                Un chiffre
                            </div>
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <span id="check-special" class="w-4 h-4 rounded-full bg-slate-200 flex items-center justify-center transition-all duration-300">
                                    <svg class="w-2.5 h-2.5 text-white hidden" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                </span>
                                Un caractère spécial (@, #, $, etc.)
                            </div>
                        </div>
                    </div>

                    {{-- Confirmation --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">
                            Confirmer le mot de passe
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               required
                               class="w-full px-4 py-4 rounded-2xl border border-slate-200 bg-slate-50 focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 text-base"
                               placeholder="Répéter le mot de passe"
                               oninput="checkPasswordMatch()">

                        <p id="match-message" class="text-xs mt-1 hidden"></p>
                    </div>

                    <button type="submit"
                            id="submit-button"
                            class="w-full h-14 rounded-2xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-base transition flex items-center justify-center gap-3 shadow-lg shadow-primary-200">

                        <span id="button-text">Réinitialiser le mot de passe</span>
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
        // Force du mot de passe
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            
            const hasLength = password.length >= 8;
            const hasUpper = /[A-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
            
            updateCheck('check-length', hasLength);
            updateCheck('check-uppercase', hasUpper);
            updateCheck('check-number', hasNumber);
            updateCheck('check-special', hasSpecial);
            
            let strength = 0;
            if (hasLength) strength++;
            if (hasUpper) strength++;
            if (hasNumber) strength++;
            if (hasSpecial) strength++;
            
            const bars = ['bar1', 'bar2', 'bar3', 'bar4'];
            const colors = ['bg-red-400', 'bg-orange-400', 'bg-amber-400', 'bg-emerald-400'];
            const texts = ['Faible', 'Moyen', 'Bon', 'Excellent'];
            
            bars.forEach((bar, index) => {
                const el = document.getElementById(bar);
                if (index < strength) {
                    el.className = `h-1.5 flex-1 rounded-full ${colors[strength - 1]} transition-all duration-300`;
                } else {
                    el.className = 'h-1.5 flex-1 rounded-full bg-slate-200 transition-all duration-300';
                }
            });
            
            const strengthText = document.getElementById('strength-text');
            if (strength > 0) {
                strengthText.textContent = `Force : ${texts[strength - 1]}`;
                strengthText.className = `text-xs font-semibold ${strength >= 3 ? 'text-emerald-600' : strength === 2 ? 'text-amber-600' : 'text-red-600'}`;
            } else {
                strengthText.textContent = 'Force du mot de passe';
                strengthText.className = 'text-xs text-slate-400';
            }
        }
        
        function updateCheck(id, valid) {
            const el = document.getElementById(id);
            const icon = el.querySelector('svg');
            if (valid) {
                el.classList.remove('bg-slate-200');
                el.classList.add('bg-emerald-500');
                if (icon) icon.classList.remove('hidden');
            } else {
                el.classList.remove('bg-emerald-500');
                el.classList.add('bg-slate-200');
                if (icon) icon.classList.add('hidden');
            }
        }
        
        // Correspondance des mots de passe
        function checkPasswordMatch() {
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            const message = document.getElementById('match-message');
            
            if (!confirm) {
                message.classList.add('hidden');
                return;
            }
            
            message.classList.remove('hidden');
            if (pass === confirm) {
                message.textContent = 'Les mots de passe correspondent';
                message.className = 'text-xs text-emerald-600 font-semibold mt-1';
            } else {
                message.textContent = 'Les mots de passe ne correspondent pas';
                message.className = 'text-xs text-red-600 font-semibold mt-1';
            }
        }
        
        // Loader au submit
        const form = document.getElementById('reset-form');
        const button = document.getElementById('submit-button');
        const buttonText = document.getElementById('button-text');
        const loader = document.getElementById('button-loader');
        
        form.addEventListener('submit', () => {
            button.disabled = true;
            button.classList.add('opacity-80');
            buttonText.textContent = 'Réinitialisation...';
            loader.classList.remove('hidden');
        });
    </script>

</body>
</html>