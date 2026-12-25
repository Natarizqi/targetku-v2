@extends('layouts.app')

@section('title', 'Daftar Panduan Sistem')

@section('content')
    <x-page-header title="Panduan Sistem"
                   subtitle="Dokumentasi langkah demi langkah dan berkas petunjuk penggunaan TargetKu" />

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
