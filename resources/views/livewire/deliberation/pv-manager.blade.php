@php
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Procès-verbal de délibération</h1>
            <p class="text-slate-500">Générez les PV par niveau et par période</p>
        </div>
    </div>

    <!-- Sélection -->
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-6">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Formation -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-graduation-cap mr-2 text-blue-500"></i>Formation
                    </label>
                    <select wire:model.live="selectedProgramId" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
                        <option value="">Sélectionner une formation</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->shortcode }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Niveau -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-layer-group mr-2 text-purple-500"></i>Niveau
                    </label>
                    <select wire:model.live="selectedLevelId" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
                        <option value="">Sélectionner un niveau</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Période -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-calendar-alt mr-2 text-green-500"></i>Période
                    </label>
                    <select wire:model="selectedPeriod" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
                        <option value="">Sélectionner une période</option>
                        @foreach($periodOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-6">
                <button wire:click="generatePV"
                        wire:loading.attr="disabled"
                        class="w-full py-3 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition"
                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <span wire:loading.remove>
                        <i class="fas fa-file-pdf mr-2"></i>Générer le procès-verbal
                    </span>
                    <span wire:loading>
                        <i class="fas fa-spinner fa-spin mr-2"></i>Génération en cours...
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Loader progress -->
    <div wire:loading wire:target="generatePV" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 text-center">
            <div class="w-16 h-16 border-4 border-blue-600 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
            <h3 class="text-lg font-semibold text-slate-800 mb-2">Génération du PV</h3>
            <p class="text-slate-500 mb-4">Calcul des résultats en cours...</p>
            <div class="w-full bg-slate-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: {{ $progress }}%"></div>
            </div>
            <p class="text-sm text-slate-400 mt-2">{{ $progress }}% - {{ $totalStudents }} étudiants traités</p>
        </div>
    </div>
</div>
