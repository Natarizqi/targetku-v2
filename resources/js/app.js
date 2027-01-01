/**
 * Targetku v2 — Global Frontend Utilities
 * Works alongside Metronic 9 KTUI, jQuery, Yajra DataTables, Tom Select, and Livewire 4.
 */

import TomSelect from 'tom-select';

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

const nativeSelectValueDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');

const initEnhancedSelect = (el) => {
    if (!el || el.tagName !== 'SELECT') return null;
    if (el.tomselect) return el.tomselect;
    if (el.hasAttribute('data-no-enhance')) return null;
    if (el.closest('.dt-container, .dt-length')) return null;

    const isMultiple = el.multiple;
    const allowCreate = el.getAttribute('data-tom-create') === 'true';
    const firstEmpty = Array.from(el.options).find((o) => o.value === '');
    const placeholder =
        el.getAttribute('data-placeholder') ||
        firstEmpty?.textContent?.trim() ||
        (isMultiple ? 'Pilih satu atau lebih...' : 'Pilih opsi...');

    // Save initial default value(s) for clean form.reset() restoration
    el.__tsDefaultValue = isMultiple
        ? Array.from(el.options).filter((o) => o.selected).map((o) => o.value)
        : (nativeSelectValueDesc.get.call(el) ?? '');

    const ts = new TomSelect(el, {
        dropdownParent: 'body',
        allowEmptyOption: !isMultiple,
        hidePlaceholder: true,
        create: allowCreate,
        persist: allowCreate,
        sortField: [{ field: '$order' }],
        maxOptions: 500,
        placeholder,
        plugins: isMultiple ? ['dropdown_input', 'remove_button'] : ['dropdown_input'],
        render: {
            no_results: () => '<div class="no-results">Tidak ditemukan</div>',
            ...(allowCreate
                ? {
                      option_create: (data, escape) =>
                          `<div class="create option text-primary font-medium">+ Tambah "${escape(data.input)}"</div>`,
                  }
                : {}),
        },
        onInitialize() {
            const searchInput = this.dropdown?.querySelector('.dropdown-input');
            if (searchInput) {
                searchInput.setAttribute('placeholder', 'Cari...');
            }
        },
        onChange: () => {
            if (el.__tsSyncing) return;
            clearFieldError(el);
            if (window.jQuery) {
                window.jQuery(el).trigger('change');
            }
        },
    });

    // Bridge programmatic el.value = '...' / el.value so existing modal & filter scripts stay 100% synced
    if (!isMultiple) {
        Object.defineProperty(el, 'value', {
            configurable: true,
            get() {
                if (el.__tsSyncing) {
                    return nativeSelectValueDesc.get.call(el);
                }
                const v = ts.getValue();
                return Array.isArray(v) ? (v[0] ?? '') : (v ?? '');
            },
            set(val) {
                const strVal = val === null || val === undefined ? '' : String(val);
                if (el.__tsSyncing) {
                    nativeSelectValueDesc.set.call(el, strVal);
                    return;
                }
                el.__tsSyncing = true;
                try {
                    if (strVal === '' && !ts.options['']) {
                        ts.clear(true);
                    } else {
                        ts.setValue(strVal, true);
                    }
                } finally {
                    queueMicrotask(() => {
                        el.__tsSyncing = false;
                    });
                }
            },
        });
    }

    // Auto flip-up dropdown positioning so selects near the bottom of modals/viewport are never clipped
    const repositionDropdown = () => {
        if (!ts.isOpen || !ts.dropdown) return;
        const rect = ts.control.getBoundingClientRect();
        const spaceBelow = window.innerHeight - rect.bottom - 12;
        const spaceAbove = rect.top - 12;
        const inputWrap = ts.dropdown.querySelector('.dropdown-input-wrap');
        const inputH = inputWrap ? inputWrap.offsetHeight : 0;
        const contentEl = ts.dropdown_content;

        const openUp = spaceBelow < 230 && spaceAbove > spaceBelow;
        const available = Math.max(100, (openUp ? spaceAbove : spaceBelow) - inputH - 8);
        if (contentEl) {
            contentEl.style.maxHeight = `${Math.min(240, available)}px`;
        }

        ts.dropdown.style.width = `${rect.width}px`;
        ts.dropdown.style.left = `${rect.left + window.scrollX}px`;
        ts.dropdown.classList.toggle('ts-dropup', openUp);

        const ddHeight = ts.dropdown.offsetHeight || Math.min(280, inputH + available);
        const top = openUp
            ? Math.max(window.scrollY + 8, window.scrollY + rect.top - ddHeight - 4)
            : window.scrollY + rect.bottom + 4;
        ts.dropdown.style.top = `${top}px`;
    };

    ts.positionDropdown = repositionDropdown;
    ts.on('dropdown_open', () => {
        repositionDropdown();
        requestAnimationFrame(repositionDropdown);
    });
    ts.on('type', () => requestAnimationFrame(repositionDropdown));

    // Ignore Tom Select's own DOM mutations inside updateOriginalInput so MutationObserver
    // never wipes unselected options on multi-select addItem/removeItem
    const origUpdateOriginalInput = ts.updateOriginalInput.bind(ts);
    ts.updateOriginalInput = (...args) => {
        const wasSyncing = el.__tsSyncing;
        el.__tsSyncing = true;
        try {
            return origUpdateOriginalInput(...args);
        } finally {
            if (!wasSyncing) {
                queueMicrotask(() => {
                    el.__tsSyncing = false;
                });
            }
        }
    };

    // Observe dynamic AJAX option changes (e.g. select.innerHTML = ... / appendChild)
    let pendingRebuild = false;
    const observer = new MutationObserver((mutations) => {
        if (el.__tsSyncing) return;
        const hasOptionChange = mutations.some(
            (m) => m.type === 'childList' && (m.addedNodes.length > 0 || m.removedNodes.length > 0)
        );
        if (!hasOptionChange || pendingRebuild) return;
        pendingRebuild = true;
        queueMicrotask(() => {
            pendingRebuild = false;
            syncSelect(el, true);
        });
    });

    observer.observe(el, { childList: true });
    el.__tsObserver = observer;

    return ts;
};

