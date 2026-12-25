<x-modal id="modal_data_kpi" title="Tambah Data KPI" size="max-w-[580px]">
    <form id="form_data_kpi" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" id="data_kpi_id" value="" />

        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kpi_instansiId">Instansi</label>
                <select id="kpi_instansiId" name="instansiId" class="kt-select" required>
                    <option value="">Pilih Instansi</option>
                    @foreach($instansi as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="kpi_areaKinerja">Area Kinerja Utama (Opsional)</label>
            <select id="kpi_areaKinerja" name="areaKinerja" class="kt-select">
                <option value="">Tanpa Area Kinerja</option>
                @foreach($areaKinerja as $ak)
                    <option value="{{ $ak->id }}">{{ $ak->nama }} ({{ $ak->tahun }})</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="kpi_namaKpi">Nama KPI</label>
            <input type="text" id="kpi_namaKpi" name="namaKpi" class="kt-input" placeholder="Masukkan nama indikator KPI" required />
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kpi_pembanding">Pembanding</label>
                <select id="kpi_pembanding" name="pembandingKpi" class="kt-select" required>
                    @foreach($pembandingKpi as $p)
                        <option value="{{ $p['id'] }}">{{ $p['code'] }} ({{ $p['view'] }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kpi_target">Target</label>
                <input type="number" step="any" id="kpi_target" name="targetKpi" class="kt-input tabular-nums" placeholder="100" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kpi_unit">Satuan</label>
                <select id="kpi_unit" name="unitPengukuran" class="kt-select" required>
                    @foreach($unitPengukuran as $u)
                        <option value="{{ $u['id'] }}">{{ $u['view'] }} ({{ $u['code'] }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kpi_bobot">Bobot (%)</label>
                <input type="number" step="any" id="kpi_bobot" name="bobotKpi" class="kt-input tabular-nums" placeholder="Contoh: 20" required />
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="kpi_tahun">Tahun</label>
                <select id="kpi_tahun" name="tahunKpi" class="kt-select" required>
                    @foreach($tahun as $th)
                        <option value="{{ $th }}" @selected((int) $th === (int) date('Y'))>{{ $th }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_data_kpi" class="kt-btn kt-btn-primary kt-btn-sm">Simpan</button>
    </x-slot:footer>
</x-modal>
