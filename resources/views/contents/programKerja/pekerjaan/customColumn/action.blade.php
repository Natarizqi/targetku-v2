@php
    $docCount = (int) ($pekerjaan->file_pendukung_count ?? 0);
@endphp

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
    <button type="button"
            onclick="openDokumenPekerjaanModal({{ $pekerjaan->id }}, {{ json_encode($pekerjaan->judul ?? '') }})"
            class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost relative"
            title="Dokumen Pendukung{{ $docCount > 0 ? ' (' . $docCount . ' file)' : ' (Belum ada file)' }}">
        <i class="ki-filled ki-document text-sm"></i>
        @if($docCount > 0)
            <span class="absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-1 rounded-full bg-primary text-primary-foreground text-[10px] font-semibold inline-flex items-center justify-center tabular-nums leading-none">
                {{ $docCount }}
            </span>
        @endif
    </button>
</x-action-buttons>
