<div class="flex items-center justify-end gap-1">
    <button type="button"
            onclick="previewManajemen({{ $manajemen->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Detail SDM">
        <i class="ki-filled ki-eye text-sm"></i>
    </button>
    <button type="button"
            onclick="editManajemen({{ $manajemen->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Ubah Data SDM">
        <i class="ki-filled ki-notepad-edit text-sm"></i>
    </button>
    <button type="button"
            onclick="resetAkunManajemen({{ $manajemen->id }}, '{{ e($manajemen->nama_lengkap) }}')"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Reset Password ke Default">
        <i class="ki-filled ki-arrows-circle text-sm"></i>
    </button>
    <button type="button"
            onclick="App.confirmDelete('{{ route('data-manajemen.destroy', $manajemen->id) }}', { title: 'Hapus SDM {{ e($manajemen->nama_lengkap) }}?', tableSelector: '#table_manajemen' })"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
            title="Hapus SDM">
        <i class="ki-filled ki-trash text-sm"></i>
    </button>
</div>
