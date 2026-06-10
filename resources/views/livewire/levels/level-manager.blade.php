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
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Gestion des niveaux</h1>
            <p class="text-sm sm:text-base text-slate-500">Organisez les niveaux par formation et définissez les règles de validation</p>
        </div>
        <button wire:click="openCreateModal"
                class="w-full sm:w-auto px-3 sm:px-4 py-1.5 sm:py-2 text-white rounded-lg shadow-md hover:shadow-lg transition text-sm sm:text-base"
                style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
            <i class="fas fa-plus mr-1 sm:mr-2"></i>Nouveau niveau
        </button>
    </div>

    <!-- Filtres -->
    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 mb-4 sm:mb-6">
        <div class="flex-1">
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" wire:model.live.debounce.300ms="search"
                       class="w-full pl-9 sm:pl-10 pr-4 py-2 text-sm sm:text-base border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="Rechercher un niveau...">
            </div>
        </div>
        <div>
            <select wire:model.live="selectedProgramId" class="custom-select w-full sm:w-56 px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                <option value="">Toutes les formations</option>
                @foreach($programs as $program)
                    <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->getDurationLabel() }})</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Liste des niveaux regroupés par formation -->
    <div class="space-y-4 sm:space-y-6">
        @php
            $groupedLevels = $levels->groupBy(function($level) {
                return $level->program->id . '|' . $level->program->name;
            });
        @endphp

        @forelse($groupedLevels as $groupKey => $group)
            @php
                $programName = explode('|', $groupKey)[1];
                $firstLevel = $group->first();
            @endphp

            <!-- Carte formation -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <!-- En-tête de la formation -->
                <div class="px-4 sm:px-6 py-3 sm:py-4" style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                <i class="fas fa-graduation-cap text-white text-base sm:text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-lg sm:text-xl font-bold text-white">{{ $programName }}</h2>
                                <p class="text-white/80 text-xs sm:text-sm">
                                    {{ $firstLevel->program->getDurationLabel() }} •
                                    {{ $firstLevel->program->getEvaluationTypeLabel() }}
                                </p>
                            </div>
                        </div>
                        <div class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-white/20 text-white">
                            {{ $group->count() }} niveau(x)
                        </div>
                    </div>
                </div>

                <!-- Version mobile (cartes pour chaque niveau) -->
                <div class="block sm:hidden divide-y divide-slate-100">
                    @foreach($group as $level)
                        <div class="p-4 hover:bg-slate-50 transition">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center text-white text-xs font-bold"
                                         style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                        {{ $level->rank }}
                                    </div>
                                    <span class="font-semibold text-slate-800">{{ $level->name }}</span>
                                </div>
                                <div class="flex gap-1">
                                    <button wire:click="openEditModal({{ $level->id }})" class="p-1 hover:opacity-75 transition" style="color: {{ $primaryColor }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button wire:click="openDeleteModal({{ $level->id }})" class="text-red-600 hover:text-red-800 transition p-1">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-xs mt-2 pt-2 border-t border-slate-100">
                                <div><span class="text-slate-500">Durée:</span> {{ $level->duration_months }} mois</div>
                                <div><span class="text-slate-500">Évaluations:</span> {{ $level->getEvaluationsCount() }}</div>
                                <div class="col-span-2"><span class="text-slate-500">Validation:</span> {{ $level->validation_rule === 'average' ? 'Moy ≥' : 'Note ≥' }} {{ number_format($level->validation_threshold, 1) }}/20</div>
                                <div class="col-span-2"><span class="text-slate-500">Redoublement:</span> {{ $level->allow_retake ? '✅ Autorisé' : '❌ Non' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Version desktop (tableau) -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Niveau</th>
                                 <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Évaluations</th>
                                <th class="text-left py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Validation</th>
                                <th class="text-center py-2 sm:py-3 px-3 sm:px-4 text-xs sm:text-sm font-semibold text-slate-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($group as $level)
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                                    <td class="py-2 sm:py-3 px-3 sm:px-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold"
                                                 style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                                {{ $level->rank }}
                                            </div>
                                            <span class="font-medium text-slate-800">{{ $level->name }}</span>
                                        </div>
                                    </td>

                                     
                                    <td class="py-2 sm:py-3 px-3 sm:px-4">
                                        <div>
                                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">{{ $level->getEvaluationsCount() }} évaluation(s)</span>
                                            <p class="text-xs text-slate-400 mt-1">{{ $level->getEvaluationsDescription() }}</p>
                                        </div>
                                    </td>
                                    <td class="py-2 sm:py-3 px-3 sm:px-4">
                                        <div>
                                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $level->validation_rule === 'average' ? 'bg-orange-100 text-orange-700' : 'bg-purple-100 text-purple-700' }}">
                                                {{ $level->validation_rule === 'average' ? 'Moyenne' : 'Note min' }} ≥ {{ number_format($level->validation_threshold, 1) }}/20
                                            </span>
                                            @if($level->allow_retake)
                                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 ml-1">Redoubl. autorisé</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-2 sm:py-3 px-3 sm:px-4 text-center whitespace-nowrap">
                                        <button wire:click="openEditModal({{ $level->id }})" class="hover:opacity-75 transition mx-0.5 sm:mx-1 p-1" style="color: {{ $primaryColor }}" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button wire:click="openDeleteModal({{ $level->id }})" class="text-red-600 hover:text-red-800 transition mx-0.5 sm:mx-1 p-1" title="Supprimer">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-8 text-center">
                <i class="fas fa-layer-group text-4xl sm:text-5xl text-slate-300 mb-3 sm:mb-4"></i>
                <p class="text-sm sm:text-base text-slate-500">Aucun niveau trouvé</p>
                <button wire:click="openCreateModal"
                        class="mt-3 sm:mt-4 px-3 sm:px-4 py-1.5 sm:py-2 text-white rounded-lg hover:opacity-90 transition text-sm"
                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <i class="fas fa-plus mr-1 sm:mr-2"></i>Créer le premier niveau
                </button>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 sm:mt-6">
        {{ $levels->links() }}
    </div>

    <!-- MODAL FORMULAIRE -->
    @if($showFormModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="closeFormModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">
                            {{ $isEditMode ? 'Modifier le niveau' : 'Nouveau niveau' }}
                        </h3>
                        <button wire:click="closeFormModal" class="text-slate-400 hover:text-slate-600 transition p-1">
                            <i class="fas fa-times text-lg sm:text-xl"></i>
                        </button>
                    </div>

                    <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}" class="space-y-4 sm:space-y-5">
                        <!-- Formation -->
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Formation *</label>
                            <select wire:model.live="program_id" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                <option value="">Sélectionner une formation</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->getDurationLabel() }})</option>
                                @endforeach
                            </select>
                            @error('program_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Nom -->
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Nom du niveau *</label>
                            <input type="text" wire:model="name"
                                   class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                   placeholder="Ex: Niveau 1, Bac 1, etc.">
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Frais de scolarité -->
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Frais de scolarité (FCFA)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">FCFA</span>
                                <input type="number" wire:model="tuition_fee" min="0" step="1000"
                                       class="w-full pl-16 pr-3 sm:pr-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="0">
                            </div>
                            @error('tuition_fee') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Règle de validation -->
                        <!-- Dans le modal formulaire, remplacez la section "Règle de validation" par ceci : -->

<!-- Règle de validation -->
                    <div class="rounded-lg p-3 sm:p-4" style="background-color: {{ $primaryColor }}10;">
                        <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-2">Règle de validation</label>
                        <div class="space-y-3">
                            <!-- Option Moyenne générale -->
                            <label class="flex items-center flex-wrap gap-2 cursor-pointer">
                                <input type="radio" wire:model="validation_rule" value="average" class="w-4 h-4" style="accent-color: {{ $primaryColor }}">
                                <span class="text-xs sm:text-sm text-slate-700">Moyenne générale ≥</span>
                                <input type="number" wire:model="validation_threshold" step="0.5" min="0" max="20"
                                    class="w-20 px-2 py-1 text-sm border border-slate-300 rounded-lg text-center"
                                    @if($validation_rule !== 'average') disabled @endif>
                                <span class="text-xs sm:text-sm text-slate-500">/20</span>
                            </label>

                            <!-- Option Note minimale par matière -->
                            <label class="flex items-center flex-wrap gap-2 cursor-pointer">
                                <input type="radio" wire:model="validation_rule" value="minimum" class="w-4 h-4" style="accent-color: {{ $primaryColor }}">
                                <span class="text-xs sm:text-sm text-slate-700">Note minimale par matière ≥</span>
                                <input type="number" wire:model="validation_threshold" step="0.5" min="0" max="20"
                                    class="w-20 px-2 py-1 text-sm border border-slate-300 rounded-lg text-center"
                                    @if($validation_rule !== 'minimum') disabled @endif>
                                <span class="text-xs sm:text-sm text-slate-500">/20</span>
                            </label>
                        </div>
                        @error('validation_threshold') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>

                        <!-- Options -->
                        <div class="flex flex-wrap gap-4 sm:gap-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="allow_retake" class="w-4 h-4 rounded" style="accent-color: {{ $primaryColor }}">
                                <span class="text-xs sm:text-sm text-slate-700">Autoriser le redoublement</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded" style="accent-color: {{ $primaryColor }}">
                                <span class="text-xs sm:text-sm text-slate-700">Niveau actif</span>
                            </label>
                        </div>

                        <!-- Boutons -->
                        <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-slate-200">
                            <button type="button" wire:click="closeFormModal"
                                    class="w-full sm:w-auto px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                                Annuler
                            </button>
                            <button type="submit"
                                    class="w-full sm:w-auto px-4 sm:px-6 py-1.5 sm:py-2 text-sm text-white rounded-lg hover:opacity-90 transition"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                <i class="fas {{ $isEditMode ? 'fa-save' : 'fa-plus' }} mr-1 sm:mr-2"></i>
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
                    <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-red-100 flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-sm sm:text-base"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Confirmation</h3>
                    </div>
                    <p class="text-sm sm:text-base text-slate-600 mb-5 sm:mb-6">
                        Supprimer ce niveau ? Cette action est irréversible.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3">
                        <button wire:click="closeDeleteModal"
                                class="w-full sm:w-auto px-3 sm:px-4 py-1.5 sm:py-2 text-sm border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                            Annuler
                        </button>
                        <button wire:click="delete"
                                class="w-full sm:w-auto px-3 sm:px-4 py-1.5 sm:py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-trash-alt mr-1 sm:mr-2"></i>Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Styles pour Safari et mobile -->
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
        border-color: #94a3b8;
    }

    .custom-select:focus {
        outline: none;
        border-color: {{ $primaryColor }};
        box-shadow: 0 0 0 2px {{ $primaryColor }}20;
    }

    /* Améliorations tactiles pour mobile */
    @media (max-width: 640px) {
        button,
        [wire\:click] {
            min-height: 44px;
            touch-action: manipulation;
        }

        input,
        select,
        .custom-select {
            font-size: 16px !important;
        }

        .rounded-xl {
            border-radius: 12px;
        }
    }

    /* Transition douce */
    .transition {
        transition-duration: 150ms;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Fallback pour iOS */
    @supports (-webkit-touch-callout: none) {
        .custom-select {
            font-size: 16px;
        }
    }
</style>
