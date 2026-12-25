<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form_ganti_password');
    const pwInput = document.getElementById('password');
    const strengthLabel = document.getElementById('pw_strength_label');
    const bars = [1, 2, 3, 4].map((n) => document.querySelector(`[data-pw-bar="${n}"]`));

    const updateStrength = (val) => {
        let score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
        if (/\d/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const styles = [
            { text: 'Kekuatan password: belum diisi', color: '#e5e7eb', textCls: 'text-muted-foreground' },
            { text: 'Kekuatan password: Lemah', color: '#ef4444', textCls: 'text-red-600 dark:text-red-400' },
            { text: 'Kekuatan password: Cukup', color: '#f59e0b', textCls: 'text-amber-600 dark:text-amber-400' },
            { text: 'Kekuatan password: Baik', color: '#283860', textCls: 'text-primary' },
            { text: 'Kekuatan password: Sangat Kuat', color: '#10b981', textCls: 'text-emerald-600 dark:text-emerald-400' },
        ];

        const active = val.length === 0 ? styles[0] : styles[Math.max(1, score)];
        bars.forEach((bar, idx) => {
            if (!bar) return;
            bar.style.backgroundColor = val.length > 0 && idx < Math.max(1, score) ? active.color : '';
        });
        if (strengthLabel) {
            strengthLabel.textContent = active.text;
            strengthLabel.className = `text-2xs ${active.textCls}`;
        }
    };

    if (pwInput) {
        pwInput.addEventListener('input', (e) => updateStrength(e.target.value));
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        await App.submitAjaxForm(form, {
            url: '{{ route('ganti-password.store') }}',
            method: 'POST',
            onSuccess: () => {
                form.reset();
                updateStrength('');
            },
        });
    });
});
</script>
