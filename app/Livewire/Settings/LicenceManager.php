<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use App\Models\Licence;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LicenceManager extends Component
{
    public $licence;
    public $centre_id;
    public $expires_at;
    public $duree = 365;
    public $successMessage = '';
    public $errorMessage = '';
    public $joursRestants = 0;
    public $pourcentage = 0;
    public $showResiliationModal = false;

    public function mount()
    {
        $this->loadLicence();
    }
    public function openResiliationModal()
    {
        $this->showResiliationModal = true;
    }
    public function closeResiliationModal()
    {
        $this->showResiliationModal = false;
    }

    public function loadLicence()
    {
        $this->licence = Licence::first();

        if (!$this->licence) {
            $this->licence = Licence::create([
                'centre_id' => 'SHELBY-' . strtoupper(Str::random(6)),
                'expires_at' => Carbon::now()->addDays(30),
                'status' => 'active',
            ]);
        }

        $this->centre_id = $this->licence->centre_id;
        $this->expires_at = $this->licence->expires_at->format('Y-m-d');

        $this->joursRestants = Carbon::now()->diffInDays($this->licence->expires_at, false);
        $this->joursRestants = (int) $this->joursRestants < 0 ? 0 : $this->joursRestants;

        $this->pourcentage = ($this->joursRestants / 365) * 100;
        $this->pourcentage = $this->pourcentage > 100 ? 100 : ($this->pourcentage < 0 ? 0 : $this->pourcentage);
    }

    public function renouveler()
    {
        if(!auth()->user()->isSuperAdmin()){
            return;
        }
        // Convertir en entier (int)
        $dureeEnJours = (int) $this->duree;

        $nouvelleDate = Carbon::parse($this->licence->expires_at);

        if ($nouvelleDate->isPast()) {
            $nouvelleDate = Carbon::now();
        }

        $nouvelleDate->addDays($dureeEnJours);

        $this->licence->expires_at = $nouvelleDate;
        $this->licence->status = 'active';
        $this->licence->save();

        $this->expires_at = $this->licence->expires_at->format('Y-m-d');
        $this->joursRestants = Carbon::now()->diffInDays($this->licence->expires_at, false);
        $this->joursRestants = (int) $this->joursRestants < 0 ? 0 : $this->joursRestants;
        $this->pourcentage = ($this->joursRestants / 365) * 100;

        $this->successMessage = 'Licence renouvelée avec succès jusqu\'au ' . $nouvelleDate->format('d/m/Y');
    }
    public function resilier()
    {
        // Mettre la licence en status expirée
        $this->licence->status = 'expired';
        $this->licence->expires_at = Carbon::yesterday();
        $this->licence->save();

        // Mettre à jour les variables
        $this->expires_at = $this->licence->expires_at->format('Y-m-d');
        $this->joursRestants = 0;
        $this->pourcentage = 0;

        // Déconnecter tous les utilisateurs sauf le super admin
        // User::where('is_master', false)->each(function ($user) {
        //     $user->tokens()->delete();
        // });
        $this->showResiliationModal = false;
        $this->successMessage = 'Abonnement résilié avec succès. Seul vous pouvez désormais vous connecter.';
    }

    public function render()
    {
        return view('livewire.settings.licence-manager');
    }
}
