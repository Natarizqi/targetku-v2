@extends('layouts.app')

@section('title', 'Semua Bahasan Forum')

@section('content')
    <x-page-header title="Forum Diskusi" subtitle="Jelajahi seluruh diskusi aktif di lingkungan instansi Anda">
        @if(auth()->user()?->canAccessRoute('forum.index'))
            <x-slot:actions>
                <a href="{{ route('forum.index') }}" class="kt-btn kt-btn-primary kt-btn-sm">
                    <i class="ki-filled ki-notepad-edit text-sm"></i>
                    Kelola Bahasan Saya
                </a>
            </x-slot:actions>
        @endif
    </x-page-header>

    <div class="mb-5 max-w-md">
        <div class="kt-input">
            <i class="ki-filled ki-magnifier text-muted-foreground"></i>
            <input type="text" id="search_forum_input" placeholder="Cari topik atau isi bahasan..." />
        </div>
    </div>

    @livewire('instansi.forum.forum')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    let timer = null;
    document.getElementById('search_forum_input')?.addEventListener('input', (e) => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            if (window.Livewire) {
                window.Livewire.dispatch('cariData', { term: e.target.value });
            }
        }, 300);
    });
});
</script>
@endpush
