@php
    $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin';
@endphp

<x-modal id="modal_import_manajemen" title="Impor Data Manajemen (Excel)" size="max-w-[640px]">
    <form id="form_import_manajemen" class="flex flex-col gap-4" enctype="multipart/form-data" novalidate>
        @csrf
        @if($isAdmin)
            <div class="flex flex-col gap-1.5">
                <label class="kt-form-label text-sm" for="import_instansi_id">Instansi Tujuan</label>
                <select id="import_instansi_id" name="instansi_id" class="kt-select" required>
                    <option value="">Pilih Instansi</option>
                    @foreach($instansiManajemen as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->nama_instansi }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="flex flex-col gap-1.5">
            <label class="kt-form-label text-sm" for="data_manajemen_import">File Excel (.xlsx / .xls)</label>
            <input type="file" id="data_manajemen_import" name="data_manajemen_import" class="kt-input pt-2" accept=".xlsx,.xls" required />
            <a href="{{ asset('assets/media/template/TemplateImportDataManajemen.xlsx') }}" class="text-xs kt-link mt-1 inline-flex items-center gap-1" download>
                <i class="ki-filled ki-file-down text-xs"></i>
                Unduh Template Import Data Manajemen
            </a>
        </div>
    </form>

    <div class="mt-5 pt-4 border-t border-border">
        @livewire('data-manajemen.import-result')
    </div>

    <x-slot:footer>
        <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        <button type="submit" form="form_import_manajemen" class="kt-btn kt-btn-primary kt-btn-sm">Proses Impor</button>
    </x-slot:footer>
</x-modal>
