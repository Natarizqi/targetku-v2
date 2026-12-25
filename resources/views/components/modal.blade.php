@props([
    'id',
    'title',
    'size' => 'max-w-[600px]',
])

<div class="kt-modal" data-kt-modal="true" id="{{ $id }}">
    <div class="kt-modal-content {{ $size }} top-[8%]">
        <div class="kt-modal-header">
            <h3 class="kt-modal-title text-base font-medium text-mono" data-modal-title>{{ $title }}</h3>
            <button type="button" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" data-kt-modal-dismiss="true" aria-label="Tutup">
                <i class="ki-filled ki-cross text-sm"></i>
            </button>
        </div>

        <div class="kt-modal-body py-5 max-h-[75vh] overflow-y-auto">
            {{ $slot }}
        </div>

        @if(isset($footer))
            <div class="kt-modal-footer justify-end gap-2.5">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
