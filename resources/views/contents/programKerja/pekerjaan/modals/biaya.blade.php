<x-modal id="modal_biaya_pekerjaan" title="Input Realisasi Biaya Pekerjaan" size="max-w-[440px]">
    <form id="form_biaya_pekerjaan" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="biaya_pekerjaan_id" value="" />
        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="biayaPekerjaan">Realisasi Biaya (Rp)</label>
            <input type="number" id="biayaPekerjaan" name="biayaPekerjaan" class="kt-input tabular-nums" min="0" required />
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_biaya_pekerjaan" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Biaya</button>
    </x-slot:footer>
</x-modal>
