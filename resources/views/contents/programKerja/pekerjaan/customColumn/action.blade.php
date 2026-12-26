<x-action-buttons
    :editOnClick="'editPekerjaan(' . $pekerjaan->id . ')'"
    :deleteUrl="route('program-kerja.pekerjaan.destroy', [$pekerjaan->program_kerja_id, $pekerjaan->id])"
    deleteTable="#table_pekerjaan">
    <button type="button" onclick="openAnggotaPekerjaanModal({{ $pekerjaan->id }})" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" title="Kelola Anggota">
        <i class="ki-filled ki-users text-sm"></i>
    </button>
    <button type="button" onclick="openBiayaPekerjaanModal({{ $pekerjaan->id }}, {{ (float) ($pekerjaan->biaya ?? 0) }})" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" title="Input Biaya">
        <i class="ki-filled ki-wallet text-sm"></i>
    </button>
    <button type="button" onclick="openDokumenPekerjaanModal({{ $pekerjaan->id }})" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" title="Dokumen">
        <i class="ki-filled ki-document text-sm"></i>
    </button>
    @if($pekerjaan->forum_id && Route::has('forum-interaksi.join-forum'))
        <a href="{{ route('forum-interaksi.join-forum', $pekerjaan->forum_id) }}" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" title="Diskusi Forum">
            <i class="ki-filled ki-messages text-sm"></i>
        </a>
    @endif
</x-action-buttons>
