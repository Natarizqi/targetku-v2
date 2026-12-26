@if($pekerjaan->status_validasi === 'Y')
    <span class="app-validated-chip kt-badge kt-badge-sm kt-badge-light kt-badge-success">
        <span class="app-validated-chip-label">
            <i class="ki-filled ki-check-circle text-xs"></i>
            <span>Tervalidasi</span>
        </span>
        <button type="button"
                onclick="confirmValidasiPekerjaan({{ $pekerjaan->id }}, true, {{ json_encode($pekerjaan->judul ?? '') }})"
                class="app-validated-chip-cancel"
                title="Batalkan validasi pekerjaan ini"
                aria-label="Batalkan validasi">
            <i class="ki-filled ki-cross text-[10px]"></i>
        </button>
    </span>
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
