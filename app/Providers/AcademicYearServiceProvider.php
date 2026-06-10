<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;

class AcademicYearServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Partager l'année académique avec toutes les vues (basée sur la session utilisateur)
        View::composer('*', function ($view) {
            $view->with('currentAcademicYear', $this->getUserAcademicYear());
        });
    }

    public function getUserAcademicYear()
    {
        $userId = auth()->id();

        if (!$userId) {
            return null;
        }

        // Récupérer l'année stockée en session pour cet utilisateur
        $sessionKey = 'user_academic_year_' . $userId;

        if (Session::has($sessionKey)) {
            $year = AcademicYear::find(Session::get($sessionKey));
            if ($year && $year->is_active) {
                return $year;
            }
        }

        // Sinon, prendre l'année marquée is_current = true
        $year = AcademicYear::where('is_current', true)->where('is_active', true)->first();

        if ($year) {
            Session::put($sessionKey, $year->id);
            return $year;
        }

        // Sinon, prendre la première année active
        $year = AcademicYear::where('is_active', true)->first();

        if ($year) {
            Session::put($sessionKey, $year->id);
            return $year;
        }

        return null;
    }

    public function setUserAcademicYear($yearId)
    {
        $userId = auth()->id();

        if (!$userId) {
            return false;
        }

        $year = AcademicYear::find($yearId);
        if ($year && $year->is_active) {
            $sessionKey = 'user_academic_year_' . $userId;
            Session::put($sessionKey, $year->id);
            return true;
        }

        return false;
    }

    public function clearUserAcademicYear()
    {
        $userId = auth()->id();

        if ($userId) {
            $sessionKey = 'user_academic_year_' . $userId;
            Session::forget($sessionKey);
        }
    }

    public function register(): void
    {
        //
    }
}
