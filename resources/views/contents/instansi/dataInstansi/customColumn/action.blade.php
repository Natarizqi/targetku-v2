@php
    $statusReg = $dataInstansi->status_reg ?? 'Setuju';
    $isSuperAdmin = auth()->user()?->isSuperAdmin() ?? false;
@endphp
<div class="flex items-center justify-end gap-1">
    <button type="button"
            onclick="previewInstansi({{ $dataInstansi->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Detail Instansi">
        <i class="ki-filled ki-eye text-sm"></i>
    </button>
    @if($isSuperAdmin && ($statusReg === 'Menunggu' || $statusReg === 'Ditolak'))
        <button type="button"
                onclick="openVerifikasiInstansiModal({{ $dataInstansi->id }})"
                class="kt-btn kt-btn-xs {{ $statusReg === 'Menunggu' ? 'kt-btn-primary' : 'kt-btn-outline' }}"
                title="Verifikasi Registrasi Instansi">
            <i class="ki-filled ki-check-circle text-xs"></i>
            Verifikasi
        </button>
    @elseif($statusReg !== 'Menunggu' && $statusReg !== 'Ditolak')
        <a href="{{ route('data-manajemen.index', ['instansi_id' => $dataInstansi->id]) }}"
           class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
           title="Lihat SDM Instansi">
            <i class="ki-filled ki-people text-sm"></i>
        </a>
        <button type="button"
                onclick="editAkunInstansi({{ $dataInstansi->id }})"
                class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
                title="Kelola Akun Login">
            <i class="ki-filled ki-key text-sm"></i>
        </button>
    @endif
    @if(!empty($dataInstansi->surat_pernyataan))
        <a href="{{ route('data-instansi.unduh-surat', $dataInstansi->id) }}"
           class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
           title="Unduh Surat Pernyataan">
            <i class="ki-filled ki-file-down text-sm"></i>
        </a>
    @endif
    <button type="button"
            onclick="editInstansi({{ $dataInstansi->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Ubah Data Instansi">
        <i class="ki-filled ki-notepad-edit text-sm"></i>
    </button>
    @if($isSuperAdmin)
        <button type="button"
                onclick="App.confirmDelete('{{ route('data-instansi.destroy', $dataInstansi->id) }}', { title: 'Hapus instansi {{ e($dataInstansi->nama_instansi) }}?', tableSelector: '#table_instansi' })"
                class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
                title="Hapus Instansi">
            <i class="ki-filled ki-trash text-sm"></i>
        </button>
    @endif
</div>
