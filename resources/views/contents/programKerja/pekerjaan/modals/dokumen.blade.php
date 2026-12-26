<x-modal id="modal_dokumen_pekerjaan" title="Dokumen Pendukung Pekerjaan" size="max-w-[580px]">
    <form id="form_upload_dokumen_pekerjaan" class="flex flex-col gap-3 mb-4" enctype="multipart/form-data" novalidate>
        @csrf
        <input type="hidden" id="dokumen_pekerjaan_id" name="pekerjaan" value="" />
        <div class="flex gap-2 items-center">
            <input type="file" id="filePendukung" name="filePendukung" class="kt-input pt-2 grow" required />
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm shrink-0">Unggah</button>
        </div>
    </form>

    @livewire('program-kerja.file-pendukung')

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
    </x-slot:footer>
</x-modal>
