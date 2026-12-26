@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
    <x-page-header title="Pengaturan Profil" subtitle="Perbarui informasi profil akun, identitas, dan foto atau logo Anda">
        <x-slot:actions>
            <a href="{{ route('ganti-password.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                <i class="ki-filled ki-lock text-sm"></i>
                Ganti Password
            </a>
        </x-slot:actions>
    </x-page-header>

    @if($userType === 'App\Models\DataInstansi' && $profile)
        @include('contents.instansi.settingProfil.partials.instansi')
    @elseif($userType === 'App\Models\DataManajemen' && $profile)
        @include('contents.instansi.settingProfil.partials.manajemen')
    @else
        @include('contents.instansi.settingProfil.partials.admin')
    @endif
@endsection

@push('scripts')
    @include('contents.instansi.settingProfil.js.form')
@endpush
