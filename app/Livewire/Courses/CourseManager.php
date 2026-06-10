<?php

namespace App\Livewire\Courses;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Course;

class CourseManager extends Component
{
    use WithPagination;

    // Propriétés du formulaire
    public $courseId;
    public $code;
    public $name;
    public $description;
    public $is_active = true;

    // États
    public $isEditMode = false;
    public $showFormModal = false;
    public $showDeleteModal = false;
    public $deleteId = null;
    public $search = '';

    protected $rules = [
        'code' => 'required|string|max:50|unique:courses,code',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'is_active' => 'boolean',
    ];

    protected function rulesForUpdate()
    {
        return [
            'code' => 'required|string|max:50|unique:courses,code,' . $this->courseId,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function resetForm()
    {
        $this->courseId = null;
        $this->code = '';
        $this->name = '';
        $this->description = '';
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
        $course = Course::findOrFail($id);

        $this->courseId = $course->id;
        $this->code = $course->code;
        $this->name = $course->name;
        $this->description = $course->description;
        $this->is_active = $course->is_active;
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

        Course::create([
            'code' => strtoupper($this->code),
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeFormModal();
        session()->flash('success', 'Matière créée avec succès !');
    }

    public function update()
    {
        $this->validate($this->rulesForUpdate());

        $course = Course::findOrFail($this->courseId);
        $course->update([
            'code' => strtoupper($this->code),
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeFormModal();
        session()->flash('success', 'Matière modifiée avec succès !');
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
        $course = Course::findOrFail($this->deleteId);

        if ($course->levels()->count() > 0) {
            session()->flash('error', 'Impossible de supprimer cette matière car elle est assignée à des niveaux.');
            $this->closeDeleteModal();
            return;
        }

        $course->delete();
        $this->closeDeleteModal();
        session()->flash('success', 'Matière supprimée avec succès !');
    }

    public function render()
    {
        $query = Course::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('code', 'like', '%' . $this->search . '%')
                  ->orWhere('name', 'like', '%' . $this->search . '%');
            });
        }

        $courses = $query->orderBy('name')->paginate(10);

        return view('livewire.courses.course-manager', [
            'courses' => $courses,
        ]);
    }
}
