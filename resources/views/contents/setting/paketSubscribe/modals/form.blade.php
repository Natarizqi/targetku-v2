<x-modal id="modal_paket_subscribe" title="Tambah Paket Subscribe" size="max-w-[460px]">
    <form id="form_paket_subscribe" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="paket_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="namaPaket">Nama Paket</label>
            <input type="text" id="namaPaket" name="namaPaket" class="kt-input" placeholder="Contoh: Paket Tahunan (365 Hari)" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="lamaMasaSubscribe">Durasi Masa Aktif (Hari)</label>
            <input type="number" id="lamaMasaSubscribe" name="lamaMasaSubscribe" min="1" max="3650" class="kt-input tabular-nums" placeholder="Contoh: 365" required />
            <span class="text-2xs text-muted-foreground">Jumlah hari yang ditambahkan saat aktivasi atau perpanjangan langganan instansi.</span>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_paket_subscribe" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