const getValidDomOptions = (el) =>
    Array.from(el.options).filter((o) => !(o.value === '' && o.textContent.trim() === ''));

const rebuildSelectOptionsIfStale = (el) => {
    if (!el || !el.tomselect) return;
    const ts = el.tomselect;
    const domOpts = getValidDomOptions(el);
    const tsKeys = Object.keys(ts.options);
    const isStale =
        domOpts.length !== tsKeys.length ||
        domOpts.some((o) => !ts.options[o.value] || ts.options[o.value].text !== o.textContent.trim());

    if (!isStale) return;

    ts.clear(true);
    ts.clearOptions();
    domOpts.forEach((o) => {
        ts.addOption({ value: o.value, text: o.textContent.trim(), disabled: o.disabled });
    });
    ts.refreshOptions(false);
};

const setSelectValue = (el, val) => {
    if (typeof el === 'string') {
        el = document.querySelector(el) || document.getElementById(el);
    }
    if (!el) return;
    if (el.tomselect) {
        el.__tsSyncing = true;
        try {
            rebuildSelectOptionsIfStale(el);
            const vals = Array.isArray(val) ? val.map(String) : (val === null || val === undefined ? '' : String(val));
            if (Array.isArray(vals) && vals.length === 0) {
                el.tomselect.clear(true);
            } else {
                el.tomselect.setValue(vals, true);
            }
        } finally {
            queueMicrotask(() => {
                el.__tsSyncing = false;
            });
        }
    } else if (el.multiple && Array.isArray(val)) {
        const set = new Set(val.map(String));
        Array.from(el.options).forEach((opt) => {
            opt.selected = set.has(String(opt.value));
        });
    } else {
        el.value = val ?? '';
    }
};

