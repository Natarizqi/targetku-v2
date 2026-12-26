<div class="flex items-center justify-end gap-1">
    @if(!empty($eDokumen->nama_dokumen))
        <a href="{{ route('e-dokumen.lampian-file-main.show', $eDokumen->nama_dokumen) }}"
           class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-primary hover:text-primary"
           title="Unduh Dokumen">
            <i class="ki-filled ki-file-down text-sm"></i>
        </a>
    @endif
    <button type="button"
            onclick="editEDokumen({{ $eDokumen->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Ubah Dokumen">
        <i class="ki-filled ki-notepad-edit text-sm"></i>
    </button>
    <button type="button"
            onclick="App.confirmDelete('{{ route('e-dokumen.destroy', $eDokumen->id) }}', { title: 'Hapus dokumen {{ e($eDokumen->nama) }}?', tableSelector: '#table_edokumen' })"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
            title="Hapus Dokumen">
        <i class="ki-filled ki-trash text-sm"></i>
    </button>
</div>
