@php
    $tabs = [
        [
            'key' => 'semua',
            'label' => 'Semua Program Kerja',
            'icon' => 'ki-filled ki-briefcase',
            'route' => 'program-kerja.semua.index',
        ],
        [
            'key' => 'jenis-pekerjaan',
            'label' => 'Master Jenis Pekerjaan',
            'icon' => 'ki-filled ki-tag',
            'route' => 'jenis-pekerjaan.index',
        ],
        [
            'key' => 'prioritas',
            'label' => 'Master Prioritas',
            'icon' => 'ki-filled ki-flag',
            'route' => 'prioritas-pekerjaan.index',
        ],
    ];
    $activeKey = $activeTab ?? 'semua';
@endphp

<div class="kt-card mb-5">
    <div class="kt-card-content p-2.5 sm:p-3 flex flex-wrap items-center justify-between gap-2">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach($tabs as $tab)
                @php $isActive = $tab['key'] === $activeKey; @endphp
                <a href="{{ route($tab['route']) }}"
                   class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors {{ $isActive ? 'bg-primary text-primary-foreground shadow-xs' : 'text-secondary-foreground hover:bg-accent hover:text-foreground' }}">
                    <i class="{{ $tab['icon'] }} text-sm"></i>
                    <span>{{ $tab['label'] }}</span>
                </a>
            @endforeach
        </div>
        <div class="flex items-center gap-3 text-xs">
            <a href="{{ route('data-kpi.index') }}" class="inline-flex items-center gap-1 text-secondary-foreground hover:text-primary transition-colors">
                <i class="ki-filled ki-chart-line-up text-xs"></i>
                <span>Data KPI</span>
            </a>
            <span class="text-border">|</span>
            <a href="{{ route('program-kerja.laporan-by-program-kerja.index') }}" class="inline-flex items-center gap-1 text-primary font-medium hover:underline">
                <i class="ki-filled ki-chart-simple text-xs"></i>
                <span>Laporan Proker</span>
            </a>
        </div>
    </div>
</div>
