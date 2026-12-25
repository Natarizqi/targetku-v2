@extends('layouts.app')

@section('title', 'Aktifitas Program Kerja')

@section('content')
    @php $prokerId = request()->route('programKerjaId'); @endphp

    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $prokerId])

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <x-card title="Pekerjaan per Manajemen" subtitle="Daftar pekerjaan berdasarkan penanggung jawab">
            @livewire('program-kerja.pekerjaan-by-manajemen', ['programKerjaId' => $prokerId])
        </x-card>

        <x-card title="Rencana Aktifitas per Manajemen" subtitle="Jadwal aktifitas dan target waktu pelaksanaan">
            @livewire('program-kerja.rencana-aktifitas-by-manajemen', ['programKerjaId' => $prokerId])
        </x-card>
    </div>
@endsection
