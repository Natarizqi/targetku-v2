<div class="kt-card p-4 mb-5">
    <form method="GET" action="{{ $action }}" id="form_periode_laporan" class="flex flex-col lg:flex-row lg:items-end justify-between gap-3">
        <input type="hidden" id="filter_tanggal_gabungan" name="tanggal" value="{{ $tanggal }}" />

        <div class="flex flex-col sm:flex-row sm:items-end gap-3 grow">
            <div class="flex flex-col gap-1 w-full sm:w-[170px]">
                <label class="text-xs font-medium text-secondary-foreground" for="laporan_start_date">Dari Tanggal</label>
                <input type="date"
                       id="laporan_start_date"
                       name="start_date"
                       value="{{ $startDate }}"
                       class="kt-input kt-input-sm tabular-nums" />
            </div>
            <div class="flex flex-col gap-1 w-full sm:w-[170px]">
                <label class="text-xs font-medium text-secondary-foreground" for="laporan_end_date">Sampai Tanggal</label>
                <input type="date"
                       id="laporan_end_date"
                       name="end_date"
                       value="{{ $endDate }}"
                       class="kt-input kt-input-sm tabular-nums" />
            </div>
            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm shrink-0">
                <i class="ki-filled ki-filter text-sm"></i>
                Terapkan Periode
            </button>
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-xs text-muted-foreground me-1">Preset:</span>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" data-date-preset="month">Bulan Ini</button>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" data-date-preset="quarter">Kuartal Ini</button>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-xs" data-date-preset="year">Tahun Ini</button>
        </div>
    </form>
</div>
