@php
    $activeTab = $activeTab ?? 'tampilan';
    $tabs = [
        'tampilan' => [
            'label' => 'Tampilan & Logo',
            'icon' => 'ki-filled ki-picture',
            'route' => 'pengaturan-tampilan.index',
        ],
        'pesan' => [
            'label' => 'Pesan Sistem',
            'icon' => 'ki-filled ki-notification-bing',
            'route' => 'setting.pesan-sistem.index',
        ],
        'term' => [
            'label' => 'Syarat & Kebijakan',
            'icon' => 'ki-filled ki-document',
            'route' => 'setting.term.index',
        ],
    ];
@endphp

<div class="flex flex-wrap items-center gap-1.5 border-b border-border mb-5 pb-3">
    @foreach($tabs as $key => $tab)
        @if(auth()->user()?->canAccessRoute($tab['route']))
            @php $isActive = $activeTab === $key; @endphp
            <a href="{{ route($tab['route']) }}"
               class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-xs font-medium transition-colors {{ $isActive ? 'bg-primary text-primary-foreground shadow-xs' : 'text-secondary-foreground hover:bg-accent hover:text-foreground' }}">
                <i class="{{ $tab['icon'] }} text-sm"></i>
                <span>{{ $tab['label'] }}</span>
            </a>
        @endif
    @endforeach
</div>
