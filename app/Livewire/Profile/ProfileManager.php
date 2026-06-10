<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileManager extends Component
{
    public $user;
    public $name;
    public $email;
    public $current_password;
    public $new_password;
    public $new_password_confirmation;
    public $isEditing = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
    ];

    protected $messages = [
        'name.required' => 'Le nom est requis',
        'email.required' => 'L\'email est requis',
        'email.email' => 'Email invalide',
        'email.unique' => 'Cet email est déjà utilisé',
    ];

    public function mount()
    {
        $this->user = Auth::user();
        $this->name = $this->user->name;
        $this->email = $this->user->email;
    }

    public function updateProfile()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
        ];

        $this->validate($rules);

        $this->user->name = $this->name;
        $this->user->email = $this->email;
        $this->user->save();

        session()->flash('success', 'Profil mis à jour avec succès');
        $this->isEditing = false;
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if (!Hash::check($this->current_password, $this->user->password)) {
            $this->addError('current_password', 'Mot de passe actuel incorrect');
            return;
        }

        $this->user->password = Hash::make($this->new_password);
        $this->user->save();

        session()->flash('success', 'Mot de passe modifié avec succès');
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
    }

    public function cancelEdit()
    {
        $this->isEditing = false;
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.profile.profile-manager');
    }
}
