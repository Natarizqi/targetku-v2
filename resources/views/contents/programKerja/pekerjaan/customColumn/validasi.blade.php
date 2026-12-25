@if($pekerjaan->status_validasi === 'valid')
    <span class="kt-badge kt-badge-sm kt-badge-light kt-badge-success">Tervalidasi</span>
@else
    <button type="button" onclick="validasiPekerjaan({{ $pekerjaan->id }}, 'valid')" class="kt-btn kt-btn-outline kt-btn-xs">
        Validasi
    </button>
@endif
