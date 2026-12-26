@php
    $faviconUrl = !empty($globalLabel['Favicon'])
        ? 'data:image/png;base64,' . $globalLabel['Favicon']
        : ($globalLabel['defaultFavicon'] ?? asset('assets/media/logos/favicon_io/favicon.png'));

    $logoUrl = !empty($globalLabel['LogoLoginPage'])
        ? 'data:image/png;base64,' . $globalLabel['LogoLoginPage']
        : ($globalLabel['defaultLogoLoginPage'] ?? asset('assets/media/logos/long-logo.png'));
@endphp
<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', config('app.name', 'TargetKu')) — Manajemen Program Kerja &amp; KPI</title>
    <link rel="shortcut icon" href="{{ $faviconUrl }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <link href="{{ asset('assets/metronic/vendors/keenicons/styles.bundle.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/metronic/css/styles.css') }}" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="antialiased flex flex-col min-h-screen text-base text-foreground bg-background">
    <script>
        (function () {
            const defaultThemeMode = 'light';
            let themeMode = localStorage.getItem('kt-theme')
                || document.documentElement.getAttribute('data-kt-theme-mode')
                || defaultThemeMode;

            if (themeMode === 'system') {
                themeMode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            document.documentElement.classList.add(themeMode);
        })();
    </script>

    <header class="sticky top-0 z-20 border-b border-border bg-background/95 backdrop-blur">
        <div class="kt-container-fixed flex items-center justify-between h-16 gap-4">
            <a href="{{ route('landing.index') }}" class="flex items-center gap-2.5 shrink-0">
                <img src="{{ $logoUrl }}" alt="{{ config('app.name', 'TargetKu') }}" class="h-10 w-auto object-contain" />
                <span class="text-base font-semibold tracking-tight text-mono">{{ config('app.name', 'TargetKu') }}</span>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm text-secondary-foreground">
                <a href="#fitur" class="hover:text-foreground transition-colors">Fitur</a>
                <a href="#alur" class="hover:text-foreground transition-colors">Alur Kerja</a>
                <a href="#modul" class="hover:text-foreground transition-colors">Modul</a>
            </nav>

            <div class="flex items-center gap-3 shrink-0">
                @auth
                    <a href="{{ route('home.index') }}" class="kt-btn kt-btn-primary kt-btn-sm">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-secondary-foreground hover:text-foreground transition-colors px-2 py-1.5">
                        Masuk
                    </a>
                    <a href="{{ route('registrasi.form') }}" class="kt-btn kt-btn-primary kt-btn-sm">
                        Daftar Instansi
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="grow">
        @yield('content')
    </main>

    <footer class="border-t border-border bg-background">
        <div class="kt-container-fixed py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-secondary-foreground">
            <div class="flex items-center gap-3">
                <img src="{{ $logoUrl }}" alt="{{ config('app.name', 'TargetKu') }}" class="h-6 w-auto object-contain" />
                <span class="text-xs text-muted-foreground">&copy; {{ date('Y') }} Jaya Institute Indonesia</span>
            </div>
            <div class="flex items-center gap-5 text-xs">
                <a href="{{ route('login') }}" class="hover:text-foreground transition-colors">Masuk</a>
                <a href="{{ route('registrasi.form') }}" class="hover:text-foreground transition-colors">Registrasi Instansi</a>
            </div>
        </div>
    </footer>

    @include('layouts.partials.toast')

    <script src="{{ asset('assets/metronic/vendors/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/metronic/js/core.bundle.js') }}"></script>
    <script src="{{ asset('assets/metronic/vendors/ktui/ktui.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
