@php
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- Message de succès -->
    @if($successMessage)
        <div class="bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 sm:gap-3">
                    <i class="fas fa-check-circle text-green-500 text-lg sm:text-xl"></i>
                    <span class="text-green-700 text-sm sm:text-base">{{ $successMessage }}</span>
                </div>
                <button wire:click="$set('successMessage', '')" class="text-green-500 hover:text-green-700 transition p-1">✕</button>
            </div>
        </div>
    @endif

    @if($errorMessage)
        <div class="bg-red-50 border border-red-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 sm:gap-3">
                    <i class="fas fa-exclamation-circle text-red-500 text-lg sm:text-xl"></i>
                    <span class="text-red-700 text-sm sm:text-base">{{ $errorMessage }}</span>
                </div>
                <button wire:click="$set('errorMessage', '')" class="text-red-500 hover:text-red-700 transition p-1">✕</button>
            </div>
        </div>
    @endif

    <!-- Carte informations licence -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-4 sm:p-6 md:p-8">
            <!-- En-tête -->
            <div class="flex items-center gap-3 mb-6 sm:mb-8">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center"
                     style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <i class="fas fa-key text-white text-base sm:text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-slate-800">Licence & Abonnement</h2>
                    <p class="text-xs sm:text-sm text-slate-500">Consulter l'évolution de votre Abonnement</p>
                </div>
            </div>

            <!-- Informations -->
            <div class="space-y-4 sm:space-y-5">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center pb-3 border-b border-slate-100 gap-2">
                    <span class="text-sm sm:text-base text-slate-500">Identifiant du centre</span>
                    <span class="font-mono font-semibold text-slate-800 text-sm sm:text-base">{{ $centre_id }}</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center pb-3 border-b border-slate-100 gap-2">
                    <span class="text-sm sm:text-base text-slate-500">Statut</span>
                    <span class="inline-flex px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold w-fit
                        {{ $licence->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $licence->status === 'active' ? 'Active' : 'Expirée' }}
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center pb-3 border-b border-slate-100 gap-2">
                    <span class="text-sm sm:text-base text-slate-500">Date d'expiration</span>
                    <span class="font-semibold text-slate-800 text-sm sm:text-base">{{ \Carbon\Carbon::parse($expires_at)->format('d/m/Y') }}</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center pt-2 gap-2">
                    <span class="text-sm sm:text-base text-slate-500">Jours restants</span>
                    <span class="font-bold text-lg sm:text-xl {{ $joursRestants <= 30 ? 'text-orange-600' : 'text-green-600' }}">
                        {{ $joursRestants }} jours
                    </span>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->isSuperAdmin())
        <!-- Carte renouvellement -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden mt-6">
            <div class="p-4 sm:p-6 md:p-8">
                <div class="flex items-center gap-3 mb-4 sm:mb-6">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-green-100 flex items-center justify-center">
                        <i class="fas fa-sync-alt text-green-600 text-sm sm:text-base"></i>
                    </div>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-800">Renouvellement</h2>
                </div>

                <div class="mb-4 sm:mb-5">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Durée du renouvellement</label>
                    <select wire:model="duree" class="custom-select w-full px-3 sm:px-4 py-2 sm:py-3 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white">
                        <option value="30">1 mois</option>
                        <option value="90">3 mois</option>
                        <option value="180">6 mois</option>
                        <option value="365" selected>1 an</option>
                        <option value="730">2 ans</option>
                    </select>
                </div>

                <button wire:click="renouveler"
                        class="w-full py-2 sm:py-3 text-white font-semibold rounded-lg shadow-md hover:opacity-90 transition text-sm sm:text-base"
                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <i class="fas fa-check-circle mr-2"></i>
                    Renouveler la licence
                </button>

                <p class="text-xs text-slate-400 text-center mt-4">
                    <i class="fas fa-info-circle"></i>
                    Le renouvellement est immédiat et la nouvelle date sera prise en compte
                </p>
            </div>
        </div>

        <!-- Carte résiliation (danger zone) -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-red-200 overflow-hidden mt-6">
            <div class="p-4 sm:p-6 md:p-8">
                <div class="flex items-center gap-3 mb-4 sm:mb-6">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-red-100 flex items-center justify-center">
                        <i class="fas fa-ban text-red-600 text-sm sm:text-base"></i>
                    </div>
                    <h2 class="text-lg sm:text-xl font-bold text-red-600">Zone de danger</h2>
                </div>

                <div class="mb-4 sm:mb-5">
                    <p class="text-sm sm:text-base text-slate-600 mb-2">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                        La résiliation mettra fin à votre abonnement immédiatement.
                    </p>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Après résiliation, plus aucun utilisateur (sauf vous) ne pourra accéder à l'application.
                    </p>
                </div>

                <button wire:click="openResiliationModal"
                        class="w-full py-2 sm:py-3 bg-red-600 text-white font-semibold rounded-lg shadow-md hover:bg-red-700 transition text-sm sm:text-base">
                    <i class="fas fa-trash-alt mr-2"></i>
                    Résilier l'abonnement
                </button>
            </div>
        </div>

        <!-- MODAL DE CONFIRMATION RÉSILIATION (Version personnalisée compatible iOS) -->
        @if($showResiliationModal)
            <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="closeResiliationModal">
                <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full mx-4">
                    <div class="p-4 sm:p-6">
                        <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-red-100 flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-red-600 text-sm sm:text-base"></i>
                            </div>
                            <h3 class="text-lg sm:text-xl font-bold text-red-600">Confirmation de résiliation</h3>
                        </div>
                        <p class="text-sm sm:text-base text-slate-600 mb-4">
                            Êtes-vous sûr de vouloir résilier votre abonnement ?
                        </p>
                        <p class="text-xs sm:text-sm text-slate-500 mb-5 sm:mb-6">
                            Cette action est irréversible. Tous les accès (sauf le vôtre) seront bloqués immédiatement.
                        </p>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3">
                            <button wire:click="closeResiliationModal"
                                    class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                                Annuler
                            </button>
                            <button wire:click="resilier"
                                    class="w-full sm:w-auto px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                                <i class="fas fa-check mr-2"></i>
                                Oui, résilier
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>

<!-- Styles pour Safari, mobile et compatibilité -->
<style>
    /* Styles pour les select sur Safari */
    .custom-select {
        -webkit-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1rem;
        padding-right: 2rem !important;
        cursor: pointer;
    }

    .custom-select:hover {
        border-color: {{ $primaryColor }};
    }

    .custom-select:focus {
        outline: none;
        border-color: {{ $primaryColor }};
        box-shadow: 0 0 0 2px {{ $primaryColor }}20;
    }

    /* Mobile optimizations */
    @media (max-width: 640px) {
        button, [wire\:click] {
            min-height: 44px;
            touch-action: manipulation;
        }

        input, select, .custom-select {
            font-size: 16px !important;
        }

        .rounded-xl, .rounded-2xl {
            border-radius: 12px;
        }
    }

    /* Fallback iOS */
    @supports (-webkit-touch-callout: none) {
        .custom-select {
            font-size: 16px;
        }
    }

    .transition {
        transition-duration: 150ms;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>
