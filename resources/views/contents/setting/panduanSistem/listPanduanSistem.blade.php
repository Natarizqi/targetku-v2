@extends('layouts.app')

@section('title', 'Daftar Panduan Sistem')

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

    <x-modal id="modal_detail_panduan" title="Detail Panduan Sistem" size="max-w-xl">
        @livewire('setting.detail-panduan-sistem')
        <div class="flex justify-end pt-4 mt-4 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </div>
    </x-modal>
@endsection

@push('scripts')
<script>
    function detailPanduan(id) {
        if (window.Livewire) Livewire.dispatch('dataPanduanSistem', { id: id });
        App.openModal('modal_detail_panduan');
    }
</script>
@endpush
