<x-modal id="modal_unit_kerja_proker" title="Tambahkan Unit Kerja" size="max-w-[460px]">
    <form id="form_unit_kerja_proker" class="flex flex-col gap-4" novalidate>
        @csrf
        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="listUnitKerja">Pilih Unit Kerja</label>
            <select id="listUnitKerja" name="listUnitKerja" class="kt-select" required>
                <option value="">Pilih Unit Kerja</option>
            </select>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_unit_kerja_proker" class="kt-btn kt-btn-primary kt-btn-sm">Tambahkan</button>
    </x-slot:footer>
</x-modal>
