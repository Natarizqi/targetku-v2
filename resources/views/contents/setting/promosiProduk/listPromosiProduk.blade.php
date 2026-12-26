@extends('layouts.app')

@section('title', 'Promosi Produk')

@section('content')
    <x-page-header title="Promosi Produk"
                   subtitle="Program pendampingan, pelatihan, dan penawaran layanan resmi dari Jaya Institute Indonesia">
        @if(auth()->user()?->canAccessRoute('promosi-produk.index'))
            <x-slot:actions>
                <a href="{{ route('promosi-produk.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                    <i class="ki-filled ki-setting-2 text-sm"></i>
                    Kelola Promosi
                </a>
            </x-slot:actions>
        @endif
    </x-page-header>

    @livewire('setting.promosi-produk-list-show', ['mode' => 'list'])

    <x-modal id="modal_detail_promosi" title="Detail Program & Promosi" size="max-w-[620px]">
        @livewire('setting.detail-promosi-produk')
        <x-slot:footer>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </x-slot:footer>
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
