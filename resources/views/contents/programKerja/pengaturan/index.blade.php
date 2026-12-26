@extends('layouts.app')

@section('title', 'Pengaturan Program Kerja')

@section('content')
    @php $isAdmin = (auth()->user()->user_type ?? '') === 'App\Models\Admin'; @endphp

    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-7">
            <x-card title="Pengaturan Umum" subtitle="Perbarui informasi umum, penanggung jawab, tenggat, dan status program kerja">
                <form id="form_pengaturan_proker" class="flex flex-col gap-4" novalidate>
                    @csrf

                    @if($isAdmin)
                        <div class="flex flex-col gap-1.5">
                            <label class="kt-form-label text-sm" for="set_instansiId">Instansi</label>
                            <select id="set_instansiId" name="instansiId" class="kt-select" required>
                                @foreach($instansi as $inst)
                                    <option value="{{ $inst->id }}" @selected($programKerja->instansi_id == $inst->id)>{{ $inst->nama_instansi }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="set_namaProgramKerja">Nama Program Kerja</label>
                        <input type="text" id="set_namaProgramKerja" name="namaProgramKerja" class="kt-input" value="{{ $programKerja->nama_program_kerja }}" required />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="set_deskripsi">Deskripsi</label>
                        <textarea id="set_deskripsi" name="deskripsi" rows="3" class="kt-textarea">{{ $programKerja->deskripsi }}</textarea>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="kt-form-label text-sm" for="set_batasWaktu">Batas Waktu</label>
                            <input type="date" id="set_batasWaktu" name="batasWaktu" class="kt-input tabular-nums" value="{{ \Carbon\Carbon::parse($programKerja->batas_waktu)->format('Y-m-d') }}" required />
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="kt-form-label text-sm" for="set_leaderProgramKerja">Leader</label>
                            <select id="set_leaderProgramKerja" name="leaderProgramKerja" class="kt-select" required>
                                <option value="{{ $programKerja->leader_id }}">{{ $programKerja->leader->nama_lengkap ?? 'Pilih Leader' }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="kt-form-label text-sm" for="set_statusProgramKerja">Status Program Kerja</label>
                            <select id="set_statusProgramKerja" name="statusProgramKerja" class="kt-select" required>
                                <option value="aktif" @selected($programKerja->status_program_kerja === 'aktif')>Aktif</option>
                                <option value="tidak" @selected($programKerja->status_program_kerja === 'tidak')>Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="kt-form-label text-sm" for="set_statusPengerjaan">Status Pengerjaan</label>
                            <select id="set_statusPengerjaan" name="statusPengerjaan" class="kt-select" required>
                                <option value="berjalan" @selected($programKerja->status_pengerjaan === 'berjalan')>Berjalan</option>
                                <option value="pending" @selected($programKerja->status_pengerjaan === 'pending')>Pending</option>
                                <option value="selesai" @selected($programKerja->status_pengerjaan === 'selesai')>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <input type="hidden" name="kategoriProker" value="{{ $programKerja->kategori_id }}" />

                    <div class="flex justify-end pt-3 border-t border-border">
                        <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Pengaturan</button>
                    </div>
                </form>
            </x-card>
        </div>

        <div class="lg:col-span-5">
            <x-datatable-card title="Unit Kerja Terlibat" subtitle="Unit kerja yang berkolaborasi pada program kerja ini" tableId="table_unit_kerja_proker">
                <x-slot:toolbar>
                    <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" onclick="openUnitKerjaProkerModal()">
                        <i class="ki-filled ki-plus text-xs"></i>
                        Tambah Unit Kerja
                    </button>
                </x-slot:toolbar>

                <x-slot:thead>
                    <tr>
                        <th>Nama Unit Kerja</th>
                        <th class="w-[70px]">Aksi</th>
                    </tr>
                </x-slot:thead>
            </x-datatable-card>
        </div>
    </div>

    @include('contents.programKerja.unitKerja.modals.form')
@endsection

@push('scripts')
    @include('contents.programKerja.pengaturan.js.form')
    @include('contents.programKerja.unitKerja.js.datatable')
    @include('contents.programKerja.unitKerja.js.crud')
@endpush
