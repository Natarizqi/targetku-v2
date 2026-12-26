@php
    $anggotaList = $pekerjaan->anggota ?? collect();
    $anggotaCount = $anggotaList->count();
    $fullList = $anggotaList->pluck('nama_anggota')->implode(', ');
@endphp

<div class="flex flex-col gap-1.5 whitespace-nowrap">
    <span class="text-sm font-medium text-foreground">{{ $pekerjaan->leader?->nama_lengkap ?? '-' }}</span>
    <button type="button"
            onclick="openAnggotaPekerjaanModal({{ $pekerjaan->id }})"
            class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[11px] font-medium w-fit transition-colors {{ $anggotaCount > 0 ? 'border border-border bg-muted/40 text-secondary-foreground hover:border-primary/50 hover:bg-primary/5 hover:text-primary' : 'border border-dashed border-border text-muted-foreground hover:border-primary/50 hover:text-primary' }}"
            title="{{ $anggotaCount > 0 ? 'Anggota: ' . $fullList . ' — klik untuk kelola' : 'Klik untuk tambah anggota pekerjaan' }}">
        <i class="ki-filled ki-users text-[11px]"></i>
        @if($anggotaCount > 0)
            <span class="tabular-nums">{{ $anggotaCount }} anggota</span>
            <i class="ki-filled ki-notepad-edit text-[10px] opacity-65"></i>
        @else
            <span>Tambah Anggota</span>
        @endif
    </button>
</div>
