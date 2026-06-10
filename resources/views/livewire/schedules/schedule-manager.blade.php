@php
    $primaryColor = getSchoolPrimaryColor();
    $secondaryColor = getSchoolSecondaryColor();
@endphp

<div>
    <!-- Messages flash -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-lg p-3 sm:p-4 mb-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span class="text-green-700 text-sm sm:text-base">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-green-500">✕</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-lg p-3 sm:p-4 mb-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    <span class="text-red-700 text-sm sm:text-base">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-red-500">✕</button>
            </div>
        </div>
    @endif

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Emplois du temps</h1>
            <p class="text-sm sm:text-base text-slate-500">Gérez les emplois du temps par niveau et période</p>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-6">
        <div class="p-4 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1 sm:mb-2">
                        <i class="fas fa-graduation-cap mr-2" style="color: {{ $primaryColor }}"></i>Formation
                    </label>
                    <select wire:model.live="selectedProgramId" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->shortcode }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1 sm:mb-2">
                        <i class="fas fa-layer-group mr-2" style="color: {{ $secondaryColor }}"></i>Niveau
                    </label>
                    <select wire:model.live="selectedLevelId" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner</option>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1 sm:mb-2">
                        <i class="fas fa-calendar-alt mr-2" style="color: {{ $primaryColor }}"></i>Période
                    </label>
                    <select wire:model.live="selectedPeriod" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner</option>
                        @foreach($periodOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Plage de dates -->
            @if($selectedLevelId && $selectedPeriod)
            <div class="mt-4 p-4 bg-slate-50 rounded-lg">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                            <i class="fas fa-calendar-alt mr-2" style="color: {{ $primaryColor }}"></i>Valable du
                        </label>
                        <input type="date" wire:model="startDate"
                               class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">
                            <i class="fas fa-calendar-alt mr-2" style="color: {{ $secondaryColor }}"></i>au
                        </label>
                        <input type="date" wire:model="endDate"
                               class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($selectedLevelId && $selectedPeriod)
        <!-- Gestion des créneaux -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-6">
            <div class="p-3 sm:p-4 border-b bg-slate-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <h3 class="font-semibold text-slate-800 text-sm sm:text-base">
                    <i class="fas fa-clock mr-2" style="color: {{ $primaryColor }}"></i>Créneaux horaires
                </h3>
                <button wire:click="$set('showTimeSlotModal', true)" class="text-sm hover:opacity-80 transition" style="color: {{ $primaryColor }}">
                    <i class="fas fa-plus mr-1"></i>Ajouter un créneau
                </button>
            </div>
            <div class="p-3 sm:p-4">
                <div class="flex flex-wrap gap-2">
                    @foreach($timeSlots as $index => $slot)
                        <div class="bg-slate-100 rounded-lg px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm flex items-center gap-2">
                            <span>{{ $slot['start'] }} - {{ $slot['end'] }}</span>
                            <button wire:click="removeTimeSlot({{ $index }})" class="text-red-500 hover:text-red-700 transition p-1">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Grille emploi du temps avec jours en colonne -->
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="timetable-container" style="max-height: 70vh; overflow: auto;">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm">
                        <thead>
                            <tr>
                                <th class="sticky left-0 bg-white z-20 border-r border-slate-200 p-2 sm:p-3 text-left" style="min-width: 100px; background-color: white;">
                                    JOUR / HORAIRE
                                </th>
                                @foreach($timeSlots as $slot)
                                    <th class="p-2 sm:p-3 text-center bg-slate-50 sticky top-0 z-10" style="min-width: 100px;">
                                        <span class="text-xs">{{ $slot['start'] }}</span>
                                        <span class="text-xs">⬇</span>
                                        <span class="text-xs">{{ $slot['end'] }}</span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($days as $dayKey => $dayLabel)
                                <tr class="border-t border-slate-100">
                                    <td class="sticky left-0 bg-white font-medium border-r border-slate-200 p-2 sm:p-3" style="min-width: 100px; background-color: white;">
                                        <strong>{{ $dayLabel }}</strong>
                                    </td>
                                    @foreach($timeSlots as $slotIndex => $slot)
                                        @php
                                            $cell = $scheduleGrid[$dayKey][$slotIndex] ?? null;
                                        @endphp
                                        <td class="p-1 sm:p-2 text-center align-middle">
                                            @if($cell && $cell['exists'])
                                                <div class="p-1.5 sm:p-2 rounded-lg cursor-pointer hover:opacity-80 transition"
                                                     style="background-color: {{ $cell['color'] }}20; border-left: 3px solid {{ $cell['color'] }}"
                                                     wire:click="openAssignModal('{{ $dayKey }}', {{ $slotIndex }})">
                                                    <div class="font-semibold text-xs">{{ $cell['course_code'] }}</div>
                                                    <div class="text-xs text-slate-600 truncate">{{ $cell['teacher_name'] ?? 'Non assigné' }}</div>
                                                    @if($cell['room'])
                                                        <div class="text-xs text-slate-400">Salle: {{ $cell['room'] }}</div>
                                                    @endif
                                                </div>
                                                <button wire:click="removeAssignment('{{ $dayKey }}', {{ $slotIndex }})"
                                                        class="mt-1 text-red-500 text-xs hover:text-red-700 transition">
                                                    <i class="fas fa-trash-alt"></i> Supprimer
                                                </button>
                                            @else
                                                <button wire:click="openAssignModal('{{ $dayKey }}', {{ $slotIndex }})"
                                                        class="w-full py-2 sm:py-4 text-slate-400 hover:bg-slate-50 rounded-lg transition border border-dashed border-slate-200">
                                                    <i class="fas fa-plus text-xs sm:text-sm"></i>
                                                    <span class="block text-xs">Assigner</span>
                                                </button>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Export PDF -->
        <div class="mt-6 flex justify-end">
            <button wire:click="exportPDF" wire:loading.attr="disabled"
                    class="px-4 sm:px-6 py-2 text-white rounded-lg shadow-md hover:opacity-90 transition text-sm sm:text-base"
                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                <span wire:loading.remove>
                    <i class="fas fa-file-pdf mr-2"></i>Exporter en PDF
                </span>
                <span wire:loading>
                    <i class="fas fa-spinner fa-spin mr-2"></i>Génération...
                </span>
            </button>
        </div>
    @else
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-8 text-center">
            <i class="fas fa-calendar-alt text-4xl sm:text-5xl text-slate-300 mb-3 sm:mb-4"></i>
            <p class="text-sm sm:text-base text-slate-500">Sélectionnez un niveau et une période</p>
        </div>
    @endif

    <!-- MODAL AJOUT CRÉNEAU -->
    @if($showTimeSlotModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="$set('showTimeSlotModal', false)">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Ajouter un créneau</h3>
                        <button wire:click="$set('showTimeSlotModal', false)" class="text-slate-400 hover:text-slate-600 transition p-1">
                            <i class="fas fa-times text-lg sm:text-xl"></i>
                        </button>
                    </div>
                    <form wire:submit.prevent="addTimeSlot" class="space-y-4">
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Début</label>
                                <input type="time" wire:model="newTimeSlot.start" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('newTimeSlot.start') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Fin</label>
                                <input type="time" wire:model="newTimeSlot.end" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('newTimeSlot.end') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-slate-200">
                            <button type="button" wire:click="$set('showTimeSlotModal', false)" class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                                Annuler
                            </button>
                            <button type="submit" class="w-full sm:w-auto px-6 py-2 text-white rounded-lg hover:opacity-90 transition text-sm"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                <i class="fas fa-plus mr-2"></i>Ajouter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL ASSIGNATION COURS -->
    @if($showAssignModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="$set('showAssignModal', false)">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-md w-full">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">Assigner un cours</h3>
                        <button wire:click="$set('showAssignModal', false)" class="text-slate-400 hover:text-slate-600 transition p-1">
                            <i class="fas fa-times text-lg sm:text-xl"></i>
                        </button>
                    </div>
                    <form wire:submit.prevent="saveAssignment" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Matière *</label>
                            <select wire:model="selectedCourseId" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                <option value="">Sélectionner</option>
                                @foreach($availableCourses as $course)
                                    <option value="{{ $course->course_level_id }}">{{ $course->code }} - {{ $course->name }}</option>
                                @endforeach
                            </select>
                            @error('selectedCourseId') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Enseignant</label>
                            <select wire:model="selectedTeacherId" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                <option value="">Non assigné</option>
                                @foreach($availableTeachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Salle</label>
                            <input type="text" wire:model="selectedRoom" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Ex: Salle A101">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Couleur</label>
                            <div class="flex gap-2">
                                <input type="color" wire:model="selectedColor" class="w-12 h-10 border border-slate-300 rounded cursor-pointer">
                                <input type="text" wire:model="selectedColor" class="flex-1 px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-slate-200">
                            <button type="button" wire:click="$set('showAssignModal', false)" class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                                Annuler
                            </button>
                            <button type="submit" class="w-full sm:w-auto px-6 py-2 text-white rounded-lg hover:opacity-90 transition text-sm"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                <i class="fas fa-save mr-2"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Styles pour Safari, mobile et scroll indépendant -->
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

    /* Scroll indépendant pour le tableau des emplois du temps */
    .timetable-container {
        scrollbar-width: thin;
        scrollbar-color: {{ $primaryColor }} #e2e8f0;
    }

    .timetable-container::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .timetable-container::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 4px;
    }

    .timetable-container::-webkit-scrollbar-thumb {
        background: {{ $primaryColor }};
        border-radius: 4px;
    }

    .timetable-container::-webkit-scrollbar-thumb:hover {
        background: {{ $secondaryColor }};
    }

    /* En-tête collant */
    .sticky {
        position: sticky;
    }

    .sticky.left-0 {
        left: 0;
    }

    .sticky.top-0 {
        top: 0;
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

        .timetable-container {
            max-height: 75vh !important;
        }

        table {
            font-size: 11px;
        }

        .p-1 {
            padding: 0.25rem;
        }

        .p-1\.5 {
            padding: 0.375rem;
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
