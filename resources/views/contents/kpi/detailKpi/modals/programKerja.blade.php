<x-modal id="modal_add_proker_kpi" title="Hubungkan Program Kerja" size="max-w-[500px]">
    <form id="form_add_proker_kpi" class="flex flex-col gap-4" novalidate>
        @csrf
        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="select_proker_kpi">Cari &amp; Pilih Program Kerja</label>
            <select id="select_proker_kpi" name="programKerja" class="kt-select" required>
                <option value="">Ketik untuk mencari program kerja...</option>
                @foreach($availableProgramKerja as $proker)
                    <option value="{{ $proker->id }}">{{ $proker->nama_program_kerja }}</option>
                @endforeach
            </select>
            <span class="text-2xs text-secondary-foreground">Program kerja yang terhubung akan ikut dihitung progres &amp; realisasi anggarannya pada KPI ini.</span>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Batal</button>
        <button type="submit" form="form_add_proker_kpi" class="kt-btn kt-btn-primary kt-btn-sm">Hubungkan</button>
    </x-slot:footer>
</x-modal>
