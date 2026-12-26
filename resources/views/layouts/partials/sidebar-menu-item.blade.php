@php
    $isSection = (int) ($item->section_menu ?? 0) === 1;
    $children = $item->children ?? collect();
    $hasChildren = $children->isNotEmpty();

    $normalizeUrl = function (?string $url, $param = null): string {
        if (!$url || $url === '#') {
            return '#';
        }
        if (\Illuminate\Support\Facades\Route::has($url)) {
            return $param ? route($url, $param) : route($url);
        }
        return str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')
            ? $url
            : '/' . ltrim($url, '/');
    };

    $checkActive = function ($menuNode) use (&$checkActive, $normalizeUrl): bool {
        $rawUrl = trim((string) ($menuNode->url ?? ''));
        if ($rawUrl !== '' && $rawUrl !== '#') {
            $routeGroups = [
                'role.index' => ['role.*', 'permission.*', 'grup-permission.*', 'route-permission.*'],
                'forum.semua-bahasan' => ['forum.*', 'forum-interaksi.*'],
                'area-kinerja-utama.index' => ['area-kinerja-utama.*', 'nama-kpi.*'],
                'data-kpi.index' => ['data-kpi.*'],
                'list-promosi-produk.index' => ['list-promosi-produk.*', 'promosi-produk.*'],
                'list-premium-bonus.index' => ['list-premium-bonus.*', 'premium-bonus.*'],
                'list-panduan-sistem.index' => ['list-panduan-sistem.*', 'panduan-sistem.*'],
                'setting.paket-subscribe.index' => ['setting.paket-subscribe.*', 'setting.paket-subscribe-manajemen.*'],
                'pengaturan-tampilan.index' => ['pengaturan-tampilan.*', 'setting.pesan-sistem.*', 'setting.term.*'],
            ];

            if (isset($routeGroups[$rawUrl]) && request()->routeIs(...$routeGroups[$rawUrl])) {
                return true;
            }
            if ($rawUrl === 'program-kerja.semua.index'
                && request()->routeIs('program-kerja.*')
                && ! request()->routeIs('program-kerja.laporan*')) {
                return true;
            }
            if (\Illuminate\Support\Facades\Route::has($rawUrl) && request()->routeIs($rawUrl)) {
                return true;
            }
            $resolvedPath = trim(parse_url($normalizeUrl($rawUrl, $menuNode->url_param ?? null), PHP_URL_PATH) ?? '', '/');
            if ($resolvedPath !== '' && (request()->is($resolvedPath) || request()->is($resolvedPath . '/*'))) {
                return true;
            }
        }
        foreach ($menuNode->children ?? [] as $child) {
            if ($checkActive($child)) {
                return true;
            }
        }
        return false;
    };

    $isActive = $checkActive($item);
    $href = $normalizeUrl($item->url ?? '#', $item->url_param ?? null);
@endphp

@if($isSection)
    <div class="kt-menu-item pt-4 pb-1">
        <span class="kt-menu-heading text-xs font-medium text-muted-foreground ps-[10px] pe-[10px]">
            {{ $item->nama_menu }}
        </span>
    </div>
@elseif($hasChildren)
    <div class="kt-menu-item {{ $isActive ? 'here show' : '' }}"
         data-kt-menu-item-toggle="accordion"
         data-kt-menu-item-trigger="click">
        <div class="kt-menu-link flex items-center grow cursor-pointer border border-transparent gap-[10px] ps-[10px] pe-[10px] py-[7px] rounded-lg hover:bg-accent/60"
             tabindex="0">
            @if($level === 0)
                <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                    <x-menu-icon :icon="$item->icon" />
                </span>
            @else
                <span class="kt-menu-bullet flex w-[6px] -start-[3px] relative before:absolute before:top-0 before:size-[6px] before:rounded-full before:-translate-y-1/2 kt-menu-item-active:before:bg-primary"></span>
            @endif
            <span class="kt-menu-title text-sm font-medium text-foreground kt-menu-item-here:text-primary kt-menu-link-hover:!text-primary">
                {{ $item->nama_menu }}
            </span>
            <span class="kt-menu-arrow text-muted-foreground w-[20px] shrink-0 justify-end ms-1 me-[-6px]">
                <span class="inline-flex kt-menu-item-show:hidden">
                    <i class="ki-filled ki-plus text-[11px]"></i>
                </span>
                <span class="hidden kt-menu-item-show:inline-flex">
                    <i class="ki-filled ki-minus text-[11px]"></i>
                </span>
            </span>
        </div>
        <div class="kt-menu-accordion gap-1 ps-[10px] relative before:absolute before:start-[20px] before:top-0 before:bottom-0 before:border-s before:border-border">
            @foreach($children as $child)
                @include('layouts.partials.sidebar-menu-item', ['item' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    </div>
@else
    <div class="kt-menu-item {{ $isActive ? 'active' : '' }}">
        <a class="kt-menu-link border border-transparent items-center grow kt-menu-item-active:bg-accent/70 kt-menu-item-active:rounded-lg hover:bg-accent/60 hover:rounded-lg {{ $level === 0 ? 'gap-[10px] py-[8px]' : 'gap-[14px] py-[7px]' }} ps-[10px] pe-[10px]"
           href="{{ $href }}" tabindex="0">
            @if($level === 0)
                <span class="kt-menu-icon items-start text-muted-foreground w-[20px]">
                    <x-menu-icon :icon="$item->icon" />
                </span>
            @else
                <span class="kt-menu-bullet flex w-[6px] -start-[3px] relative before:absolute before:top-0 before:size-[6px] before:rounded-full before:-translate-y-1/2 kt-menu-item-active:before:bg-primary kt-menu-item-hover:before:bg-primary"></span>
            @endif
            <span class="kt-menu-title {{ $level === 0 ? 'text-sm font-medium' : 'text-2sm font-normal' }} text-foreground kt-menu-item-active:text-primary kt-menu-item-active:font-semibold kt-menu-link-hover:!text-primary">
                {{ $item->nama_menu }}
            </span>
        </a>
    </div>
@endif
