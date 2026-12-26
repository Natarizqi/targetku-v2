@php
    $isAktif = $dataInstansi->status === 'Y';
    $statusReg = $dataInstansi->status_reg ?? 'Setuju';
    $sdmCount = (int) ($dataInstansi->manajemen_count ?? 0);
@endphp
<div class="flex flex-col items-start gap-1.5 min-w-[130px]">
    @if($statusReg === 'Menunggu')
        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-warning">Menunggu Verifikasi</span>
    @elseif($statusReg === 'Ditolak')
        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-destructive">Registrasi Ditolak</span>
    @else
        <span class="kt-badge kt-badge-sm kt-badge-light {{ $isAktif ? 'kt-badge-success' : 'kt-badge-destructive' }}">
            {{ $isAktif ? 'Aktif' : 'Tidak Aktif' }}
        </span>
    @endif
    <a href="{{ route('data-manajemen.index', ['instansi_id' => $dataInstansi->id]) }}"
       class="inline-flex items-center gap-1 text-xs text-secondary-foreground hover:text-primary transition-colors tabular-nums"
       title="Lihat daftar SDM instansi ini">
        <i class="ki-filled ki-people text-xs text-muted-foreground"></i>
        <span>{{ $sdmCount }} SDM</span>
    </a>
</div>
