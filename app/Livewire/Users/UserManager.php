<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserManager extends Component
{
    use WithPagination;

    public $name, $email, $password, $role, $userId;
    public $isEditMode = false;
    public $deleteId = null;
    public $search = '';
    public $roleFilter = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role' => 'required|in:super_admin,admin_centre,admin,scolarite,teacher',
    ];

    protected function rulesForUpdate()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'password' => 'nullable|min:6',
            'role' => 'required|in:super_admin,admin_centre,admin,scolarite,teacher',
        ];
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'scolarite';
        $this->userId = null;
        $this->isEditMode = false;
        $this->deleteId = null;
    }

    public function store()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'is_master' => $this->role === 'super_admin' ? true : false,
        ]);

        $this->resetForm();
        session()->flash('success', 'Utilisateur créé avec succès !');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->password = '';
        $this->isEditMode = true;
    }

    public function update()
    {
        $this->validate($this->rulesForUpdate());

        $user = User::findOrFail($this->userId);
        $user->name = $this->name;
        $user->email = $this->email;
        $user->role = $this->role;
        $user->is_master = $this->role === 'super_admin' ? true : false;

        if ($this->password) {
            $user->password = Hash::make($this->password);
        }

        $user->save();

        $this->resetForm();
        session()->flash('success', 'Utilisateur modifié avec succès !');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $user = User::findOrFail($this->deleteId);

        if ($user->id === auth()->id()) {
            session()->flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            $this->deleteId = null;
            return;
        }

        if ($user->is_master === true) {
            session()->flash('error', 'Vous ne pouvez pas supprimer le compte Super Admin principal.');
            $this->deleteId = null;
            return;
        }

        $user->delete();
        $this->deleteId = null;
        session()->flash('success', 'Utilisateur supprimé avec succès !');
    }

    public function cancelDelete()
    {
        $this->deleteId = null;
    }

    public function render()
    {
        $query = User::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->roleFilter) {
            $query->where('role', $this->roleFilter);
        }

        $users = $query->orderBy('id', 'desc')->paginate(10);

        $stats = [
            'total' => User::count(),
            'super_admin' => User::where('role', 'super_admin')->count(),
            'admin_centre' => User::where('role', 'admin_centre')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'scolarite' => User::where('role', 'scolarite')->count(),
            'teacher' => User::where('role', 'teacher')->count(),
        ];

        return view('livewire.users.user-manager', [
            'users' => $users,
            'stats' => $stats,
        ]);
    }
}
