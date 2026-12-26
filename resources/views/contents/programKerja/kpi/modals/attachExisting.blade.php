<x-modal id="modal_attach_existing_kpi" title="Hubungkan KPI yang Sudah Ada" size="max-w-[520px]">
    <form id="form_attach_existing_kpi" class="flex flex-col gap-4" novalidate>
        @csrf
        <input type="hidden" name="programKerja" value="{{ $programKerja->id }}" />

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="existing_kpi_select">Pilih KPI Instansi</label>
            <select id="existing_kpi_select" name="existingKpiId" class="kt-select" required>
                <option value="">Ketik untuk mencari KPI yang sudah ada...</option>
                @foreach($existingKpis as $ek)
                    @php
                        $ekNama = $ek->namaKpi ? $ek->namaKpi->nama : $ek->nama;
                        $ekArea = $ek->areaKinerjaUtama?->nama;
                    @endphp
                    <option value="{{ $ek->id }}">
                        {{ $ekNama }} ({{ $ek->tahun }}@if($ekArea) — {{ $ekArea }}@endif)
                    </option>
                @endforeach
            </select>
            <span class="text-2xs text-secondary-foreground">Gunakan opsi ini bila KPI sudah dibuat sebelumnya di menu Data KPI agar tidak terjadi duplikasi.</span>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_attach_existing_kpi" class="kt-btn kt-btn-primary kt-btn-sm">Hubungkan KPI</button>
    </x-slot:footer>
</x-modal>
