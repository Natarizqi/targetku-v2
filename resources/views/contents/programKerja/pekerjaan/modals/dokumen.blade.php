<x-modal id="modal_dokumen_pekerjaan" title="Dokumen Pendukung Pekerjaan" size="max-w-[580px]">
    <div id="dokumen_modal_context" class="rounded-lg border border-border bg-muted/40 p-3 mb-4 hidden">
        <div class="text-[11px] font-medium text-muted-foreground">Pekerjaan</div>
        <div id="dokumen_modal_judul" class="text-sm font-semibold text-foreground leading-snug">-</div>
    </div>

    <form id="form_upload_dokumen_pekerjaan" class="flex flex-col gap-2 mb-4" enctype="multipart/form-data" novalidate>
        @csrf
        <input type="hidden" id="dokumen_pekerjaan_id" name="pekerjaan" value="" />
        <label class="kt-form-label text-xs" for="filePendukung">Unggah Dokumen Baru</label>
        <div class="flex gap-2 items-center">
            <input type="file" id="filePendukung" name="filePendukung" class="kt-input pt-2 grow" required />
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm shrink-0">
                <i class="ki-filled ki-file-up text-xs"></i>
                Unggah
            </button>
        </div>
    </form>

    <div class="flex flex-col gap-2">
        <div class="text-xs font-medium text-foreground">Daftar Dokumen Terunggah</div>
        @livewire('program-kerja.file-pendukung')
    </div>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
    </x-slot:footer>
</x-modal>
