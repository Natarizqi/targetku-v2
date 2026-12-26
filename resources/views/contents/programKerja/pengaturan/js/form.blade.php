<script>
document.addEventListener('DOMContentLoaded', () => {
    const loadSetLeaders = async (instansiId, selectedId = '') => {
        const select = document.getElementById('set_leaderProgramKerja');
        if (!select) return;
        select.innerHTML = '<option value="">Pilih Leader</option>';
        try {
            const res = await fetch('{{ route('program-kerja.semua.pilihan-leader') }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': App.csrfToken(), 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ instansiId, search: '' }),
            });
            const data = await res.json();
            (Array.isArray(data.response) ? data.response : []).forEach((u) => {
                const opt = document.createElement('option');
                opt.value = u.id;
                opt.textContent = u.text || u.nama_lengkap;
                if (String(selectedId) === String(u.id)) opt.selected = true;
                select.appendChild(opt);
            });
        } catch {}
        App.syncSelect?.(select, true);
        App.setSelectValue?.(select, selectedId ? String(selectedId) : '');
    };

    const instansiEl = document.getElementById('set_instansiId');
    loadSetLeaders('{{ $programKerja->instansi_id }}', '{{ $programKerja->leader_id }}');
    instansiEl?.addEventListener('change', (e) => loadSetLeaders(e.target.value, ''));

    document.getElementById('form_pengaturan_proker')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(e.target, {
            url: '{{ route('program-kerja.pengaturan.store', $programKerja->id) }}',
            method: 'POST',
            onSuccess: () => { if (window.Livewire) window.Livewire.dispatch('updateData'); },
        });
    });
});
</script>
