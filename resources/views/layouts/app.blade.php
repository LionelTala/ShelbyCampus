<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShelbyCampus')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    @php
        $primaryColor = getSchoolPrimaryColor();
        $secondaryColor = getSchoolSecondaryColor();
    @endphp

    <style>
        /* ─────────────────────────────────────────────
           BASE
        ───────────────────────────────────────────── */
        html, body {
            overflow: hidden; /* Empêche le scroll global */
            height: 100%;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        body {
            background: #f9fafb;
            overflow: hidden;
            position: fixed;
        }

        button, a, label, [role="button"] {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        /* ─────────────────────────────────────────────
           LAYOUT PRINCIPAL - hauteur fixe
        ───────────────────────────────────────────── */
        .app-layout {
            display: flex;
            height: 100vh;
            height: 100%;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        /* ─────────────────────────────────────────────
           SIDEBAR - scroll indépendant
        ───────────────────────────────────────────── */
        .sidebar-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 0;
            z-index: 1000;
            overflow: hidden;
            transition: width 0s;
        }

        .sidebar-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0);
            transition: background 0.28s ease;
            cursor: pointer;
            pointer-events: none;
        }

        .sidebar-panel {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 280px;
            max-width: 85vw;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            transform: translateX(-100%);
            transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
        }

        .sidebar-wrapper.is-open {
            width: 100%;
        }
        .sidebar-wrapper.is-open .sidebar-overlay {
            background: rgba(15, 23, 42, 0.55);
            pointer-events: auto;
        }
        .sidebar-wrapper.is-open .sidebar-panel {
            transform: translateX(0);
        }

        /* Desktop : sidebar dans le flux avec scroll indépendant */
        @media (min-width: 1024px) {
            .sidebar-wrapper {
                position: relative !important;
                width: 280px !important;
                height: 100% !important;
                overflow: visible !important;
                z-index: auto !important;
                flex-shrink: 0;
            }
            .sidebar-overlay {
                display: none !important;
            }
            .sidebar-panel {
                position: relative !important;
                top: 0 !important;
                left: 0 !important;
                height: 100% !important;
                transform: none !important;
                transition: none !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
            }
            .hamburger-btn { display: none !important; }
        }

        /* ─────────────────────────────────────────────
           CONTENU PRINCIPAL - scroll indépendant
        ───────────────────────────────────────────── */
        .main-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        /* Zone de contenu scrollable indépendamment */
        .main-content {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 16px 12px;
            box-sizing: border-box;
        }

        /* Pour les petits écrans */
        @media (min-width: 640px) {
            .main-content {
                padding: 24px 20px;
            }
        }

        /* Custom scrollbar pour le contenu principal */
        .main-content::-webkit-scrollbar {
            width: 8px;
        }

        .main-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .main-content::-webkit-scrollbar-thumb {
            background: {{ $primaryColor }};
            border-radius: 4px;
        }

        .main-content::-webkit-scrollbar-thumb:hover {
            background: {{ $secondaryColor }};
        }

        /* Custom scrollbar pour la sidebar */
        .sidebar-panel::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-panel::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .sidebar-panel::-webkit-scrollbar-thumb {
            background: {{ $primaryColor }}80;
            border-radius: 3px;
        }

        .sidebar-panel::-webkit-scrollbar-thumb:hover {
            background: {{ $primaryColor }};
        }

        /* ─────────────────────────────────────────────
           NAVBAR — fixe en haut
        ───────────────────────────────────────────── */
        .top-navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            display: flex;
            flex-direction: row;
            align-items: center;
            height: 56px;
            padding: 0 12px;
            gap: 6px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            flex-shrink: 0;
        }

        .top-navbar .nav-left   { display: flex; align-items: center; flex-shrink: 0; }
        .top-navbar .nav-center { display: flex; align-items: center; flex: 1; min-width: 0; padding: 0 6px; }
        .top-navbar .nav-right  { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }

        .nav-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            border: none;
            background: transparent;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            transition: background 0.15s ease;
        }
        .nav-btn:hover, .nav-btn:active { background: #f1f5f9; }

        .logo-gradient {
            font-weight: 700;
            background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }});
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .avatar-gradient {
            background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }});
        }

        /* Footer fixe en bas */
        .app-footer {
            text-align: center;
            padding: 12px;
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
            flex-shrink: 0;
            background: white;
        }

        /* ─────────────────────────────────────────────
           DROPDOWNS
        ───────────────────────────────────────────── */
        .dd-wrap {
            position: relative;
        }

        .dd-menu {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            min-width: 200px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            z-index: 500;
            padding: 6px;
            max-width: calc(100vw - 1rem);
        }

        .dd-wrap.dd-open .dd-menu {
            display: block;
        }

        .dd-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 14px;
            color: #334155;
            cursor: pointer;
            transition: background 0.15s;
            white-space: nowrap;
            text-decoration: none;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            -webkit-tap-highlight-color: transparent;
        }
        .dd-item:hover, .dd-item:active { background: #f8fafc; }
        .dd-item.danger { color: #dc2626; }
        .dd-item.danger:hover { background: #fef2f2; }
        .dd-item i { width: 16px; text-align: center; }

        .dd-divider {
            height: 1px;
            background: #f1f5f9;
            margin: 4px 0;
        }

        /* ─────────────────────────────────────────────
           BODY LOCK
        ───────────────────────────────────────────── */
        body.sidebar-is-open {
            overflow: hidden !important;
            position: fixed;
            width: 100%;
        }

        /* Mobile optimizations */
        @media (max-width: 640px) {
            .main-content {
                padding: 12px;
            }
        }
    </style>
</head>
<body>

<div class="app-layout">

    {{-- SIDEBAR --}}
    <div class="sidebar-wrapper" id="sidebarWrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <div class="sidebar-panel" id="sidebarPanel">
            @include('layouts.sidebar')
        </div>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="main-wrapper">

        {{-- NAVBAR --}}
        <header class="top-navbar">

            <div class="nav-left hamburger-btn">
                <button class="nav-btn" id="menuOpenBtn" aria-label="Ouvrir le menu">
                    <i class="fas fa-bars" style="color: {{ $primaryColor }}; font-size:18px"></i>
                </button>
            </div>

            <div class="nav-center">
                <a href="{{ route('dashboard') }}"
                   style="display:flex;align-items:center;gap:8px;text-decoration:none;min-width:0">
                    <i class="fas fa-graduation-cap" style="color: {{ $primaryColor }}; font-size:20px;flex-shrink:0"></i>
                    <span class="logo-gradient hidden sm:inline" style="font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        ShelbyCampus
                    </span>
                </a>
            </div>

            <div class="nav-right">
                <div class="dd-wrap" id="dd-notif">
                    @livewire('notifications.notification-center', ['mode' => 'dropdown'])
                </div>

                <div class="dd-wrap" id="dd-year">
                    <button class="nav-btn dd-trigger" data-dd="dd-year" aria-label="Année académique">
                        <i class="fas fa-calendar-alt" style="color: {{ $primaryColor }}; font-size:16px"></i>
                    </button>
                    <div class="dd-menu">
                        @php
                            $years = App\Models\AcademicYear::where('is_active', true)
                                ->orderBy('start_date', 'desc')->get();
                        @endphp
                        @foreach($years as $year)
                            <a href="#" class="dd-item {{ $currentAcademicYear?->id == $year->id ? 'active' : '' }}"
                               style="{{ $currentAcademicYear?->id == $year->id ? 'color: ' . $primaryColor . ';' : '' }}">
                                <span style="flex:1">{{ $year->name }}</span>
                                @if($currentAcademicYear?->id == $year->id)
                                    <i class="fas fa-check" style="color: {{ $primaryColor }}; font-size:12px"></i>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="dd-wrap" id="dd-user">
                    <button class="nav-btn dd-trigger" data-dd="dd-user" aria-label="Mon compte">
                        <div class="avatar-gradient" style="width:32px;height:32px;border-radius:50%;
                                    display:flex;align-items:center;justify-content:center;
                                    color:white;box-shadow:0 2px 6px rgba(0,0,0,0.15)">
                            <i class="fas fa-user" style="font-size:12px"></i>
                        </div>
                    </button>
                    <div class="dd-menu" style="min-width:210px">
                        <a href="{{ route('profile.index') }}" class="dd-item">
                            <i class="fas fa-user-circle" style="color: {{ $primaryColor }}"></i>
                            Mon profil
                        </a>
                        <div class="dd-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dd-item danger">
                                <i class="fas fa-sign-out-alt"></i>
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </header>

        {{-- Contenu page SCROLLABLE INDÉPENDAMMENT --}}
        <main class="main-content">
            @yield('content')
        </main>

        <footer class="app-footer">
            &copy; {{ date('Y') }} ShelbyCampus — Version 1.0
        </footer>

    </div>{{-- /main-wrapper --}}
</div>{{-- /app-layout --}}

@livewireScripts

<script>
(function () {
    'use strict';

    var sidebarWrapper = document.getElementById('sidebarWrapper');
    var sidebarOverlay = document.getElementById('sidebarOverlay');
    var menuOpenBtn    = document.getElementById('menuOpenBtn');
    var body           = document.body;

    function openSidebar() {
        sidebarWrapper.classList.add('is-open');
        body.classList.add('sidebar-is-open');
    }

    function closeSidebar() {
        sidebarWrapper.classList.remove('is-open');
        body.classList.remove('sidebar-is-open');
    }

    function isDesktop() {
        return window.innerWidth >= 1024;
    }

    if (menuOpenBtn) {
        menuOpenBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            openSidebar();
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
        sidebarOverlay.addEventListener('touchstart', closeSidebar, { passive: true });
    }

    document.addEventListener('click', function (e) {
        var closeBtn = e.target.closest('[data-close-sidebar]');
        if (closeBtn) { e.preventDefault(); closeSidebar(); }
    });

    document.addEventListener('click', function (e) {
        var closeBtn = e.target.closest('#sidebarCloseBtn');
        if (closeBtn) { e.preventDefault(); closeSidebar(); }
    });

    document.addEventListener('click', function (e) {
        if (isDesktop()) return;
        var link = e.target.closest('.sidebar-panel a');
        if (link) {
            setTimeout(closeSidebar, 80);
        }
    });

    window.addEventListener('resize', function () {
        if (isDesktop()) closeSidebar();
    });

    function closeAllDropdowns(except) {
        var all = document.querySelectorAll('.dd-wrap.dd-open');
        all.forEach(function (dd) {
            if (dd !== except) dd.classList.remove('dd-open');
        });
    }

    function toggleDropdown(ddId) {
        var wrap = document.getElementById(ddId);
        if (!wrap) return;
        var isOpen = wrap.classList.contains('dd-open');
        closeAllDropdowns(null);
        if (!isOpen) wrap.classList.add('dd-open');
    }

    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('.dd-trigger');
        if (trigger) {
            e.stopPropagation();
            var ddId = trigger.getAttribute('data-dd');
            toggleDropdown(ddId);
            return;
        }
        if (!e.target.closest('.dd-wrap')) {
            closeAllDropdowns(null);
        }
    });

    if (!isDesktop()) {
        closeSidebar();
    }

})();
</script>

</body>
</html>
