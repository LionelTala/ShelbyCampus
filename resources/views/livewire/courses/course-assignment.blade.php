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
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800">Assignation des matières</h1>
            <p class="text-sm sm:text-base text-slate-500">Créez des grilles et ajoutez-y des matières</p>
        </div>
    </div>

    <!-- Sélection Formation et Niveau -->
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden mb-4 sm:mb-6">
        <div class="p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row gap-4 sm:gap-6">
                <div class="flex-1">
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1 sm:mb-2">
                        <i class="fas fa-graduation-cap mr-1 sm:mr-2" style="color: {{ $primaryColor }}"></i>Formation
                    </label>
                    <select wire:model.live="selectedProgramId" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner une formation</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->shortcode }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1 sm:mb-2">
                        <i class="fas fa-layer-group mr-1 sm:mr-2" style="color: {{ $secondaryColor }}"></i>Niveau
                    </label>
                    <select wire:model.live="selectedLevelId" class="custom-select w-full px-3 sm:px-4 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                        <option value="">Sélectionner un niveau</option>

                         @foreach($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }} (Rang {{ $level->rank }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    @if($selectedLevelId)
        @php
            $level = $levels->firstWhere('id', $selectedLevelId);
            $program = $level?->program;
            $evaluationType = $program?->evaluation_type ?? 'annual';
            $durationMonths = $program?->duration_months ?? 12;

            $periods = [];
            $periodOptions = [];

            if ($durationMonths < 12) {
                $periods = [1 => 'Évaluation unique'];
                $periodOptions = [1 => 'Évaluation unique'];
            } elseif ($evaluationType === 'annual') {
                $periods = [1 => 'Annuel'];
                $periodOptions = [1 => 'Annuel'];
            } elseif ($evaluationType === 'semester') {
                $periods = [1 => 'Semestre 1', 2 => 'Semestre 2'];
                $periodOptions = [1 => 'Semestre 1', 2 => 'Semestre 2'];
            } elseif ($evaluationType === 'trimester') {
                $periods = [1 => 'Trimestre 1', 2 => 'Trimestre 2', 3 => 'Trimestre 3'];
                $periodOptions = [1 => 'Trimestre 1', 2 => 'Trimestre 2', 3 => 'Trimestre 3'];
            } else {
                $periods = [1 => 'Annuel'];
                $periodOptions = [1 => 'Annuel'];
            }
        @endphp

        <!-- En-tête du niveau -->
        <div class="rounded-2xl p-4 mb-4 sm:mb-6 text-white" style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <i class="fas fa-layer-group text-xl sm:text-2xl"></i>
                    <div>
                        <h2 class="text-lg sm:text-xl font-bold">{{ $level?->name }}</h2>
                        <p class="text-white/80 text-xs sm:text-sm">
                            {{ $program?->name }} • Durée: {{ $program?->duration_months }} mois
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRILLES PAR PÉRIODE -->
        <div class="space-y-4 sm:space-y-6">
            @foreach($periods as $periodId => $periodName)
                @php $periodGrids = $grids->where('period', $periodId); @endphp

                <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                    <!-- En-tête de la période -->
                    <div class="px-4 sm:px-6 py-3 sm:py-4 text-white" style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-2 sm:gap-3">
                                <i class="fas fa-calendar-alt text-lg sm:text-2xl"></i>
                                <h3 class="text-base sm:text-xl font-bold">{{ $periodName }}</h3>
                            </div>
                            <button wire:click="openCreateGridModalWithPeriod({{ $periodId }})"
                                    class="px-2 sm:px-3 py-1 sm:py-1.5 bg-white rounded-lg text-xs sm:text-sm font-semibold hover:bg-gray-100 transition"
                                    style="color: {{ $primaryColor }}">
                                <i class="fas fa-table mr-1"></i>Créer une grille
                            </button>
                        </div>
                    </div>

                    <!-- Grilles de cette période avec scroll indépendant -->
                    <div class="grids-container" style="max-height: 600px; overflow-y: auto; overflow-x: hidden;">
                        @if($periodGrids->count() > 0)
                            <div class="p-3 sm:p-4 space-y-3 sm:space-y-4">
                                @foreach($periodGrids as $grid)
                                    <div class="border border-slate-200 rounded-lg sm:rounded-xl overflow-hidden">
                                        <!-- En-tête de la grille -->
                                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-3 sm:p-4 bg-slate-50 border-b">
                                            <div>
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <span class="font-mono text-xs sm:text-sm px-1.5 sm:px-2 py-0.5 rounded" style="background: {{ $primaryColor }}20; color: {{ $primaryColor }}">
                                                        {{ $grid->code }}
                                                    </span>
                                                    <span class="font-semibold text-slate-800 text-sm sm:text-base">{{ $grid->name }}</span>
                                                </div>
                                             </div>
                                            <div class="flex gap-1 sm:gap-2 mt-2 sm:mt-0">
                                                <button wire:click="openEditGridModal({{ $grid->id }})" class="p-1 hover:opacity-70 transition" style="color: {{ $primaryColor }}">
                                                    <i class="fas fa-edit text-sm"></i>
                                                </button>
                                                <button wire:click="openAddCourseToGridModal({{ $grid->id }})" class="p-1 hover:opacity-70 transition" style="color: {{ $primaryColor }}">
                                                    <i class="fas fa-plus text-sm"></i>
                                                </button>
                                                <button wire:click="confirmDeleteGrid({{ $grid->id }})" class="text-red-600 hover:text-red-800 p-1 transition">
                                                    <i class="fas fa-trash-alt text-sm"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Corps de la grille -->
                                        <div class="p-3 sm:p-4">
                                            <div class="flex flex-wrap gap-2 sm:gap-3 mb-3 sm:mb-4">
                                                <div class="bg-slate-100 rounded px-2 sm:px-3 py-1">
                                                    <span class="text-xs text-slate-500">Moyenne min</span>
                                                    <span class="font-semibold ml-1 text-xs" style="color: {{ $primaryColor }}">{{ $grid->passing_threshold }}/20</span>
                                                </div>

                                                <div class="bg-slate-100 rounded px-2 sm:px-3 py-1">
                                                    <span class="text-xs text-slate-500">Crédits totaux</span>
                                                    <span class="font-semibold ml-1 text-xs" style="color: {{ $primaryColor }}">{{ $grid->getTotalCredits() }}</span>
                                                </div>
                                            </div>

                                            @php
                                                $gridCourses = DB::table('evaluation_grid_courses as egc')
                                                    ->join('course_level as cl', 'egc.course_level_id', '=', 'cl.id')
                                                    ->join('courses as c', 'cl.course_id', '=', 'c.id')
                                                    ->leftJoin('users as u', 'cl.teacher_id', '=', 'u.id')
                                                    ->where('egc.evaluation_grid_id', $grid->id)
                                                    ->select('egc.*', 'c.code', 'c.name as course_name', 'cl.coefficient', 'u.name as teacher_name', 'cl.id as course_level_id')
                                                    ->get();
                                            @endphp

                                            @if($gridCourses->count() > 0)
                                                <div class="overflow-x-auto">
                                                    <table class="w-full text-xs sm:text-sm">
                                                        <thead class="bg-slate-50">
                                                            <tr>
                                                                <th class="text-left py-1 sm:py-2 px-2 sm:px-3">Code</th>
                                                                <th class="text-left py-1 sm:py-2 px-2 sm:px-3">Matière</th>
                                                                <th class="text-center py-1 sm:py-2 px-1 sm:px-2">Crédits</th>
                                                                <th class="text-center py-1 sm:py-2 px-1 sm:px-2">Note min</th>
                                                                <th class="text-left py-1 sm:py-2 px-1 sm:px-2 hidden md:table-cell">Enseignant</th>
                                                                <th class="text-center py-1 sm:py-2 px-1 sm:px-2">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($gridCourses as $gc)
                                                                <tr class="border-b hover:bg-slate-50 transition">
                                                                    <td class="py-1 sm:py-2 px-2 sm:px-3 font-mono font-bold" style="color: {{ $primaryColor }}">{{ $gc->code }}</td>
                                                                    <td class="py-1 sm:py-2 px-2 sm:px-3">{{ $gc->course_name }}</td>
                                                                    <td class="py-1 sm:py-2 px-1 sm:px-2 text-center font-semibold" style="color: {{ $primaryColor }}">{{ $gc->credit ?? $gc->coefficient }}</td>
                                                                    <td class="py-1 sm:py-2 px-1 sm:px-2 text-center">{{ $gc->min_note ? $gc->min_note . '/20' : '-' }}</td>
                                                                    <td class="py-1 sm:py-2 px-1 sm:px-2 hidden md:table-cell">
                                                                        @if($gc->teacher_name)
                                                                            <i class="fas fa-chalkboard-user text-green-500 mr-1 text-xs"></i>
                                                                            <span class="text-xs">{{ $gc->teacher_name }}</span>
                                                                        @else
                                                                            <span class="text-slate-400 text-xs">-</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="py-1 sm:py-2 px-1 sm:px-2 text-center whitespace-nowrap">
                                                                        <button wire:click="editCourseInGrid({{ $gc->course_level_id }}, {{ $gc->id }})" class="mx-0.5 p-1 hover:opacity-70 transition" style="color: {{ $primaryColor }}">
                                                                            <i class="fas fa-edit text-xs sm:text-sm"></i>
                                                                        </button>
                                                                        <button wire:click="confirmRemoveCourseFromGrid({{ $gc->id }}, {{ $gc->course_level_id }})" class="text-red-600 hover:text-red-800 mx-0.5 p-1 transition">
                                                                            <i class="fas fa-trash-alt text-xs sm:text-sm"></i>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot class="bg-slate-50">
                                                            <tr>
                                                                <td colspan="2" class="py-1 sm:py-2 px-2 sm:px-3 font-semibold">Total</td>
                                                                <td class="py-1 sm:py-2 px-1 sm:px-2 text-center font-bold" style="color: {{ $primaryColor }}">{{ $gridCourses->sum('credit') }}</td>
                                                                <td colspan="3"></td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="text-center py-4 sm:py-6 text-slate-400">
                                                    <i class="fas fa-book-open text-2xl sm:text-3xl mb-2 block"></i>
                                                    <p class="text-xs sm:text-sm">Aucune matière dans cette grille</p>
                                                    <button wire:click="openAddCourseToGridModal({{ $grid->id }})" class="mt-2 text-xs sm:text-sm hover:opacity-70 transition" style="color: {{ $primaryColor }}">
                                                        <i class="fas fa-plus mr-1"></i>Ajouter une matière
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-6 text-center text-slate-400">
                                <i class="fas fa-table text-3xl mb-2 block"></i>
                                <p class="text-sm">Aucune grille pour ce {{ strtolower($periodName) }}</p>
                                <button wire:click="openCreateGridModalWithPeriod({{ $periodId }})" class="mt-2 text-sm hover:opacity-70 transition" style="color: {{ $primaryColor }}">
                                    <i class="fas fa-plus mr-1"></i>Créer une grille
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-slate-200 p-6 sm:p-8 text-center">
            <i class="fas fa-hand-point-left text-4xl sm:text-5xl text-slate-300 mb-3 sm:mb-4"></i>
            <p class="text-sm sm:text-base text-slate-500">Sélectionnez une formation et un niveau</p>
        </div>
    @endif

    <!-- MODAL CRÉATION/MODIFICATION GRILLE -->
    @if($showGridModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="closeGridModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-lg w-full">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">{{ $isEditGridMode ? 'Modifier la grille' : 'Nouvelle grille' }}</h3>
                        <button wire:click="closeGridModal" class="text-slate-400 hover:text-slate-600 transition p-1">
                            <i class="fas fa-times text-lg sm:text-xl"></i>
                        </button>
                    </div>
                    <form wire:submit.prevent="{{ $isEditGridMode ? 'updateGrid' : 'storeGrid' }}" class="space-y-3 sm:space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Code *</label>
                            <div class="flex gap-2">
                                <input type="text" wire:model="gridCode" class="flex-1 px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <button type="button" wire:click="generateGridCode" class="px-3 py-2 bg-slate-100 rounded-lg text-sm hover:bg-slate-200 transition">Auto</button>
                            </div>
                            @error('gridCode') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nom *</label>
                            <input type="text" wire:model="gridName" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @error('gridName') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="hidden">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Période</label>
                            <select wire:model="gridPeriod" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                <option value="">Sélectionner une période</option>
                                @foreach($periodOptions as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('gridPeriod') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Moyenne minimale</label>
                                <input type="number" wire:model="passingThreshold" step="0.5" min="0" max="20" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('passingThreshold') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-slate-200">
                            <button type="button" wire:click="closeGridModal" class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                                Annuler
                            </button>
                            <button type="submit" class="w-full sm:w-auto px-6 py-2 text-white rounded-lg hover:opacity-90 transition text-sm"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                {{ $isEditGridMode ? 'Modifier' : 'Créer' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL AJOUT/MODIFICATION MATIÈRE DANS UNE GRILLE -->
    @if($showAddCourseToGridModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-3 sm:p-4" wire:click.self="closeAddCourseToGridModal">
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-lg w-full">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-center mb-4 sm:mb-6">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-800">{{ $isEditMode ? 'Modifier la matière' : 'Ajouter une matière' }}</h3>
                        <button wire:click="closeAddCourseToGridModal" class="text-slate-400 hover:text-slate-600 transition p-1">
                            <i class="fas fa-times text-lg sm:text-xl"></i>
                        </button>
                    </div>
                    <form wire:submit.prevent="{{ $isEditMode ? 'updateCourseInGrid' : 'saveCourseToGrid' }}" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Matière *</label>
                            <select wire:model="course_id" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white" {{ $isEditMode ? 'disabled' : '' }}>
                                <option value="">Sélectionner</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                                @endforeach
                            </select>
                            @error('course_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Enseignant</label>
                            <select wire:model="teacher_id" class="custom-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                                <option value="">Non assigné</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div class="hidden">
                                <label class="block text-sm font-medium text-slate-700 mb-1">Coefficient *</label>
                                <input type="number" wire:model="coefficient" step="0.5" min="0.5" max="10" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                                @error('coefficient') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Crédits *</label>
                                <input type="number" wire:model="courseCredit" step="0.5" min="0.5" max="20" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                @error('courseCredit') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="hidden">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Note minimale</label>
                            <input type="number" wire:model="courseMinNote" step="0.5" min="0" max="20" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-slate-200">
                            <button type="button" wire:click="closeAddCourseToGridModal" class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                                Annuler
                            </button>
                            <button type="submit" class="w-full sm:w-auto px-6 py-2 text-white rounded-lg hover:opacity-90 transition text-sm"
                                    style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }})">
                                {{ $isEditMode ? 'Modifier' : 'Ajouter' }}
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
                        @if($deleteType === 'grid')
                            Supprimer cette grille ? Toutes les matières associées seront retirées.
                        @else
                            Retirer cette matière de la grille ?
                        @endif
                    </p>
                    <div class="flex flex-col sm:flex-row justify-end gap-2 sm:gap-3">
                        <button wire:click="closeDeleteModal" class="w-full sm:w-auto px-4 py-2 border border-slate-300 rounded-lg hover:bg-slate-50 transition text-sm">
                            Annuler
                        </button>
                        <button wire:click="deleteItem" class="w-full sm:w-auto px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">
                            <i class="fas fa-trash-alt mr-2"></i>Supprimer
                        </button>
                    </div>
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

    /* Scroll indépendant pour les grilles */
    .grids-container {
        scrollbar-width: thin;
        scrollbar-color: {{ $primaryColor }} #e2e8f0;
    }

    .grids-container::-webkit-scrollbar {
        width: 8px;
    }

    .grids-container::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 4px;
    }

    .grids-container::-webkit-scrollbar-thumb {
        background: {{ $primaryColor }};
        border-radius: 4px;
    }

    .grids-container::-webkit-scrollbar-thumb:hover {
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

        .rounded-xl {
            border-radius: 12px;
        }

        .grids-container {
            max-height: 70vh !important;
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
