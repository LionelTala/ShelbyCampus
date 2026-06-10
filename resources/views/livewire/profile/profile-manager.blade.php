@php
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- Message de succès -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 sm:gap-3">
                    <i class="fas fa-check-circle text-green-500 text-lg sm:text-xl"></i>
                    <span class="text-green-700 text-sm sm:text-base">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-green-500 hover:text-green-700 transition p-1">✕</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 sm:gap-3">
                    <i class="fas fa-exclamation-circle text-red-500 text-lg sm:text-xl"></i>
                    <span class="text-red-700 text-sm sm:text-base">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700 transition p-1">✕</button>
            </div>
        </div>
    @endif

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Mon profil</h1>
            <p class="text-sm sm:text-base text-slate-500">Gérez vos informations personnelles</p>
        </div>
        @if(!$isEditing)
            <button wire:click="$set('isEditing', true)"
                    class="w-full sm:w-auto px-4 py-2 text-white rounded-lg shadow-md hover:opacity-90 transition text-sm sm:text-base"
                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                <i class="fas fa-edit mr-2"></i>Modifier mon profil
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <!-- Colonne gauche - Infos utilisateur -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="p-4 sm:p-6 text-center">
                    <!-- Avatar -->
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full flex items-center justify-center text-white text-3xl sm:text-4xl font-bold mx-auto shadow-md"
                         style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <h2 class="text-lg sm:text-xl font-bold text-slate-800 mt-4">{{ $user->name }}</h2>
                    <p class="text-xs sm:text-sm text-slate-500 capitalize">
                        @if($user->role === 'super_admin')
                            Super Administrateur
                        @elseif($user->role === 'admin_centre')
                            Administrateur du centre
                        @elseif($user->role === 'teacher')
                            Enseignant
                        @else
                            {{ $user->role }}
                        @endif
                    </p>

                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-center gap-2 text-xs sm:text-sm text-slate-500">
                            <i class="fas fa-calendar-alt" style="color: {{ $primaryColor }}"></i>
                            <span>Membre depuis {{ $user->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne droite - Formulaires -->
        <div class="lg:col-span-2 space-y-4 sm:space-y-6">
            <!-- Informations personnelles -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="p-4 sm:p-6">
                    <div class="flex items-center gap-2 mb-4 sm:mb-6">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg flex items-center justify-center"
                             style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                            <i class="fas fa-user text-white text-sm sm:text-base"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-semibold text-slate-800">Informations personnelles</h3>
                    </div>

                    @if($isEditing)
                        <form wire:submit.prevent="updateProfile" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">
                                    Nom complet <span class="text-red-500">*</span>
                                </label>
                                <input type="text" wire:model="name"
                                       class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" wire:model="email"
                                       class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3 pt-4">
                                <button type="button" wire:click="cancelEdit"
                                        class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                                    Annuler
                                </button>
                                <button type="submit"
                                        class="w-full sm:w-auto px-6 py-2 text-white rounded-lg hover:opacity-90 transition text-sm"
                                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                    <i class="fas fa-save mr-2"></i>Enregistrer
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="space-y-3">
                            <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-slate-100">
                                <span class="text-sm text-slate-500">Nom complet</span>
                                <span class="text-sm sm:text-base font-medium text-slate-800">{{ $user->name }}</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-slate-100">
                                <span class="text-sm text-slate-500">Email</span>
                                <span class="text-sm sm:text-base font-medium text-slate-800">{{ $user->email }}</span>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:justify-between py-2">
                                <span class="text-sm text-slate-500">Rôle</span>
                                <span class="text-sm sm:text-base font-medium">
                                    @if($user->role === 'super_admin')
                                        <span class="px-2 py-1 rounded-full text-xs bg-purple-100 text-purple-700">Super Administrateur</span>
                                    @elseif($user->role === 'admin_centre')
                                        <span class="px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-700">Administrateur du centre</span>
                                    @elseif($user->role === 'teacher')
                                        <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">Enseignant</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs bg-slate-100 text-slate-700">{{ $user->role }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Changement de mot de passe -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="p-4 sm:p-6">
                    <div class="flex items-center gap-2 mb-4 sm:mb-6">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg flex items-center justify-center"
                             style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                            <i class="fas fa-lock text-white text-sm sm:text-base"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-semibold text-slate-800">Changer mon mot de passe</h3>
                    </div>

                    <form wire:submit.prevent="updatePassword" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Mot de passe actuel <span class="text-red-500">*</span>
                            </label>
                            <input type="password" wire:model="current_password"
                                   class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @error('current_password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Nouveau mot de passe <span class="text-red-500">*</span>
                            </label>
                            <input type="password" wire:model="new_password"
                                   class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @error('new_password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Confirmer le mot de passe <span class="text-red-500">*</span>
                            </label>
                            <input type="password" wire:model="new_password_confirmation"
                                   class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                    class="w-full sm:w-auto px-6 py-2 text-white rounded-lg hover:opacity-90 transition text-sm"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                <i class="fas fa-key mr-2"></i>Changer le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Informations de session -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="p-4 sm:p-6">
                    <div class="flex items-center gap-2 mb-4 sm:mb-6">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg flex items-center justify-center bg-slate-100">
                            <i class="fas fa-clock text-slate-600 text-sm sm:text-base"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-semibold text-slate-800">Informations de session</h3>
                    </div>

                    <div class="space-y-3">
                        <div class="flex flex-col sm:flex-row sm:justify-between py-2 border-b border-slate-100">
                            <span class="text-sm text-slate-500">Dernière connexion</span>
                            <span class="text-sm sm:text-base font-medium text-slate-800">
                                {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->format('d/m/Y H:i') : 'Première connexion' }}
                            </span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between py-2">
                            <span class="text-sm text-slate-500">Statut du compte</span>
                            <span class="text-sm sm:text-base font-medium">
                                <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">Actif</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Styles pour Safari et mobile -->
<style>
    /* Mobile optimizations */
    @media (max-width: 640px) {
        button, [wire\:click] {
            min-height: 44px;
            touch-action: manipulation;
        }

        input {
            font-size: 16px !important;
        }

        .rounded-xl, .rounded-2xl {
            border-radius: 12px;
        }
    }

    /* Fallback iOS */
    @supports (-webkit-touch-callout: none) {
        input {
            font-size: 16px;
        }
    }

    .transition {
        transition-duration: 150ms;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>
