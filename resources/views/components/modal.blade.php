@props([
    'id',
    'title',
    'size' => 'max-w-[600px]',
])

<div class="kt-modal" data-kt-modal="true" id="{{ $id }}">
    <div class="kt-modal-content {{ $size }} top-[6%] max-h-[88vh] flex flex-col">
        <div class="kt-modal-header shrink-0">
            <h3 class="kt-modal-title text-base font-medium text-mono" data-modal-title>{{ $title }}</h3>
            <button type="button" class="kt-btn kt-btn-sm kt-btn-icon kt-btn-ghost" data-kt-modal-dismiss="true" aria-label="Tutup">
                <i class="ki-filled ki-cross text-sm"></i>
            </button>
        </div>

        @if(isset($subheader))
            <div class="shrink-0 px-5 py-3 border-b border-border bg-background">
                {{ $subheader }}
            </div>
        @endif

        <div class="kt-modal-body py-5 flex-1 min-h-0 overflow-y-auto">
            {{ $slot }}
        </div>

        @if(isset($footer))
            <div class="kt-modal-footer shrink-0 justify-end gap-2.5 border-t border-border">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
