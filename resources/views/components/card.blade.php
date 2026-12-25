@props([
    'title' => null,
    'subtitle' => null,
    'bodyClass' => 'p-5',
])

<div {{ $attributes->merge(['class' => 'kt-card']) }}>
    @if($title || isset($toolbar))
        <div class="kt-card-header flex-wrap gap-3">
            <div class="flex flex-col gap-0.5">
                @if($title)
                    <h3 class="kt-card-title text-base font-medium text-mono">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <span class="text-xs text-muted-foreground">{{ $subtitle }}</span>
                @endif
            </div>
            @if(isset($toolbar))
                <div class="kt-card-toolbar flex flex-wrap items-center gap-2">
                    {{ $toolbar }}
                </div>
            @endif
        </div>
    @endif

    <div class="kt-card-content {{ $bodyClass }}">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="kt-card-footer">
            {{ $footer }}
        </div>
    @endif
</div>
