<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Licence;
use Carbon\Carbon;

class CheckLicence
{
    public function handle(Request $request, Closure $next)
    {
        // Si l'utilisateur est super admin, on laisse passer
        if (auth()->check() && auth()->user()->isSuperAdmin()) {
            return $next($request);
        }

        // Récupérer la licence
        $licence = Licence::first();

        if (!$licence) {
            return redirect()->route('licence.expired')->with('error', 'Licence non trouvée. Contactez l\'administrateur.');
        }

        // Vérifier si la licence est expirée
        if (Carbon::now()->gt($licence->expires_at)) {
            // Déconnecter l'utilisateur
            auth()->logout();

            // Rediriger vers page d'expiration
            return redirect()->route('licence.expired')->with('error', 'Votre licence a expiré. Veuillez renouveler votre abonnement.');
        }

        return $next($request);
    }
}
