@php
    $anggotaList = $pekerjaan->anggota ?? collect();
    $anggotaCount = $anggotaList->count();
    $preview = $anggotaList->take(2)->pluck('nama_anggota')->implode(', ');
@endphp

<div class="flex flex-col gap-1">
    <span class="text-sm font-medium text-foreground">{{ $pekerjaan->leader?->nama_lengkap ?? '-' }}</span>
    <button type="button"
            onclick="openAnggotaPekerjaanModal({{ $pekerjaan->id }})"
            class="inline-flex items-center gap-1 text-xs text-muted-foreground hover:text-primary transition-colors text-left w-fit"
            title="Kelola anggota pekerjaan">
        <i class="ki-filled ki-users text-[11px]"></i>
        @if($anggotaCount > 0)
            <span>
                {{ $preview }}@if($anggotaCount > 2) <span class="text-primary font-medium">+{{ $anggotaCount - 2 }}</span>@endif
            </span>
        @else
            <span class="italic">Tambah anggota...</span>
        @endif
    </button>
</div>
