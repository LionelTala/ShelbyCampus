@extends('layouts.guest')

@section('title', 'ShelbyCampus - La gestion de formation nouvelle génération')

@section('content')
<div class="relative overflow-hidden">

    <!-- Hero Section -->
    <div class="relative">
        <!-- Background décoratif avec fallback -->
        <div class="absolute inset-0 bg-blue-50 -z-10"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-purple-50 opacity-90 -z-10"></div>

        <!-- Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 shadow-sm">
            <nav class="container mx-auto px-4 py-3">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-md">
                            <i class="fas fa-graduation-cap text-white text-sm"></i>
                        </div>
                        <span class="text-base font-bold text-blue-600">
                            ShelbyCampus
                        </span>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="px-3 py-1.5 text-blue-600 font-semibold text-sm hover:bg-blue-50 rounded-lg transition">
                            Connexion
                        </a>
                        <a href="https://wa.me/237659666110" target="_blank"
                           class="px-3 py-1.5 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 transition text-sm flex items-center gap-1">
                            <i class="fab fa-whatsapp text-sm"></i>
                            <span class="hidden sm:inline">Essai gratuit</span>
                        </a>
                    </div>
                </div>
            </nav>
        </header>

        <!-- Hero Content -->
        <div class="container d mx-auto px-4 pt-28 pb-12 md:pt-36 md:pb-20">
            <div class="flex flex-col-reverse lg:grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <!-- Texte -->
                <div class="text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full text-sm font-medium mb-4">
                        <i class="fas fa-chart-line text-blue-500 text-xs"></i>
                        <span>La solution complète pour votre centre</span>
                    </div>

                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-800 leading-tight">
                        Gérez votre centre de formation
                        <span class="text-blue-600">
                            simplement et efficacement
                        </span>
                    </h1>

                    <p class="text-base text-gray-600 mt-4 leading-relaxed">
                        ShelbyCampus vous offre une gestion complète : inscriptions, notes, documents,
                        archivage et synchronisation offline. Conçu pour les centres de formation camerounais.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start mt-6">
                        <a href="https://wa.me/237659666110" target="_blank"
                           class="px-6 py-2.5 bg-green-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 transition text-center">
                            <i class="fab fa-whatsapp mr-2"></i>Essai gratuit
                        </a>
                        <a href="#features" class="px-6 py-2.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-blue-600 hover:text-blue-600 transition text-center">
                            <i class="fas fa-play mr-2"></i>En savoir plus
                        </a>
                    </div>

                    <!-- Statistiques -->
                    <div class="grid grid-cols-3 gap-3 mt-8 pt-6 border-t border-gray-200">
                        <div>
                            <div class="text-xl font-bold text-gray-800">500+</div>
                            <div class="text-xs text-gray-500">Centres</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-gray-800">50k+</div>
                            <div class="text-xs text-gray-500">Étudiants</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-gray-800">99%</div>
                            <div class="text-xs text-gray-500">Satisfaction</div>
                        </div>
                    </div>
                </div>

                <!-- Image -->
                <div class="relative w-full max-w-md mx-auto lg:max-w-none">
                    <div class="relative rounded-xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('images/dashboard-preview3.jpg') }}" alt="Dashboard ShelbyCampus" class="w-full h-auto">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Fonctionnalités -->
    <div id="features" class="bg-white py-12 md:py-16">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Tout ce dont votre centre a besoin</h2>
                <p class="text-gray-600 mt-3 text-base">Une solution complète, pensée pour les centres de formation camerounais</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <!-- Feature 1 -->
                <div class="bg-white shadow-lg rounded-xl p-5 border border-gray-100 hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-3">
                        <i class="fas fa-id-card text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Gestion complète</h3>
                    <p class="text-gray-600 text-sm mt-1">Inscriptions, cartes scolaires, relevés, attestations, factures.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white shadow-lg rounded-xl p-5 border border-gray-100 hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-3">
                        <i class="fas fa-cloud-upload-alt text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Offline / Online</h3>
                    <p class="text-gray-600 text-sm mt-1">Travaillez sans internet, synchronisation automatique.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white shadow-lg rounded-xl p-5 border border-gray-100 hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-3">
                        <i class="fas fa-archive text-green-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Archivage intelligent</h3>
                    <p class="text-gray-600 text-sm mt-1">Gestion des parcours sur plusieurs années.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white shadow-lg rounded-xl p-5 border border-gray-100 hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-3">
                        <i class="fas fa-file-pdf text-orange-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Documents customisés</h3>
                    <p class="text-gray-600 text-sm mt-1">Logo, couleurs, nom sur tous vos documents.</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white shadow-lg rounded-xl p-5 border border-gray-100 hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mb-3">
                        <i class="fas fa-lock text-red-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Sécurisé</h3>
                    <p class="text-gray-600 text-sm mt-1">Authentification, signatures cryptographiques.</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white shadow-lg rounded-xl p-5 border border-gray-100 hover:shadow-xl transition">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-3">
                        <i class="fas fa-chart-simple text-indigo-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Statistiques</h3>
                    <p class="text-gray-600 text-sm mt-1">Tableaux de bord, rapports, analyses.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section - Version avec couleurs pleines (compatible iPhone 7) -->
    <div class="bg-blue-600 py-12">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-3">Prêt à transformer votre centre ?</h2>
            <p class="text-blue-100 text-base mb-6 max-w-2xl mx-auto">Contactez-nous dès aujourd'hui pour une démo personnalisée</p>
            <a href="https://wa.me/237659666110" target="_blank"
               class="px-6 py-2.5 bg-white text-green-600 font-semibold rounded-lg shadow-md hover:shadow-xl transition inline-flex items-center gap-2">
                <i class="fab fa-whatsapp text-xl"></i>
                Nous contacter sur WhatsApp
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-sm"></i>
                        </div>
                        <span class="text-lg font-bold">ShelbyCampus</span>
                    </div>
                    <p class="text-gray-400 text-sm">La solution complète pour la gestion de votre centre de formation.</p>
                </div>

                <div>
                    <h4 class="font-semibold text-sm mb-3">Produit</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#features" class="hover:text-white transition">Fonctionnalités</a></li>
                        <li><a href="#" class="hover:text-white transition">Tarifs</a></li>
                        <li><a href="#" class="hover:text-white transition">Démo</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold text-sm mb-3">Support</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="https://wa.me/237659666110" target="_blank" class="hover:text-white transition flex items-center gap-2">
                            <i class="fab fa-whatsapp text-green-400"></i>WhatsApp
                        </a></li>
                        <li><a href="mailto:contact@shelbydev.com" class="hover:text-white transition flex items-center gap-2">
                            <i class="fas fa-envelope text-blue-400"></i>contact@shelbydev.com
                        </a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold text-sm mb-3">Légal</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Conditions générales</a></li>
                        <li><a href="#" class="hover:text-white transition">Confidentialité</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-6 pt-6 text-center text-sm text-gray-400">
                <p>&copy; {{ date('Y') }} ShelbyCampus - Développé par ShelbyDev. Tous droits réservés.</p>
                <div class="flex justify-center gap-4 mt-3">
                    <a href="#" class="hover:text-white transition"><i class="fab fa-tiktok text-base"></i></a>
                    <a href="#" class="hover:text-white transition"><i class="fab fa-linkedin text-base"></i></a>
                </div>
            </div>
        </div>
    </footer>
</div>

<style>
    /* Styles responsives propres */
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    .animate-bounce { animation: bounce 2s infinite; }
    .animate-pulse { animation: pulse 2s infinite; }

    /* Améliorations compatibilité iOS */
    button, a {
        touch-action: manipulation;
        -webkit-tap-highlight-color: transparent;
    }

    /* Fallback pour iOS plus ancien */
    .bg-gradient-to-r, .bg-gradient-to-br {
        background-color: #f0f9ff; /* Couleur de fallback */
    }

    /* Forcer les couleurs des boutons sur iOS */
    .bg-green-600 {
        background-color: #16a34a;
    }

    .bg-blue-600 {
        background-color: #2563eb;
    }

    .bg-white {
        background-color: #ffffff;
    }

    /* S'assurer que les dégradés ne posent pas problème */
    .from-blue-50, .to-purple-50 {
        background-color: #eff6ff;
    }
</style>
@endsection
