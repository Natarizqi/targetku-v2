<x-modal id="modal_subscribe_manajemen" title="Atur Paket Subscribe SDM" size="max-w-[440px]">
    <form id="form_subscribe_manajemen" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="sub_manajemen_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="selectUpdateSubscribeManajemen">Paket Subscribe</label>
            <select id="selectUpdateSubscribeManajemen" name="selectUpdateSubscribe" class="kt-select" required>
                <option value="">Pilih Paket</option>
                @foreach($paketSubscribe as $paket)
                    <option value="{{ $paket->id }}">{{ $paket->nama_paket }} ({{ $paket->lama_masa_subscribe }} hari)</option>
                @endforeach
            </select>
            <span class="text-2xs text-muted-foreground">Masa aktif akun SDM akan diperpanjang otomatis sesuai durasi paket.</span>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_subscribe_manajemen" class="kt-btn kt-btn-primary kt-btn-sm">Perbarui</button>
    </x-slot:footer>
</x-modal>
