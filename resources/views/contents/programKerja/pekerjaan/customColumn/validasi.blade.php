@if($pekerjaan->status_validasi === 'Y')
    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success inline-flex items-center gap-1">
        <i class="ki-filled ki-check-circle text-xs"></i>
        Tervalidasi
    </span>
@elseif($pekerjaan->status_pekerjaan === 'done')
    <button type="button"
            onclick="validasiPekerjaan({{ $pekerjaan->id }})"
            class="kt-btn kt-btn-outline kt-btn-xs border-primary/40 text-primary hover:bg-primary/5">
        <i class="ki-filled ki-shield-tick text-xs"></i>
        Validasi
    </button>
@else
    <span class="text-xs text-muted-foreground">Menunggu selesai</span>
@endif
