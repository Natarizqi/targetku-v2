@extends('layouts.app')

@section('title', 'Anggota Pekerjaan')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerjaData->id])
    @livewire('program-kerja.anggota', ['programKerjaId' => $programKerjaData->id])
@endsection
