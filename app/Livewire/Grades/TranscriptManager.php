<?php

namespace App\Livewire\Grades;

use Livewire\Component;
use App\Models\Program;
use App\Models\Level;
use App\Models\Registration;
use App\Models\AcademicYear;
use App\Helpers\DeliberationHelper;
use Barryvdh\DomPDF\Facade\Pdf;

class TranscriptManager extends Component
{
    public $selectedProgramId = null;
    public $selectedLevelId = null;
    public $search = '';
    public $selectedStudentId = null;
    public $students = [];

    public function updatedSelectedProgramId()
    {
        $this->selectedLevelId = null;
        $this->students = [];
        $this->selectedStudentId = null;
    }

    public function updatedSelectedLevelId()
    {
        $this->loadStudents();
        $this->selectedStudentId = null;
    }

    public function updatedSearch()
    {
        $this->loadStudents();
    }

    public function loadStudents()
    {
        if (!$this->selectedLevelId) {
            $this->students = [];
            return;
        }

        $currentYear = AcademicYear::where('is_current', true)->first();

        $query = Registration::with(['student'])
            ->where('level_id', $this->selectedLevelId)
            ->where('academic_year_id', $currentYear?->id)
            ->where('status', 'enrolled');

        if ($this->search) {
            $query->whereHas('student', function($q) {
                $q->where('first_name', 'like', '%' . $this->search . '%')
                  ->orWhere('last_name', 'like', '%' . $this->search . '%')
                  ->orWhere('matricule', 'like', '%' . $this->search . '%');
            });
        }

        $registrations = $query->get();

        $this->students = $registrations->map(function($reg) {
            return [
                'id' => $reg->student->id,
                'name' => $reg->student->first_name . ' ' . $reg->student->last_name,
                'matricule' => $reg->student->matricule,
                'registration_id' => $reg->id,
            ];
        });
    }

    public function generateTranscript($studentId)
    {
        $currentYear = AcademicYear::where('is_current', true)->first();

        $registration = Registration::where('student_id', $studentId)
            ->where('level_id', $this->selectedLevelId)
            ->where('academic_year_id', $currentYear?->id)
            ->first();

        if (!$registration) {
            session()->flash('error', 'Aucune inscription trouvée pour cet étudiant.');
            return;
        }

        // Récupérer le niveau
        $level = Level::with('program')->find($this->selectedLevelId);

        // Récupérer toutes les périodes pour ce niveau
        $periods = \App\Models\EvaluationGrid::where('level_id', $this->selectedLevelId)
            ->distinct()
            ->pluck('period')
            ->toArray();

        if (empty($periods)) {
            $periods = [1];
        }

        // Calculer les résultats par période
        $periodResults = [];
        $totalCredits = 0;
        $totalCreditsObtained = 0;
        $totalAverage = 0;
        $periodCount = 0;

        foreach ($periods as $period) {
            $result = DeliberationHelper::calculateStudentResultsByPeriod(
                $registration->id,
                $this->selectedLevelId,
                $period
            );

            if ($result) {
                // Extraire les matières de toutes les grilles pour cette période
                $allCourses = [];
                if (isset($result['grids']) && is_array($result['grids'])) {
                    foreach ($result['grids'] as $grid) {
                        if (isset($grid['courses']) && count($grid['courses']) > 0) {
                            foreach ($grid['courses'] as $course) {
                                $allCourses[] = [
                                    'code' => $course->code ?? '',
                                    'name' => $course->course_name ?? '',
                                    'coefficient' => $course->coefficient ?? 1,
                                    'credit' => $course->credit ?? 0,
                                    'note' => $course->final_note ?? null,
                                    'has_grade' => ($course->final_note !== null),
                                    'is_validated' => ($course->final_note !== null && $course->final_note >= 10),
                                ];
                            }
                        }
                    }
                }

                $periodResults[] = [
                    'period' => $period,
                    'period_label' => $this->getPeriodLabel($period, $level->program),
                    'average' => $result['average'] ?? 0,
                    'total_credits' => $result['total_credits'] ?? 0,
                    'credits_obtained' => $result['total_credits_obtained'] ?? 0,
                    'courses' => $allCourses,
                ];

                $totalCredits += $result['total_credits'] ?? 0;
                $totalCreditsObtained += $result['total_credits_obtained'] ?? 0;

                if (($result['average'] ?? null) !== null) {
                    $totalAverage += $result['average'];
                    $periodCount++;
                }
            }
        }

        // Calculer la moyenne générale
        $overallAverage = $periodCount > 0 ? round($totalAverage / $periodCount, 2) : 0;
        $creditsPercentage = $totalCredits > 0 ? round($totalCreditsObtained / $totalCredits * 100, 2) : 0;

        // Déterminer la décision finale
        $decision = $this->getFinalDecision($overallAverage, $level);

        $result = [
            'student' => $registration->student,
            'registration' => $registration,
            'level' => $level,
            'program' => $level->program,
            'periods' => $periodResults,
            'total_credits' => $totalCredits,
            'credits_obtained' => $totalCreditsObtained,
            'credits_percentage' => $creditsPercentage,
            'average' => $overallAverage,
            'decision' => $decision,
        ];

        $data = [
            'result' => $result,
            'school' => \App\Models\School::first(),
            'date' => now(),
        ];

        $pdf = Pdf::loadView('pdf.transcript', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'releve_' . $registration->student->matricule . '.pdf');
    }

    private function getPeriodLabel($period, $program)
    {
        $evaluationType = $program->evaluation_type ?? 'annual';

        if ($program->duration_months < 12) {
            return 'Évaluation unique';
        }

        return match($evaluationType) {
            'semester' => match($period) { 1 => 'Semestre 1', 2 => 'Semestre 2', default => "Période $period" },
            'trimester' => match($period) { 1 => 'Trimestre 1', 2 => 'Trimestre 2', 3 => 'Trimestre 3', default => "Période $period" },
            default => 'Annuel',
        };
    }

    private function getFinalDecision($average, $level)
    {
        $threshold = $level->validation_threshold ?? 10;

        if ($average >= $threshold) {
            if ($level->rank == $level->program->number_of_levels) {
                return 'graduated';
            }
            return 'admitted';
        }

        if ($level->allow_retake) {
            return 'retaking';
        }

        return 'failed';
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

        return view('livewire.grades.transcript-manager', [
            'programs' => $programs,
            'levels' => $levels,
        ]);
    }
}
