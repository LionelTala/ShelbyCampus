@extends('layouts.guest')

@section('title', 'Connexion - ShelbyCampus')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <!-- Background décoratif - Version compatible -->
    <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-blue-50"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-purple-50 opacity-90"></div>
        <div class="absolute top-0 left-0 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute top-0 right-0 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-0 left-1/2 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <!-- Carte de connexion -->
    <div class="max-w-md w-full bg-white/90 backdrop-blur-sm rounded-2xl shadow-2xl border border-slate-200">
        <div class="p-6 sm:p-8">
            <!-- Logo et titre -->
            <div class="text-center">
                <div class="flex justify-center">
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-graduation-cap text-white text-3xl"></i>
                    </div>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-slate-800">
                    ShelbyCampus
                </h2>
                <p class="mt-2 text-sm text-slate-600">
                    Connectez-vous à votre espace de gestion
                </p>
            </div>

            <!-- Formulaire -->
            <form class="mt-8 space-y-5" method="POST" action="{{ route('login.authenticate') }}">
                @csrf

                <!-- Champ Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-blue-500"></i>Adresse email
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           required
                           autofocus
                           class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white/50 @error('email') border-red-500 ring-red-500 @enderror"
                           placeholder="exemple@centre.com"
                           value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Champ Mot de passe -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-lock mr-2 text-blue-500"></i>Mot de passe
                    </label>
                    <div class="relative">
                        <input type="password"
                               name="password"
                               id="password"
                               required
                               class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white/50 @error('password') border-red-500 @enderror"
                               placeholder="••••••••">
                        <button type="button"
                                onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-600 transition">
                            <i id="passwordIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Remember me -->
                <div class="flex items-center justify-between py-2">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox"
                            name="remember"
                            class="remember-checkbox"
                            style="width: 18px; height: 18px; margin: 0; -webkit-appearance: checkbox; appearance: checkbox; border: 1px solid #cbd5e1; border-radius: 4px; background-color: white;">
                        <span class="ml-2 text-sm text-slate-600">Se souvenir de moi</span>
                    </label>
                </div>

                <!-- Bouton connexion -->
                <div class="pt-4">
                    <button type="submit"
                            class="w-full flex justify-center items-center gap-2 px-4 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition-all focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <i class="fas fa-arrow-right-to-bracket"></i>
                        Se connecter
                    </button>
                </div>
            </form>

            <!-- Lien retour accueil -->
            <div class="text-center pt-6 mt-2 border-t border-slate-200">
                <a href="{{ route('home') }}" class="text-sm text-slate-500 hover:text-blue-600 transition inline-flex items-center gap-1">
                    <i class="fas fa-arrow-left"></i>
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-blob {
        animation: blob 7s infinite;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }

    .animation-delay-4000 {
        animation-delay: 4s;
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }

    /* Fallback pour iOS plus ancien */
    .bg-gradient-to-r, .bg-gradient-to-br {
        background-color: #eff6ff;
    }

    /* Forcer les couleurs des boutons sur iOS */
    .bg-blue-600 {
        background-color: #2563eb;
    }

    .bg-blue-600:hover {
        background-color: #1d4ed8;
    }

    .bg-white\/90 {
        background-color: rgba(255, 255, 255, 0.9);
    }

    /* Améliorations compatibilité iOS */
    button, a {
        touch-action: manipulation;
        -webkit-tap-highlight-color: transparent;
    }

    input {
        -webkit-appearance: none;
        appearance: none;
    }

    /* Ajustements responsifs */
    @media (max-width: 640px) {
        .p-6 {
            padding: 1.5rem;
        }

        .space-y-5 {
            margin-top: 1.25rem;
        }

        .pt-4 {
            padding-top: 1rem;
        }

        .pt-6 {
            padding-top: 1.5rem;
        }
    }
</style>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Animation au chargement
    document.addEventListener('DOMContentLoaded', function() {
        const card = document.querySelector('.max-w-md');
        if (card) {
            card.classList.add('animate-fade-in-up');
        }
    });
</script>
@endsection
