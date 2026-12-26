@php
    $anggotaList = $pekerjaan->anggota ?? collect();
    $anggotaCount = $anggotaList->count();
    $fullList = $anggotaList->pluck('nama_anggota')->implode(', ');
@endphp

<div class="flex flex-col gap-1 whitespace-nowrap">
    <span class="text-sm font-medium text-foreground">{{ $pekerjaan->leader?->nama_lengkap ?? '-' }}</span>
    <button type="button"
            onclick="openAnggotaPekerjaanModal({{ $pekerjaan->id }})"
            class="inline-flex items-center gap-1 text-xs text-muted-foreground hover:text-primary transition-colors w-fit"
            title="{{ $anggotaCount > 0 ? 'Anggota: ' . $fullList . ' (klik untuk kelola)' : 'Klik untuk tambah anggota pekerjaan' }}">
        <i class="ki-filled ki-users text-[11px]"></i>
        @if($anggotaCount > 0)
            <span class="tabular-nums">{{ $anggotaCount }} anggota</span>
        @else
            <span class="italic">+ Anggota</span>
        @endif
    </button>
</div>
