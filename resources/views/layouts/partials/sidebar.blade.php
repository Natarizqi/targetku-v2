@php
    $logoLong = !empty($globalLabel['logo_menu_manajemen'])
        ? 'data:image/png;base64,' . $globalLabel['logo_menu_manajemen']
        : ($globalLabel['default_logo_menu_manajemen'] ?? asset('assets/media/logos/long-logo.png'));

    $logoSmall = !empty($globalLabel['logo_mobile'])
        ? 'data:image/png;base64,' . $globalLabel['logo_mobile']
        : ($globalLabel['default_logo_mobile'] ?? asset('assets/media/logos/logo-jaya-institute.png'));
@endphp

<div class="kt-sidebar bg-background border-e border-e-border fixed top-0 bottom-0 z-20 hidden lg:flex flex-col items-stretch shrink-0 [--kt-drawer-enable:true] lg:[--kt-drawer-enable:false]"
     data-kt-drawer="true"
     data-kt-drawer-class="kt-drawer kt-drawer-start top-0 bottom-0"
     id="sidebar">
    <div class="kt-sidebar-header hidden lg:flex items-center relative justify-between px-3 lg:px-6 shrink-0" id="sidebar_header">
        <div class="kt-sidebar-logo min-w-0">
            <a class="flex items-center gap-2.5" href="{{ route('home.index') }}">
                <img class="default-logo h-[32px] w-auto object-contain" src="{{ $logoLong }}" alt="{{ config('app.name', 'TargetKu') }}" />
                <span class="default-logo text-base font-semibold tracking-tight text-mono">{{ config('app.name', 'TargetKu') }}</span>
                <img class="small-logo h-[28px] w-[28px] object-contain" src="{{ $logoSmall }}" alt="{{ config('app.name', 'TargetKu') }}" />
            </a>
        </div>
        <button type="button"
                class="kt-btn kt-btn-outline kt-btn-icon size-[30px] absolute start-full top-2/4 z-40 -translate-x-2/4 -translate-y-2/4 rtl:translate-x-2/4"
                data-kt-toggle="body"
                data-kt-toggle-class="kt-sidebar-collapse"
                id="sidebar_toggle"
                aria-label="Toggle sidebar">
            <i class="ki-filled ki-black-left-line kt-toggle-active:rotate-180 transition-transform duration-200"></i>
        </button>
    </div>

    <div class="kt-sidebar-content flex grow shrink-0 py-5 pe-2" id="sidebar_content">
        <div class="kt-scrollable-y-hover grow shrink-0 flex ps-2 lg:ps-5 pe-1 lg:pe-3"
             data-kt-scrollable="true"
             data-kt-scrollable-dependencies="#sidebar_header"
             data-kt-scrollable-height="auto"
             data-kt-scrollable-offset="0px"
             data-kt-scrollable-wrappers="#sidebar_content"
             id="sidebar_scrollable">
            <div class="kt-menu flex flex-col grow gap-1"
                 data-kt-menu="true"
                 data-kt-menu-accordion-expand-all="false"
                 id="sidebar_menu">

                <div class="kt-menu-item {{ request()->routeIs('home.index') ? 'active' : '' }}">
                    <a class="kt-menu-link flex items-center grow border border-transparent gap-[10px] ps-[10px] pe-[10px] py-[8px] rounded-lg kt-menu-item-active:bg-accent/70 hover:bg-accent/60"
                       href="{{ route('home.index') }}" tabindex="0">
                        <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                            <i class="ki-filled ki-element-11 text-lg"></i>
                        </span>
                        <span class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-active:text-primary kt-menu-link-hover:!text-primary">
                            Dashboard
                        </span>
                    </a>
                </div>

                @if(!empty($menu) && $menu->isNotEmpty())
                    @foreach($menu as $item)
                        @include('layouts.partials.sidebar-menu-item', ['item' => $item, 'level' => 0])
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
