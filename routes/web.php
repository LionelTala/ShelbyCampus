<?php

use App\Http\Controllers\Auth\LoginController;
use App\Livewire\Deliberation\PVManager;
use App\Livewire\Grades\TranscriptManager;
use App\Livewire\Profile\ProfileManager;
use App\Models\Program;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;


Route::view('/', 'welcome')->name('home');
// Pages d'authentification
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/verify-document', [App\Http\Controllers\DocumentVerificationController::class, 'verify'])->name('verify.document');

Route::get('/licence-expiree', function () {
    return view('auth.licence-expired');
})->name('licence.expired');

Route::middleware(['auth','check.licence'])->group(function () {

    Route::get('/dashboard', function(){
        return view('dashboard');
    })->name('dashboard');
    Route::get('/users', function () {
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->isAdminCentre()) {
            abort(403, 'Accès non autorisé.');
        }
        return view('users.index');
    })->name('users.index');

    Route::get('/profile', function(){
        return view('profile.index');
    })->name('profile.index');

    Route::get('/programs', function () {
            if (!auth()->user()->canManageFormations()) {
                abort(403);
            }
            return view('programs.index');
    })->name('programs.index');
    Route::get('/levels', function () {
        if (!auth()->user()->canManageFormations()) {
            abort(403);
        }
        return view('levels.index');
    })->name('levels.index');
    Route::get('/courses', function () {
        if (!auth()->user()->canManageFormations()) {
            abort(403);
        }
        return view('courses.index');
    })->name('courses.index');
    Route::get('/courses/assignment', function () {
        if (!auth()->user()->canManageFormations()) {
            abort(403);
        }
        return view('courses.assignment');
    })->name('courses.assignment');
    Route::get('/settings/academic-years', function () {
        if (!auth()->user()->canManageFormations()) {
            abort(403);
        }
        return view('settings.academic-years');
    })->name('settings.academic-years');
    Route::get('/registrations', function () {
        if ( !auth()->user()->canManagerScolarite()) {
            abort(403);
        }
        return view('registrations.index');
    })->name('registrations.index');
    Route::get('/notifications', function () {
        if(!auth()->user()->canManageUsers()) return abort(403);
        return view('notifications.index');
    })->name('notifications.index');
    Route::get('/payments', function () {
        if ( !auth()->user()->canManagerScolarite()) return abort(403);
        return view('payments.index');
    })->name('payments.index');
    Route::get('/students', function () {
        if (!auth()->user()->canManageFormations()) {
            abort(403);
        }
        return view('students.index');
    })->name('students.index');
    Route::get('/grades', function () {
        if (!auth()->user()->canManageNote()) {
            abort(403);
        }
        return view('grades.index');
    })->name('grades.index');
    Route::get('/deliberation/pv', function () {
        if (!auth()->user()->canManageFormations()) {
            abort(403);
        }
        return view('deliberation.pv');
    })->name('deliberation.pv');

    // Relevé de notes
    Route::get('/grades/transcript', function () {
        if (!auth()->user()->canManageFormations()) {
            abort(403);
        }
        return view('grades.transcript');
    })->name('grades.transcript');
    Route::get('/schedules', function () {
        if (!auth()->user()->canManageFormations()) {
            abort(403);
        }
        return view('schedules.index');
    })->name('schedules.index');
    Route::get('/promotion', function () {
        if (!auth()->user()->canManageFormations()) {
            abort(403);
        }
        return view('promotion.index');
    })->name('promotion.index');









    // Routes à venir
    Route::view('/users', 'users.index')->name('users.index');
    Route::view('/settings/centre', 'settings.centre')->name('settings.centre');
    Route::view('/settings/licence', 'settings.licence')->name('settings.licence');
    Route::view('/sync/manager', 'sync.manager')->name('sync.manager');
    Route::view('/students', 'students.index')->name('students.index');
    Route::view('/programs', 'programs.index')->name('programs.index');
});
