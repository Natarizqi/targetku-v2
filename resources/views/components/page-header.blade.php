@props([
    'title',
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center lg:items-end justify-between gap-4 pb-6']) }}>
    <div class="flex flex-col justify-center gap-1.5">
        <h1 class="text-xl font-medium leading-none text-mono">
            {{ $title }}
        </h1>
        @if($subtitle)
            <p class="text-sm font-normal text-secondary-foreground">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if(isset($actions) && !$actions->isEmpty())
        <div class="flex flex-wrap items-center gap-2.5">
            {{ $actions }}
        </div>
    @endif
</div>
