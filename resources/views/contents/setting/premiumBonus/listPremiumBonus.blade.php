@extends('layouts.app')

@section('title', 'Premium Bonus')

@section('content')
    <x-page-header title="Premium Bonus"
                   subtitle="Koleksi template kerja, e-book, dan checklist eksklusif yang siap diunduh oleh tim Anda">
        @if(auth()->user()?->canAccessRoute('premium-bonus.index'))
            <x-slot:actions>
                <a href="{{ route('premium-bonus.index') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                    <i class="ki-filled ki-setting-2 text-sm"></i>
                    Kelola Bonus
                </a>
            </x-slot:actions>
        @endif
    </x-page-header>

    @livewire('setting.premium-bonus-list-show', ['mode' => 'list'])

    <x-modal id="modal_detail_bonus" title="Detail Premium Bonus" size="max-w-[620px]">
        @livewire('setting.detail-premium-bonus')
        <x-slot:footer>
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </x-slot:footer>
    </x-modal>
@endsection

@push('scripts')
<script>
    function detailBonus(id) {
        if (window.Livewire) Livewire.dispatch('dataPremiumBonus', { id: id });
        App.openModal('modal_detail_bonus');
    }
</script>
@endpush
