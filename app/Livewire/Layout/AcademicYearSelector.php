<?php

namespace App\Livewire\Layout;

use Livewire\Component;
use App\Models\AcademicYear;

class AcademicYearSelector extends Component
{
    public $currentYearId;
    public $years;
    public $showDropdown = false;

    protected $listeners = ['refreshAcademicYear' => 'loadYears'];

    public function mount()
    {
        $this->loadYears();
    }

    public function loadYears()
    {
        $this->currentYearId = getCurrentAcademicYearId();
        $this->years = AcademicYear::where('is_active', true)
            ->orderBy('start_date', 'desc')
            ->get();
    }

    public function toggleDropdown()
    {
        $this->showDropdown = !$this->showDropdown;
    }

    public function setYear($yearId)
    {
        setCurrentAcademicYear($yearId);
        $this->loadYears();
        $this->showDropdown = false;

        $this->dispatch('academic-year-changed');
        session()->flash('success', 'Année académique changée avec succès.');
    }

    public function render()
    {
        return view('livewire.layout.academic-year-selector');
    }
}
