@extends('layouts.app')

@section('title', 'Daftar Promosi Produk')

@section('content')
    <x-page-header title="Promosi Produk"
                   subtitle="Penawaran produk dan layanan terbaru dari Jaya Institute Indonesia" />

    @livewire('setting.promosi-produk-list-show', ['mode' => 'list'])

    <x-modal id="modal_detail_promosi" title="Detail Promosi Produk" size="max-w-xl">
        @livewire('setting.detail-promosi-produk')
        <div class="flex justify-end pt-4 mt-4 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </div>
    </x-modal>
@endsection

@push('scripts')
<script>
    function detailPromosi(id) {
        if (window.Livewire) Livewire.dispatch('dataPromosiProduk', { id: id });
        App.openModal('modal_detail_promosi');
    }
</script>
@endpush
