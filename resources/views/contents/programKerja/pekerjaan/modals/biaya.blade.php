<x-modal id="modal_biaya_pekerjaan" title="Input Realisasi Biaya Pekerjaan" size="max-w-[480px]">
    <form id="form_biaya_pekerjaan" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="biaya_pekerjaan_id" value="" />
        <input type="hidden" id="biaya_pekerjaan_anggaran" value="0" />

        {{-- Info Pekerjaan & Anggaran --}}
        <div class="rounded-lg border border-border bg-muted/40 p-3 flex flex-col gap-2">
            <div>
                <div class="text-[11px] font-medium text-muted-foreground">Pekerjaan</div>
                <div id="biaya_modal_judul" class="text-sm font-semibold text-foreground leading-snug">-</div>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-border">
                <div>
                    <div class="text-[11px] text-muted-foreground">Anggaran (Pagu)</div>
                    <div id="biaya_modal_anggaran_text" class="text-sm font-semibold text-foreground tabular-nums">Rp 0</div>
                </div>
                <div>
                    <div class="text-[11px] text-muted-foreground">Realisasi Saat Ini</div>
                    <div id="biaya_modal_current_text" class="text-sm font-medium text-secondary-foreground tabular-nums">Rp 0</div>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="biayaPekerjaan">Realisasi Biaya (Rp)</label>
            <input type="number" id="biayaPekerjaan" name="biayaPekerjaan" class="kt-input tabular-nums" min="0" required />

            {{-- Live preview serapan terhadap anggaran --}}
            <div class="flex flex-col gap-1 mt-1">
                <div class="flex items-center justify-between text-xs tabular-nums">
                    <span id="biaya_preview_sisa" class="text-muted-foreground">Sisa anggaran: Rp 0</span>
                    <span id="biaya_preview_pct" class="font-medium text-foreground">0%</span>
                </div>
                <div class="w-full h-1.5 rounded-full bg-muted overflow-hidden">
                    <div id="biaya_preview_bar" class="h-full bg-primary rounded-full transition-all" style="width: 0%"></div>
                </div>
            </div>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_biaya_pekerjaan" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Biaya</button>
    </x-slot:footer>
</x-modal>