const syncSelect = (el, rebuildOptions = false) => {
    if (typeof el === 'string') {
        el = document.querySelector(el);
    }
    if (!el || !el.tomselect) return;

    const ts = el.tomselect;
    el.__tsSyncing = true;

    try {
        if (rebuildOptions) {
            const nativeOpts = getValidDomOptions(el).map((o) => ({
                value: o.value,
                text: o.textContent.trim(),
                disabled: o.disabled,
                selected: o.selected,
            }));

            const selectedVals = el.multiple
                ? nativeOpts.filter((o) => o.selected).map((o) => o.value)
                : (nativeOpts.find((o) => o.selected)?.value ?? nativeOpts[0]?.value ?? '');

            ts.clear(true);
            ts.clearOptions();
            nativeOpts.forEach((o) => {
                ts.addOption({ value: o.value, text: o.text, disabled: o.disabled });
            });
            ts.refreshOptions(false);
            ts.setValue(selectedVals, true);
        }

        if (el.disabled) {
            ts.disable();
        } else {
            ts.enable();
        }
    } finally {
        queueMicrotask(() => {
            el.__tsSyncing = false;
        });
    }
};

const resetSelectsIn = (form) => {
    if (!form) return;
    form.querySelectorAll('select.kt-select').forEach((sel) => {
        if (sel.tomselect) {
            setSelectValue(sel, sel.__tsDefaultValue ?? (sel.multiple ? [] : ''));
        }
    });
};

const syncSelectsIn = (root = document, rebuildOptions = false) => {
    if (!root) return;
    root.querySelectorAll('select.kt-select').forEach((sel) => {
        if (!sel.tomselect) {
            initEnhancedSelect(sel);
        } else {
            syncSelect(sel, rebuildOptions);
        }
    });
};

const initAllSelects = (root = document) => {
    if (!root) return;
    root.querySelectorAll('select.kt-select').forEach((sel) => initEnhancedSelect(sel));
};

