<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AcademicYear;
use Carbon\Carbon;

class AcademicYearManager extends Component
{
    use WithPagination;

    // Propriétés du formulaire
    public $yearId;
    public $name;
    public $start_date;
    public $end_date;
    public $is_current = false;
    public $is_active = true;

    // États
    public $isEditMode = false;
    public $showFormModal = false;
    public $showDeleteModal = false;
    public $deleteId = null;
    public $search = '';

    protected $rules = [
        'name' => 'required|string|max:255|unique:academic_years,name',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after:start_date',
        'is_current' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected function rulesForUpdate()
    {
        return [
            'name' => 'required|string|max:255|unique:academic_years,name,' . $this->yearId,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_current' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->yearId = null;
        $this->name = '';
        $this->start_date = '';
        $this->end_date = '';
        $this->is_current = false;
        $this->is_active = true;
        $this->isEditMode = false;
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal($id)
    {
        $year = AcademicYear::findOrFail($id);

        $this->yearId = $year->id;
        $this->name = $year->name;
        $this->start_date = $year->start_date->format('Y-m-d');
        $this->end_date = $year->end_date->format('Y-m-d');
        $this->is_current = $year->is_current;
        $this->is_active = $year->is_active;
        $this->isEditMode = true;
        $this->showFormModal = true;
    }

    public function closeFormModal()
    {
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function store()
    {
        $this->validate();

        // Si on crée une année comme année en cours, désactiver les autres
        if ($this->is_current) {
            AcademicYear::where('is_current', true)->update(['is_current' => false]);
        }

        AcademicYear::create([
            'name' => $this->name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_current' => $this->is_current,
            'is_active' => $this->is_active,
        ]);

        $this->closeFormModal();
        session()->flash('success', 'Année académique créée avec succès !');
    }

    public function update()
    {
        $this->validate($this->rulesForUpdate());

        $year = AcademicYear::findOrFail($this->yearId);

        // Si on définit cette année comme année en cours, désactiver les autres
        if ($this->is_current && !$year->is_current) {
            AcademicYear::where('is_current', true)->update(['is_current' => false]);
        }

        $year->update([
            'name' => $this->name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_current' => $this->is_current,
            'is_active' => $this->is_active,
        ]);

        $this->closeFormModal();
        session()->flash('success', 'Année académique modifiée avec succès !');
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
        $year = AcademicYear::findOrFail($this->deleteId);

        // Vérifier si des inscriptions existent
        if ($year->registrations()->count() > 0) {
            session()->flash('error', 'Impossible de supprimer cette année car des inscriptions y sont liées.');
            $this->closeDeleteModal();
            return;
        }

        $year->delete();
        $this->closeDeleteModal();
        session()->flash('success', 'Année académique supprimée avec succès !');
    }

    public function setCurrent($id)
    {
        // Désactiver l'année actuelle dans la base
        AcademicYear::where('is_current', true)->update(['is_current' => false]);

        // Activer la nouvelle année dans la base
        AcademicYear::where('id', $id)->update(['is_current' => true]);

        // Mettre à jour la session de l'utilisateur connecté
        setCurrentAcademicYear($id);

        session()->flash('success', 'Année académique définie comme année en cours par défaut.');
    }


    public function render()
    {
        $query = AcademicYear::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        $years = $query->orderBy('start_date', 'desc')->paginate(10);

        return view('livewire.settings.academic-year-manager', [
            'years' => $years,
        ]);
    }
}
