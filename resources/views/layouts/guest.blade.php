<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'ShelbyCampus - Gestion de centres de formation')</title>

    <!-- Assets locaux (Tailwind + DaisyUI + Font Awesome + Google Fonts) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="min-h-screen font-sans">

    @yield('content')

    @livewireScripts

    <script>
        // Animation du header au scroll
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (header) {
                if (window.scrollY > 50) {
                    header.classList.add('shadow-md', 'bg-white/95', 'backdrop-blur-sm');
                    header.classList.remove('bg-transparent');
                } else {
                    header.classList.remove('shadow-md', 'bg-white/95', 'backdrop-blur-sm');
                    header.classList.add('bg-transparent');
                }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
