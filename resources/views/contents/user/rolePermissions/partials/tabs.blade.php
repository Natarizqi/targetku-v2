@php
    $steps = [
        [
            'number' => 1,
            'key' => 'route-permission',
            'label' => 'Route Permission',
            'route' => 'route-permission.index',
            'hint' => 'Langkah 1: Daftarkan named route Laravel yang perlu diproteksi middleware hak akses.',
            'next_label' => 'Lanjut ke Langkah 2: Grup Permission',
            'next_route' => 'grup-permission.index',
        ],
        [
            'number' => 2,
            'key' => 'grup-permission',
            'label' => 'Grup Permission',
            'route' => 'grup-permission.index',
            'hint' => 'Langkah 2: Kelompokkan izin per modul agar matriks permission pada Role rapi & mudah dicari.',
            'next_label' => 'Lanjut ke Langkah 3: Permission',
            'next_route' => 'permission.index',
        ],
        [
            'number' => 3,
            'key' => 'permission',
            'label' => 'Permission',
            'route' => 'permission.index',
            'hint' => 'Langkah 3: Buat nama permission dalam grupnya, lalu klik Kelola Route untuk menautkan route dari Langkah 1.',
            'next_label' => 'Lanjut ke Langkah 4: Role',
            'next_route' => 'role.index',
        ],
        [
            'number' => 4,
            'key' => 'role',
            'label' => 'Role',
            'route' => 'role.index',
            'hint' => 'Langkah 4: Buat Role lalu klik Atur Permission untuk mencentang izin dari Langkah 3 (langsung aktif tanpa logout).',
            'next_label' => 'Terapkan Role ke Data User',
            'next_route' => 'user.index',
        ],
    ];

    $activeKey = $activeTab ?? 'role';
    $activeStep = collect($steps)->firstWhere('key', $activeKey) ?? $steps[3];
@endphp

<div class="kt-card mb-5">
    <div class="kt-card-content p-3 sm:p-4 flex flex-col gap-3">
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            @foreach($steps as $idx => $step)
                @php $isActive = $step['key'] === $activeKey; @endphp
                <a href="{{ route($step['route']) }}"
                   class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors {{ $isActive ? 'bg-primary text-primary-foreground shadow-xs' : 'text-secondary-foreground hover:bg-accent hover:text-foreground' }}">
                    <span class="inline-flex items-center justify-center size-5 rounded-full text-[11px] font-semibold {{ $isActive ? 'bg-primary-foreground/20 text-primary-foreground' : 'bg-muted text-secondary-foreground' }}">
                        {{ $step['number'] }}
                    </span>
                    <span>{{ $step['label'] }}</span>
                </a>
                @if($idx < count($steps) - 1)
                    <i class="ki-filled ki-right text-[11px] text-muted-foreground hidden md:inline-block"></i>
                @endif
            @endforeach
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 pt-2.5 border-t border-border text-xs">
            <div class="flex items-center gap-2 text-secondary-foreground">
                <i class="ki-filled ki-information-2 text-sm text-primary shrink-0"></i>
                <span>{{ $activeStep['hint'] }}</span>
            </div>
            <a href="{{ route($activeStep['next_route']) }}" class="inline-flex items-center gap-1 font-medium text-primary hover:underline shrink-0">
                <span>{{ $activeStep['next_label'] }}</span>
                <i class="ki-filled ki-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</div>
