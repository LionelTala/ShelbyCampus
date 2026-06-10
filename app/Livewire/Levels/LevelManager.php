<?php

namespace App\Livewire\Levels;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Program;
use App\Models\Level;

class LevelManager extends Component
{
    use WithPagination;

    // Propriétés du formulaire
    public $levelId;
    public $program_id;
    public $name;
    public $rank;
    public $duration_months = 1;
    public $has_exam = true;
    public $validation_rule = 'average';
    public $validation_threshold = 10.00;
    public $allow_retake = true;
    public $is_active = true;

    // Filtres
    public $selectedProgramId = null;
    public $search = '';

    // États
    public $isEditMode = false;
    public $showFormModal = false;
    public $showDeleteModal = false;
    public $deleteId = null;
    public $tuition_fee = null;


    protected $rules = [
        'program_id' => 'required|exists:programs,id',
        'name' => 'required|string|max:255',
        'rank' => 'required|integer|min:1',
        'has_exam' => 'boolean',
        'validation_rule' => 'required|in:average,minimum',
        'validation_threshold' => 'required|numeric|min:0|max:20',
        'allow_retake' => 'boolean',
        'is_active' => 'boolean',
        'tuition_fee' => 'nullable|integer|min:0',
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->levelId = null;
        $this->program_id = null;
        $this->name = '';
        $this->rank = 1;
        $this->duration_months = 1;
        $this->has_exam = true;
        $this->validation_rule = 'average';
        $this->validation_threshold = 10.00;
        $this->allow_retake = true;
        $this->is_active = true;
        $this->isEditMode = false;
        $this->tuition_fee = null;


        $this->resetErrorBag();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal($id)
    {
        $level = Level::findOrFail($id);

        $this->levelId = $level->id;
        $this->program_id = $level->program_id;
        $this->name = $level->name;
        $this->rank = $level->rank;
        $this->duration_months = 1;
        $this->has_exam = $level->has_exam;
        $this->validation_rule = $level->validation_rule;
        $this->validation_threshold = $level->validation_threshold;
        $this->allow_retake = $level->allow_retake;
        $this->is_active = $level->is_active;
        $this->isEditMode = true;
        $this->resetErrorBag();
        $this->showFormModal = true;
        $this->tuition_fee = $level->tuition_fee;
    }

    public function closeFormModal()
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    // Vérification en temps réel du rang
    public function updatedRank()
    {
        if ($this->program_id && $this->rank) {
            $query = Level::where('program_id', $this->program_id)
                ->where('rank', $this->rank);

            if ($this->isEditMode && $this->levelId) {
                $query->where('id', '!=', $this->levelId);
            }

            if ($query->exists()) {
                $this->addError('rank', 'Un niveau avec ce rang existe déjà pour cette formation.');
            } else {
                $this->resetErrorBag('rank');
            }
        }
    }

    // Quand la formation change
    public function updatedProgramId($value)
    {
        $this->resetErrorBag('rank');

        if ($value && !$this->isEditMode) {
            $levelCount = Level::where('program_id', $value)->count();
            $this->rank = $levelCount + 1;
            $this->name = "Niveau " . $this->rank;
        }

        $this->updatedRank();
    }

    // Calcul du nombre d'évaluations pour le niveau en preview
    public function getPreviewEvaluationsCount()
    {
        if (!$this->program_id || !$this->duration_months) {
            return 0;
        }

        $program = Program::find($this->program_id);
        if (!$program) {
            return 0;
        }

        if ($program->duration_months < 12) {
            return 1;
        }

        $evaluationsPerYear = match($program->evaluation_type) {
            'annual' => 1,
            'semester' => 2,
            'trimester' => 4,
            'monthly' => 12,
            default => 1,
        };

        $years = $this->duration_months / 12;

        return ceil($evaluationsPerYear * $years);
    }

    public function getSelectedProgram()
    {
        if ($this->program_id) {

            return Program::find($this->program_id);
        }

        return null;
    }

    public function store()
    {
        // Vérification avant validation
        $exists = Level::where('program_id', $this->program_id)->exists();

        if ($exists) {
            $this->addError('program_id', 'Un niveau  existe déjà pour cette formation.');
            return;
        }

        $this->validate();

        Level::create([
            'program_id' => $this->program_id,
            'name' => $this->name,
            'rank' => $this->rank,
            'duration_months' => $this->duration_months,
            'has_exam' => $this->has_exam,
            'validation_rule' => $this->validation_rule,
            'validation_threshold' => $this->validation_threshold,
            'allow_retake' => $this->allow_retake,
            'is_active' => $this->is_active,
            'tuition_fee' => $this->tuition_fee,
        ]);

        $this->closeFormModal();
        session()->flash('success', 'Niveau créé avec succès !');
    }

    public function update()
    {
        $level = Level::findOrFail($this->levelId);

        // Vérification d'unicité (sauf ce niveau)
        $exists = Level::where('program_id', $this->program_id)
            ->where('id', '!=', $this->levelId)
            ->exists();

        if ($exists) {
            $this->addError('program_id', 'Un niveau existe déjà pour cette formation.');
            return;
        }

        $this->validate();

        $level->update([
            'program_id' => $this->program_id,
            'name' => $this->name,
            'rank' => $this->rank,
            'duration_months' => $this->duration_months,
            'has_exam' => $this->has_exam,
            'validation_rule' => $this->validation_rule,
            'validation_threshold' => $this->validation_threshold,
            'allow_retake' => $this->allow_retake,
            'is_active' => $this->is_active,
            'tuition_fee' => $this->tuition_fee,
        ]);

        $this->closeFormModal();
        session()->flash('success', 'Niveau modifié avec succès !');
    }

    public function openDeleteModal($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteId = null;
        $this->showDeleteModal = false;
    }

    public function delete()
    {
        $level = Level::findOrFail($this->deleteId);

        // if ($level->registrations()->count() > 0) {
        //     session()->flash('error', 'Impossible de supprimer ce niveau car des étudiants y sont inscrits.');
        //     $this->closeDeleteModal();
        //     return;
        // }

        $level->delete();
        $this->closeDeleteModal();
        session()->flash('success', 'Niveau supprimé avec succès !');
    }

    public function render()
    {
        $query = Level::with('program');

        if ($this->selectedProgramId) {
            $query->where('program_id', $this->selectedProgramId);
        }

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        $levels = $query->orderBy('program_id')->orderBy('rank')->paginate(10);
        $programs = Program::where('is_active', true)->orderBy('name')->get();

        return view('livewire.levels.level-manager', [
            'levels' => $levels,
            'programs' => $programs,
        ]);
    }
}
