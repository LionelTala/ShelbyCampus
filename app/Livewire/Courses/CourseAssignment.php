<?php

namespace App\Livewire\Courses;

use Livewire\Component;
use App\Models\Level;
use App\Models\Course;
use App\Models\User;
use App\Models\Program;
use App\Models\EvaluationGrid;
use App\Models\CourseLevel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CourseAssignment extends Component
{
    // Filtres
    public $selectedProgramId = null;
    public $selectedLevelId = null;

    // Formulaire d'assignation (dans la grille)
    public $course_id;
    public $teacher_id;
    public $coefficient = 1.0;
    public $hours_per_week;
    public $total_hours;
    public $has_cc = true;
    public $has_exam = true;

    public $isEditMode = false;
    public $assignmentId = null;

    public $showAssignmentModal = false;
    public $showUnassignModal = false;
    public $unassignId = null;

    // Propriétés pour les grilles
    public $grids = [];
    public $showGridModal = false;
    public $showAddCourseToGridModal = false;
    public $isEditGridMode = false;
    public $currentGridId;
    public $gridCode;
    public $gridName;
    public $gridDescription;
    public $gridPeriod;
    public $passingThreshold = 10;
    public $modulationThreshold = 8;
    public $selectedCourseLevelId;
    public $courseCredit = 1;
    public $courseMinNote;
    public $availableCoursesForGrid = [];
    public $deleteId = null;
    public $showDeleteModal = false;
    public $deleteType = null;

    protected $rules = [
        'course_id' => 'required|exists:courses,id',
        'teacher_id' => 'nullable|exists:users,id',
        'coefficient' => 'required|numeric|min:0.5|max:10',
        'hours_per_week' => 'nullable|integer|min:1|max:40',
        'total_hours' => 'nullable|integer|min:1',
        'has_cc' => 'boolean',
        'has_exam' => 'boolean',
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->course_id = null;
        $this->teacher_id = null;
        $this->coefficient = 1.0;
        $this->hours_per_week = null;
        $this->total_hours = null;
        $this->has_cc = true;
        $this->has_exam = true;
        $this->isEditMode = false;
        $this->assignmentId = null;
    }

    public function updatedSelectedProgramId($value)
    {
        $this->selectedLevelId = null;
        $this->loadGrids();
    }

    public function updatedSelectedLevelId($value)
    {
        $this->loadGrids();
    }

    public function loadGrids()
    {
        if ($this->selectedLevelId) {
            $this->grids = EvaluationGrid::where('level_id', $this->selectedLevelId)
                ->with(['gridCourses.courseLevel.course'])
                ->get();
        } else {
            $this->grids = collect();
        }
    }

    // Méthodes pour les grilles
    public function resetGridForm()
    {
        $this->currentGridId = null;
        $this->gridCode = '';
        $this->gridName = '';
        $this->gridDescription = '';
        $this->gridPeriod = null;
        $this->passingThreshold = 10;
        $this->modulationThreshold = 8;
        $this->isEditGridMode = false;
    }

    public function generateGridCode()
    {
        if ($this->selectedLevelId) {
            $level = Level::find($this->selectedLevelId);
            $gridCount = EvaluationGrid::where('level_id', $this->selectedLevelId)->count() + 1;
            $this->gridCode = strtoupper(substr($level?->name ?? 'GRD', 0, 3)) . $gridCount;
        } else {
            $this->gridCode = 'GRD' . Str::random(4);
        }
    }

    public function openCreateGridModalWithPeriod($periodId)
    {
        if (!$this->selectedLevelId) {
            session()->flash('error', 'Veuillez d\'abord sélectionner un niveau.');
            return;
        }
        $this->resetGridForm();
        $this->gridPeriod = $periodId;
        $this->generateGridCode();
        $this->showGridModal = true;
    }

    public function openEditGridModal($id)
    {
        $grid = EvaluationGrid::findOrFail($id);
        $this->currentGridId = $grid->id;
        $this->gridCode = $grid->code;
        $this->gridName = $grid->name;
        $this->gridDescription = $grid->description;
        $this->gridPeriod = $grid->period;
        $this->passingThreshold = $grid->passing_threshold;
        $this->modulationThreshold = $grid->modulation_threshold;
        $this->isEditGridMode = true;
        $this->showGridModal = true;
    }

    public function closeGridModal()
    {
        $this->showGridModal = false;
        $this->resetGridForm();
    }

    public function storeGrid()
    {
        $this->validate([
            'gridCode' => 'required|string|max:50|unique:evaluation_grids,code',
            'gridName' => 'required|string|max:255',
            'gridPeriod' => 'required|integer|in:1,2,3',
            'passingThreshold' => 'required|numeric|min:0|max:20',
            'modulationThreshold' => 'required|numeric|min:0|max:20',
        ]);

        EvaluationGrid::create([
            'code' => strtoupper($this->gridCode),
            'name' => $this->gridName,
            'description' => $this->gridDescription,
            'level_id' => $this->selectedLevelId,
            'period' => $this->gridPeriod,
            'passing_threshold' => $this->passingThreshold,
            'modulation_threshold' => $this->modulationThreshold,
            'is_active' => true,
        ]);

        $this->loadGrids();
        $this->closeGridModal();
        session()->flash('success', 'Grille créée avec succès !');
    }

    public function updateGrid()
    {
        $this->validate([
            'gridCode' => 'required|string|max:50|unique:evaluation_grids,code,' . $this->currentGridId,
            'gridName' => 'required|string|max:255',
            'gridPeriod' => 'required|integer|in:1,2,3',
            'passingThreshold' => 'required|numeric|min:0|max:20',
            'modulationThreshold' => 'required|numeric|min:0|max:20',
        ]);

        $grid = EvaluationGrid::findOrFail($this->currentGridId);
        $grid->update([
            'code' => strtoupper($this->gridCode),
            'name' => $this->gridName,
            'description' => $this->gridDescription,
            'period' => $this->gridPeriod,
            'passing_threshold' => $this->passingThreshold,
            'modulation_threshold' =>  0,
        ]);

        $this->loadGrids();
        $this->closeGridModal();
        session()->flash('success', 'Grille modifiée avec succès !');
    }

    // Ajouter une matière à la grille
    public function openAddCourseToGridModal($gridId)
    {
        $this->currentGridId = $gridId;
        $this->resetForm();

        $this->availableCoursesForGrid = CourseLevel::with(['course'])
            ->where('level_id', $this->selectedLevelId)
            ->whereDoesntHave('evaluationGrids', function($q) {
                $q->where('evaluation_grid_id', $this->currentGridId);
            })
            ->get()
            ->map(function($cl) {
                return [
                    'id' => $cl->id,
                    'code' => $cl->course->code,
                    'name' => $cl->course->name,
                    'coefficient' => $cl->coefficient,
                ];
            });

        $this->showAddCourseToGridModal = true;
    }

    public function closeAddCourseToGridModal()
    {
        $this->showAddCourseToGridModal = false;
        $this->resetForm();
    }

    public function saveCourseToGrid()
    {
        $this->validate([
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'nullable|exists:users,id',

            'courseCredit' => 'required|numeric|min:0.5',
            'courseMinNote' => 'nullable|numeric|min:0|max:20',
        ]);

        $courseLevel = CourseLevel::where('course_id', $this->course_id)
            ->where('level_id', $this->selectedLevelId)
            ->first();

        if (!$courseLevel) {
            $courseLevel = CourseLevel::create([
                'course_id' => $this->course_id,
                'level_id' => $this->selectedLevelId,
                'teacher_id' => $this->teacher_id,
                'coefficient' => $this->courseCredit,
                'hours_per_week' => $this->hours_per_week,
                'total_hours' => $this->total_hours,
                'has_cc' => $this->has_cc,
                'has_exam' => $this->has_exam,
            ]);
        } else {
            $courseLevel->update([
                'teacher_id' => $this->teacher_id,
                'coefficient' => $this->courseCredit,
                'hours_per_week' => $this->hours_per_week,
                'total_hours' => $this->total_hours,
                'has_cc' => $this->has_cc,
                'has_exam' => $this->has_exam,
            ]);
        }

        DB::table('evaluation_grid_courses')->insert([
            'evaluation_grid_id' => $this->currentGridId,
            'course_level_id' => $courseLevel->id,
            'credit' => $this->courseCredit,
            'min_note' => $this->courseMinNote,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->loadGrids();
        $this->closeAddCourseToGridModal();
        session()->flash('success', 'Matière ajoutée à la grille !');
    }

    public function editCourseInGrid($courseLevelId, $gridCourseId)
    {
        $courseLevel = CourseLevel::find($courseLevelId);
        $gridCourse = DB::table('evaluation_grid_courses')->where('id', $gridCourseId)->first();

        if ($courseLevel) {
            $this->assignmentId = $courseLevel->id;
            $this->course_id = $courseLevel->course_id;
            $this->teacher_id = $courseLevel->teacher_id;
            $this->coefficient = $courseLevel->coefficient;
            $this->hours_per_week = $courseLevel->hours_per_week;
            $this->total_hours = $courseLevel->total_hours;
            $this->has_cc = (bool)$courseLevel->has_cc;
            $this->has_exam = (bool)$courseLevel->has_exam;
            $this->courseCredit = $gridCourse?->credit ?? 1;
            $this->courseMinNote = $gridCourse?->min_note ?? null;
            $this->currentGridId = $gridCourse?->evaluation_grid_id;
            $this->isEditMode = true;
            $this->showAddCourseToGridModal = true;
        }
    }

    public function updateCourseInGrid()
    {
        $this->validate([
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'nullable|exists:users,id',
            'coefficient' => 'required|numeric|min:0.5|max:10',
            'courseCredit' => 'required|numeric|min:0.5',
            'courseMinNote' => 'nullable|numeric|min:0|max:20',
        ]);

        $courseLevel = CourseLevel::find($this->assignmentId);
        if ($courseLevel) {
            $courseLevel->update([
                'teacher_id' => $this->teacher_id,
                'coefficient' => $this->courseCredit,
                'hours_per_week' => $this->hours_per_week,
                'total_hours' => $this->total_hours,
                'has_cc' => $this->has_cc,
                'has_exam' => $this->has_exam,
            ]);
        }

        DB::table('evaluation_grid_courses')
            ->where('course_level_id', $this->assignmentId)
            ->where('evaluation_grid_id', $this->currentGridId)
            ->update([
                'credit' => $this->courseCredit,
                'min_note' => $this->courseMinNote,
                'updated_at' => now(),
            ]);

        $this->loadGrids();
        $this->closeAddCourseToGridModal();
        session()->flash('success', 'Matière modifiée dans la grille !');
    }

    public function confirmRemoveCourseFromGrid($id, $courseLevelId)
    {
        $this->deleteId = $id;
        $this->assignmentId = $courseLevelId;
        $this->deleteType = 'course_from_grid';
        $this->showDeleteModal = true;
    }

    public function confirmDeleteGrid($id)
    {
        $this->deleteId = $id;
        $this->deleteType = 'grid';
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteId = null;
        $this->assignmentId = null;
        $this->deleteType = null;
        $this->showDeleteModal = false;
    }

    public function deleteItem()
    {
        if ($this->deleteType === 'grid') {
            $grid = EvaluationGrid::findOrFail($this->deleteId);
            $grid->delete();
            session()->flash('success', 'Grille supprimée avec succès !');
        } elseif ($this->deleteType === 'course_from_grid') {
            DB::table('evaluation_grid_courses')->where('id', $this->deleteId)->delete();

            $otherGrids = DB::table('evaluation_grid_courses')
                ->where('course_level_id', $this->assignmentId)
                ->exists();

            if (!$otherGrids) {
                CourseLevel::find($this->assignmentId)?->delete();
            }

            session()->flash('success', 'Matière retirée de la grille !');
        }

        $this->loadGrids();
        $this->closeDeleteModal();
    }

    public function render()
    {
        $programs = Program::where('is_active', true)->orderBy('name')->get();
        $courses = Course::where('is_active', true)->orderBy('name')->get();
        $teachers = User::where('role', 'teacher')->orderBy('name')->get();

        $levels = collect();

        if ($this->selectedProgramId) {
            $levels = Level::where('program_id', $this->selectedProgramId)
                ->where('is_active', true)
                ->orderBy('rank')
                ->get();
        }

        return view('livewire.courses.course-assignment', [
            'programs' => $programs,
            'levels' => $levels,
            'courses' => $courses,
            'teachers' => $teachers,
        ]);
    }
}
