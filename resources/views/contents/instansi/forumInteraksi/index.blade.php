@extends('layouts.app')

@section('title', $forum->judul ?? 'Diskusi Forum')

@section('content')
    @if($forum)
        <x-page-header :title="$forum->judul" :subtitle="'Oleh ' . ($forum->penulis->name ?? '-') . ' · ' . ($forum->waktu_create ?? '')">
            <x-slot:actions>
                <a href="{{ route('forum.semua-bahasan') }}" class="kt-btn kt-btn-outline kt-btn-sm">
                    <i class="ki-filled ki-left text-xs"></i>
                    Semua Bahasan
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-8 flex flex-col gap-5">
                <x-card title="Topik Diskusi">
                    <div class="prose prose-sm max-w-none text-foreground leading-relaxed whitespace-pre-line">{!! $forum->isi !!}</div>
                </x-card>

                <x-card title="Tulis Komentar">
                    <form id="form_send_komentar" class="flex flex-col gap-3" novalidate>
                        @csrf
                        <input type="hidden" name="forumId" value="{{ $forum->id }}" />

                        <div>
                            <textarea id="komentar_input" name="komentar" rows="3" class="kt-textarea w-full" placeholder="Tulis tanggapan atau komentar Anda..."></textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Kirim Komentar</button>
                        </div>
                    </form>
                </x-card>

                <x-card id="card_forum_komentar" title="Komentar" :subtitle="($forum->komentar_count ?? 0) . ' tanggapan'">
                    @livewire('instansi.forum.forum-komentar', ['forumId' => $forum->id])
                </x-card>
            </div>

            <div class="lg:col-span-4">
                <x-card title="Informasi Bahasan">
                    <div class="flex flex-col gap-3.5 text-xs">
                        <div>
                            <span class="text-muted-foreground block mb-0.5">Penulis</span>
                            <span class="font-medium text-foreground">{{ $forum->penulis->name ?? '-' }}</span>
                        </div>
                        <div class="pt-3 border-t border-border">
                            <span class="text-muted-foreground block mb-0.5">Tanggal Dibuat</span>
                            <span class="font-medium text-foreground tabular-nums">{{ $forum->waktu_create }}</span>
                        </div>
                        <div class="pt-3 border-t border-border">
                            <span class="text-muted-foreground block mb-0.5">Total Komentar</span>
                            <span class="font-medium text-foreground tabular-nums" data-forum-komentar-count data-suffix="komentar">{{ $forum->komentar_count ?? 0 }} komentar</span>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>

        @include('contents.instansi.forumInteraksi.partials.replyForm')
        @include('contents.instansi.forumInteraksi.modals.editKomentar')
    @else
        <x-empty-state title="Bahasan forum tidak ditemukan" description="Topik yang Anda cari mungkin telah dihapus." />
    @endif
@endsection

@push('scripts')
    @if($forum)
        @include('contents.instansi.forumInteraksi.js.interaksi')
    @endif
@endpush
