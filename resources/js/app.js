/**
 * Targetku v2 — Global Frontend Utilities
 * Works alongside Metronic 9 KTUI, jQuery, Yajra DataTables, and Livewire 4.
 */

const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

const initAjaxCsrf = () => {
    if (window.jQuery) {
        window.jQuery.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrfToken(),
                Accept: 'application/json',
            },
        });
    }
};

const toast = (type = 'info', message = '', duration = 4000) => {
    let container = document.getElementById('app-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'app-toast-container';
        document.body.appendChild(container);
    }

    const iconMap = {
        success: 'ki-filled ki-check-circle text-green-600',
        error: 'ki-filled ki-cross-circle text-destructive',
        warning: 'ki-filled ki-information-2 text-amber-500',
        info: 'ki-filled ki-information-5 text-primary',
    };

    const el = document.createElement('div');
    el.className = 'app-toast';
    el.setAttribute('role', 'status');
    el.innerHTML = `
        <i class="${iconMap[type] || iconMap.info} text-lg shrink-0 mt-0.5"></i>
        <div class="text-sm leading-snug grow">${escapeHtml(message)}</div>
        <button type="button" class="text-muted-foreground hover:text-foreground cursor-pointer shrink-0" aria-label="Tutup">
            <i class="ki-filled ki-cross text-xs"></i>
        </button>
    `;

    const dismiss = () => {
        el.setAttribute('data-leaving', 'true');
        setTimeout(() => el.remove(), 220);
    };

    el.querySelector('button')?.addEventListener('click', dismiss);
    container.appendChild(el);

    if (duration > 0) {
        setTimeout(dismiss, duration);
    }
};

const escapeHtml = (value) => {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
};

const openModal = (modalId) => {
    const el = document.getElementById(modalId);
    if (!el) return;
    if (window.KTModal) {
        const instance = window.KTModal.getOrCreateInstance(el);
        instance?.show();
    } else {
        el.classList.add('open');
        el.style.display = 'flex';
    }
};

const closeModal = (modalId) => {
    const el = document.getElementById(modalId);
    if (!el) return;
    if (window.KTModal) {
        const instance = window.KTModal.getInstance(el);
        instance?.hide();
    } else {
        el.classList.remove('open');
        el.style.display = 'none';
    }
};

const clearFormErrors = (form) => {
    if (!form) return;
    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback[data-ajax-error="true"]').forEach((el) => el.remove());
};

const showFormErrors = (form, errors) => {
    if (!form || !errors || typeof errors !== 'object') return;
    Object.entries(errors).forEach(([field, messages]) => {
        const firstMsg = Array.isArray(messages) ? messages[0] : String(messages);
        const input =
            form.querySelector(`[name="${field}"]`) ||
            form.querySelector(`[name="${field}[]"]`) ||
            form.querySelector(`#${field}`);

        if (input) {
            input.classList.add('is-invalid');
            const errEl = document.createElement('div');
            errEl.className = 'invalid-feedback';
            errEl.setAttribute('data-ajax-error', 'true');
            errEl.textContent = firstMsg;

            const wrapper = input.closest('.kt-input') || input;
            wrapper.insertAdjacentElement('afterend', errEl);
        }
    });
};

const submitAjaxForm = async (form, options = {}) => {
    const {
        url = form.getAttribute('action'),
        method = form.getAttribute('method') || 'POST',
        tableSelector = null,
        modalId = null,
        onSuccess = null,
        onError = null,
    } = options;

    clearFormErrors(form);

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalHtml = submitBtn ? submitBtn.innerHTML : '';
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="ki-filled ki-arrows-circle animate-spin text-sm"></i> Menyimpan...';
    }

    try {
        const formData = new FormData(form);
        const upperMethod = method.toUpperCase();
        if (!['GET', 'POST'].includes(upperMethod) && !formData.has('_method')) {
            formData.append('_method', upperMethod);
        }

        const res = await fetch(url, {
            method: upperMethod === 'GET' ? 'GET' : 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken(),
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: upperMethod === 'GET' ? undefined : formData,
        });

        const payload = await res.json().catch(() => ({}));

        if (res.ok && (payload.code === undefined || payload.code < 400)) {
            toast('success', payload.message || 'Data berhasil disimpan');
            if (modalId) closeModal(modalId);
            if (tableSelector && window.jQuery && window.jQuery.fn.DataTable) {
                window.jQuery(tableSelector).DataTable().ajax.reload(null, false);
            }
            if (typeof onSuccess === 'function') onSuccess(payload);
            return payload;
        }

        if (res.status === 422 || payload.code === 422) {
            showFormErrors(form, payload.errors || payload.response);
            toast('warning', payload.message || 'Periksa kembali isian formulir Anda');
        } else {
            toast('error', payload.message || 'Terjadi kesalahan saat menyimpan data');
        }

        if (typeof onError === 'function') onError(payload, res);
        return null;
    } catch (err) {
        toast('error', 'Koneksi gagal. Silakan coba lagi.');
        if (typeof onError === 'function') onError(err);
        return null;
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
        }
    }
};

