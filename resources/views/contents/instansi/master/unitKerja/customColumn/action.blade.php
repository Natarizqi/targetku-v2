<div class="flex items-center justify-end gap-1">
    <button type="button"
            onclick="editUnitKerja({{ $unitKerja->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Ubah Unit Kerja">
        <i class="ki-filled ki-notepad-edit text-sm"></i>
    </button>
    <button type="button"
            onclick="App.confirmDelete('{{ route('data-pegawai.unit-kerja.destroy', $unitKerja->id) }}', { title: 'Hapus unit kerja {{ e($unitKerja->nama) }}?', tableSelector: '#table_unit_kerja' })"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
            title="Hapus Unit Kerja">
        <i class="ki-filled ki-trash text-sm"></i>
    </button>
</div>
