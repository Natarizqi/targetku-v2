@props([
    'editOnClick' => null,
    'editOnclick' => null,
    'editUrl' => null,
    'deleteOnClick' => null,
    'deleteOnclick' => null,
    'deleteUrl' => null,
    'deleteTable' => null,
    'showUrl' => null,
])

@php
    $resolvedEditOnClick = $editOnClick ?? $editOnclick;
    $resolvedDeleteOnClick = $deleteOnClick ?? $deleteOnclick;
@endphp

<div class="inline-flex items-center gap-1.5">
    @if($showUrl)
        <a href="{{ $showUrl }}" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" title="Lihat detail">
            <i class="ki-filled ki-eye text-sm"></i>
        </a>
    @endif

    @if($editUrl)
        <a href="{{ $editUrl }}" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" title="Ubah">
            <i class="ki-filled ki-notepad-edit text-sm"></i>
        </a>
    @elseif($resolvedEditOnClick)
        <button type="button" onclick="{{ $resolvedEditOnClick }}" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" title="Ubah">
            <i class="ki-filled ki-notepad-edit text-sm"></i>
        </button>
    @endif

    @if($deleteUrl)
        <button type="button"
                onclick="App.confirmDelete('{{ $deleteUrl }}', { tableSelector: '{{ $deleteTable }}' })"
                class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
                title="Hapus">
            <i class="ki-filled ki-trash text-sm"></i>
        </button>
    @elseif($resolvedDeleteOnClick)
        <button type="button"
                onclick="{{ $resolvedDeleteOnClick }}"
                class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost text-destructive hover:text-destructive"
                title="Hapus">
            <i class="ki-filled ki-trash text-sm"></i>
        </button>
    @endif

    {{ $slot }}
</div>
