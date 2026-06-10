<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // === STOCKER LES INFOS DU CENTRE EN SESSION ===
            $school = School::first();
            Session::put('school_name', $school?->name ?? 'ShelbyCampus');
            Session::put('school_primary_color', $school?->primary_color ?? '#2563EB');
            Session::put('school_secondary_color', $school?->secondary_color ?? '#7C3AED');
            Session::put('school_logo', $school?->logo ?? null);
            Session::put('school_address', $school?->address ?? '');
            Session::put('school_phone', $school?->phone ?? '');
            Session::put('school_email', $school?->email ?? '');
            Session::put('school_footer_text', $school?->footer_text ?? '');

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        // Nettoyer les variables de session du centre
        $request->session()->forget([
            'school_name', 'school_primary_color', 'school_secondary_color',
            'school_logo', 'school_address', 'school_phone', 'school_email',
            'school_footer_text'
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
