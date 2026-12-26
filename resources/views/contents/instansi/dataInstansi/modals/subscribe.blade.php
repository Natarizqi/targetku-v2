<x-modal id="modal_instansi_subscribe" title="Atur Paket Subscribe" size="max-w-[460px]">
    <form id="form_instansi_subscribe" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="sub_instansi_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="selectUpdateSubscribe">Pilih Paket Subscribe</label>
            <select id="selectUpdateSubscribe" name="selectUpdateSubscribe" class="kt-select" required>
                <option value="">Pilih Paket</option>
                @foreach($paketSubscribe as $paket)
                    <option value="{{ $paket->id }}">{{ $paket->nama_paket }} ({{ $paket->lama_masa_subscribe }} hari)</option>
                @endforeach
            </select>
            <span class="text-2xs text-muted-foreground">Masa aktif instansi otomatis diperpanjang sesuai durasi paket terpilih.</span>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_instansi_subscribe" class="kt-btn kt-btn-primary kt-btn-sm">Perbarui Subscribe</button>
    </x-slot:footer>
</x-modal>