const openModal = (modalId) => {
    const el = document.getElementById(modalId);
    if (!el) return;
    syncSelectsIn(el, false);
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

const clearFieldError = (input) => {
    if (!input) return;
    input.classList.remove('is-invalid');
    const tsWrapper = input.nextElementSibling?.classList.contains('ts-wrapper') ? input.nextElementSibling : null;
    const ktWrapper = input.closest('.kt-input');
    const wrapper = tsWrapper || ktWrapper || input;
    wrapper.classList.remove('is-invalid');
    const next = wrapper.nextElementSibling;
    if (next && next.classList.contains('invalid-feedback') && next.getAttribute('data-ajax-error') === 'true') {
        next.remove();
    }
};

const clearFormErrors = (form) => {
    if (!form) return;
    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback[data-ajax-error="true"]').forEach((el) => el.remove());
};

const showFormErrors = (form, errors) => {
    if (!form || !errors || typeof errors !== 'object') return;
    let firstInvalidWrapper = null;

    Object.entries(errors).forEach(([field, messages]) => {
        const msgList = Array.isArray(messages) ? messages : [String(messages)];
        const baseField = field.replace(/\.\d+$/, '');
        const bracketField = field.includes('.')
            ? field.split('.').map((part, idx) => (idx === 0 ? part : `[${part}]`)).join('')
            : field;
        const input =
            form.querySelector(`[name="${CSS.escape(field)}"]`) ||
            form.querySelector(`[name="${CSS.escape(bracketField)}"]`) ||
            form.querySelector(`[name="${CSS.escape(field)}[]"]`) ||
            form.querySelector(`[name="${CSS.escape(baseField)}"]`) ||
            form.querySelector(`[name="${CSS.escape(baseField)}[]"]`) ||
            form.querySelector(`#${CSS.escape(field)}`) ||
            form.querySelector(`#${CSS.escape(baseField)}`);

        if (input) {
            const tsWrapper = input.nextElementSibling?.classList.contains('ts-wrapper') ? input.nextElementSibling : null;
            const ktWrapper = input.closest('.kt-input');
            const wrapper = tsWrapper || ktWrapper || input;

            input.classList.add('is-invalid');
            wrapper.classList.add('is-invalid');

            // Avoid duplicate error element for the same wrapper
            const existing = wrapper.nextElementSibling;
            if (existing && existing.classList.contains('invalid-feedback') && existing.getAttribute('data-ajax-error') === 'true') {
                existing.remove();
            }

            const errEl = document.createElement('div');
            errEl.className = 'invalid-feedback';
            errEl.setAttribute('data-ajax-error', 'true');
            errEl.textContent = msgList[0] || 'Isian tidak valid';

            wrapper.insertAdjacentElement('afterend', errEl);

            if (!firstInvalidWrapper) {
                firstInvalidWrapper = wrapper;
            }
        }
    });

    if (firstInvalidWrapper && typeof firstInvalidWrapper.scrollIntoView === 'function') {
        firstInvalidWrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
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

    const submitBtn =
        form.querySelector('button[type="submit"]') ||
        (form.id ? document.querySelector(`button[type="submit"][form="${CSS.escape(form.id)}"]`) : null);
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
    search: '',
    searchPlaceholder: 'Cari data...',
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

const updateThemeMenuState = (mode) => {
    document.querySelectorAll('[data-app-theme]').forEach((btn) => {
        const isActive = btn.getAttribute('data-app-theme') === mode;
        btn.closest('.kt-menu-item')?.classList.toggle('active', isActive);
    });
};

const setThemeMode = (mode) => {
    const normalized = ['light', 'dark', 'system'].includes(mode) ? mode : 'light';
    localStorage.setItem('kt-theme', normalized);
    const resolved =
        normalized === 'system'
            ? window.matchMedia('(prefers-color-scheme: dark)').matches
                ? 'dark'
                : 'light'
            : normalized;

    document.documentElement.classList.remove('light', 'dark');
    document.documentElement.classList.add(resolved);
    document.documentElement.setAttribute('data-kt-theme-mode', normalized);
    updateThemeMenuState(normalized);
};

let activeStatusMenu = null;

const closeStatusMenu = () => {
    if (activeStatusMenu) {
        activeStatusMenu.remove();
        activeStatusMenu = null;
    }
};

const openStatusMenu = (triggerEl, options, currentValue, onSelect) => {
    const prevTrigger = activeStatusMenu?.__triggerEl;
    closeStatusMenu();
    if (prevTrigger === triggerEl) return;

    const menu = document.createElement('div');
    menu.className = 'app-status-popover';
    menu.setAttribute('role', 'menu');
    menu.__triggerEl = triggerEl;

    options.forEach((opt) => {
        const isCurrent = String(opt.value) === String(currentValue);
        const btn = document.createElement('button');
        btn.type = 'button';
        const toneCls = opt.tone === 'destructive' ? ' is-destructive' : '';
        btn.className = `app-status-option${isCurrent ? ' is-active' : ''}${toneCls}`;
        const leading = opt.icon
            ? `<i class="${opt.icon} shrink-0"></i>`
            : `<span class="app-status-dot" style="background-color:${opt.dot || '#64748B'}"></span>`;
        btn.innerHTML = `
            ${leading}
            <span class="grow text-left">${escapeHtml(opt.label)}</span>
            ${isCurrent ? '<i class="ki-filled ki-check text-xs text-primary"></i>' : ''}
        `;
        btn.addEventListener('click', () => {
            closeStatusMenu();
            if (!isCurrent && typeof onSelect === 'function') {
                onSelect(opt.value, opt);
            }
        });
        menu.appendChild(btn);
    });

    document.body.appendChild(menu);
    activeStatusMenu = menu;

    const rect = triggerEl.getBoundingClientRect();
    const menuH = menu.offsetHeight || 180;
    const menuW = Math.max(menu.offsetWidth, 180);
    const spaceBelow = window.innerHeight - rect.bottom - 10;
    const openUp = spaceBelow < menuH && rect.top > spaceBelow;

    const top = openUp
        ? Math.max(8, rect.top - menuH - 6)
        : Math.min(window.innerHeight - menuH - 8, rect.bottom + 6);
    const left = Math.min(window.innerWidth - menuW - 10, Math.max(10, rect.left));

    menu.style.top = `${top}px`;
    menu.style.left = `${left}px`;
};

const confirmAction = ({
    title = 'Konfirmasi Perubahan',
    message = 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    messageHtml = null,
    confirmText = 'Ya, Lanjutkan',
    onConfirm = null,
} = {}) => {
    const modal = document.getElementById('app_confirm_action_modal');
    if (!modal) {
        if (window.confirm(`${title}\n${message}`) && typeof onConfirm === 'function') {
            onConfirm();
        }
        return;
    }

    const titleEl = modal.querySelector('[data-action-title]');
    const msgEl = modal.querySelector('[data-action-message]');
    const submitBtn = modal.querySelector('[data-action-submit]');

    if (titleEl) titleEl.textContent = title;
    if (msgEl) {
        if (messageHtml !== null) {
            msgEl.innerHTML = messageHtml;
        } else {
            msgEl.textContent = message;
        }
    }

    const clonedBtn = submitBtn.cloneNode(true);
    clonedBtn.textContent = confirmText;
    submitBtn.parentNode.replaceChild(clonedBtn, submitBtn);

    clonedBtn.addEventListener('click', async () => {
        const origHtml = clonedBtn.innerHTML;
        clonedBtn.disabled = true;
        clonedBtn.innerHTML = '<i class="ki-filled ki-arrows-circle animate-spin text-sm"></i> Memproses...';
        try {
            if (typeof onConfirm === 'function') {
                await onConfirm();
            }
        } finally {
            clonedBtn.disabled = false;
            clonedBtn.innerHTML = origHtml;
            closeModal('app_confirm_action_modal');
        }
    });

    openModal('app_confirm_action_modal');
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
    confirmAction,
    openStatusMenu,
    closeStatusMenu,
    dataTableLanguage,
    setThemeMode,
    initSelects: initAllSelects,
    setSelectValue,
    syncSelect,
    syncSelectsIn,
};

document.addEventListener('DOMContentLoaded', () => {
    initAjaxCsrf();
    initDataTableDefaults();
    initAllSelects(document);

    // Let Laravel server validation handle AJAX forms so per-field server errors render cleanly
    document.querySelectorAll('.kt-modal form, #content form[id^="form_"]').forEach((form) => {
        if (!form.hasAttribute('data-native-validate')) {
            form.setAttribute('novalidate', 'novalidate');
        }
    });

    // Clear per-field validation error as soon as the user edits that field
    document.addEventListener('input', (e) => {
        if (e.target && e.target.matches('input, textarea, select')) {
            clearFieldError(e.target);
        }
    });
    document.addEventListener('change', (e) => {
        if (e.target && e.target.matches('input, textarea, select')) {
            clearFieldError(e.target);
        }
    });

    // Dismiss floating inline status popover on outside click, Escape, or scroll
    document.addEventListener('click', (e) => {
        if (activeStatusMenu && !activeStatusMenu.contains(e.target) && !activeStatusMenu.__triggerEl?.contains(e.target)) {
            closeStatusMenu();
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeStatusMenu();
    });
    window.addEventListener('scroll', closeStatusMenu, true);

    // Sync Tom Select whenever any form is reset
    document.addEventListener(
        'reset',
        (e) => {
            if (e.target && e.target.tagName === 'FORM') {
                setTimeout(() => resetSelectsIn(e.target), 0);
            }
        },
        true
    );

    // Theme switcher buttons
    const currentTheme = localStorage.getItem('kt-theme') || 'light';
    updateThemeMenuState(currentTheme);

    document.querySelectorAll('[data-app-theme]').forEach((btn) => {
        btn.addEventListener('click', () => {
            setThemeMode(btn.getAttribute('data-app-theme'));
            const menuEl = btn.closest('[data-kt-menu="true"]');
            const dropdownItem = btn.closest('[data-kt-menu-item-toggle="dropdown"]');
            if (menuEl && dropdownItem && window.KTMenu) {
                const instance = window.KTMenu.getInstance(menuEl);
                instance?.hide?.(dropdownItem);
            }
        });
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if ((localStorage.getItem('kt-theme') || 'light') === 'system') {
            setThemeMode('system');
        }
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
            initAllSelects(document);
        });
    }
});
