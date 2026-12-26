<x-action-buttons
    :editOnClick="'editPekerjaan(' . $pekerjaan->id . ')'"
    :deleteUrl="route('program-kerja.pekerjaan.destroy', [$pekerjaan->program_kerja_id, $pekerjaan->id])"
    deleteTable="#table_pekerjaan">
    <button type="button"
            onclick="openDetailPekerjaanModal({{ $pekerjaan->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost"
            title="Lihat Detail Pekerjaan">
        <i class="ki-filled ki-eye text-sm"></i>
    </button>
</x-action-buttons>
