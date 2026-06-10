@php
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Relevé de notes</h1>
            <p class="text-sm sm:text-base text-slate-500">Générez les relevés de notes par étudiant</p>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-6">
        <div class="p-4 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-graduation-cap mr-2" style="color: {{ $primaryColor }}"></i>Formation
                    </label>
                    <select wire:model.live="selectedProgramId" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner une formation</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->shortcode }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-layer-group mr-2" style="color: {{ $secondaryColor }}"></i>Niveau
                    </label>
                    <select wire:model.live="selectedLevelId" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner un niveau</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($selectedLevelId)
                <div class="mt-4 sm:mt-6">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-search mr-2" style="color: {{ $primaryColor }}"></i>Rechercher un étudiant
                    </label>
                    <input type="text" wire:model.live.debounce.300ms="search"
                           class="w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Nom, prénom ou matricule...">
                </div>

                <!-- Liste des étudiants avec scroll indépendant -->
                <div class="mt-4 border border-slate-200 rounded-lg overflow-hidden">
                    <div class="students-list" style="max-height: 400px; overflow-y: auto;">
                        @forelse($students as $student)
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-3 border-b border-slate-100 hover:bg-slate-50 transition gap-3">
                                <div class="flex-1">
                                    <p class="font-medium text-slate-800 text-sm sm:text-base">{{ $student['name'] }}</p>
                                    <p class="text-xs text-slate-500 font-mono">{{ $student['matricule'] }}</p>
                                </div>
                                <button wire:click="generateTranscript({{ $student['id'] }})"
                                        class="w-full sm:w-auto px-3 sm:px-4 py-1.5 sm:py-2 text-white rounded-lg text-sm hover:opacity-90 transition"
                                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                    <i class="fas fa-file-pdf mr-1 sm:mr-2"></i>Relevé
                                </button>
                            </div>
                        @empty
                            <div class="p-6 text-center text-slate-500">
                                <i class="fas fa-users text-3xl mb-2 block opacity-50"></i>
                                <p class="text-sm">Aucun étudiant trouvé</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>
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
        border-color: {{ $primaryColor }};
    }

    .custom-select:focus {
        outline: none;
        border-color: {{ $primaryColor }};
        box-shadow: 0 0 0 2px {{ $primaryColor }}20;
    }

    /* Scroll indépendant pour la liste des étudiants */
    .students-list {
        scrollbar-width: thin;
        scrollbar-color: {{ $primaryColor }} #e2e8f0;
    }

    .students-list::-webkit-scrollbar {
        width: 6px;
    }

    .students-list::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 3px;
    }

    .students-list::-webkit-scrollbar-thumb {
        background: {{ $primaryColor }};
        border-radius: 3px;
    }

    .students-list::-webkit-scrollbar-thumb:hover {
        background: {{ $secondaryColor }};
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

        .students-list {
            max-height: 60vh !important;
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
