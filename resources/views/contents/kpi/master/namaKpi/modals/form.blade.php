<x-modal id="modal_nama_kpi" title="Tambah Nama KPI" size="max-w-[460px]">
    <form id="form_nama_kpi" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="nama_kpi_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaKpiInput">Nama KPI</label>
            <input type="text" id="namaKpiInput" name="namaKpi" class="kt-input" placeholder="Contoh: Indeks Kepuasan Layanan" required />
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_nama_kpi" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
