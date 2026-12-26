@php
    $kpiModel = $pekerjaan->kpiPekerjaan;
    $kpiName = $kpiModel ? ($kpiModel->namaKpi ? $kpiModel->namaKpi->nama : $kpiModel->nama) : null;
    $prioritasNama = $pekerjaan->prioritas?->nama;
    $isUrgent = $prioritasNama && str_contains(strtolower($prioritasNama), 'urgent');
    $docCount = (int) ($pekerjaan->file_pendukung_count ?? 0);
@endphp

<div class="flex flex-col gap-1 max-w-[340px]">
    <button type="button"
            onclick="openDetailPekerjaanModal({{ $pekerjaan->id }})"
            class="text-left font-medium text-foreground hover:text-primary transition-colors leading-snug line-clamp-2">
        {{ $pekerjaan->judul }}
    </button>

    <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
        @if($prioritasNama)
            <span class="kt-badge kt-badge-xs kt-badge-light {{ $isUrgent ? 'kt-badge-destructive' : 'kt-badge-secondary' }}">
                {{ $prioritasNama }}
            </span>
        @endif

        @if($kpiModel && $kpiName)
            <a href="{{ route('data-kpi.detail.index', $kpiModel->id) }}"
               class="inline-flex items-center gap-1 text-primary/90 hover:text-primary hover:underline truncate max-w-[210px]"
               title="Buka Detail KPI: {{ $kpiName }}">
                <i class="ki-filled ki-chart-line-up text-[10px] shrink-0"></i>
                <span class="truncate">{{ $kpiName }}</span>
            </a>
        @endif

        @if($docCount > 0)
            <button type="button"
                    onclick="openDokumenPekerjaanModal({{ $pekerjaan->id }}, {{ json_encode($pekerjaan->judul ?? '') }})"
                    class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded border border-border bg-muted/40 text-secondary-foreground hover:border-primary/50 hover:text-primary transition-colors tabular-nums"
                    title="Kelola {{ $docCount }} dokumen pendukung">
                <i class="ki-filled ki-document text-[10px]"></i>
                <span>{{ $docCount }} dok</span>
            </button>
        @endif
    </div>
</div>
