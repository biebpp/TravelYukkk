@props(['isDashboard' => false])

@php
    $isDashboardRoute = $isDashboard || (
        request()->routeIs(['admin.*', 'client.*', 'profile.*', 'dashboard'])
        && !request()->routeIs(['packages', 'packages.*', 'index', 'payment', 'payment.*'])
    );
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TravelYuk') }}</title>
    <link rel="icon" href="{{ asset('logo.svg') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <script>
        (function() {
            try {
                const isDashboard = @json($isDashboardRoute);
                if (!isDashboard) {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.setAttribute('data-theme', 'light');
                    if (document.body) {
                        document.body.classList.remove('dark');
                    }
                    return;
                }

                const userTheme = @json(auth()->check() ? (auth()->user()->theme ?? 'light') : 'light');
                const savedTheme = localStorage.getItem('travelyuk_theme') || userTheme || 'light';
                const isDark = savedTheme === 'dark' || (savedTheme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                if (isDark) {
                    document.documentElement.classList.add('dark');
                    document.documentElement.setAttribute('data-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.setAttribute('data-theme', 'light');
                }
            } catch (e) {}
        })();

        window.setAppTheme = function(theme) {
            localStorage.setItem('travelyuk_theme', theme);
            const isDashboard = @json($isDashboardRoute);

            if (isDashboard) {
                const isDark = theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                if (isDark) {
                    document.documentElement.classList.add('dark');
                    document.documentElement.setAttribute('data-theme', 'dark');
                    if (document.body) document.body.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.setAttribute('data-theme', 'light');
                    if (document.body) document.body.classList.remove('dark');
                }
            }

            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: theme } }));

            @if(auth()->check())
            fetch('{{ route('profile.theme.update') }}', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ theme: theme })
            }).catch(function() {});
            @endif
        };

        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
                const isDashboard = @json($isDashboardRoute);
                if (!isDashboard) return;

                const savedTheme = localStorage.getItem('travelyuk_theme') || 'system';
                if (savedTheme === 'system') {
                    if (e.matches) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                }
            });
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased {{ $isDashboardRoute ? 'text-slate-800 dark:text-slate-100 bg-slate-100 dark:bg-slate-950' : 'text-slate-800 bg-slate-50' }} transition-colors duration-150">
    {{ $slot }}
    @stack('scripts')
</body>
