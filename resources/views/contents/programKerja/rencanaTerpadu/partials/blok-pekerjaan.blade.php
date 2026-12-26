<div class="kt-card overflow-hidden">
    <div class="px-5 py-4 border-b border-border flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="size-7 rounded-lg bg-primary text-primary-foreground text-xs font-semibold inline-flex items-center justify-center shrink-0">3</span>
            <div>
                <h3 class="text-sm font-semibold text-foreground">Rincian Pekerjaan</h3>
                <p class="text-xs text-muted-foreground">Tambahkan satu atau beberapa pekerjaan sekaligus — otomatis terhubung ke KPI (Blok 1) dan Program Kerja (Blok 2).</p>
            </div>
        </div>

        <button type="button" id="rt_btn_add_pekerjaan" class="kt-btn kt-btn-outline kt-btn-sm">
            <i class="ki-filled ki-plus text-xs"></i>
            Tambah Baris Pekerjaan
        </button>
    </div>

    {{-- Live Budget Summary Strip --}}
    <div class="px-5 py-3 bg-muted/35 border-b border-border flex flex-wrap items-center justify-between gap-3 text-xs tabular-nums">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
            <span>Jumlah: <strong id="rt_sum_count" class="text-foreground">0 pekerjaan</strong></span>
            <span>Total Anggaran Pekerjaan: <strong id="rt_sum_pekerjaan" class="text-foreground">Rp 0</strong></span>
            <span>Pagu / Sisa Proker: <strong id="rt_sum_pagu" class="text-foreground">Rp 0</strong></span>
        </div>
        <span id="rt_sum_status" class="kt-badge kt-badge-xs kt-badge-light kt-badge-success">Sesuai pagu</span>
    </div>

    <div class="p-5 flex flex-col gap-3">
        <div id="rt_pekerjaan_list" class="flex flex-col gap-3"></div>

        <div id="rt_pekerjaan_empty" class="hidden rounded-lg border border-dashed border-border py-8 px-4 text-center">
            <p class="text-xs text-muted-foreground">Belum ada baris pekerjaan. Klik <strong>+ Tambah Baris Pekerjaan</strong> jika ingin langsung menyusun rincian pekerjaan sekarang.</p>
        </div>
    </div>
</div>
