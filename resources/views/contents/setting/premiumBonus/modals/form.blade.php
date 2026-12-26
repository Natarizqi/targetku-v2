<x-modal id="modal_bonus" title="Tambah Premium Bonus" size="max-w-xl">
    <form id="form_bonus" class="flex flex-col gap-4" novalidate>
        <input type="hidden" id="bonus_id" name="id" />
        <input type="hidden" id="bonus_folderFile" name="folderFile" />
        <input type="hidden" id="bonus_folderLampiran" name="folderLampiran" />

        <div>
            <label class="kt-form-label" for="bonus_judul">Judul Bonus <span class="text-destructive">*</span></label>
            <input type="text" id="bonus_judul" name="judulBonus" class="kt-input w-full" placeholder="Masukkan judul bonus" />
            <p class="text-xs text-destructive mt-1 hidden" data-error="judulBonus"></p>
        </div>

        <div>
            <label class="kt-form-label" for="bonus_unggulan">Tampilkan sebagai Unggulan</label>
            <select id="bonus_unggulan" name="unggulanType" class="kt-select w-full">
                <option value="tidak">Tidak</option>
                <option value="ya">Ya (Unggulan)</option>
            </select>
            <p class="text-xs text-destructive mt-1 hidden" data-error="unggulanType"></p>
        </div>

        <div>
            <label class="kt-form-label" for="bonus_deskripsi">Deskripsi <span class="text-destructive">*</span></label>
            <textarea id="bonus_deskripsi" name="deskripsiBonus" rows="4" class="kt-textarea w-full" placeholder="Tuliskan penjelasan materi bonus..."></textarea>
            <p class="text-xs text-destructive mt-1 hidden" data-error="deskripsiBonus"></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="kt-form-label" for="bonus_thumb_input">Thumbnail Gambar</label>
                <input type="file" id="bonus_thumb_input" accept="image/*" class="kt-input w-full py-1.5" onchange="uploadBonusThumb(this)" />
                <p id="bonus_thumb_status" class="text-xs text-muted-foreground mt-1">Format JPG/PNG/WEBP.</p>
            </div>
            <div>
                <label class="kt-form-label" for="bonus_lampiran_input">File Lampiran</label>
                <input type="file" id="bonus_lampiran_input" class="kt-input w-full py-1.5" onchange="uploadBonusLampiran(this)" />
                <p id="bonus_lampiran_status" class="text-xs text-muted-foreground mt-1">PDF/DOCX/XLSX/ZIP.</p>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            @livewire('setting.premium-bonus-thumbnail')
            @livewire('setting.premium-bonus-lampiran-file')
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_bonus" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
