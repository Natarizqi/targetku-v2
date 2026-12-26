@if($pekerjaan->status_validasi === 'Y')
    <div class="inline-flex items-center gap-1.5">
        <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success inline-flex items-center gap-1">
            <i class="ki-filled ki-check-circle text-xs"></i>
            Tervalidasi
        </span>
        <button type="button"
                onclick="confirmValidasiPekerjaan({{ $pekerjaan->id }}, true, {{ json_encode($pekerjaan->judul ?? '') }})"
                class="kt-btn kt-btn-ghost kt-btn-xs text-muted-foreground hover:text-destructive px-1.5"
                title="Batalkan validasi pekerjaan ini">
            Batal
        </button>
    </div>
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
