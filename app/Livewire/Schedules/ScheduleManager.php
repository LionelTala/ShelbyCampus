<?php

namespace App\Livewire\Schedules;

use Livewire\Component;
use App\Models\Program;
use App\Models\Level;
use App\Models\AcademicYear;
use App\Models\CourseLevel;
use App\Models\Schedule;
use App\Models\EvaluationGrid;
use Illuminate\Support\Facades\DB;

class ScheduleManager extends Component
{
    public $selectedProgramId = null;
    public $selectedLevelId = null;
    public $selectedPeriod = null;

    // Créneaux horaires personnalisables
    public $timeSlots = [
        ['start' => '08:00', 'end' => '10:00'],
        ['start' => '10:00', 'end' => '12:00'],
        ['start' => '12:00', 'end' => '13:00'],
        ['start' => '14:00', 'end' => '16:00'],
        ['start' => '16:00', 'end' => '18:00'],
    ];

    public $newTimeSlot = ['start' => '', 'end' => ''];
    public $showTimeSlotModal = false;

    // Grille de l'emploi du temps
    public $scheduleGrid = [];
    public $availableCourses = [];
    public $availableTeachers = [];

    // Modale d'assignation
    public $showAssignModal = false;
    public $currentDay = null;
    public $currentSlotIndex = null;
    public $selectedCourseId = null;
    public $selectedTeacherId = null;
    public $selectedRoom = null;
    public $selectedColor = '#3b82f6';

    public $isLoading = false;
    public $startDate = null;
public $endDate = null;

    public $progress = 0;

    public function mount()
    {
$currentYear = AcademicYear::where('is_current', true)->first();
    $this->startDate = $currentYear?->start_date ? $currentYear->start_date->format('Y-m-d') : now()->startOfMonth()->format('Y-m-d');
    $this->endDate = $currentYear?->end_date ? $currentYear->end_date->format('Y-m-d') : now()->endOfMonth()->format('Y-m-d');
    $this->loadSchedule();    }

    public function render()
    {
        $programs = Program::where('is_active', true)->orderBy('name')->get();

        $levels = collect();
        if ($this->selectedProgramId) {
            $levels = Level::where('program_id', $this->selectedProgramId)
                ->where('is_active', true)
                ->orderBy('rank')
                ->get();
        }

        // Options de période
        $periodOptions = [];
        if ($this->selectedLevelId) {
            $level = Level::find($this->selectedLevelId);
            $program = $level?->program;
            $evaluationType = $program?->evaluation_type ?? 'annual';

            if ($program?->duration_months < 12) {
                $periodOptions = [1 => 'Évaluation unique'];
            } elseif ($evaluationType === 'semester') {
                $periodOptions = [1 => 'Semestre 1', 2 => 'Semestre 2'];
            } elseif ($evaluationType === 'trimester') {
                $periodOptions = [1 => 'Trimestre 1', 2 => 'Trimestre 2', 3 => 'Trimestre 3'];
            } else {
                $periodOptions = [1 => 'Annuel'];
            }
        }

        return view('livewire.schedules.schedule-manager', [
            'programs' => $programs,
            'levels' => $levels,
            'periodOptions' => $periodOptions,
            'days' => Schedule::getDays(),
        ]);
    }

    public function updatedSelectedLevelId()
    {
        $this->selectedPeriod = null;
        $this->loadCourses();
        $this->loadTeachers();
        $this->loadSchedule();
    }

    public function updatedSelectedPeriod()
    {
        $this->loadCourses();
        $this->loadSchedule();
    }

    public function loadCourses()
    {
        if (!$this->selectedLevelId || !$this->selectedPeriod) {
            $this->availableCourses = [];
            return;
        }

        // Récupérer les matières des grilles pour cette période
        $this->availableCourses = DB::table('evaluation_grid_courses as egc')
            ->join('evaluation_grids as eg', 'egc.evaluation_grid_id', '=', 'eg.id')
            ->join('course_level as cl', 'egc.course_level_id', '=', 'cl.id')
            ->join('courses as c', 'cl.course_id', '=', 'c.id')
            ->where('eg.level_id', $this->selectedLevelId)
            ->where('eg.period', $this->selectedPeriod)
            ->select(
                'cl.id as course_level_id',
                'c.code',
                'c.name',
                'cl.coefficient',
                'c.id as course_id'
            )
            ->distinct()
            ->get();

        // Debug: Vérifier si des matières sont trouvées
        \Log::info('Matières chargées pour l\'emploi du temps', [
            'level_id' => $this->selectedLevelId,
            'period' => $this->selectedPeriod,
            'count' => $this->availableCourses->count(),
            'courses' => $this->availableCourses->toArray()
        ]);
    }

    public function loadTeachers()
    {
        $this->availableTeachers = \App\Models\User::where('role', 'teacher')
            ->orderBy('name')
            ->get();
    }

    public function loadSchedule()
    {
        if (!$this->selectedLevelId || !$this->selectedPeriod) {
            $this->scheduleGrid = [];
            return;
        }

        $currentYear = AcademicYear::where('is_current', true)->first();

        // Initialiser la grille vide
        $days = array_keys(Schedule::getDays());
        $grid = [];

        foreach ($days as $day) {
            foreach ($this->timeSlots as $slotIndex => $slot) {
                // Chercher un cours existant avec les relations
                $existing = Schedule::with(['courseLevel.course', 'teacher'])
                    ->where('level_id', $this->selectedLevelId)
                    ->where('academic_year_id', $currentYear?->id)
                    ->where('period', $this->selectedPeriod)
                    ->where('day_of_week', $day)
                    ->where('start_time', $slot['start'])
                    ->where('end_time', $slot['end'])
                    ->first();

                $grid[$day][$slotIndex] = [
                    'exists' => $existing !== null,
                    'id' => $existing?->id,
                    'course_id' => $existing?->course_level_id,
                    'course_code' => $existing?->courseLevel?->course?->code ?? null,
                    'course_name' => $existing?->courseLevel?->course?->name ?? null,
                    'teacher_id' => $existing?->teacher_id,
                    'teacher_name' => $existing?->teacher?->name ?? null,
                    'room' => $existing?->room,
                    'color' => $existing?->color ?? '#3b82f6',
                ];
            }
        }

        $this->scheduleGrid = $grid;
    }

