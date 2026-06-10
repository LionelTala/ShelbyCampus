@php
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- Messages flash -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    <span class="text-green-700">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-green-500">✕</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                    <span class="text-red-700">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-red-500">✕</button>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fas fa-info-circle text-blue-500 text-xl"></i>
                    <span class="text-blue-700">{{ session('info') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-blue-500">✕</button>
            </div>
        </div>
    @endif

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Passage de niveau</h1>
            <p class="text-slate-500">Gérez le passage des étudiants au niveau supérieur</p>
        </div>
    </div>

    <!-- Sélection -->
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-6">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-graduation-cap mr-2 text-blue-500"></i>Formation
                    </label>
                    <select wire:model.live="selectedProgramId" class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Sélectionner</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->shortcode }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-layer-group mr-2 text-purple-500"></i>Niveau
                    </label>
                    <select wire:model.live="selectedLevelId" class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Sélectionner</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-calendar-alt mr-2 text-green-500"></i>Période
                    </label>
                    <select wire:model="selectedPeriod" class="w-full px-4 py-2 border rounded-lg">
                        <option value="">Sélectionner</option>
                        @foreach($periodOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            @if($levelRules)
                <div class="mt-6 p-4 bg-slate-50 rounded-lg">
                    <h4 class="font-semibold text-slate-700 mb-2">Règles du niveau</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div><span class="text-slate-500">Règle :</span>
                            <span class="font-semibold">{{ $levelRules['validation_rule'] === 'average' ? 'Moyenne générale' : 'Note minimale par matière' }}</span>
                        </div>
                        <div><span class="text-slate-500">Seuil :</span>
                            <span class="font-semibold">{{ $levelRules['validation_threshold'] }}/20</span>
                        </div>
                        <div><span class="text-slate-500">Redoublement :</span>
                            <span class="font-semibold">{{ $levelRules['allow_retake'] ? 'Autorisé' : 'Non autorisé' }}</span>
                        </div>
                        <div><span class="text-slate-500">Dernier niveau :</span>
                            <span class="font-semibold">{{ $levelRules['rank'] == $levelRules['program_number_of_levels'] ? 'Oui' : 'Non' }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-6">
                <button wire:click="simulate" wire:loading.attr="disabled"
                        class="w-full py-3 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition"
                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                    <span wire:loading.remove>
                        <i class="fas fa-chart-line mr-2"></i>Simuler le passage
                    </span>
                    <span wire:loading>
                        <i class="fas fa-spinner fa-spin mr-2"></i>Calcul en cours... {{ $progress }}%
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Résultats de la simulation -->
    @if($showSimulation && !empty($simulationResults))
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="p-4 border-b bg-slate-50 flex justify-between items-center flex-wrap gap-2">
                <h3 class="font-semibold text-slate-800">
                    <i class="fas fa-chart-simple mr-2 text-blue-500"></i>Résultats de la simulation
                </h3>
                <div class="flex gap-2">
                    <span class="text-sm bg-green-100 text-green-700 px-2 py-1 rounded-full">
                        ✅ Admis: {{ collect($simulationResults)->where('decision', 'admitted')->count() }}
                    </span>
                    <span class="text-sm bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                        🎓 Diplômés: {{ collect($simulationResults)->where('decision', 'graduated')->count() }}
                    </span>
                    <span class="text-sm bg-orange-100 text-orange-700 px-2 py-1 rounded-full">
                        🔄 Redouble: {{ collect($simulationResults)->where('decision', 'retaking')->count() }}
                    </span>
                    <span class="text-sm bg-red-100 text-red-700 px-2 py-1 rounded-full">
                        ❌ Échec: {{ collect($simulationResults)->where('decision', 'failed')->count() }}
                    </span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="text-left py-3 px-4">#</th>
                            <th class="text-left py-3 px-4">Matricule</th>
                            <th class="text-left py-3 px-4">Étudiant</th>
                            <th class="text-center py-3 px-4">Moyenne</th>
                            <th class="text-center py-3 px-4">Crédits</th>
                            <th class="text-left py-3 px-4">Décision</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($simulationResults as $index => $result)
                            <tr class="border-b hover:bg-slate-50">
                                <td class="py-3 px-4 text-center">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-mono text-xs">{{ $result['matricule'] }}</td>
                                <td class="py-3 px-4 font-medium">{{ $result['student_name'] }}</td>
                                <td class="py-3 px-4 text-center">
                                    @php
                                        $hasFullGrades = ($result['grades_count'] ?? 0) >= ($result['expected_grades_count'] ?? 1);
                                    @endphp
                                    @if(!$hasFullGrades)
                                        <div class="tooltip" title="Notes manquantes: {{ $result['grades_count'] ?? 0 }}/{{ $result['expected_grades_count'] ?? 0 }}">
                                            <span class="text-orange-500 text-xs block">⚠️ incomplet</span>
                                            <span class="font-bold text-red-600">{{ number_format($result['average'], 2) }}/20</span>
                                        </div>
                                    @else
                                        <span class="font-bold {{ $result['decision'] === 'admitted' ? 'text-green-600' : ($result['decision'] === 'failed' ? 'text-red-600' : 'text-orange-600') }}">
                                            {{ number_format($result['average'], 2) }}/20
                                        </span>
                                    @endif
                                 </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="text-sm">
                                        {{ $result['credits_obtained'] }}/{{ $result['total_credits'] }}
                                    </span>
                                    <span class="text-xs text-slate-400 block">
                                        ({{ $result['credits_percentage'] }}%)
                                    </span>
                                 </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center gap-1 {{ $result['decision_color'] }} font-semibold">
                                        @if($result['decision'] === 'admitted')
                                            <i class="fas fa-arrow-up"></i> {{ $result['decision_label'] }}
                                        @elseif($result['decision'] === 'graduated')
                                            <i class="fas fa-graduation-cap"></i> {{ $result['decision_label'] }}
                                        @elseif($result['decision'] === 'retaking')
                                            <i class="fas fa-repeat"></i> {{ $result['decision_label'] }}
                                        @else
                                            <i class="fas fa-times-circle"></i> {{ $result['decision_label'] }}
                                        @endif
                                    </span>
                                    @if(($result['grades_count'] ?? 0) < ($result['expected_grades_count'] ?? 1))
                                        <span class="text-xs text-orange-500 block mt-1">
                                            ⚠️ {{ $result['grades_count'] ?? 0 }}/{{ $result['expected_grades_count'] ?? 0 }} notes saisies
                                        </span>
                                    @endif
                                 </td>
                             </tr>
                        @endforeach
                    </tbody>
                 </table>
            </div>
            <div class="p-4 border-t bg-slate-50 flex justify-end gap-3">
                <button wire:click="cancelPromotion" class="px-6 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition">
                    <i class="fas fa-times mr-2"></i>Annuler
                </button>
                <button wire:click="confirmPromotion"
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition"
                        onclick="return confirm('⚠️ Attention : Cette action est irréversible.\n\nVoulez-vous vraiment valider le passage de niveau ?')">
                    <i class="fas fa-check-circle mr-2"></i>Valider définitivement
                </button>
            </div>
        </div>
    @endif

    <!-- Loader pendant le traitement -->
    <div wire:loading wire:target="confirmPromotion" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 text-center">
            <div class="w-16 h-16 border-4 border-blue-600 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
            <h3 class="text-lg font-semibold text-slate-800 mb-2">Traitement en cours</h3>
            <p class="text-slate-500">Mise à jour des inscriptions...</p>
            <div class="w-full bg-slate-200 rounded-full h-2 mt-4">
                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: {{ $progress }}%"></div>
            </div>
            <p class="text-sm text-slate-400 mt-2">{{ $progress }}% - {{ $totalStudents }} étudiants traités</p>
        </div>
    </div>

    <!-- Loader simulation -->
    <div wire:loading wire:target="simulate" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 text-center">
            <div class="w-16 h-16 border-4 border-blue-600 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
            <h3 class="text-lg font-semibold text-slate-800 mb-2">Simulation en cours</h3>
            <p class="text-slate-500">Calcul des résultats des étudiants...</p>
            <div class="w-full bg-slate-200 rounded-full h-2 mt-4">
                <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: {{ $progress }}%"></div>
            </div>
            <p class="text-sm text-slate-400 mt-2">{{ $progress }}% - {{ $totalStudents }} étudiants traités</p>
        </div>
    </div>
</div>
