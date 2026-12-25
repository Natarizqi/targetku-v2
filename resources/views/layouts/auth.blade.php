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
    <title>@yield('title', 'Masuk') — {{ config('app.name', 'TargetKu') }}</title>
    <link rel="shortcut icon" href="{{ $faviconUrl }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <link href="{{ asset('assets/metronic/vendors/keenicons/styles.bundle.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/metronic/css/styles.css') }}" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="antialiased flex h-full text-base text-foreground bg-background">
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

    <div class="grid lg:grid-cols-2 grow min-h-screen w-full">
        <div class="flex flex-col justify-center items-center p-6 sm:p-10 order-2 lg:order-1">
            <div class="w-full max-w-[440px]">
                <div class="mb-6 flex items-center justify-between">
                    <a href="{{ route('landing.index') }}" class="inline-flex items-center gap-2.5">
                        <img src="{{ $logoUrl }}" alt="{{ config('app.name', 'TargetKu') }}" class="h-10 w-auto object-contain" />
                        <span class="text-base font-semibold tracking-tight text-mono">{{ config('app.name', 'TargetKu') }}</span>
                    </a>
                    <a href="{{ route('landing.index') }}" class="text-xs font-medium text-secondary-foreground hover:text-foreground transition-colors">
                        Kembali ke Beranda
                    </a>
                </div>

                @yield('content')
            </div>
        </div>

        <div class="hidden lg:flex flex-col justify-between p-12 xl:p-16 m-5 rounded-xl bg-[#283860] text-white border border-[#1E2B4B] order-1 lg:order-2">
            <div>
                <div class="w-10 h-1 rounded-full bg-[#F5B818] mb-8"></div>
                <div class="inline-flex items-center gap-3 mb-8 px-3.5 py-2 rounded-lg bg-white/95">
                    <img src="{{ $logoUrl }}" alt="{{ config('app.name', 'TargetKu') }}" class="h-9 w-auto object-contain" />
                </div>
                <h2 class="text-2xl font-medium text-white leading-snug max-w-md">
                    @yield('auth_aside_title', 'Pantau program kerja, KPI, dan realisasi anggaran dalam satu ruang kerja terstruktur')
                </h2>
                <p class="mt-3 text-sm text-white/75 leading-relaxed max-w-md">
                    @yield('auth_aside_description', 'Dirancang untuk instansi dan tim manajemen agar target kinerja, progres pekerjaan, dan dokumen pendukung selalu terukur.')
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-8 border-t border-white/15">
                <div class="p-4 rounded-lg bg-white/8 border border-white/12">
                    <div class="text-xs text-[#F5B818] font-medium">Modul Terintegrasi</div>
                    <div class="mt-1 text-base font-medium text-white">Program Kerja &amp; KPI</div>
                </div>
                <div class="p-4 rounded-lg bg-white/8 border border-white/12">
                    <div class="text-xs text-[#F5B818] font-medium">Pelaporan</div>
                    <div class="mt-1 text-base font-medium text-white">Monev, Excel &amp; PDF</div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.toast')

    <script src="{{ asset('assets/metronic/vendors/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/metronic/js/core.bundle.js') }}"></script>
    <script src="{{ asset('assets/metronic/vendors/ktui/ktui.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
