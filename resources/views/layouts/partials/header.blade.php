@php
    $authUser = auth()->user();
    $logoMobile = !empty($globalLabel['logo_mobile'])
        ? 'data:image/png;base64,' . $globalLabel['logo_mobile']
        : ($globalLabel['default_logo_mobile'] ?? asset('assets/media/logos/logo-jaya-institute.png'));
    $avatarUrl = !empty($globalLabel['ava_user'])
        ? $globalLabel['ava_user']
        : ($globalLabel['default_ava_user'] ?? asset('assets/media/avatars/avatar.png'));
    $initials = collect(explode(' ', trim($authUser->name ?? 'U')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<header class="kt-header fixed top-0 z-10 start-0 end-0 flex items-stretch shrink-0 bg-background border-b border-border"
        data-kt-sticky="true"
        data-kt-sticky-class="border-b border-border"
        data-kt-sticky-name="header"
        id="header">
    <div class="kt-container-fixed flex justify-between items-center gap-4" id="headerContainer">
        <div class="flex items-center gap-3 min-w-0">
            <div class="flex items-center gap-2 lg:hidden -ms-1">
                <button type="button" class="kt-btn kt-btn-icon kt-btn-ghost" data-kt-drawer-toggle="#sidebar" aria-label="Buka navigasi">
                    <i class="ki-filled ki-menu text-lg"></i>
                </button>
                <a class="shrink-0" href="{{ route('home.index') }}">
                    <img class="h-[26px] w-auto object-contain" src="{{ $logoMobile }}" alt="{{ config('app.name', 'TargetKu') }}" />
                </a>
            </div>

            <div class="hidden sm:flex items-center gap-2 text-sm text-secondary-foreground min-w-0">
                <a href="{{ route('home.index') }}" class="hover:text-foreground transition-colors">
                    {{ config('app.name', 'TargetKu') }}
                </a>
                @hasSection('breadcrumb')
                    <i class="ki-filled ki-right text-[10px] text-muted-foreground"></i>
                    @yield('breadcrumb')
                @else
                    <i class="ki-filled ki-right text-[10px] text-muted-foreground"></i>
                    <span class="font-medium text-foreground truncate">@yield('title', 'Dashboard')</span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            {{-- Theme Switcher --}}
            <div class="kt-menu" data-kt-menu="true">
                <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                    <button type="button" class="kt-menu-toggle kt-btn kt-btn-icon kt-btn-ghost size-9 rounded-lg cursor-pointer" aria-label="Ubah tema">
                        <span class="inline-flex dark:hidden"><i class="ki-filled ki-sun text-lg"></i></span>
                        <span class="hidden dark:inline-flex"><i class="ki-filled ki-moon text-lg"></i></span>
                    </button>
                    <div class="kt-menu-dropdown kt-menu-default w-40 py-2">
                        <div class="kt-menu-item">
                            <button type="button" class="kt-menu-link w-full text-left" data-app-theme="light">
                                <span class="kt-menu-icon"><i class="ki-filled ki-sun"></i></span>
                                <span class="kt-menu-title">Terang</span>
                            </button>
                        </div>
                        <div class="kt-menu-item">
                            <button type="button" class="kt-menu-link w-full text-left" data-app-theme="dark">
                                <span class="kt-menu-icon"><i class="ki-filled ki-moon"></i></span>
                                <span class="kt-menu-title">Gelap</span>
                            </button>
                        </div>
                        <div class="kt-menu-item">
                            <button type="button" class="kt-menu-link w-full text-left" data-app-theme="system">
                                <span class="kt-menu-icon"><i class="ki-filled ki-screen"></i></span>
                                <span class="kt-menu-title">Sistem</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- User Dropdown --}}
            @if($authUser)
                <div class="kt-menu" data-kt-menu="true">
                    <div class="kt-menu-item" data-kt-menu-item-offset="0, 10px" data-kt-menu-item-placement="bottom-end" data-kt-menu-item-toggle="dropdown" data-kt-menu-item-trigger="click">
                        <button type="button" class="kt-menu-toggle flex items-center gap-2.5 rounded-lg px-2 py-1.5 hover:bg-accent/60 transition-colors cursor-pointer">
                            <span class="size-8 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-semibold shrink-0">
                                {{ $initials ?: 'U' }}
                            </span>
                            <span class="hidden md:flex flex-col text-left leading-tight max-w-[160px]">
                                <span class="text-sm font-medium text-foreground truncate">{{ $authUser->name }}</span>
                                <span class="text-xs text-muted-foreground truncate">{{ $authUser->username }}</span>
                            </span>
                            <i class="ki-filled ki-down text-[11px] text-muted-foreground hidden md:inline-block"></i>
                        </button>

                        <div class="kt-menu-dropdown kt-menu-default w-60 py-2">
                            <div class="px-4 py-2.5 border-b border-border mb-1">
                                <div class="text-sm font-medium text-foreground truncate">{{ $authUser->name }}</div>
                                <div class="text-xs text-muted-foreground truncate">{{ $authUser->email ?? $authUser->username }}</div>
                            </div>

                            @if(Route::has('setting-profil.index'))
                                <div class="kt-menu-item">
                                    <a class="kt-menu-link" href="{{ route('setting-profil.index') }}">
                                        <span class="kt-menu-icon"><i class="ki-filled ki-profile-circle"></i></span>
                                        <span class="kt-menu-title">Pengaturan Profil</span>
                                    </a>
                                </div>
                            @endif

                            @if(Route::has('ganti-password.index'))
                                <div class="kt-menu-item">
                                    <a class="kt-menu-link" href="{{ route('ganti-password.index') }}">
                                        <span class="kt-menu-icon"><i class="ki-filled ki-lock"></i></span>
                                        <span class="kt-menu-title">Ganti Password</span>
                                    </a>
                                </div>
                            @endif

                            <div class="border-t border-border my-1.5"></div>

                            <div class="px-3 py-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="kt-btn kt-btn-outline kt-btn-sm w-full justify-center">
                                        <i class="ki-filled ki-exit-right text-sm"></i>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</header>
