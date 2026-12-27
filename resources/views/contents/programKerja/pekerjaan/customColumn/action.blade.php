@php
    $docCount = (int) ($pekerjaan->file_pendukung_count ?? 0);
    $canDelete = $pekerjaan->programKerja?->canBeManagedByCurrentUser() ?? false;
@endphp

<x-action-buttons
    :editOnClick="'editPekerjaan(' . $pekerjaan->id . ')'"
    :deleteUrl="$canDelete ? route('program-kerja.pekerjaan.destroy', [$pekerjaan->program_kerja_id, $pekerjaan->id]) : null"
    deleteTable="#table_pekerjaan">
    <button type="button"
            onclick="openDetailPekerjaanModal({{ $pekerjaan->id }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost"
            title="Lihat Detail Pekerjaan">
        <i class="ki-filled ki-eye text-sm"></i>
    </button>
    <button type="button"
            onclick="openDokumenPekerjaanModal({{ $pekerjaan->id }}, {{ json_encode($pekerjaan->judul ?? '') }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost"
            title="Dokumen Pendukung{{ $docCount > 0 ? ' (' . $docCount . ' file)' : ' (Belum ada file)' }}">
        <i class="ki-filled ki-document text-sm"></i>
    </button>
</x-action-buttons>
