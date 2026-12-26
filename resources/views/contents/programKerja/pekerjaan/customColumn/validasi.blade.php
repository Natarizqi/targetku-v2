@if($pekerjaan->status_validasi === 'Y')
    <button type="button"
            onclick="openValidasiMenu(this, {{ $pekerjaan->id }}, {{ json_encode($pekerjaan->judul ?? '') }})"
            class="app-status-pill kt-badge kt-badge-sm kt-badge-light kt-badge-success"
            title="Klik untuk ubah atau batalkan validasi">
        <i class="ki-filled ki-check-circle text-xs"></i>
        <span>Tervalidasi</span>
        <i class="ki-filled ki-down app-status-caret"></i>
    </button>
@elseif($pekerjaan->status_pekerjaan === 'done')
    <button type="button"
            onclick="confirmValidasiPekerjaan({{ $pekerjaan->id }}, false, {{ json_encode($pekerjaan->judul ?? '') }})"
            class="kt-btn kt-btn-outline kt-btn-xs border-primary/40 text-primary hover:bg-primary/5">
        <i class="ki-filled ki-shield-tick text-xs"></i>
        Validasi
    </button>
@else
    <span class="text-xs text-muted-foreground">Menunggu selesai</span>
@endif
