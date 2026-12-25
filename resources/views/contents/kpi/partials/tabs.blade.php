@php
    $tabs = [
        [
            'key' => 'data-kpi',
            'label' => 'Data KPI',
            'icon' => 'ki-filled ki-chart-line-up',
            'route' => 'data-kpi.index',
        ],
        [
            'key' => 'area-kinerja',
            'label' => 'Master Area Kinerja',
            'icon' => 'ki-filled ki-category',
            'route' => 'area-kinerja-utama.index',
        ],
    ];
    $activeKey = $activeTab ?? 'data-kpi';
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
            <a href="{{ route('program-kerja.semua.index') }}" class="inline-flex items-center gap-1 text-secondary-foreground hover:text-primary transition-colors">
                <i class="ki-filled ki-briefcase text-xs"></i>
                <span>Program Kerja</span>
            </a>
            <span class="text-border">|</span>
            <a href="{{ route('program-kerja.laporan-by-kpi.index') }}" class="inline-flex items-center gap-1 text-primary font-medium hover:underline">
                <i class="ki-filled ki-chart-simple text-xs"></i>
                <span>Laporan KPI</span>
            </a>
        </div>
    </div>
</div>
