<x-modal id="modal_hasil_kpi" title="Input Realisasi & Skor KPI" size="max-w-[460px]">
    <form id="form_hasil_kpi" class="flex flex-col gap-4" novalidate>
        @csrf
        <div class="rounded-lg border border-border bg-muted/30 px-3.5 py-2.5 text-xs text-secondary-foreground flex flex-wrap items-center justify-between gap-2 tabular-nums">
            <span>Target KPI: <strong class="text-foreground">{{ $kpi->pembanding_kpi ?? '' }} {{ $kpi->target }} {{ $kpi->pengukuran_kpi ?? '' }}</strong></span>
            <span>Bobot: <strong class="text-foreground">{{ number_format((float) ($kpi->bobot ?? 0), 0, ',', '.') }}%</strong></span>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="realisasiKpi">Realisasi {{ $kpi->unit_pengukuran_id ? '(' . ($kpi->pengukuran_kpi ?? '') . ')' : '' }}</label>
            <input type="number" step="any" id="realisasiKpi" name="realisasiKpi" class="kt-input tabular-nums" placeholder="Masukkan angka realisasi" required />
        </div>

        <div class="flex flex-col gap-1.5">
            <div class="flex items-center justify-between gap-2">
                <label class="kt-form-label text-sm" for="skorKpi">Skor (0–100)</label>
                <button type="button" id="btn_apply_suggested_skor" class="hidden text-xs font-medium text-primary hover:underline">
                    Pakai saran: <span id="suggested_skor_val">0</span>
                </button>
            </div>
            <input type="number" step="any" id="skorKpi" name="skorKpi" class="kt-input tabular-nums" placeholder="0–100" required />
            <span class="text-2xs text-secondary-foreground">Saran skor dihitung otomatis dari Realisasi dibanding Target, namun tetap dapat disesuaikan manual.</span>
        </div>

        <div class="rounded-lg border border-border bg-accent/60 px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs tabular-nums">
            <span class="text-secondary-foreground">Estimasi Skor Akhir <span class="text-muted-foreground">(Skor &times; Bobot)</span></span>
            <strong id="preview_skor_akhir" class="text-sm font-semibold text-primary">—</strong>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_hasil_kpi" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
