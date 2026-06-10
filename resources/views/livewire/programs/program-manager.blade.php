@php
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- Messages flash -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 sm:gap-3">
                    <i class="fas fa-check-circle text-green-500 text-lg sm:text-xl"></i>
                    <span class="text-green-700 text-sm sm:text-base">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-green-500">✕</button>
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
                <button onclick="this.parentElement.parentElement.remove()" class="text-red-500">✕</button>
            </div>
        </div>
    @endif

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Gestion des formations</h1>
            <p class="text-sm sm:text-base text-slate-500">Créez et gérez les formations de votre centre</p>
        </div>
        <button wire:click="openCreateModal"
                class="w-full sm:w-auto px-4 py-2 text-white rounded-lg shadow-md hover:shadow-lg transition text-sm sm:text-base"
                style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
            <i class="fas fa-plus mr-2"></i>Nouvelle formation
        </button>
    </div>

    <!-- Recherche -->
    <div class="mb-4 sm:mb-6">
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="text" wire:model.live.debounce.300ms="search"
                   class="w-full pl-9 sm:pl-10 pr-4 py-2 text-sm sm:text-base border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                   placeholder="Rechercher une formation...">
        </div>
    </div>

    <!-- Liste des formations -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @forelse($programs as $program)
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden hover:shadow-lg transition">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                                 style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                <span class="text-white font-bold text-sm">{{ $program->shortcode ?? '?' }}</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-base sm:text-lg text-slate-800">{{ $program->name }}</h3>
                                <p class="text-xs text-slate-400 font-mono">{{ $program->shortcode }}</p>
                            </div>
                        </div>

                        <!-- Boutons Modifier et Supprimer directement visibles -->
                        <div class="flex gap-1 sm:gap-2">
                            <button wire:click="openEditModal({{ $program->id }})"
                                    class="p-1.5 sm:p-2 rounded-lg hover:bg-slate-100 transition"
                                    title="Modifier">
                                <i class="fas fa-edit" style="color: {{ $primaryColor }}"></i>
                            </button>
                            <button wire:click="openDeleteModal({{ $program->id }})"
                                    class="p-1.5 sm:p-2 rounded-lg hover:bg-red-50 transition"
                                    title="Supprimer">
                                <i class="fas fa-trash-alt text-red-500"></i>
                            </button>
                        </div>
                    </div>

                    <p class="text-sm text-slate-500 mb-4 line-clamp-2">
                        {{ $program->description ?: 'Aucune description' }}
                    </p>

                    <div class="space-y-2 mb-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-500">Durée</span>
                            <span class="font-semibold text-slate-700">{{ $program->getDurationLabel() }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-500">Niveaux</span>
                            <span class="font-semibold text-slate-700">{{ $program->number_of_levels }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-500">Évaluation</span>
                            <span class="font-semibold text-slate-700">{{ $program->getEvaluationTypeLabel() }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-500">Calcul</span>
                            <span class="font-semibold text-slate-700 text-xs">{{ $program->getGradingModeLabel() }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t border-slate-100">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $program->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $program->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-8 sm:py-12">
                <i class="fas fa-school text-4xl sm:text-5xl text-slate-300 mb-4"></i>
                <p class="text-slate-500">Aucune formation trouvée</p>
                <button wire:click="openCreateModal"
                        class="mt-4 px-4 py-2 text-white rounded-lg transition"
                        style="background-color: {{ $primaryColor }}">
                    Créer la première formation
                </button>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $programs->links() }}
    </div>

    <!-- MODAL FORMULAIRE -->
    @if($showFormModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="closeFormModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">
                            {{ $isEditMode ? 'Modifier la formation' : 'Nouvelle formation' }}
                        </h3>
                        <button wire:click="closeFormModal" class="text-slate-400 hover:text-slate-600 transition p-1">
                            <i class="fas fa-times text-lg sm:text-xl"></i>
                        </button>
                    </div>

                    <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}" class="space-y-4 sm:space-y-5">
                        <!-- Nom -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nom de la formation *</label>
                            <input type="text" wire:model="name"
                                   class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                   placeholder="Ex: Informatique de Gestion">
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Abréviation -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Abréviation *
                                <span class="text-xs text-slate-400 font-normal">(utilisée pour le matricule)</span>
                            </label>
                            <div class="flex items-center gap-2">
                                <input type="text" wire:model="shortcode" maxlength="10"
                                       class="flex-1 px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 uppercase"
                                       placeholder="Ex: GL, GEA, RGL">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                                     style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                    <span class="text-white font-bold text-sm">{{ strtoupper($shortcode ?: '?') }}</span>
                                </div>
                            </div>
                            @error('shortcode') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Durée -->
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Durée *</label>
                                <select wire:model.live="duration_months" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                    <option value="3">3 mois</option>
                                    <option value="6">6 mois</option>
                                    <option value="9">9 mois</option>
                                    <option value="12">1 an (12 mois)</option>
                                </select>
                                @error('duration_months') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nombre de niveaux *</label>
                                <input type="number" value="1" disabled class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-slate-50">
                            </div>
                        </div>

                        <!-- Type d'évaluation -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Type d'évaluation</label>
                            <select wire:model="evaluation_type" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                <option value="annual">Unique (1 seule évaluation en fin de formation)</option>
                            </select>
                        </div>

                        <!-- Mode de calcul -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Mode de calcul des notes</label>
                            <select wire:model.live="grading_mode" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                <option value="simple">Note simple (100% examen)</option>
                                <option value="weighted">Pondéré (CC + Examen)</option>
                            </select>
                        </div>

                        <!-- Pondération -->
                        @if($grading_mode === 'weighted')
                            <div class="grid grid-cols-2 gap-3 sm:gap-4 p-3 sm:p-4 rounded-lg" style="background-color: {{ $primaryColor }}10;">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">CC (%)</label>
                                    <input type="number" wire:model="cc_weight" min="0" max="100"
                                           class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Examen (%)</label>
                                    <input type="number" wire:model="exam_weight" min="0" max="100"
                                           class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg">
                                </div>
                            </div>
                        @endif

                        <!-- Statut -->
                        <div class="flex items-center gap-3">
                            <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded" style="accent-color: {{ $primaryColor }}">
                            <label class="text-sm text-slate-700">Formation active</label>
                        </div>

                        <!-- Boutons -->
                        <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t">
                            <button type="button" wire:click="closeFormModal"
                                    class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                                Annuler
                            </button>
                            <button type="submit"
                                    class="w-full sm:w-auto px-6 py-2 text-white rounded-lg hover:opacity-90 transition text-sm"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                <i class="fas {{ $isEditMode ? 'fa-save' : 'fa-plus' }} mr-2"></i>
                                {{ $isEditMode ? 'Modifier' : 'Créer' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL CONFIRMATION SUPPRESSION -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full">
                <div class="p-4 sm:p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Confirmation</h3>
                    </div>
                    <p class="text-sm sm:text-base text-slate-600 mb-6">
                        Êtes-vous sûr de vouloir supprimer cette formation ?
                        <br>Cette action est irréversible.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3">
                        <button wire:click="closeDeleteModal"
                                class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                            Annuler
                        </button>
                        <button wire:click="delete"
                                class="w-full sm:w-auto px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                            <i class="fas fa-trash-alt mr-2"></i>Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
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

    @media (max-width: 640px) {
        button, [wire\:click] {
            min-height: 44px;
            touch-action: manipulation;
        }
        input, select {
            font-size: 16px !important;
        }
    }
</style>
