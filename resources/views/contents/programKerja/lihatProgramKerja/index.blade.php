@extends('layouts.app')

@section('title', 'Ringkasan Program Kerja')

@section('content')
    @php $prokerId = $programKerja->id ?? request()->route('programKerjaId'); @endphp

    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $prokerId])

    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
        <x-stat-card label="Semua Pekerjaan" :value="$programKerja->semuaPekerjaan ?? 0" />
        <x-stat-card label="Selesai" :value="$programKerja->selesai ?? 0" :accent="true" />
        <x-stat-card label="Dikerjakan" :value="$programKerja->dikerjakan ?? 0" />
        <x-stat-card label="Daftar Tunggu" :value="$programKerja->daftartunggu ?? 0" />
        <x-stat-card label="Ditunda" :value="$programKerja->ditunda ?? 0" />
        <x-stat-card label="Terlambat" :value="$programKerja->terlambat ?? 0" />
    </div>

    <div class="mb-6">
        @livewire('program-kerja.status-biaya-program-kerja', ['programKerjaId' => $prokerId])
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7">
            <x-card title="Pekerjaan Terbaru" subtitle="Daftar pekerjaan pada program kerja ini" bodyClass="p-0">
                @if(!empty($pekerjaanSaya) && $pekerjaanSaya->isNotEmpty())
                    <div class="divide-y divide-border">
                        @foreach($pekerjaanSaya as $item)
                            <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-foreground truncate">{{ $item->judul }}</div>
                                    <div class="text-xs text-muted-foreground">
                                        Leader: {{ $item->leader->nama_lengkap ?? '-' }} · Batas {{ $item->batas_waktu_human }}
                                    </div>
                                </div>
                                <div class="shrink-0">{!! $item->status_pekerjaan_human !!}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state icon="ki-filled ki-briefcase" title="Belum ada pekerjaan" />
                @endif
            </x-card>
        </div>

        <div class="lg:col-span-5 flex flex-col gap-5">
            <x-card title="Dokumen Pendukung" :subtitle="($jumlahDokumen ?? 0) . ' file tersimpan'" bodyClass="p-0">
                @if(!empty($dokumenPendukung) && $dokumenPendukung->isNotEmpty())
                    <div class="divide-y divide-border">
                        @foreach($dokumenPendukung as $doc)
                            <div class="px-5 py-3 flex items-center justify-between gap-3 text-xs">
                                <span class="truncate text-foreground font-medium">{{ $doc->nama_dokumen }}</span>
                                <a href="{{ route('program-kerja.dokumen.show', [$prokerId, $doc->id]) }}" class="kt-link shrink-0">Unduh</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state icon="ki-filled ki-document" title="Belum ada dokumen pendukung" />
                @endif
            </x-card>

            <x-card title="Kontribusi Manajemen" subtitle="Ringkasan beban pekerjaan anggota" bodyClass="p-0">
                @if(!empty($kontribusiManajemen?->user) && $kontribusiManajemen->user->isNotEmpty())
                    <div class="divide-y divide-border">
                        @foreach($kontribusiManajemen->user as $m)
                            <div class="px-5 py-3 flex items-center justify-between gap-3 text-xs">
                                <span class="font-medium text-foreground">{{ $m->nama_lengkap }}</span>
                                <span class="text-muted-foreground tabular-nums">{{ $m->selesai ?? 0 }}/{{ $m->totalPekerjaan ?? 0 }} selesai</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state icon="ki-filled ki-users" title="Belum ada data kontribusi" />
                @endif
            </x-card>
        </div>
    </div>
@endsection
