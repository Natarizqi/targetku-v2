@extends('layouts.app')

@section('title', 'Daftar Premium Bonus')

@section('content')
    <x-page-header title="Premium Bonus"
                   subtitle="Akses materi eksklusif, template, dan bonus pendukung untuk pengguna terdaftar">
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

    <x-modal id="modal_detail_bonus" title="Detail Premium Bonus" size="max-w-xl">
        @livewire('setting.detail-premium-bonus')
        <div class="flex justify-end pt-4 mt-4 border-t border-border">
            <button type="button" class="kt-btn kt-btn-outline kt-btn-sm" data-kt-modal-dismiss="true">Tutup</button>
        </div>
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
