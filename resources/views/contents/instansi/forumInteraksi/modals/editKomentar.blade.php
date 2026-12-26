<x-modal id="modal_edit_komentar" title="Ubah Komentar" size="max-w-[480px]">
    <form id="form_edit_komentar" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="edit_komentar_id" value="" />
        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="edit_komentar_isi">Isi Komentar <span class="text-destructive">*</span></label>
            <textarea id="edit_komentar_isi" name="isi" rows="4" class="kt-textarea w-full" placeholder="Perbarui komentar Anda..."></textarea>
            <p class="text-xs text-destructive mt-1 hidden" data-error="isi"></p>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_edit_komentar" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
