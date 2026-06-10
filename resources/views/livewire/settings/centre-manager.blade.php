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

    <!-- Message d'erreur -->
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

    <!-- Formulaire -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-4 sm:p-6 md:p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                     style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <i class="fas fa-building text-white text-lg"></i>
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-800">Informations du centre</h2>
                    <p class="text-xs sm:text-sm text-slate-500">Personnalisez l'apparence de votre centre de formation</p>
                </div>
            </div>

            <form wire:submit.prevent="save" class="space-y-4 sm:space-y-6">
                <!-- Nom du centre -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        <i class="fas fa-signature mr-2" style="color: {{ $primaryColor }}"></i>Nom du centre
                    </label>
                    <input type="text"
                           wire:model="name"
                           class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white/50 @error('name') border-red-500 @enderror"
                           placeholder="Ex: Institut Supérieur de Douala">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Logo -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        <i class="fas fa-image mr-2" style="color: {{ $primaryColor }}"></i>Logo du centre
                    </label>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <div class="w-16 h-16 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                            @if($existingLogo)
                                <img src="{{ Storage::url($existingLogo) }}" alt="Logo" class="max-w-full max-h-full object-contain p-1">
                            @else
                                <i class="fas fa-cloud-upload-alt text-2xl text-slate-300"></i>
                            @endif
                        </div>

                        <div class="flex-1 w-full">
                            <input type="file"
                                   wire:model="logo"
                                   accept="image/*"
                                   class="w-full text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition bg-white/50 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-xs text-slate-400 mt-1">Formats : PNG, JPG, SVG. Max 2MB</p>
                            @if($existingLogo)
                                <button type="button"
                                        wire:click="removeLogo"
                                        class="text-red-500 text-xs hover:text-red-700 transition mt-1">
                                    <i class="fas fa-trash-alt mr-1"></i>Supprimer
                                </button>
                            @endif
                        </div>
                    </div>
                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Couleurs -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            <i class="fas fa-palette mr-2" style="color: {{ $primaryColor }}"></i>Couleur principale
                        </label>
                        <div class="flex gap-2">
                            <input type="color"
                                   wire:model="primary_color"
                                   class="w-12 h-12 rounded-lg border border-slate-300 cursor-pointer">
                            <input type="text"
                                   wire:model="primary_color"
                                   class="flex-1 px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition"
                                   placeholder="#2563EB">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            <i class="fas fa-palette mr-2" style="color: {{ $secondaryColor }}"></i>Couleur secondaire
                        </label>
                        <div class="flex gap-2">
                            <input type="color"
                                   wire:model="secondary_color"
                                   class="w-12 h-12 rounded-lg border border-slate-300 cursor-pointer">
                            <input type="text"
                                   wire:model="secondary_color"
                                   class="flex-1 px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition"
                                   placeholder="#7C3AED">
                        </div>
                    </div>
                </div>

                <!-- Contacts -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            <i class="fab fa-whatsapp mr-2 text-green-500"></i>Téléphone / WhatsApp
                        </label>
                        <input type="tel"
                               wire:model="phone"
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition"
                               placeholder="+237 6XX XXX XXX">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            <i class="fas fa-envelope mr-2" style="color: {{ $primaryColor }}"></i>Email
                        </label>
                        <input type="email"
                               wire:model="email"
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition"
                               placeholder="contact@centre.com">
                    </div>
                </div>

                <!-- Adresse -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        <i class="fas fa-location-dot mr-2 text-red-500"></i>Adresse
                    </label>
                    <textarea wire:model="address"
                              class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition resize-none"
                              rows="3"
                              placeholder="Douala, Cameroun"></textarea>
                </div>

                <!-- Adresse web de synchronisation -->
                @if (auth()->user()->isSuperAdmin())
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            <i class="fas fa-cloud-upload-alt mr-2" style="color: {{ $primaryColor }}"></i>Adresse web de synchronisation
                        </label>
                        <input type="url"
                            wire:model="sync_url"
                            class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition"
                            placeholder="https://api.shelbycampus.com">
                        <p class="text-xs text-slate-400 mt-1">Laissez vide si l'application fonctionne uniquement en local</p>
                    </div>
                @endif

                <!-- Pied de page -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        <i class="fas fa-file-alt mr-2 text-slate-500"></i>Texte du pied de page
                    </label>
                    <textarea wire:model="footer_text"
                              class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 transition resize-none"
                              rows="3"
                              placeholder="Merci de faire confiance à notre centre de formation..."></textarea>
                    <p class="text-xs text-slate-400 mt-1">Ce texte apparaîtra sur tous vos documents officiels</p>
                </div>

                <!-- Boutons -->
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-slate-200">
                    <button type="button"
                            onclick="window.location.reload()"
                            class="w-full sm:w-auto px-4 sm:px-6 py-2 border border-slate-300 text-slate-700 font-semibold rounded-lg hover:bg-slate-50 transition text-sm">
                        Annuler
                    </button>
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="w-full sm:w-auto px-4 sm:px-6 py-2 text-white font-semibold rounded-lg shadow-md hover:opacity-90 transition text-sm"
                            style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                        <span wire:loading.remove>
                            <i class="fas fa-save mr-2"></i>
                            Enregistrer
                        </span>
                        <span wire:loading>
                            <i class="fas fa-spinner fa-spin mr-2"></i>
                            Enregistrement...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Aperçu en direct -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden mt-6">
        <div class="p-4 sm:p-6">
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <i class="fas fa-eye" style="color: {{ $primaryColor }}"></i>
                <h3 class="text-base sm:text-lg font-semibold text-slate-800">Aperçu en direct</h3>
                <span class="text-xs text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">en temps réel</span>
            </div>

            <div class="p-4 rounded-xl" style="background: linear-gradient(135deg, {{ $primary_color }}10, {{ $secondary_color }}10)">
                <div class="flex items-center gap-3">
                    @if($existingLogo)
                        <img src="{{ Storage::url($existingLogo) }}" class="h-10 w-auto">
                    @else
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background: {{ $primary_color }}">
                            <i class="fas fa-graduation-cap text-white text-sm"></i>
                        </div>
                    @endif
                    <div>
                        <span class="text-lg sm:text-xl font-bold" style="color: {{ $primary_color }}">{{ $name ?: 'Nom du centre' }}</span>
                        @if($phone || $email)
                            <p class="text-xs text-slate-500">{{ $phone ?: '' }} {{ $phone && $email ? '•' : '' }} {{ $email ?: '' }}</p>
                        @endif
                    </div>
                </div>
                <div class="h-1 w-full rounded-full mt-3" style="background: linear-gradient(90deg, {{ $primary_color }}, {{ $secondary_color }})"></div>
                @if($footer_text)
                    <p class="text-xs text-slate-500 mt-3 italic">"{{ Str::limit($footer_text, 80) }}"</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Styles pour Safari et mobile -->
<style>
    /* Améliorations tactiles pour mobile */
    @media (max-width: 640px) {
        button, [wire\:click] {
            min-height: 44px;
            touch-action: manipulation;
        }

        input, select, textarea {
            font-size: 16px !important;
        }

        .rounded-xl, .rounded-2xl {
            border-radius: 12px;
        }

        .p-4 {
            padding: 1rem;
        }

        .gap-3 {
            gap: 0.75rem;
        }
    }

    /* Améliorations pour les inputs file */
    input[type="file"] {
        font-size: 14px;
    }

    input[type="file"]::-webkit-file-upload-button {
        cursor: pointer;
    }

    /* Transition douce */
    .transition {
        transition-duration: 150ms;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Fallback iOS */
    @supports (-webkit-touch-callout: none) {
        input, select, textarea {
            font-size: 16px;
        }
    }
</style>
