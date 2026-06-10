<?php

namespace App\Livewire\Programs;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Program;

class ProgramManager extends Component
{
    use WithPagination;

    // Propriétés du formulaire
    public $programId;
    public $name;
    public $shortcode;
    public $description;
    public $duration_months = 12;
    public $number_of_levels = 1;
    public $evaluation_type = 'annual';
    public $grading_mode = 'simple';
    public $cc_weight = 30;
    public $exam_weight = 70;
    public $is_active = true;

    public $isEditMode = false;
    public $deleteId = null;
    public $search = '';
    public $showFormModal = false;
    public $showDeleteModal = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'shortcode' => 'required|string|max:10|unique:programs,shortcode',
        'description' => 'nullable|string',
        'duration_months' => 'required|integer|min:1',
        'number_of_levels' => 'required|integer|min:1',
        'evaluation_type' => 'required|in:annual,semester,trimester,monthly',
        'grading_mode' => 'required|in:simple,weighted',
        'cc_weight' => 'required_if:grading_mode,weighted|nullable|integer|min:0|max:100',
        'exam_weight' => 'required_if:grading_mode,weighted|nullable|integer|min:0|max:100',
        'is_active' => 'boolean',
    ];

    protected function rulesForUpdate()
    {
        return [
            'name' => 'required|string|max:255',
            'shortcode' => 'required|string|max:10|unique:programs,shortcode,' . $this->programId,
            'description' => 'nullable|string',
            'duration_months' => 'required|integer|min:1',
            'number_of_levels' => 'required|integer|min:1',
            'evaluation_type' => 'required|in:annual,semester,trimester,monthly',
            'grading_mode' => 'required|in:simple,weighted',
            'cc_weight' => 'required_if:grading_mode,weighted|nullable|integer|min:0|max:100',
            'exam_weight' => 'required_if:grading_mode,weighted|nullable|integer|min:0|max:100',
            'is_active' => 'boolean',
        ];
    }

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->programId = null;
        $this->name = '';
        $this->shortcode = '';
        $this->description = '';
        $this->duration_months = 12;
        $this->number_of_levels = 1;
        $this->evaluation_type = 'annual';
        $this->grading_mode = 'simple';
        $this->cc_weight = 30;
        $this->exam_weight = 70;
        $this->is_active = true;
        $this->isEditMode = false;
        $this->resetErrorBag();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal($id)
    {
        $program = Program::findOrFail($id);

        $this->programId = $program->id;
        $this->name = $program->name;
        $this->shortcode = $program->shortcode;
        $this->description = $program->description;
        $this->duration_months = $program->duration_months;
        $this->number_of_levels = $program->number_of_levels;
        $this->evaluation_type = $program->evaluation_type;
        $this->grading_mode = $program->grading_mode;
        $this->cc_weight = $program->cc_weight ?? 30;
        $this->exam_weight = $program->exam_weight ?? 70;
        $this->is_active = $program->is_active;
        $this->isEditMode = true;
        $this->showFormModal = true;
    }

    public function closeFormModal()
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function updatedGradingMode($value)
    {
        if ($value === 'simple') {
            $this->cc_weight = null;
            $this->exam_weight = null;
        } else {
            $this->cc_weight = 30;
            $this->exam_weight = 70;
        }
    }

    public function updatedDurationMonths($value)
    {
        if ($value < 12) {
            $this->evaluation_type = 'annual';
        }
    }

    public function getTotalEvaluationsPreview()
    {
        $duration = $this->duration_months;

        if ($duration < 12) {
            return 1;
        }

        $evaluationsPerYear = match($this->evaluation_type) {
            'annual' => 1,
            'semester' => 2,
            'trimester' => 4,
            'monthly' => 12,
            default => 1,
        };

        $years = ceil($duration / 12);

        return $evaluationsPerYear * $years;
    }

    public function store()
    {
        $this->validate();

        Program::create([
            'name' => $this->name,
            'shortcode' => strtoupper($this->shortcode),
            'description' => $this->description,
            'duration_months' => $this->duration_months,
            'number_of_levels' => $this->number_of_levels,
            'evaluation_type' => 'annual',
            'grading_mode' => $this->grading_mode,
            'cc_weight' => $this->grading_mode === 'weighted' ? $this->cc_weight : null,
            'exam_weight' => $this->grading_mode === 'weighted' ? $this->exam_weight : null,
            'is_active' => $this->is_active,
        ]);

        $this->closeFormModal();
        session()->flash('success', 'Formation créée avec succès !');
    }

    public function update()
    {
        $this->validate($this->rulesForUpdate());

        $program = Program::findOrFail($this->programId);
        $program->update([
            'name' => $this->name,
            'shortcode' => strtoupper($this->shortcode),
            'description' => $this->description,
            'duration_months' => $this->duration_months,
            'number_of_levels' => $this->number_of_levels,
            'evaluation_type' => 'annual',
            'grading_mode' => $this->grading_mode,
            'cc_weight' => $this->grading_mode === 'weighted' ? $this->cc_weight : null,
            'exam_weight' => $this->grading_mode === 'weighted' ? $this->exam_weight : null,
            'is_active' => $this->is_active,
        ]);

        $this->closeFormModal();
        session()->flash('success', 'Formation modifiée avec succès !');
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
        $program = Program::findOrFail($this->deleteId);

        if ($program->levels()->count() > 0) {
            session()->flash('error', 'Impossible de supprimer cette formation car elle contient des niveaux.');
            $this->closeDeleteModal();
            return;
        }

        $program->delete();
        $this->closeDeleteModal();
        session()->flash('success', 'Formation supprimée avec succès !');
    }

    public function render()
    {
        $query = Program::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('shortcode', 'like', '%' . $this->search . '%');
            });
        }

        $programs = $query->orderBy('name')->paginate(10);

        return view('livewire.programs.program-manager', [
            'programs' => $programs,
        ]);
    }
}
