@extends('layouts.app')

@section('title', 'Centre de notifications')

@section('content')
@livewire('notifications.notification-center', ['mode' => 'full'])
@endsection