const confirmDelete = (url, options = {}) => {
    const {
        title = 'Hapus data ini?',
        message = 'Tindakan ini tidak dapat dibatalkan.',
        tableSelector = null,
        onSuccess = null,
    } = options;

    const modal = document.getElementById('app_confirm_delete_modal');
    if (!modal) {
        if (window.confirm(`${title}\n${message}`)) {
            executeDelete(url, { tableSelector, onSuccess });
        }
        return;
    }

    const titleEl = modal.querySelector('[data-confirm-title]');
    const msgEl = modal.querySelector('[data-confirm-message]');
    const confirmBtn = modal.querySelector('[data-confirm-submit]');

    if (titleEl) titleEl.textContent = title;
    if (msgEl) msgEl.textContent = message;

    const clonedBtn = confirmBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(clonedBtn, confirmBtn);

    clonedBtn.addEventListener('click', async () => {
        clonedBtn.disabled = true;
        await executeDelete(url, { tableSelector, onSuccess });
        clonedBtn.disabled = false;
        closeModal('app_confirm_delete_modal');
    });

    openModal('app_confirm_delete_modal');
};

const executeDelete = async (url, { tableSelector, onSuccess } = {}) => {
    try {
        const res = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken(),
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        const payload = await res.json().catch(() => ({}));

        if (res.ok && (payload.code === undefined || payload.code < 400)) {
            toast('success', payload.message || 'Data berhasil dihapus');
            if (tableSelector && window.jQuery && window.jQuery.fn.DataTable) {
                window.jQuery(tableSelector).DataTable().ajax.reload(null, false);
            }
            if (typeof onSuccess === 'function') onSuccess(payload);
        } else {
            toast('error', payload.message || 'Gagal menghapus data');
        }
    } catch {
        toast('error', 'Koneksi gagal saat menghapus data');
    }
};

const dataTableLanguage = {
    processing: 'Memuat data...',
    search: 'Cari:',
    lengthMenu: 'Tampilkan _MENU_ data',
    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
    infoEmpty: 'Tidak ada data',
    infoFiltered: '(disaring dari _MAX_ total data)',
    zeroRecords: 'Data tidak ditemukan',
    emptyTable: 'Belum ada data tersedia',
    paginate: {
        first: 'Awal',
        last: 'Akhir',
        next: '›',
        previous: '‹',
    },
};

const initDataTableDefaults = () => {
    if (window.jQuery && window.jQuery.fn?.dataTable) {
        window.jQuery.extend(true, window.jQuery.fn.dataTable.defaults, {
            processing: true,
            serverSide: true,
            responsive: true,
            language: dataTableLanguage,
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
        });
    }
};

const setThemeMode = (mode) => {
    localStorage.setItem('kt-theme', mode);
    const resolved =
        mode === 'system'
            ? window.matchMedia('(prefers-color-scheme: dark)').matches
                ? 'dark'
                : 'light'
            : mode;

    document.documentElement.classList.remove('light', 'dark');
    document.documentElement.classList.add(resolved);
    document.documentElement.setAttribute('data-kt-theme-mode', mode);
};

window.App = {
    csrfToken,
    toast,
    openModal,
    closeModal,
    clearFormErrors,
    showFormErrors,
    submitAjaxForm,
    confirmDelete,
    dataTableLanguage,
    setThemeMode,
};

document.addEventListener('DOMContentLoaded', () => {
    initAjaxCsrf();
    initDataTableDefaults();

    // Theme switcher buttons
    document.querySelectorAll('[data-app-theme]').forEach((btn) => {
        btn.addEventListener('click', () => {
            setThemeMode(btn.getAttribute('data-app-theme'));
        });
    });

    // Global flash toasts rendered by Blade
    document.querySelectorAll('[data-flash-toast]').forEach((el) => {
        toast(el.getAttribute('data-flash-type') || 'info', el.getAttribute('data-flash-message') || '');
    });
});

// Re-initialize non-singleton Metronic instances after Livewire DOM morph
// Note: Do NOT re-call KTComponents.init() / KTMenu.init(), as KTMenu registers
// global document click listeners on every call (causing double-toggle on click).
document.addEventListener('livewire:initialized', () => {
    if (window.Livewire?.hook) {
        window.Livewire.hook('morph.updated', () => {
            if (window.KTModal?.createInstances) window.KTModal.createInstances();
            if (window.KTTooltip?.createInstances) window.KTTooltip.createInstances();
        });
    }
});
