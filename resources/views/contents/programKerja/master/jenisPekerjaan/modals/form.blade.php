<x-modal id="modal_jenis_pekerjaan" title="Tambah Jenis Pekerjaan" size="max-w-[460px]">
    <form id="form_jenis_pekerjaan" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="jenis_pekerjaan_id" value="" />
        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaJenisPekerjaan">Nama Jenis Pekerjaan</label>
            <input type="text" id="namaJenisPekerjaan" name="namaJenisPekerjaan" class="kt-input" placeholder="Contoh: Rapat Koordinasi" required />
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_jenis_pekerjaan" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
