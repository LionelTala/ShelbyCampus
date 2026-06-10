<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\School;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class CentreManager extends Component
{
    use WithFileUploads;

    public $school;
    public $name;
    public $logo;
    public $existingLogo;
    public $primary_color;
    public $secondary_color;
    public $footer_text;
    public $phone;
    public $email;
    public $address;
    public $sync_url;

    public $successMessage = '';
    public $errorMessage = '';

    public function mount()
    {
        $this->school = School::first();

        if ($this->school) {
            $this->name = $this->school->name;
            $this->primary_color = $this->school->primary_color;
            $this->secondary_color = $this->school->secondary_color;
            $this->footer_text = $this->school->footer_text;
            $this->phone = $this->school->phone;
            $this->email = $this->school->email;
            $this->address = $this->school->address;
            $this->existingLogo = $this->school->logo;
            $this->sync_url = $this->school->sync_url;
        } else {
            $this->school = School::create([
                'name' => 'Mon Centre de Formation',
                'primary_color' => '#2563EB',
                'secondary_color' => '#7C3AED',
            ]);
            $this->name = $this->school->name;
            $this->primary_color = $this->school->primary_color;
            $this->secondary_color = $this->school->secondary_color;
        }
    }

    public function updatedLogo()
    {
        $this->validate([
            'logo' => 'image|max:2048',
        ]);
    }

    // AJOUTER CETTE MÉTHODE
    public function removeLogo()
    {
        if ($this->existingLogo && Storage::disk('public')->exists($this->existingLogo)) {
            Storage::disk('public')->delete($this->existingLogo);
        }

        $this->school->logo = null;
        $this->school->save();
        $this->existingLogo = null;

        $this->successMessage = 'Logo supprimé avec succès !';
        $this->errorMessage = '';

        // Cacher le message après 5 secondes
        $this->dispatch('hide-message');
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'primary_color' => 'required|string|max:7',
            'secondary_color' => 'required|string|max:7',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'sync_url' => 'nullable|url|max:255',
        ]);

        try {
            // Gérer l'upload du logo
            if ($this->logo) {
                if ($this->existingLogo && Storage::disk('public')->exists($this->existingLogo)) {
                    Storage::disk('public')->delete($this->existingLogo);
                }
                $logoPath = $this->logo->store('logos', 'public');
                $this->school->logo = $logoPath;
                $this->existingLogo = $logoPath;
            }

            // Mettre à jour les informations
            $this->school->name = $this->name;
            $this->school->primary_color = $this->primary_color;
            $this->school->secondary_color = $this->secondary_color;
            $this->school->footer_text = $this->footer_text;
            $this->school->phone = $this->phone;
            $this->school->email = $this->email;
            $this->school->address = $this->address;
            $this->school->sync_url = $this->sync_url;
            $this->school->save();

            $this->logo = null;
             Session::put('school_primary_color', $this->school->primary_color);
                Session::put('school_secondary_color', $this->school->secondary_color);
                Session::put('school_name', $this->school->name);
                Session::put('school_logo', $this->school->logo);
                Session::put('school_address', $this->school->address);
                Session::put('school_phone', $this->school->phone);
                Session::put('school_email', $this->school->email);
                Session::put('school_footer_text', $this->school->footer_text);
                

            $this->successMessage = 'Informations du centre mises à jour avec succès !';
            $this->errorMessage = '';

            $this->dispatch('hide-message');

        } catch (\Exception $e) {
            $this->errorMessage = 'Erreur : ' . $e->getMessage();
            $this->successMessage = '';
        }
    }

    public function render()
    {
        return view('livewire.settings.centre-manager');
    }
}
