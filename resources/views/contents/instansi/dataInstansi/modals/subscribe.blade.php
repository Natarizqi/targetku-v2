<x-modal id="modal_instansi_subscribe" title="Atur / Perpanjang Subscribe Instansi" size="max-w-[640px]">
    <form id="form_instansi_subscribe" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="sub_instansi_id" value="" />

        <div id="sub_instansi_summary" class="rounded-lg border border-border bg-muted/25 px-3.5 py-2.5 text-xs flex flex-col gap-0.5 tabular-nums"></div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="selectUpdateSubscribe">Pilih Paket Subscribe</label>
                <select id="selectUpdateSubscribe" name="selectUpdateSubscribe" class="kt-select" required>
                    <option value="">Pilih Paket</option>
                    @foreach($paketSubscribe as $paket)
                        <option value="{{ $paket->id }}" data-days="{{ (int) $paket->lama_masa_subscribe }}">
                            {{ $paket->nama_paket }} ({{ $paket->lama_masa_subscribe }} hari)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="subscribeMode">Cara Perhitungan Masa Aktif</label>
                <select id="subscribeMode" name="subscribeMode" class="kt-select">
                    <option value="extend">Perpanjang dari sisa masa aktif</option>
                    <option value="reset">Mulai baru dari hari ini</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="subscribeCatatan">Catatan (opsional)</label>
            <input type="text" id="subscribeCatatan" name="catatan" class="kt-input" placeholder="Mis. Perpanjangan kontrak tahunan / No. Invoice" />
        </div>

        <div id="sub_preview_expiry" class="hidden rounded-lg border border-border bg-accent/60 px-3.5 py-2.5 items-center justify-between gap-2 text-xs tabular-nums">
            <span class="text-secondary-foreground">Estimasi Masa Aktif Baru</span>
            <strong id="sub_preview_expiry_val" class="text-sm font-semibold text-primary"></strong>
        </div>
    </form>

    <div class="mt-5 pt-4 border-t border-border flex flex-col gap-2.5">
        <div class="flex items-center justify-between gap-2">
            <h4 class="text-xs font-semibold text-foreground uppercase tracking-wide">Riwayat Subscribe Instansi</h4>
            <span id="sub_logs_count" class="text-xs text-muted-foreground tabular-nums"></span>
        </div>
        <div class="rounded-lg border border-border overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-muted/40 border-b border-border text-muted-foreground">
                    <tr>
                        <th class="text-left font-medium px-3 py-2">Tanggal</th>
                        <th class="text-left font-medium px-3 py-2">Paket &amp; Mode</th>
                        <th class="text-left font-medium px-3 py-2">Masa Aktif</th>
                        <th class="text-left font-medium px-3 py-2">Oleh &amp; Catatan</th>
                    </tr>
                </thead>
                <tbody id="sub_logs_tbody" class="divide-y divide-border">
                    <tr>
                        <td colspan="4" class="px-3 py-4 text-center text-muted-foreground">Memuat riwayat...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_instansi_subscribe" class="kt-btn kt-btn-primary kt-btn-sm">Perbarui Subscribe</button>
    </x-slot:footer>
</x-modal>
