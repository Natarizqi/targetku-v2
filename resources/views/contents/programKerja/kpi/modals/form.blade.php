<x-modal id="modal_kpi_proker" title="Buat KPI Program Kerja" size="max-w-[560px]">
    <form id="form_kpi_proker" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="kpi_proker_id" value="" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="kp_areaKinerja">Area Kinerja Utama (Opsional)</label>
            <select id="kp_areaKinerja" name="areaKinerja" class="kt-select">
                <option value="">Tanpa Area Kinerja</option>
                @foreach($areaKinerja as $ak)
                    <option value="{{ $ak->id }}">{{ $ak->nama }} ({{ $ak->tahun }})</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="kp_namaKpi">Nama KPI</label>
            <input type="text" id="kp_namaKpi" name="namaKpi" class="kt-input" placeholder="Nama indikator KPI" required />
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kp_pembanding">Pembanding</label>
                <select id="kp_pembanding" name="pembandingKpi" class="kt-select" required>
                    @foreach($pembandingKpi as $p)
                        <option value="{{ $p['id'] }}">{{ $p['code'] }} ({{ $p['view'] }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kp_target">Target</label>
                <input type="number" step="any" id="kp_target" name="targetKpi" class="kt-input tabular-nums" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kp_unit">Satuan</label>
                <select id="kp_unit" name="unitPengukuran" class="kt-select" required>
                    @foreach($unitPengukuran as $u)
                        <option value="{{ $u['id'] }}">{{ $u['view'] }} ({{ $u['code'] }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="kp_bobot">Bobot (%)</label>
            <input type="number" step="any" id="kp_bobot" name="bobotKpi" class="kt-input tabular-nums" required />
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_kpi_proker" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
