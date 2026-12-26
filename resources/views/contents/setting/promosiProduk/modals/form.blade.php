<x-modal id="modal_promosi" title="Tambah Promosi Produk" size="max-w-xl">
    <form id="form_promosi" class="flex flex-col gap-4" novalidate>
        <input type="hidden" id="promosi_id" name="id" />
        <input type="hidden" id="promosi_folderFile" name="folderFile" />

        <div>
            <label class="kt-form-label" for="promosi_judul">Judul Promosi <span class="text-destructive">*</span></label>
            <input type="text" id="promosi_judul" name="judul" class="kt-input w-full" placeholder="Masukkan judul promosi" />
            <p class="text-xs text-destructive mt-1 hidden" data-error="judul"></p>
        </div>

        <div>
            <label class="kt-form-label" for="promosi_deskripsi">Deskripsi <span class="text-destructive">*</span></label>
            <textarea id="promosi_deskripsi" name="deskripsi" rows="4" class="kt-textarea w-full" placeholder="Tuliskan detail promosi produk..."></textarea>
            <p class="text-xs text-destructive mt-1 hidden" data-error="deskripsi"></p>
        </div>

        <div>
            <label class="kt-form-label" for="promosi_thumb_input">Thumbnail Gambar</label>
            <input type="file" id="promosi_thumb_input" accept="image/*" class="kt-input w-full py-1.5" onchange="uploadPromosiThumb(this)" />
            <p id="promosi_thumb_status" class="text-xs text-muted-foreground mt-1">Opsional — format JPG/PNG/WEBP.</p>
            <div class="mt-2">
                @livewire('setting.promosi-produk-thumbnail')
            </div>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_promosi" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
