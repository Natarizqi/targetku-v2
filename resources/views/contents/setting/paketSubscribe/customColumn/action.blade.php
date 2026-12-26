<div class="flex items-center justify-end gap-1">
    <button type="button"
            onclick="editPaketSubscribe({{ $paketSubscribe->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-secondary-foreground hover:text-primary"
            title="Ubah Paket">
        <i class="ki-filled ki-notepad-edit text-sm"></i>
    </button>
    <button type="button"
            onclick="App.confirmDelete('{{ route('setting.paket-subscribe.destroy', $paketSubscribe->id) }}', { title: 'Hapus paket {{ e($paketSubscribe->nama_paket) }}?', tableSelector: '#paket-subscribe-table' })"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
            title="Hapus Paket">
        <i class="ki-filled ki-trash text-sm"></i>
    </button>
</div>
