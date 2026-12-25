@props([
    'title' => null,
    'subtitle' => null,
    'tableId',
])

<div {{ $attributes->merge(['class' => 'kt-card kt-card-grid min-w-full']) }}>
    @if($title || isset($toolbar))
        <div class="kt-card-header flex-wrap gap-3 py-4">
            <div class="flex flex-col gap-0.5">
                @if($title)
                    <h3 class="kt-card-title text-base font-medium text-mono">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <span class="text-xs text-muted-foreground">{{ $subtitle }}</span>
                @endif
            </div>
            @if(isset($toolbar))
                <div class="flex flex-wrap items-center gap-2.5">
                    {{ $toolbar }}
                </div>
            @endif
        </div>
    @endif

    @if(isset($filters))
        <div class="px-5 py-3.5 border-b border-border bg-muted/20 flex flex-wrap items-end gap-3">
            {{ $filters }}
        </div>
    @endif

    <div class="kt-card-content p-0">
        <div class="kt-scrollable-x-auto">
            <table id="{{ $tableId }}" class="kt-table align-middle text-sm w-full">
                <thead>
                    {{ $thead }}
                </thead>
                <tbody>
                    {{ $slot }}
                </tbody>
            </table>
        </div>
    </div>
</div>
