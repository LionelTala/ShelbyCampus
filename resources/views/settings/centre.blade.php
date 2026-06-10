@extends('layouts.app')

@section('title', 'Informations du centre')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Informations du centre</h1>
    <p class="text-slate-500">Personnalisez l'apparence et les informations de votre centre de formation.</p>
</div>

@livewire('settings.centre-manager')
@endsection
