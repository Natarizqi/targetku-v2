<div class="flex items-center justify-end gap-1">
    <button type="button"
            onclick="editKaryawan({{ $karyawan->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Ubah Karyawan">
        <i class="ki-filled ki-notepad-edit text-sm"></i>
    </button>
    <button type="button"
            onclick="App.confirmDelete('{{ route('data-karyawan.destroy', $karyawan->id) }}', { title: 'Hapus karyawan {{ e($karyawan->nama_anggota) }}?', tableSelector: '#table_karyawan' })"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
            title="Hapus Karyawan">
        <i class="ki-filled ki-trash text-sm"></i>
    </button>
</div>
