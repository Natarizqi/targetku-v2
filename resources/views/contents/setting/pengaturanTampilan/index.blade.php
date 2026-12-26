@extends('layouts.app')

@section('title', 'Pengaturan Tampilan')

@section('content')
    <x-page-header title="Pengaturan Tampilan"
                   subtitle="Atur logo aplikasi, sidebar, halaman login, dan favicon platform" />

    @include('contents.setting.partials.systemTabs', ['activeTab' => 'tampilan'])

    @php
        $items = [
            'logo_sidebar' => [
                'label' => 'Logo Sidebar',
                'desc' => 'Ditampilkan pada bagian atas sidebar desktop (format PNG/SVG transparan disarankan).',
            ],
            'logo_menu_manajemen' => [
                'label' => 'Logo Menu Mobile',
                'desc' => 'Ditampilkan pada bilah navigasi perangkat mobile dan layar kecil.',
            ],
            'logo_login_page' => [
                'label' => 'Logo Halaman Login',
                'desc' => 'Ditampilkan di header formulir masuk dan registrasi instansi.',
            ],
            'logo_aplikasi' => [
                'label' => 'Logo Aplikasi Utama',
                'desc' => 'Digunakan pada landing page dan kop dokumen sistem.',
            ],
            'favicon' => [
                'label' => 'Favicon Browser',
                'desc' => 'Ikon kecil pada tab browser (ukuran ideal 64x64 px PNG/ICO).',
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach($items as $param => $meta)
            @php
                $row = $tampilan[$param] ?? ['isi' => '', 'base64_image' => ''];
                $hasImg = !empty($row['base64_image']);
            @endphp
            <div class="kt-card p-5 flex flex-col justify-between gap-4" data-param-card="{{ $param }}">
                <div class="flex flex-col gap-1">
                    <h3 class="text-sm font-semibold text-foreground">{{ $meta['label'] }}</h3>
                    <p class="text-xs text-muted-foreground">{{ $meta['desc'] }}</p>
                </div>

                <div class="h-32 rounded-lg border border-dashed border-border bg-muted/20 flex items-center justify-center p-4 overflow-hidden">
                    <img id="preview_{{ $param }}"
                         src="{{ $hasImg ? 'data:image/png;base64,' . $row['base64_image'] : '' }}"
                         alt="{{ $meta['label'] }}"
                         class="max-h-24 w-auto object-contain {{ $hasImg ? '' : 'hidden' }}" />
                    <div id="placeholder_{{ $param }}" class="flex flex-col items-center gap-1.5 text-muted-foreground {{ $hasImg ? 'hidden' : '' }}">
                        <i class="ki-filled ki-picture text-2xl"></i>
                        <span class="text-xs">Belum ada gambar</span>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 pt-2 border-t border-border">
                    <label class="kt-btn kt-btn-outline kt-btn-sm cursor-pointer">
                        <i class="ki-filled ki-file-up text-sm"></i>
                        Unggah
                        <input type="file"
                               accept="image/*"
                               class="hidden"
                               onchange="uploadTampilan('{{ $param }}', this)" />
                    </label>
                    <button type="button"
                            id="btn_hapus_{{ $param }}"
                            onclick="hapusTampilan('{{ $param }}')"
                            class="kt-btn kt-btn-sm kt-btn-ghost text-destructive {{ $hasImg ? '' : 'hidden' }}">
                        <i class="ki-filled ki-trash text-sm"></i>
                        Hapus
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('scripts')
    @include('contents.setting.pengaturanTampilan.js.upload')
@endpush
