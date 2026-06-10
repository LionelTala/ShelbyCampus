<?php

namespace App\Livewire\Grades;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Student;
use App\Models\Level;
use App\Models\CourseLevel;
use App\Models\Registration;
use App\Models\Grade;
use App\Models\Program;
use App\Models\AcademicYear;
use App\Traits\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class GradeManager extends Component
{
    use WithPagination, Notifiable;

    // Filtres
    public $selectedProgramId = null;
    public $selectedLevelId = null;
    public $selectedCourseId = null;
    public $selectedPeriod = null;
    public $search = '';

    // Données des étudiants avec leurs notes
    public $students = [];
    public $currentCourse = null;
    public $currentLevel = null;
    public $currentProgram = null;
    public $currentYear = null;

    // Formulaire de note (pour le modal)
    public $editingStudentId = null;
    public $editingRegistrationId = null;
    public $cc_note;
    public $exam_note;
    public $status = 'draft';

    // États
    public $showGradeModal = false;

    protected $rules = [
        'cc_note' => 'nullable|numeric|min:0|max:20',
        'exam_note' => 'nullable|numeric|min:0|max:20',
        'status' => 'required|in:draft,published',
    ];

    public function mount()
    {
        $this->currentYear = AcademicYear::where('is_current', true)->first();
        if (!$this->currentYear) {
            session()->flash('error', 'Aucune année académique en cours.');
        }
        $this->students = [];
    }

    public function resetForm()
    {
        $this->editingStudentId = null;
        $this->editingRegistrationId = null;
        $this->cc_note = null;
        $this->exam_note = null;
        $this->status = 'draft';
    }

    public function updatedSelectedProgramId($value)
    {
        $this->selectedLevelId = null;
        $this->selectedCourseId = null;
        $this->selectedPeriod = null;
        $this->students = [];
        $this->currentCourse = null;
    }

    public function updatedSelectedLevelId($value)
    {
        $this->selectedCourseId = null;
        $this->selectedPeriod = null;
        $this->students = [];
        $this->currentCourse = null;
    }

    public function updatedSelectedCourseId($value)
    {
        $this->selectedPeriod = null;
        $this->students = [];

        if ($value) {
            $this->currentCourse = CourseLevel::with(['course', 'level.program'])
                ->find($value);

            if ($this->currentCourse) {
                $this->currentLevel = $this->currentCourse->level;
                $this->currentProgram = $this->currentLevel?->program;
            }
        } else {
            $this->currentCourse = null;
        }
    }

    public function updatedSelectedPeriod($value)
    {
        if ($value && $this->selectedCourseId) {
            $this->loadStudentsWithGrades();
        } else {
            $this->students = [];
        }
    }

    public function loadStudentsWithGrades()
    {
        if (!$this->selectedLevelId || !$this->selectedCourseId || !$this->selectedPeriod) {
            $this->students = [];
            return;
        }

        // Récupérer tous les étudiants inscrits à ce niveau (année en cours)
        $registrations = Registration::with(['student'])
            ->where('level_id', $this->selectedLevelId)
            ->where('academic_year_id', $this->currentYear?->id)
            ->where('status', 'enrolled')
            ->get()
            ->sortBy(function($reg) {
                return $reg->student->last_name;
            });

        // Pour chaque étudiant, chercher la note existante
        $studentsArray = [];
        foreach ($registrations as $reg) {
            $grade = Grade::where('registration_id', $reg->id)
                ->where('course_level_id', $this->selectedCourseId)
                ->where('period', $this->selectedPeriod)
                ->first();

            $studentsArray[] = [
                'registration_id' => $reg->id,
                'name' => $reg->student->last_name . ' ' . $reg->student->first_name,
                'first_name' => $reg->student->first_name,
                'last_name' => $reg->student->last_name,
                'matricule' => $reg->student->matricule,
                'grade_id' => $grade?->id,
                'cc_note' => $grade?->cc_note,
                'exam_note' => $grade?->exam_note,
                'final_note' => $grade?->final_note,
                'status' => $grade?->status ?? 'draft',
            ];
        }

        $this->students = $studentsArray;
    }

    public function updatedStudents($value, $key)
    {
        // Cette méthode est appelée quand un champ wire:model change
        // On peut recalculer la note finale en temps réel si besoin
        $parts = explode('.', $key);
        if (count($parts) === 3 && $parts[1] === 'exam_note') {
            $index = $parts[0];
            $this->recalculateFinalNote($index);
        }
        if (count($parts) === 3 && $parts[1] === 'cc_note') {
            $index = $parts[0];
            $this->recalculateFinalNote($index);
        }
    }

    public function recalculateFinalNote($index)
    {
        if (!isset($this->students[$index])) {
            return;
        }

        $student = $this->students[$index];
        $finalNote = null;

        if ($this->currentProgram) {
            if ($this->currentProgram->grading_mode === 'weighted') {
                $cc = floatval($student['cc_note'] ?? 0);
                $exam = floatval($student['exam_note'] ?? 0);
                $finalNote = round(
                    ($cc * $this->currentProgram->cc_weight / 100) +
                    ($exam * $this->currentProgram->exam_weight / 100),
                    2
                );
            } else {
                $finalNote = floatval($student['exam_note'] ?? null);
            }
        }

        $this->students[$index]['final_note'] = $finalNote;
    }

    public function saveStudentGrade($index)
    {


        if (!isset($this->students[$index])) {
            session()->flash('error', 'Étudiant non trouvé.');
            return;
        }

        $studentData = $this->students[$index];

        // Récupérer les anciennes notes
        $existingGrade = Grade::where('registration_id', $studentData['registration_id'])
            ->where('course_level_id', $this->selectedCourseId)
            ->where('period', $this->selectedPeriod)
            ->first();

        $oldGrades = [
            'cc_note' => $existingGrade?->cc_note,
            'exam_note' => $existingGrade?->exam_note,
            'final_note' => $existingGrade?->final_note,
        ];

        // Calculer la note finale
        $finalNote = null;
        if ($this->currentProgram) {
            if ($this->currentProgram->grading_mode === 'weighted') {
                if(floatval($studentData['cc_note']) <0 || floatval($studentData['cc_note'])>20 || floatval($studentData['exam_note'])>20 ||floatval($studentData['exam_note'])< 0  ){
                    session()->flash('error', 'La note doit etre comprise entre 0 et 20');
                    return  ;
                }
                $cc = floatval($studentData['cc_note'] ?? 0);
                $exam = floatval($studentData['exam_note'] ?? 0);
                $finalNote = round(
                    ($cc * $this->currentProgram->cc_weight / 100) +
                    ($exam * $this->currentProgram->exam_weight / 100),
                    2
                );
            } else {
                $finalNote = $studentData['exam_note'] !== null ? floatval($studentData['exam_note']) : null;
            }
        }

        // Mettre à jour la note finale dans le tableau
        $this->students[$index]['final_note'] = $finalNote;

        $newGrades = [
            'cc_note' => $studentData['cc_note'] ?? null,
            'exam_note' => $studentData['exam_note'] ?? null,
            'final_note' => $finalNote,
        ];

        // Récupérer l'étudiant et le cours pour la notification
        $registration = Registration::find($studentData['registration_id']);
        $student = $registration?->student;
        $courseLevel = CourseLevel::with('course')->find($this->selectedCourseId);
        $course = $courseLevel?->course;

        // Sauvegarder la note
        if ($existingGrade) {
            $existingGrade->update([
                'cc_note' => $studentData['cc_note'] ?? null,
                'exam_note' => $studentData['exam_note'] ?? null,
                'final_note' => $finalNote,
                'status' => $studentData['status'],
                'recorded_by' => auth()->id(),
            ]);

            // Enregistrer la notification de modification
            if ($student && $course) {
                $this->logGradeChange(auth()->user(), $student, $course, $this->selectedPeriod, $oldGrades, $newGrades);
            }

            session()->flash('success', 'Note mise à jour pour ' . $studentData['name']);
        } else {
            Grade::create([
                'registration_id' => $studentData['registration_id'],
                'course_level_id' => $this->selectedCourseId,
                'academic_year_id' => $this->currentYear?->id,
                'period' => $this->selectedPeriod,
                'evaluation_type' => 'final',
                'cc_note' => $studentData['cc_note'] ?? null,
                'exam_note' => $studentData['exam_note'] ?? null,
                'final_note' => $finalNote,
                'status' => $studentData['status'],
                'recorded_by' => auth()->id(),
            ]);

            // Enregistrer la notification de création
            if ($student && $course) {
                $this->logNotification('grade', 'create', '📝 Nouvelle note',
                    auth()->user()->name . ' a saisi une note pour ' . $student->first_name . ' ' . $student->last_name . ' en ' . $course->name,
                    [
                        'student_id' => $student->id,
                        'course_id' => $course->id,
                        'period' => $this->selectedPeriod,
                        'grade' => $finalNote,
                    ],
                    'info'
                );
            }

            session()->flash('success', 'Note enregistrée pour ' . $studentData['name']);
        }
    }

    public function publishAll()
    {
        if (!$this->selectedCourseId || !$this->selectedPeriod) {
            session()->flash('error', 'Veuillez sélectionner une matière et une période.');
            return;
        }

        $count = Grade::where('course_level_id', $this->selectedCourseId)
            ->where('period', $this->selectedPeriod)
            ->update(['status' => 'published']);

        session()->flash('success', "$count note(s) publiée(s) avec succès !");
        $this->loadStudentsWithGrades();
    }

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

        $courses = collect();
        if ($this->selectedLevelId) {
            $courses = CourseLevel::with(['course', 'level'])
                ->where('level_id', $this->selectedLevelId)
                ->get()
                ->map(function($cl) {
                    return [
                        'id' => $cl->id,
                        'code' => $cl->course->code,
                        'name' => $cl->course->name,
                        'coefficient' => $cl->coefficient,
                    ];
                });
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
            } elseif ($evaluationType === 'monthly') {
                $periodOptions = [1 => 'Mois 1-3', 2 => 'Mois 4-6', 3 => 'Mois 7-9', 4 => 'Mois 10-12'];
            } else {
                $periodOptions = [1 => 'Annuel'];
            }
        }

        return view('livewire.grades.grade-manager', [
            'programs' => $programs,
            'levels' => $levels,
            'courses' => $courses,
            'periodOptions' => $periodOptions,
        ]);
    }
}
