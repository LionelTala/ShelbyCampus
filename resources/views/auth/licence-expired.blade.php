@extends('layouts.guest')

@section('title', 'Licence expirée - ShelbyCampus')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-200 p-8 text-center">
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-times-circle text-red-500 text-4xl"></i>
        </div>

        <h1 class="text-2xl font-bold text-slate-800 mb-2">Licence expirée</h1>
        <p class="text-slate-500 mb-6">Votre abonnement a expiré. Veuillez contacter l'administrateur pour renouveler votre licence.</p>

        <a href="{{ route('home') }}" class="inline-block px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Retour à l'accueil
        </a>
    </div>
</div>
@endsection