    public function addTimeSlot()
    {
        $this->validate([
            'newTimeSlot.start' => 'required|date_format:H:i',
            'newTimeSlot.end' => 'required|date_format:H:i|after:newTimeSlot.start',
        ]);

        $this->timeSlots[] = $this->newTimeSlot;
        $this->newTimeSlot = ['start' => '', 'end' => ''];
        $this->showTimeSlotModal = false;
        $this->loadSchedule();
    }

    public function removeTimeSlot($index)
    {
        // Vérifier si des cours sont assignés sur ce créneau
        $hasAssignments = false;
        foreach ($this->scheduleGrid as $day => $slots) {
            if (isset($slots[$index]) && $slots[$index]['exists']) {
                $hasAssignments = true;
                break;
            }
        }

        if ($hasAssignments) {
            session()->flash('error', 'Supprimez d\'abord les cours assignés à ce créneau.');
            return;
        }

        array_splice($this->timeSlots, $index, 1);
        $this->loadSchedule();
    }

    public function openAssignModal($day, $slotIndex)
    {
        $this->currentDay = $day;
        $this->currentSlotIndex = $slotIndex;

        $slot = $this->timeSlots[$slotIndex];
        $existing = $this->scheduleGrid[$day][$slotIndex] ?? null;

        if ($existing && $existing['exists']) {
            $this->selectedCourseId = $existing['course_id'];
            $this->selectedTeacherId = $existing['teacher_id'];
            $this->selectedRoom = $existing['room'];
            $this->selectedColor = $existing['color'];
        } else {
            $this->selectedCourseId = null;
            $this->selectedTeacherId = null;
            $this->selectedRoom = null;
            $this->selectedColor = '#3b82f6';
        }

        $this->showAssignModal = true;
    }

    public function saveAssignment()
    {
        $this->validate([
            'selectedCourseId' => 'required|exists:course_level,id',
            'selectedTeacherId' => 'nullable|exists:users,id',
            'selectedRoom' => 'nullable|string|max:50',
            'selectedColor' => 'nullable|string',
        ]);

        $currentYear = AcademicYear::where('is_current', true)->first();
        $slot = $this->timeSlots[$this->currentSlotIndex];

        Schedule::updateOrCreate(
            [
                'level_id' => $this->selectedLevelId,
                'academic_year_id' => $currentYear?->id,
                'period' => $this->selectedPeriod,
                'day_of_week' => $this->currentDay,
                'start_time' => $slot['start'],
                'end_time' => $slot['end'],
            ],
            [
                'course_level_id' => $this->selectedCourseId,
                'teacher_id' => $this->selectedTeacherId,
                'room' => $this->selectedRoom,
                'color' => $this->selectedColor,
            ]
        );

        $this->showAssignModal = false;
        $this->loadSchedule();
        $this->loadCourses(); // Recharger les cours pour la modale
        session()->flash('success', 'Cours assigné avec succès !');
    }

    public function removeAssignment($day, $slotIndex)
    {
        $slot = $this->timeSlots[$slotIndex];
        $currentYear = AcademicYear::where('is_current', true)->first();

        Schedule::where('level_id', $this->selectedLevelId)
            ->where('academic_year_id', $currentYear?->id)
            ->where('period', $this->selectedPeriod)
            ->where('day_of_week', $day)
            ->where('start_time', $slot['start'])
            ->where('end_time', $slot['end'])
            ->delete();

        $this->loadSchedule();
        session()->flash('success', 'Cours supprimé avec succès !');
    }

   public function exportPDF()
{
    if (!$this->selectedLevelId || !$this->selectedPeriod) {
        session()->flash('error', 'Veuillez sélectionner un niveau et une période.');
        return;
    }

    $this->isLoading = true;

    $level = Level::with('program')->find($this->selectedLevelId);
    $currentYear = AcademicYear::where('is_current', true)->first();

    // Utiliser les dates définies par l'utilisateur ou celles de l'année académique
    $startDate = $this->startDate ? \Carbon\Carbon::parse($this->startDate) : ($currentYear->start_date ?? now()->startOfMonth());
    $endDate = $this->endDate ? \Carbon\Carbon::parse($this->endDate) : ($currentYear->end_date ?? now()->endOfMonth());

    $data = [
        'level' => $level,
        'program' => $level?->program,
        'academic_year' => $currentYear,
        'period' => $this->selectedPeriod,
        'timeSlots' => $this->timeSlots,
        'scheduleGrid' => $this->scheduleGrid,
        'days' => Schedule::getDays(),
        'school' => \App\Models\School::first(),
        'date' => now(),
        'startDate' => $startDate,
        'endDate' => $endDate,
    ];

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.schedule', $data);
    $filename = 'EDT_' . $level->name . '_Periode_' . $this->selectedPeriod . '_' . date('Ymd') . '.pdf';

    $this->isLoading = false;

    return response()->streamDownload(function () use ($pdf) {
        echo $pdf->output();
    }, $filename);
}
}
