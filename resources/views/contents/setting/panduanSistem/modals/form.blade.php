<x-modal id="modal_panduan" title="Tambah Panduan Sistem" size="max-w-xl">
    <form id="form_panduan" class="flex flex-col gap-4" novalidate>
        <input type="hidden" id="panduan_id" name="id" />
        <input type="hidden" id="panduan_folderFile" name="folderFile" />
        <input type="hidden" id="panduan_folderLampiran" name="folderLampiran" />

        <div>
            <label class="kt-form-label" for="panduan_judul">Judul Panduan <span class="text-destructive">*</span></label>
            <input type="text" id="panduan_judul" name="judul" class="kt-input w-full" placeholder="Masukkan judul panduan" />
            <p class="text-xs text-destructive mt-1 hidden" data-error="judul"></p>
        </div>

        <div>
            <label class="kt-form-label" for="panduan_deskripsi">Deskripsi <span class="text-destructive">*</span></label>
            <textarea id="panduan_deskripsi" name="deskripsi" rows="4" class="kt-textarea w-full" placeholder="Tuliskan langkah atau penjelasan panduan..."></textarea>
            <p class="text-xs text-destructive mt-1 hidden" data-error="deskripsi"></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="kt-form-label" for="panduan_thumb_input">Thumbnail Gambar</label>
                <input type="file" id="panduan_thumb_input" accept="image/*" class="kt-input w-full py-1.5" onchange="uploadPanduanThumb(this)" />
                <p id="panduan_thumb_status" class="text-xs text-muted-foreground mt-1">Format JPG/PNG/WEBP.</p>
            </div>
            <div>
                <label class="kt-form-label" for="panduan_lampiran_input">File Lampiran</label>
                <input type="file" id="panduan_lampiran_input" class="kt-input w-full py-1.5" onchange="uploadPanduanLampiran(this)" />
                <p id="panduan_lampiran_status" class="text-xs text-muted-foreground mt-1">PDF/DOCX/XLSX/ZIP.</p>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            @livewire('setting.panduan-sistem-thumbnail')
            @livewire('setting.panduan-sistem-lampiran-file')
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_panduan" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
