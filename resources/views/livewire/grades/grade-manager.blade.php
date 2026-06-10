@php
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- Notifications toast -->
    @if(session('success'))
        <div class="fixed top-20 right-4 z-50 animate-slide-in">
            <div class="bg-green-50 border-l-4 border-green-500 rounded-lg shadow-lg p-3 sm:p-4 max-w-md">
                <div class="flex items-center justify-between gap-2 sm:gap-3">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <i class="fas fa-check-circle text-green-500 text-lg sm:text-xl"></i>
                        <p class="text-green-700 text-xs sm:text-sm">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-green-500 hover:text-green-700 transition p-1">✕</button>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-20 right-4 z-50 animate-slide-in">
            <div class="bg-red-50 border-l-4 border-red-500 rounded-lg shadow-lg p-3 sm:p-4 max-w-md">
                <div class="flex items-center justify-between gap-2 sm:gap-3">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <i class="fas fa-exclamation-circle text-red-500 text-lg sm:text-xl"></i>
                        <p class="text-red-700 text-xs sm:text-sm">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700 transition p-1">✕</button>
                </div>
            </div>
        </div>
    @endif

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4 sm:mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Gestion des notes</h1>
            <p class="text-sm sm:text-base text-slate-500">Saisissez et gérez les notes des étudiants</p>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-4 sm:mb-6">
        <div class="p-4 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Formation</label>
                    <select wire:model.live="selectedProgramId" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->shortcode }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Niveau</label>
                    <select wire:model.live="selectedLevelId" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Matière</label>
                    <select wire:model.live="selectedCourseId" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner</option>
                        @foreach($courses as $course)
                            <option value="{{ $course['id'] }}">{{ $course['code'] }} - {{ $course['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Période</label>
                    <select wire:model.live="selectedPeriod" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner</option>
                        @foreach($periodOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if($selectedCourseId && $selectedPeriod)
        <!-- ==================== VERSION MOBILE (cartes avec scroll) ==================== -->
        <div class="block sm:hidden">
            <div class="students-mobile-list" style="max-height: 65vh; overflow-y: auto; -webkit-overflow-scrolling: touch;">
                <div class="space-y-3">
                    @forelse($students as $index => $student)
                        <div class="bg-white rounded-xl shadow-md border border-slate-200 p-4">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0"
                                         style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                        {{ substr($student['first_name'] ?? '', 0, 1) }}{{ substr($student['last_name'] ?? '', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800 text-sm">{{ $student['name'] }}</p>
                                        <p class="text-xs text-slate-400 font-mono">{{ $student['matricule'] }}</p>
                                    </div>
                                </div>
                                <select wire:model="students.{{ $index }}.status" class="text-xs border rounded-lg px-2 py-1 bg-white">
                                    <option value="draft">Brouillon</option>
                                    <option value="published">Publiée</option>
                                </select>
                            </div>

                            @if($currentProgram && $currentProgram->grading_mode === 'weighted')
                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <div>
                                        <label class="text-xs text-slate-500 block mb-1">CC (/20)</label>
                                        <input type="number"
                                               wire:model="students.{{ $index }}.cc_note"
                                               step="0.25" min="0" max="20"
                                               class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                               placeholder="-">
                                    </div>
                                    <div>
                                        <label class="text-xs text-slate-500 block mb-1">Examen (/20)</label>
                                        <input type="number"
                                               wire:model="students.{{ $index }}.exam_note"
                                               step="0.25" min="0" max="20"
                                               class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                               placeholder="-">
                                    </div>
                                </div>
                            @else
                                <div class="mb-3">
                                    <label class="text-xs text-slate-500 block mb-1">Note (/20)</label>
                                    <input type="number"
                                           wire:model="students.{{ $index }}.exam_note"
                                           step="0.25" min="0" max="20"
                                           class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="-">
                                </div>
                            @endif

                            <div class="flex justify-between items-center pt-2 border-t border-slate-100">
                                <div>
                                    <span class="text-xs text-slate-500">Finale:</span>
                                    <span class="font-bold {{ ($student['final_note'] ?? 0) >= 10 ? 'text-green-600' : 'text-orange-600' }} ml-1">
                                        {{ isset($student['final_note']) ? number_format($student['final_note'], 2) : '-' }}
                                    </span>
                                </div>
                                <button wire:click="saveStudentGrade({{ $index }})"
                                        class="px-4 py-2 text-white rounded-lg text-sm hover:opacity-90 transition"
                                        style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                    <i class="fas fa-save mr-1"></i>Enregistrer
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-xl shadow-md border border-slate-200 p-8 text-center">
                            <i class="fas fa-users text-4xl text-slate-300 mb-2 block opacity-50"></i>
                            <p class="text-slate-500 text-sm">Aucun étudiant inscrit dans ce niveau</p>
                        </div>
                    @endforelse
                </div>
            </div>

            @if(count($students) > 0)
                <div class="mt-4">
                    <button wire:click="publishAll"
                            wire:confirm="Êtes-vous sûr de vouloir publier toutes les notes ?"
                            class="w-full px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition">
                        <i class="fas fa-check-double mr-2"></i>Publier toutes les notes
                    </button>
                </div>
            @endif
        </div>

        <!-- ==================== VERSION DESKTOP (tableau avec scroll) ==================== -->
        <div class="hidden sm:block">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                <div class="students-table-container" style="max-height: 550px; overflow-y: auto; overflow-x: auto;">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 border-b sticky top-0 z-10">
                            <tr>
                                <th class="text-left py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Matricule</th>
                                <th class="text-left py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Étudiant</th>
                                @if($currentProgram && $currentProgram->grading_mode === 'weighted')
                                    <th class="text-center py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">CC (/20)</th>
                                    <th class="text-center py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Examen (/20)</th>
                                @else
                                    <th class="text-center py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Note (/20)</th>
                                @endif
                                <th class="text-center py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Finale</th>
                                <th class="text-center py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Statut</th>
                                <th class="text-center py-3 px-4 text-xs sm:text-sm font-semibold text-slate-600 bg-slate-50">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $index => $student)
                                <tr class="border-b hover:bg-slate-50 transition">
                                    <td class="py-3 px-4">
                                        <span class="font-mono text-xs font-bold" style="color: {{ $primaryColor }}">{{ $student['matricule'] }}</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                                                 style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                                {{ substr($student['first_name'] ?? '', 0, 1) }}{{ substr($student['last_name'] ?? '', 0, 1) }}
                                            </div>
                                            <span class="font-medium text-slate-800 text-sm">{{ $student['name'] }}</span>
                                        </div>
                                    </td>
                                    @if($currentProgram && $currentProgram->grading_mode === 'weighted')
                                        <td class="py-3 px-4 text-center">
                                            <input type="number"
                                                   wire:model="students.{{ $index }}.cc_note"
                                                   step="0.25" min="0" max="20"
                                                   class="w-20 px-2 py-1 text-center text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                                   placeholder="-">
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <input type="number"
                                                   wire:model="students.{{ $index }}.exam_note"
                                                   step="0.25" min="0" max="20"
                                                   class="w-20 px-2 py-1 text-center text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                                   placeholder="-">
                                        </td>
                                    @else
                                        <td class="py-3 px-4 text-center">
                                            <input type="number"
                                                   wire:model="students.{{ $index }}.exam_note"
                                                   step="0.25" min="0" max="20"
                                                   class="w-20 px-2 py-1 text-center text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                                   placeholder="-">
                                        </td>
                                    @endif
                                    <td class="py-3 px-4 text-center">
                                        <span class="font-bold {{ ($student['final_note'] ?? 0) >= 10 ? 'text-green-600' : 'text-orange-600' }}">
                                            {{ isset($student['final_note']) ? number_format($student['final_note'], 2) : '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <select wire:model="students.{{ $index }}.status" class="custom-select-small text-xs border rounded-lg px-2 py-1 bg-white">
                                            <option value="draft">Brouillon</option>
                                            <option value="published">Publiée</option>
                                        </select>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <button wire:click="saveStudentGrade({{ $index }})"
                                                class="px-3 py-1 text-white rounded-lg text-sm hover:opacity-90 transition"
                                                style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                            <i class="fas fa-save mr-1"></i>Enregistrer
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-500">
                                        <i class="fas fa-users text-4xl mb-2 block opacity-50"></i>
                                        <p>Aucun étudiant inscrit dans ce niveau</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bouton publier tout -->
            @if(count($students) > 0)
                <div class="mt-4 flex justify-end">
                    <button wire:click="publishAll"
                            wire:confirm="Êtes-vous sûr de vouloir publier toutes les notes ?"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 transition">
                        <i class="fas fa-check-double mr-2"></i>Publier toutes les notes
                    </button>
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-8 text-center">
            <i class="fas fa-chart-line text-4xl sm:text-5xl text-slate-300 mb-3 sm:mb-4 opacity-50"></i>
            <p class="text-sm sm:text-base text-slate-500">Sélectionnez une matière et une période pour commencer</p>
        </div>
    @endif
</div>

<style>
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    .animate-slide-in {
        animation: slideIn 0.3s ease-out;
    }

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

    .custom-select-small {
        -webkit-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.5rem center;
        background-size: 0.75rem;
        padding-right: 1.5rem !important;
        cursor: pointer;
    }

    /* Scroll indépendant pour la version desktop */
    .students-table-container {
        scrollbar-width: thin;
        scrollbar-color: {{ $primaryColor }} #e2e8f0;
    }

    .students-table-container::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .students-table-container::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 4px;
    }

    .students-table-container::-webkit-scrollbar-thumb {
        background: {{ $primaryColor }};
        border-radius: 4px;
    }

    .students-table-container::-webkit-scrollbar-thumb:hover {
        background: {{ $secondaryColor }};
    }

    /* Scroll indépendant pour la version mobile */
    .students-mobile-list {
        scrollbar-width: thin;
        scrollbar-color: {{ $primaryColor }} #e2e8f0;
    }

    .students-mobile-list::-webkit-scrollbar {
        width: 4px;
    }

    .students-mobile-list::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 2px;
    }

    .students-mobile-list::-webkit-scrollbar-thumb {
        background: {{ $primaryColor }};
        border-radius: 2px;
    }

    /* En-tête collant */
    .sticky {
        position: sticky;
    }

    .top-0 {
        top: 0;
    }

    .z-10 {
        z-index: 10;
    }

    /* Mobile optimizations */
    @media (max-width: 640px) {
        button, [wire\:click] {
            min-height: 44px;
            touch-action: manipulation;
        }

        input, select, .custom-select, .custom-select-small {
            font-size: 16px !important;
        }

        .rounded-xl, .rounded-2xl {
            border-radius: 12px;
        }
    }

    /* Fallback iOS */
    @supports (-webkit-touch-callout: none) {
        .custom-select, .custom-select-small {
            font-size: 16px;
        }
    }

    .transition {
        transition-duration: 150ms;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>
