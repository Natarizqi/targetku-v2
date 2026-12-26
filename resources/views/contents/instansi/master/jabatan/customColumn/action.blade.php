<div class="flex items-center justify-end gap-1">
    <button type="button"
            onclick="editJabatan({{ $jabatan->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Ubah Jabatan">
        <i class="ki-filled ki-notepad-edit text-sm"></i>
    </button>
    <button type="button"
            onclick="App.confirmDelete('{{ route('data-pegawai.jabatan.destroy', $jabatan->id) }}', { title: 'Hapus jabatan {{ e($jabatan->nama) }}?', tableSelector: '#table_jabatan' })"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
            title="Hapus Jabatan">
        <i class="ki-filled ki-trash text-sm"></i>
    </button>
</div>
