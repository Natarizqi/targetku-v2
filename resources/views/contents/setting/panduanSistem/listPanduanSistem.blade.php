@extends('layouts.app')

@section('title', 'Panduan Sistem')

@section('content')
    <x-page-header title="Panduan Sistem"
                   subtitle="Dokumentasi langkah demi langkah dan berkas petunjuk penggunaan TargetKu">
        @if(auth()->user()?->canAccessRoute('panduan-sistem.index'))
            <x-slot:actions>
                <a href="{{ route('panduan-sistem.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                    <i class="ki-filled ki-setting-2 text-sm"></i>
                    Kelola Panduan
                </a>
            </x-slot:actions>
        @endif
    </x-page-header>

    @livewire('setting.panduan-sistem-list-show', ['mode' => 'list'])

    @include('contents.setting.panduanSistem.modals.detail')
@endsection

@push('scripts')
<script>
    function detailPanduan(id) {
        if (window.Livewire) Livewire.dispatch('dataPanduanSistem', { id: id });
        App.openModal('modal_detail_panduan');
    }
</script>
@endpush
