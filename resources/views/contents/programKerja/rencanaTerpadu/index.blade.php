@extends('layouts.app')

@section('title', 'Rencana Terpadu')

@section('content')
    <x-page-header title="Rencana Terpadu" subtitle="Susun Target KPI, Program Kerja, Anggaran, dan daftar Pekerjaan dalam satu alur penyimpanan">
        <x-slot:actions>
            <a href="{{ route('data-kpi.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-chart-line-up text-xs"></i>
                Data KPI
            </a>
            <a href="{{ route('program-kerja.semua.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-left text-xs"></i>
                Semua Program Kerja
            </a>
        </x-slot:actions>
    </x-page-header>

    <form id="form_rencana_terpadu" method="POST" action="{{ route('program-kerja.rencana-terpadu.store') }}" novalidate class="flex flex-col gap-5 pb-6">
        @csrf
        <input type="hidden" id="rt_mode_kpi" name="modeKpi" value="{{ $prefillKpiId ? 'existing' : 'new' }}" />
        <input type="hidden" id="rt_mode_proker" name="modeProker" value="new" />

        {{-- Konteks Bersama: Instansi & Tahun --}}
        <div class="kt-card p-5">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h2 class="text-sm font-semibold text-foreground">Konteks Perencanaan</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">Pilih instansi dan tahun satu kali — seluruh opsi KPI, Program Kerja, SDM, dan Prioritas akan menyesuaikan otomatis.</p>
                </div>

                <div class="flex flex-wrap items-end gap-3 shrink-0">
                    @if($isAdmin)
                        <div class="flex flex-col gap-1 w-full sm:w-[260px]">
                            <label class="kt-form-label text-xs" for="rt_instansi_id">Instansi</label>
                            <select id="rt_instansi_id" name="instansiId" class="kt-select kt-select-sm" required>
                                <option value="">Pilih Instansi</option>
                                @foreach($instansi as $inst)
                                    <option value="{{ $inst->id }}" @selected((int) $inst->id === (int) $defaultInstansiId)>{{ $inst->nama_instansi }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" id="rt_instansi_id" name="instansiId" value="{{ $defaultInstansiId }}" />
                    @endif

                    <div class="flex flex-col gap-1 w-full sm:w-[130px]">
                        <label class="kt-form-label text-xs" for="rt_tahun">Tahun</label>
                        <select id="rt_tahun" name="tahun" class="kt-select kt-select-sm" required>
                            @foreach($tahunList as $th)
                                <option value="{{ $th }}" @selected((int) $th === (int) $defaultTahun)>{{ $th }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Blok 1: Target KPI --}}
        @include('contents.programKerja.rencanaTerpadu.partials.blok-kpi')

        {{-- Blok 2: Program Kerja & Anggaran --}}
        @include('contents.programKerja.rencanaTerpadu.partials.blok-proker')

        {{-- Blok 3: Rincian Pekerjaan --}}
        @include('contents.programKerja.rencanaTerpadu.partials.blok-pekerjaan')

        {{-- Sticky Bottom Action Bar --}}
        <div class="sticky bottom-3 z-20 rounded-xl border border-border bg-card/95 backdrop-blur-sm shadow-md px-5 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-col gap-0.5 min-w-0">
                <span class="text-[11px] font-medium text-muted-foreground">Ringkasan Rencana</span>
                <div id="rt_sticky_summary" class="text-xs sm:text-sm font-medium text-foreground truncate tabular-nums">
                    KPI Baru · Proker Baru · 1 Pekerjaan · Total Rp 0
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ url()->previous() ?: route('program-kerja.semua.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                    Batal
                </a>
                <button type="submit" id="rt_btn_submit" class="kt-btn kt-btn-primary kt-btn-sm">
                    <i class="ki-filled ki-check-circle text-sm"></i>
                    Simpan Rencana Terpadu
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    @include('contents.programKerja.rencanaTerpadu.js.context')
    @include('contents.programKerja.rencanaTerpadu.js.repeater')
    @include('contents.programKerja.rencanaTerpadu.js.submit')
@endpush
