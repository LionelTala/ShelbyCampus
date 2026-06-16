<?php

namespace App\Livewire\Grades;

use Livewire\Component;
use App\Models\Program;
use App\Models\Level;
use App\Models\Registration;
use App\Models\AcademicYear;
use App\Models\EvaluationGrid;
use App\Models\School;
use App\Helpers\DeliberationHelper;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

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

        try {
            $currentYear = AcademicYear::where('is_current', true)->first();

            if (!$currentYear) {
                session()->flash('error', "Aucune année académique active n'est définie.");
                $this->students = [];
                return;
            }

            $query = Registration::with(['student'])
                ->where('level_id', $this->selectedLevelId)
                ->where('academic_year_id', $currentYear->id)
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
                    'id' => $reg->student?->id,
                    'name' => $reg->student ? ($reg->student->first_name . ' ' . $reg->student->last_name) : 'Étudiant Inconnu',
                    'matricule' => $reg->student?->matricule ?? '-',
                    'registration_id' => $reg->id,
                ];
            })->filter(fn($student) => !is_null($student['id']))->toArray();

        } catch (\Exception $e) {
            Log::error("Erreur lors du chargement des étudiants : " . $e->getMessage());
            session()->flash('error', "Impossible de charger la liste des étudiants.");
            $this->students = [];
        }
    }

    public function generateTranscript($studentId)
    {
        try {
            $currentYear = AcademicYear::where('is_current', true)->first();

            if (!$currentYear) {
                session()->flash('error', "Action impossible : Aucune année académique active.");
                return;
            }

            $registration = Registration::with('student')
                ->where('student_id', $studentId)
                ->where('level_id', $this->selectedLevelId)
                ->where('academic_year_id', $currentYear->id)
                ->first();

            if (!$registration || !$registration->student) {
                session()->flash('error', 'Aucune inscription active ou dossier étudiant trouvé pour cette année.');
                return;
            }

            // Récupérer le niveau avec son programme sécurisé
            $level = Level::with('program')->find($this->selectedLevelId);
            if (!$level) {
                session()->flash('error', 'Niveau académique introuvable.');
                return;
            }

            // Récupérer toutes les périodes pour ce niveau
            $periods = EvaluationGrid::where('level_id', $this->selectedLevelId)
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
                // Encapsulation du Helper pour éviter qu'un crash de calcul bloque tout le composant
                try {
                    $result = DeliberationHelper::calculateStudentResultsByPeriod(
                        $registration->id,
                        $this->selectedLevelId,
                        $period
                    );
                } catch (\Exception $helperException) {
                    Log::error("Erreur DeliberationHelper (Période {$period}) : " . $helperException->getMessage());
                    continue; // On passe à la période suivante si celle-ci crash
                }

                if ($result) {
                    $allCourses = [];
                    if (isset($result['grids']) && (is_array($result['grids']) || $result['grids'] instanceof \Illuminate\Support\Collection)) {
                        foreach ($result['grids'] as $grid) {
                            if (isset($grid['courses']) && (is_array($grid['courses']) || $grid['courses'] instanceof \Illuminate\Support\Collection)) {
                                foreach ($grid['courses'] as $course) {
                                    $allCourses[] = [
                                        'code' => $course->code ?? '',
                                        'name' => $course->course_name ?? $course->name ?? 'Matière sans nom',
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

            $resultPayload = [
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
                'result' => $resultPayload,
                'school' => School::first() ?? new School(['name' => 'Établissement non configuré']),
                'date' => now(),
            ];

            // Génération et téléchargement sécurisé du PDF
            $pdf = Pdf::loadView('pdf.transcript', $data);

            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->output();
            }, 'releve_' . cleanFileName($registration->student->matricule ?? uniqid()) . '.pdf');

        } catch (\Exception $e) {
            Log::error("Erreur lors de la génération du relevé (Student ID: {$studentId}) : " . $e->getMessage());
            session()->flash('error', "Une erreur critique est survenue lors de la génération du PDF. Détails : " . $e->getMessage());
        }
    }

    private function getPeriodLabel($period, $program)
    {
        if (!$program) {
            return "Période $period";
        }

        $evaluationType = $program->evaluation_type ?? 'annual';

        if (($program->duration_months ?? 12) < 12) {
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
        if (!$level) {
            return 'failed';
        }

        $threshold = $level->validation_threshold ?? 10;

        if ($average >= $threshold) {
            if ($level->program && $level->rank == $level->program->number_of_levels) {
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
        try {
            $programs = Program::where('is_active', true)->orderBy('name')->get();

            $levels = collect();
            if ($this->selectedProgramId) {
                $levels = Level::where('program_id', $this->selectedProgramId)
                    ->where('is_active', true)
                    ->orderBy('rank')
                    ->get();
            }
        } catch (\Exception $e) {
            Log::error("Erreur de rendu dans TranscriptManager : " . $e->getMessage());
            $programs = collect();
            $levels = collect();
            session()->now('error', "Erreur lors du traitement des données du formulaire.");
        }

        return view('livewire.grades.transcript-manager', [
            'programs' => $programs,
            'levels' => $levels,
        ]);
    }
}

/**
 * Helper optionnel local pour nettoyer le nom du fichier PDF téléchargé
 */
if (!function_exists('cleanFileName')) {
    function cleanFileName($string) {
        return preg_replace('/[^A-Za-z0-9\-]/', '_', $string);
    }
}
