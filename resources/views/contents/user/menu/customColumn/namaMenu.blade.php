@php
    $isSection = (int) $menu->section_menu === 1;
    $depth = (int) ($menu->tree_depth ?? ($menu->parent_menu ? 1 : 0));
@endphp

@if($isSection)
    <div class="inline-flex items-center gap-1.5">
        <span class="size-1.5 rounded-full bg-primary shrink-0"></span>
        <span class="text-xs font-semibold uppercase tracking-wider text-primary">{{ $menu->nama_menu }}</span>
    </div>
@elseif($depth > 0)
    <div class="flex items-center gap-1.5" style="padding-left: {{ $depth * 18 }}px">
        <span class="text-muted-foreground select-none">↳</span>
        <span class="text-sm text-foreground">{{ $menu->nama_menu }}</span>
    </div>
@else
    <span class="text-sm font-medium text-foreground">{{ $menu->nama_menu }}</span>
@endif
