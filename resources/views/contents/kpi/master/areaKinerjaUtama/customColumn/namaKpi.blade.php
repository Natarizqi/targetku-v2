@php
    $kpiCount = (int) ($areaKinerjaUtama->list_nama_kpi_count ?? 0);
@endphp
<a href="{{ route('area-kinerja-utama.nama-kpi.index', $areaKinerjaUtama->id) }}"
   class="kt-btn kt-btn-outline kt-btn-xs inline-flex items-center gap-1.5">
    <i class="ki-filled ki-chart-line-up text-xs"></i>
    <span>Nama KPI</span>
    <span class="kt-badge kt-badge-xs kt-badge-light {{ $kpiCount > 0 ? 'kt-badge-primary' : 'kt-badge-secondary' }}">{{ $kpiCount }}</span>
</a>
