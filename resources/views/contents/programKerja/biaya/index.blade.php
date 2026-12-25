@extends('layouts.app')

@section('title', 'Anggaran Program Kerja')

@section('content')
    @livewire('program-kerja.header-program-kerja', ['programKerjaId' => $programKerja->id])

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7">
            @livewire('program-kerja.status-biaya-program-kerja', ['programKerjaId' => $programKerja->id])
        </div>

        <div class="lg:col-span-5">
            <x-card title="Pengaturan Anggaran" subtitle="Ubah pagu total anggaran dan catatan biaya program kerja">
                <form id="form_biaya_proker" class="flex flex-col gap-4">
                    @csrf
                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="totalBiaya">Total Anggaran (Rp)</label>
                        <input type="number" id="totalBiaya" name="totalBiaya" class="kt-input tabular-nums" value="{{ $biayaProgramKerja->total_biaya ?? 0 }}" min="0" required />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="kt-form-label text-sm" for="catatan_biaya">Catatan Anggaran</label>
                        <textarea id="catatan_biaya" name="catatan" rows="4" class="kt-textarea" placeholder="Catatan sumber dana atau keterangan alokasi">{{ $biayaProgramKerja->catatan ?? '' }}</textarea>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="kt-btn kt-btn-primary kt-btn-sm">Simpan Anggaran</button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('form_biaya_proker').addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(e.target, {
            url: '{{ route('program-kerja.biaya.store', $programKerja->id) }}',
            method: 'POST',
            onSuccess: () => {
                if (window.Livewire) window.Livewire.dispatch('updateData');
            },
        });
    });
});
</script>
@endpush
