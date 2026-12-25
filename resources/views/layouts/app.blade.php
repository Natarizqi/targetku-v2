@php
    $faviconUrl = !empty($globalLabel['favicon'])
        ? 'data:image/png;base64,' . $globalLabel['favicon']
        : ($globalLabel['default_favicon'] ?? asset('assets/media/logos/favicon_io/favicon.png'));
@endphp
<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'TargetKu') }}</title>
    <link rel="shortcut icon" href="{{ $faviconUrl }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <link href="{{ asset('assets/metronic/vendors/apexcharts/apexcharts.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/metronic/vendors/keenicons/styles.bundle.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/metronic/css/styles.css') }}" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
</head>
<body class="antialiased flex h-full text-base text-foreground bg-background demo1 kt-sidebar-fixed kt-header-fixed">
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

    <div class="flex grow min-w-0 w-full">
        @include('layouts.partials.sidebar')

        <div class="kt-wrapper flex grow flex-col min-w-0">
            @include('layouts.partials.header')

            <main class="grow pt-5 pb-8" id="content" role="main">
                <div class="kt-container-fixed">
                    @yield('content')
                </div>
            </main>

            @include('layouts.partials.footer')
        </div>
    </div>

    @include('layouts.partials.toast')
    @stack('modals')

    @routes
    <script src="{{ asset('assets/metronic/vendors/jquery/jquery.min.js') }}"></script>
    <script>
        if (window.jQuery) {
            const _csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            window.jQuery.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': _csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
        }
    </script>
    <script src="{{ asset('assets/metronic/vendors/datatables-net/dataTables.min.js') }}"></script>
    <script>
        if (window.DataTable && window.jQuery) {
            const _dtCsrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            Object.assign(window.DataTable.defaults, {
                processing: true,
                serverSide: true,
                autoWidth: false,
                language: {
                    processing: 'Memuat data...',
                    search: '',
                    searchPlaceholder: 'Cari data...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data tersedia',
                    paginate: { first: 'Awal', last: 'Akhir', next: '›', previous: '‹' }
                }
            });
            const _origDT = window.jQuery.fn.DataTable;
            window.jQuery.fn.DataTable = function (opts) {
                if (opts && typeof opts === 'object') {
                    if (typeof opts.ajax === 'string') {
                        opts.ajax = { url: opts.ajax, headers: { 'X-CSRF-TOKEN': _dtCsrf } };
                    } else if (opts.ajax && typeof opts.ajax === 'object') {
                        opts.ajax.headers = Object.assign({ 'X-CSRF-TOKEN': _dtCsrf }, opts.ajax.headers || {});
                    }
                }
                return _origDT.apply(this, arguments);
            };
            Object.assign(window.jQuery.fn.DataTable, _origDT);
        }
    </script>
    <script src="{{ asset('assets/metronic/js/core.bundle.js') }}"></script>
    <script>
        if (window.KTMenu && !window.KTMenu.__handlersBound) {
            const _origSetupHandlers = window.KTMenu.setupHandlers.bind(window.KTMenu);
            window.KTMenu.setupHandlers = function () {
                if (window.KTMenu.__handlersBound) return;
                window.KTMenu.__handlersBound = true;
                return _origSetupHandlers();
            };
        }
    </script>
    <script src="{{ asset('assets/metronic/vendors/ktui/ktui.min.js') }}"></script>
    <script src="{{ asset('assets/metronic/vendors/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/metronic/js/layouts/demo1.js') }}"></script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
