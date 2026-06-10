<?php

namespace App\Livewire\Deliberation;

use Livewire\Component;
use App\Models\Program;
use App\Models\Level;
use App\Models\Registration;
use App\Models\AcademicYear;
use App\Models\EvaluationGrid;
use App\Helpers\DeliberationHelper;
use Barryvdh\DomPDF\Facade\Pdf;

class PVManager extends Component
{
    public $selectedProgramId = null;
    public $selectedLevelId = null;
    public $selectedPeriod = null;
    public $isLoading = false;
    public $progress = 0;
    public $totalStudents = 0;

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
            } elseif ($evaluationType === 'monthly') {
                $periodOptions = [1 => 'Mois 1-3', 2 => 'Mois 4-6', 3 => 'Mois 7-9', 4 => 'Mois 10-12'];
            } else {
                $periodOptions = [1 => 'Annuel'];
            }
        }

        return view('livewire.deliberation.pv-manager', [
            'programs' => $programs,
            'levels' => $levels,
            'periodOptions' => $periodOptions,
        ]);
    }

    public function generatePV()
    {
        if (!$this->selectedLevelId) {
            session()->flash('error', 'Veuillez sélectionner un niveau.');
            return;
        }

        if (!$this->selectedPeriod) {
            session()->flash('error', 'Veuillez sélectionner une période.');
            return;
        }

        $this->isLoading = true;
        $this->progress = 0;

        $currentYear = AcademicYear::where('is_current', true)->first();
        $level = Level::with('program')->find($this->selectedLevelId);
        $program = $level->program;

        // Vérifier si des grilles existent pour cette période
        $grids = EvaluationGrid::where('level_id', $this->selectedLevelId)
            ->where('period', $this->selectedPeriod)
            ->get();

        if ($grids->isEmpty()) {
            session()->flash('error', 'Aucune grille trouvée pour ce niveau et cette période.');
            $this->isLoading = false;
            return;
        }

        // Récupérer tous les étudiants inscrits
        $registrations = Registration::with(['student'])
            ->where('level_id', $this->selectedLevelId)
            ->where('academic_year_id', $currentYear?->id)
            ->where('status', 'enrolled')
            ->get();

        $this->totalStudents = $registrations->count();

        if ($this->totalStudents === 0) {
            session()->flash('error', 'Aucun étudiant inscrit dans ce niveau.');
            $this->isLoading = false;
            return;
        }

        $results = [];
        foreach ($registrations as $index => $reg) {
            $this->progress = round(($index + 1) / $this->totalStudents * 100);
            $this->dispatch('update-progress', $this->progress);

            // Utiliser le DeliberationHelper existant
            $result = DeliberationHelper::calculateStudentResultsByPeriod(
                $reg->id,
                $this->selectedLevelId,
                $this->selectedPeriod
            );

            if ($result) {
                $results[] = $result;
            }
        }

        $school = \App\Models\School::first();

        // Libellé de la période
        $periodLabels = [
            1 => 'Semestre 1', 2 => 'Semestre 2', 3 => 'Trimestre 1', 4 => 'Trimestre 2', 5 => 'Trimestre 3'
        ];
        $periodLabel = $periodLabels[$this->selectedPeriod] ?? "Période {$this->selectedPeriod}";

        // Pour l'évaluation unique
        if ($program?->duration_months < 12) {
            $periodLabel = 'Évaluation unique';
        }

        $pdfData = [
            'level' => $level,
            'program' => $program,
            'academic_year' => $currentYear,
            'period' => $this->selectedPeriod,
            'periodLabel' => $periodLabel,
            'results' => $results,
            'school' => $school,
            'date' => now(),
        ];

        $pdf = Pdf::loadView('pdf.deliberation-pv', $pdfData);
        $filename = 'PV_' . $level->name . '_' . $periodLabel . '_' . date('Ymd_His') . '.pdf';

        $this->isLoading = false;

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $filename);
    }
}
