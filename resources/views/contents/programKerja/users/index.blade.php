@extends('layouts.app')

@section('title', 'Tim Manajemen Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])
    @livewire('program-kerja.user-manajemen', ['programKerjaId' => $programKerja->id])
@endsection
