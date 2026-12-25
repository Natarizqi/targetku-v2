<x-action-buttons
    :editOnClick="'editInstansi(' . $dataInstansi->id . ')'"
    :deleteUrl="route('data-instansi.destroy', $dataInstansi->id)"
    deleteTable="#table_instansi">
    <button type="button"
            onclick="editAkunInstansi({{ $dataInstansi->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost"
            title="Akun User">
        <i class="ki-filled ki-user-edit text-sm"></i>
    </button>
    @if($dataInstansi->surat_pernyataan)
        <a href="{{ route('data-instansi.unduh-surat', $dataInstansi->id) }}"
           class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost"
           title="Unduh Surat Pernyataan">
            <i class="ki-filled ki-file-down text-sm"></i>
        </a>
    @endif
</x-action-buttons>
