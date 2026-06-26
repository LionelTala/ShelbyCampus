<?php

namespace App\Livewire\Promotion;

use Livewire\Component;
use App\Models\Program;
use App\Models\Level;
use App\Models\Registration;
use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\PromotionLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PromotionManager extends Component
{
    public $selectedProgramId = null;
    public $selectedLevelId = null;
    public $selectedPeriod = null;

    public $simulationResults = [];
    public $showSimulation = false;
    public $isProcessing = false;
    public $progress = 0;
    public $totalStudents = 0;

    public $levelRules = [];

    protected $listeners = ['confirmPromotion'];

   protected $rules = [
        'simulationResults' => 'required|array',
    ];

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

        if ($this->selectedLevelId) {
            $level = Level::find($this->selectedLevelId);
            if ($level) {
                $this->levelRules = [
                    'validation_rule' => $level->validation_rule,
                    'validation_threshold' => $level->validation_threshold,
                    'allow_retake' => $level->allow_retake,
                    'rank' => $level->rank,
                    'program_number_of_levels' => $level->program?->number_of_levels ?? 1,
                ];
            }
        }

        return view('livewire.promotion.promotion-manager', [
            'programs' => $programs,
            'levels' => $levels,
            'periodOptions' => $periodOptions,
        ]);
    }

    public function simulate()
    {
        if (!$this->selectedLevelId) {
            session()->flash('error', 'Veuillez sélectionner un niveau.');
            return;
        }

        $this->isProcessing = true;
        $this->progress = 0;

        try {
            $currentYear = AcademicYear::where('is_current', true)->first();
            $level = Level::find($this->selectedLevelId);
            $program = $level?->program;

            if (!$currentYear || !$level || !$program) {
                session()->flash('error', 'Données de configuration manquantes (Année active ou Programme).');
                $this->isProcessing = false;
                return;
            }

            $registrations = Registration::with(['student'])
                ->where('level_id', $this->selectedLevelId)
                ->where('academic_year_id', $currentYear->id)
                ->where('status', 'enrolled')
                ->get();

            $this->totalStudents = $registrations->count();

            if ($this->totalStudents === 0) {
                session()->flash('error', 'Aucun étudiant en cours d\'apprentissage dans ce niveau.');
                $this->isProcessing = false;
                return;
            }

            $results = [];
            foreach ($registrations as $index => $reg) {
                if (!$reg->student) continue;

                $this->progress = round(($index + 1) / $this->totalStudents * 100);
                $studentResults = $this->calculateStudentResults($reg->id, $level);
                $decision = $this->determineDecision($studentResults, $level, $program, $reg->student_id);
                $studentName = $reg->student->last_name . ' ' . $reg->student->first_name;

                $results[] = [
                    'student_id' => $reg->student->id,
                    'student_name' => $studentName,
                    'matricule' => $reg->student->matricule,
                    'registration_id' => $reg->id,
                    'average' => $studentResults['average'],
                    'total_credits' => $studentResults['total_credits'],
                    'credits_obtained' => $studentResults['credits_obtained'],
                    'credits_percentage' => $studentResults['credits_percentage'],
                    'grades_count' => $studentResults['grades_count'],
                    'expected_grades_count' => $studentResults['expected_grades_count'],
                    'has_missing_grades' => $studentResults['has_missing_grades'],
                    'decision' => $decision,
                    'decision_label' => $this->getDecisionLabel($decision),
                    'decision_color' => $this->getDecisionColor($decision),
                ];
            }

            $this->simulationResults = $results;
            $this->showSimulation = true;

        } catch (\Exception $e) {
            Log::error("Erreur de simulation promotion : " . $e->getMessage());
            session()->flash('error', "La simulation a échoué : " . $e->getMessage());
        }

        $this->isProcessing = false;
    }
    private function calculateStudentResults($registrationId, $level)
    {
        // Récupérer TOUTES les matières du niveau avec leurs crédits depuis evaluation_grid_courses
        $allCourses = DB::table('course_level as cl')
            ->leftJoin('courses as c', 'c.id', '=', 'cl.course_id')
            ->leftJoin('evaluation_grid_courses as egc', 'egc.course_level_id', '=', 'cl.id')
            ->leftJoin('evaluation_grids as eg', 'eg.id', '=', 'egc.evaluation_grid_id')
            ->where('cl.level_id', $level->id)
            ->select(
                'cl.id as course_level_id',
                'cl.coefficient',
                'c.name as course_name',
                'c.code',
                DB::raw('COALESCE(egc.credit, 0) as credit')
            )
            ->get();

        $totalCourses = $allCourses->count();

        if ($totalCourses === 0) {
            Log::warning('Aucune matière trouvée pour le niveau: ' . $level->id);
            return [
                'average' => 0,
                'total_credits' => 0,
                'credits_obtained' => 0,
                'credits_percentage' => 0,
                'has_missing_grades' => true,
                'grades_count' => 0,
                'expected_grades_count' => 0,
                'registration_id' => $registrationId
            ];
        }

        // Récupérer les notes existantes de l'étudiant
        $existingGrades = DB::table('grades')
            ->where('registration_id', $registrationId)
            ->where('status', 'published')
            ->get()
            ->keyBy('course_level_id');

        // Variables pour le calcul
        $totalPoints = 0;
        $totalCoeff = 0;
        $gradesWithNotes = 0;
        $creditsObtained = 0;
        $totalCredits = 0;

        // Parcourir TOUTES les matières du niveau
        foreach ($allCourses as $course) {
            $coefficient = floatval($course->coefficient);
            $credit = floatval($course->credit);

            $totalCoeff += $coefficient;
            $totalCredits += $credit;

            // Vérifier si l'étudiant a une note pour cette matière
            if (isset($existingGrades[$course->course_level_id])) {
                $grade = $existingGrades[$course->course_level_id];
                $note = floatval($grade->final_note);

                $totalPoints += $note * $coefficient;
                $gradesWithNotes++;

                // Crédits obtenus si note >= seuil de modulation (défaut 8)
                $modulationThreshold = 8;
                if ($note >= $modulationThreshold) {
                    $creditsObtained += $credit;
                }
            }
        }

        // Calculer la moyenne
        $average = $totalCoeff > 0 ? round($totalPoints / $totalCoeff, 2) : 0;
        $creditsPercentage = $totalCredits > 0 ? round($creditsObtained / $totalCredits * 100, 2) : 0;

        return [
            'average' => $average,
            'total_credits' => $totalCredits,
            'credits_obtained' => $creditsObtained,
            'credits_percentage' => $creditsPercentage,
            'has_missing_grades' => $gradesWithNotes < $totalCourses,
            'grades_count' => $gradesWithNotes,
            'expected_grades_count' => $totalCourses,
            'registration_id' => $registrationId
        ];
    }

    private function determineDecision($results, $level, $program, $studentId = null)
    {
        $average = $results['average'] ?? 0;
        $threshold = $level->validation_threshold ?? 10;
        $gradesCount = $results['grades_count'] ?? 0;
        $expectedCount = $results['expected_grades_count'] ?? 0;

        // Si aucune note, échec
        if ($gradesCount === 0) {
            return 'failed';
        }

        // S'il manque plus de 30% des notes, considérer comme échec
        $missingPercentage = ($expectedCount - $gradesCount) / $expectedCount;
        if ($missingPercentage > 0.3) {
            return 'failed';
        }

        // Vérifier selon la règle de validation
        $isValidated = false;

        if ($level->validation_rule === 'average') {
            $isValidated = $average >= $threshold;
        } elseif ($level->validation_rule === 'minimum') {
            $isValidated = $this->checkAllGradesAboveThreshold($results['registration_id'] ?? null, $level);
        }

        if (!$isValidated) {
            if ($level->allow_retake) {
                return 'retaking';
            }
            return 'failed';
        }

        // Validé : vérifier si c'est le dernier niveau
        if ($level->rank == $program->number_of_levels) {
            return 'graduated';
        }

        return 'admitted';
    }

    private function checkAllGradesAboveThreshold($registrationId, $level)
    {
        if (!$registrationId) return false;

        $threshold = $level->validation_threshold ?? 10;

        $hasLowGrade = DB::table('grades as g')
            ->join('course_level as cl', 'g.course_level_id', '=', 'cl.id')
            ->where('g.registration_id', $registrationId)
            ->where('cl.level_id', $level->id)
            ->where('g.final_note', '<', $threshold)
            ->exists();

        return !$hasLowGrade;
    }

    private function checkPreviousLevelsValidated($studentId, $currentLevel, $program)
    {
        if (!$studentId) return true;

        // Vérifier que l'étudiant a validé tous les niveaux inférieurs
        for ($rank = 1; $rank < $currentLevel->rank; $rank++) {
            $level = Level::where('program_id', $program->id)->where('rank', $rank)->first();
            if (!$level) continue;

            $registration = Registration::where('student_id', $studentId)
                ->where('level_id', $level->id)
                ->where('status', 'validated')
                ->exists();

            if (!$registration) {
                return false;
            }
        }

        return true;
    }

    public function confirmPromotion()
    {
        $this->isProcessing = true;
        $this->progress = 0;

        // Sécurité majeure : si le tableau s'est vidé, on le re-génère à la volée depuis la base
        if (empty($this->simulationResults)) {
            Log::info("simulationResults était vide, re-génération automatique de sécurité lancée.");
            $this->simulate();
            if (empty($this->simulationResults)) {
                session()->flash('error', "Impossible de valider : les données de simulation ont expiré.");
                $this->isProcessing = false;
                return;
            }
        }

        $currentYear = AcademicYear::where('is_current', true)->first();
        $level = Level::find($this->selectedLevelId);
        $program = $level?->program;

        if (!$level || !$program || !$currentYear) {
            session()->flash('error', 'Erreur de contexte : Impossible de charger le niveau.');
            $this->isProcessing = false;
            return;
        }

        $nextLevel = Level::where('program_id', $program->id)
            ->where('rank', $level->rank + 1)
            ->first();

        // Récupération sécurisée de l'année prochaine (on prend la suivante ou on fallback)
        $nextAcademicYear = AcademicYear::where('start_date', '>', $currentYear->end_date)
            ->orderBy('start_date', 'asc')
            ->first();

        // Lancement de la transaction atomique globale
        DB::beginTransaction();

        try {
            $batchNumber = 'PROMO-' . date('Ymd_His');
            $total = count($this->simulationResults);
            $successCount = 0;

            foreach ($this->simulationResults as $index => $result) {
                $this->progress = round(($index + 1) / $total * 100);

                $registration = Registration::find($result['registration_id']);
                $student = Student::find($result['student_id']);

                if (!$registration || !$student) {
                    continue;
                }

                // 1. Mettre à jour le statut de l'ancienne inscription
                $registration->status = $this->getRegistrationStatus($result['decision']);
                $registration->save();

                // 2. Traitement conditionnel selon la décision
                if ($result['decision'] === 'admitted' && $nextLevel) {
                    $newRegistrationNumber = 'INS-' . date('Y') . '-' . str_pad(Registration::max('id') + 1, 6, '0', STR_PAD_LEFT);

                    Registration::create([
                        'student_id' => $student->id,
                        'program_id' => $program->id,
                        'level_id' => $nextLevel->id,
                        'academic_year_id' => $nextAcademicYear?->id ?? ($currentYear->id + 1),
                        'registration_date' => now(),
                        'registration_number' => $newRegistrationNumber,
                        'amount_paid' => 0,
                        'remaining_amount' => 0,
                        'payment_status' => 'pending',
                        'status' => 'enrolled', // Recommence actif dans le niveau supérieur
                    ]);
                } elseif ($result['decision'] === 'graduated') {
                    $student->status = 'graduated';
                    $student->graduated_at = now();
                    $student->save();
                }

                // 3. Écriture du journal de log obligatoire
                PromotionLog::create([
                    'student_id' => $student->id,
                    'from_level_id' => $level->id,
                    'to_level_id' => $result['decision'] === 'admitted' ? $nextLevel?->id : null,
                    'academic_year_id' => $currentYear->id,
                    'decision' => $result['decision'],
                    'average' => $result['average'],
                    'credits_percentage' => $result['credits_percentage'],
                    'details' => json_encode(['batch' => $batchNumber]),
                    'processed_by' => auth()->id(),
                ]);

                $successCount++;
            }

            DB::commit();
            session()->flash('success', "Passage de niveau effectué avec succès pour {$successCount} étudiant(s) !");

            // Nettoyage de l'état
            $this->showSimulation = false;
            $this->simulationResults = [];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur Critique lors du traitement de la Promotion : ' . $e->getMessage());
            session()->flash('error', 'Le traitement a été annulé par sécurité. Erreur : ' . $e->getMessage());
        }

        $this->isProcessing = false;
    }

    public function cancelPromotion()
    {
        $this->showSimulation = false;
        $this->simulationResults = [];
        session()->flash('info', 'Passage de niveau annulé.');
    }

    private function getDecisionLabel($decision)
    {
        return match($decision) {
            'admitted' => 'Admis au niveau supérieur',
            'graduated' => 'Diplômé',
            'retaking' => 'Redoublement',
            default => 'Échec',
        };
    }

    private function getDecisionColor($decision)
    {
        return match($decision) {
            'admitted' => 'text-green-600',
            'graduated' => 'text-blue-600',
            'retaking' => 'text-orange-600',
            default => 'text-red-600',
        };
    }

    private function getRegistrationStatus($decision)
    {
        return match($decision) {
            'admitted' => 'validated',
            'graduated' => 'graduated',
            'retaking' => 'retaking',
            default => 'failed',
        };
    }
}
