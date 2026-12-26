@php
    $total = (int) ($karyawan->totalPekerjaan ?? 0);
    $selesai = (int) ($karyawan->selesai ?? 0);
    $berjalan = (int) ($karyawan->berjalan ?? 0);
    $terlambat = (int) ($karyawan->terlambat ?? 0);
@endphp
<div class="flex flex-col gap-1 min-w-[165px] tabular-nums">
    @if($total === 0)
        <span class="text-xs text-muted-foreground">Belum ada tugas</span>
    @else
        <div class="flex items-center gap-1.5 text-xs">
            <span class="font-semibold text-foreground">{{ $total }} tugas</span>
            <span class="text-muted-foreground">({{ $selesai }} selesai)</span>
        </div>
        <div class="flex flex-wrap gap-1.5 text-[11px]">
            @if($berjalan > 0)
                <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-primary">{{ $berjalan }} berjalan</span>
            @endif
            @if($terlambat > 0)
                <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">{{ $terlambat }} terlambat</span>
            @endif
            @if($berjalan === 0 && $terlambat === 0)
                <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Semua selesai</span>
            @endif
        </div>
    @endif
</div>
