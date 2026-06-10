<?php

use App\Models\AcademicYear;
use Illuminate\Support\Facades\Session;

if (!function_exists('getCurrentAcademicYear')) {
    function getCurrentAcademicYear()
    {
        $userId = auth()->id();

        if (!$userId) {
            return null;
        }

        $sessionKey = 'user_academic_year_' . $userId;

        if (Session::has($sessionKey)) {
            $year = AcademicYear::find(Session::get($sessionKey));
            if ($year && $year->is_active) {
                return $year;
            }
        }

        $year = AcademicYear::where('is_current', true)->where('is_active', true)->first();

        if ($year) {
            Session::put($sessionKey, $year->id);
            return $year;
        }

        $year = AcademicYear::where('is_active', true)->first();

        if ($year) {
            Session::put($sessionKey, $year->id);
            return $year;
        }

        return null;
    }
}

if (!function_exists('getCurrentAcademicYearId')) {
    function getCurrentAcademicYearId()
    {
        $year = getCurrentAcademicYear();
        return $year ? $year->id : null;
    }
}

if (!function_exists('setCurrentAcademicYear')) {
    function setCurrentAcademicYear($yearId)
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
}
