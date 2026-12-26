<x-modal id="modal_import_pekerjaan" title="Impor Pekerjaan (Excel)" size="max-w-[480px]">
    <form id="form_import_pekerjaan" class="flex flex-col gap-4" enctype="multipart/form-data" novalidate>
        @csrf
        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="file_import_pekerjaan">File Excel (.xlsx / .xls)</label>
            <input type="file" id="file_import_pekerjaan" name="fileImport" class="kt-input pt-2" accept=".xlsx,.xls" required />
            <a href="{{ asset('assets/media/template/TemplateImportPekerjaan.xlsx') }}" class="text-xs kt-link mt-1 inline-flex items-center gap-1" download>
                <i class="ki-filled ki-file-down text-xs"></i>
                Unduh Template Import Pekerjaan
            </a>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_import_pekerjaan" class="kt-btn kt-btn-primary kt-btn-sm">Proses Impor</button>
    </x-slot:footer>
</x-modal>
