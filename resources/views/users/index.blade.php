@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Gestion des utilisateurs</h1>
    <p class="text-slate-500">Gérez les comptes utilisateurs de votre centre</p>
</div>

@livewire('users.user-manager')
@endsection
