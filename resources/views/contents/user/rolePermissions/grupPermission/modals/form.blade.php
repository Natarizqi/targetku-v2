<x-modal id="modal_grup_permission" title="Tambah Grup Permission" size="max-w-[460px]">
    <form id="form_grup_permission" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="grup_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaGrupPermission">Nama Grup Permission</label>
            <input type="text" id="namaGrupPermission" name="namaGrupPermission" class="kt-input" placeholder="Contoh: Program Kerja" required />
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
        </div>
    </form>
</x-modal>
