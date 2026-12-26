<div class="kt-card overflow-hidden">
    <div class="px-5 py-4 border-b border-border flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="size-7 rounded-lg bg-primary text-primary-foreground text-xs font-semibold inline-flex items-center justify-center shrink-0">1</span>
            <div>
                <h3 class="text-sm font-semibold text-foreground">Target KPI</h3>
                <p class="text-xs text-muted-foreground">Buat indikator kinerja baru, pilih KPI yang sudah ada, atau lewati jika tidak terkait KPI.</p>
            </div>
        </div>

        <div class="inline-flex items-center p-1 rounded-lg bg-muted/60 border border-border" role="tablist" aria-label="Mode KPI">
            <button type="button" data-rt-kpi-mode="new"
                    class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors {{ !$prefillKpiId ? 'bg-card text-foreground shadow-xs' : 'text-secondary-foreground hover:text-foreground' }}">
                Buat KPI Baru
            </button>
            <button type="button" data-rt-kpi-mode="existing"
                    class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors {{ $prefillKpiId ? 'bg-card text-foreground shadow-xs' : 'text-secondary-foreground hover:text-foreground' }}">
                Pakai KPI Eksisting
            </button>
            <button type="button" data-rt-kpi-mode="none"
                    class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors text-secondary-foreground hover:text-foreground">
                Tanpa KPI
            </button>
        </div>
    </div>

    <div class="p-5">
        {{-- Mode: Buat KPI Baru --}}
        <div id="rt_kpi_panel_new" class="{{ $prefillKpiId ? 'hidden' : '' }} flex flex-col gap-4">
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_area_kinerja">Area Kinerja Utama (Opsional)</label>
                    <select id="rt_area_kinerja" name="areaKinerja" class="kt-select">
                        <option value="">Tanpa Area Kinerja</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_nama_kpi">Nama KPI <span class="text-destructive">*</span></label>
                    <input type="text" id="rt_nama_kpi" name="namaKpi" class="kt-input" placeholder="Contoh: Persentase Digitalisasi Layanan Administrasi" />
                </div>
            </div>

            <div class="grid sm:grid-cols-4 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_pembanding_kpi">Pembanding <span class="text-destructive">*</span></label>
                    <select id="rt_pembanding_kpi" name="pembandingKpi" class="kt-select">
                        @foreach($pembandingKpi as $p)
                            <option value="{{ $p['id'] }}">{{ $p['code'] }} ({{ $p['view'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_target_kpi">Target <span class="text-destructive">*</span></label>
                    <input type="number" step="any" id="rt_target_kpi" name="targetKpi" class="kt-input tabular-nums" placeholder="100" />
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_unit_pengukuran">Satuan <span class="text-destructive">*</span></label>
                    <select id="rt_unit_pengukuran" name="unitPengukuran" class="kt-select">
                        @foreach($unitPengukuran as $u)
                            <option value="{{ $u['id'] }}">{{ $u['view'] }} ({{ $u['code'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="kt-form-label text-sm" for="rt_bobot_kpi">Bobot (%) <span class="text-destructive">*</span></label>
                    <input type="number" step="any" id="rt_bobot_kpi" name="bobotKpi" class="kt-input tabular-nums" min="0" max="100" placeholder="20" />
                </div>
            </div>
        </div>

        {{-- Mode: Pakai KPI Eksisting --}}
        <div id="rt_kpi_panel_existing" class="{{ $prefillKpiId ? '' : 'hidden' }} flex flex-col gap-3">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="rt_existing_kpi_id">Pilih KPI Eksisting <span class="text-destructive">*</span></label>
                <select id="rt_existing_kpi_id" name="existingKpiId" class="kt-select">
                    <option value="">Pilih KPI...</option>
                </select>
            </div>
            <div id="rt_existing_kpi_preview" class="hidden rounded-lg border border-border bg-muted/40 p-3 text-xs flex flex-wrap items-center gap-x-5 gap-y-1.5"></div>
        </div>

        {{-- Mode: Tanpa KPI --}}
        <div id="rt_kpi_panel_none" class="hidden rounded-lg border border-dashed border-border p-4 text-xs text-muted-foreground">
            Rencana ini akan disimpan tanpa menautkan KPI. Anda tetap dapat menghubungkan KPI kapan saja dari tab <strong>KPI</strong> pada halaman Program Kerja.
        </div>
    </div>
</div>
