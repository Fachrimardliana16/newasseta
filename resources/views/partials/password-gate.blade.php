<div
    id="password-gate-modal"
    class="fixed inset-0 hidden items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-4"
    style="z-index: 100"
    role="dialog"
    aria-modal="true"
    aria-labelledby="password-gate-title"
>
    <div class="absolute inset-0" data-password-gate-cancel></div>

    <div class="relative w-full max-w-md sheet-safe-bottom rounded-t-3xl bg-white p-5 shadow-2xl sm:rounded-2xl">
        <div class="flex items-start justify-between gap-3">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h2 id="password-gate-title" class="text-base font-semibold text-slate-900">Konfirmasi Password</h2>
                    <p id="password-gate-description" class="mt-0.5 text-xs leading-relaxed text-slate-500">Masukkan password akun Anda untuk melanjutkan.</p>
                </div>
            </div>
            <button type="button" data-password-gate-cancel class="shrink-0 rounded-lg p-1.5 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="password-gate-form" class="mt-4 space-y-4" autocomplete="off">
            <div>
                <label for="password-gate-input" class="block text-sm font-medium text-slate-700">Password Anda <span class="text-rose-600">*</span></label>
                <div class="relative mt-1.5">
                    <input
                        id="password-gate-input"
                        type="password"
                        autocomplete="current-password"
                        class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3 pr-11 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        placeholder="Masukkan password…"
                    >
                    <button
                        type="button"
                        id="password-gate-toggle"
                        class="tap-target absolute right-2 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Tampilkan password"
                    >
                        <svg id="password-gate-eye-closed" aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <svg id="password-gate-eye-open" aria-hidden="true" focusable="false" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.5a10.522 10.522 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.243 4.243L9.879 9.879"/></svg>
                    </button>
                </div>
                <p id="password-gate-error" class="mt-1.5 hidden text-xs text-rose-600"></p>
            </div>

            <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                <button type="button" data-password-gate-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Batal</button>
                <button type="submit" id="password-gate-submit" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-60">
                    <span id="password-gate-submit-label">Konfirmasi</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('password-gate-modal');
    var form = document.getElementById('password-gate-form');

    if (! modal || ! form) {
        return;
    }

    // Livewire's wire:navigate replaces the whole <body>, so a previous
    // binding points at detached modal nodes. Tear it down and bind this
    // script to the fresh markup before adding new document listeners.
    if (typeof window.__assetaPasswordGateCleanup === 'function') {
        window.__assetaPasswordGateCleanup();
    }

    var input = document.getElementById('password-gate-input');
    var title = document.getElementById('password-gate-title');
    var description = document.getElementById('password-gate-description');
    var error = document.getElementById('password-gate-error');
    var submit = document.getElementById('password-gate-submit');
    var submitLabel = document.getElementById('password-gate-submit-label');
    var toggle = document.getElementById('password-gate-toggle');
    var eyeClosed = document.getElementById('password-gate-eye-closed');
    var eyeOpen = document.getElementById('password-gate-eye-open');
    var confirmUrl = @json(route('app.password.confirm'));
    var csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';
    var protectedMethods = {
        delete: true,
        deleteMovement: true,
        bulkDelete: true,
        bulkDeleteHistory: true,
        bulkDeleteUsage: true,
        deleteUser: true,
        deleteEmployee: true,
        revokeShare: true,
        removeLogo: true,
        removeAssignee: true,
        removeCartItem: true,
        removeDocument: true,
        removeItem: true,
        removeReceipt: true,
        removeTax: true
    };
    var editSaveMethods = {
        save: true,
        saveItem: true,
        updatePassword: true
    };
    var gateOpen = false;
    var submitting = false;
    var pendingCallback = null;
    var lastFocused = null;

    function findWireClick(element) {
        for (var node = element; node && node !== document; node = node.parentElement) {
            if (! node.getAttribute) {
                continue;
            }

            for (var i = 0; i < node.attributes.length; i++) {
                if (node.attributes[i].name.indexOf('wire:click') === 0) {
                    return node;
                }
            }
        }

        return null;
    }

    function wireMethod(element, directive) {
        if (! element || ! element.attributes) {
            return '';
        }

        for (var i = 0; i < element.attributes.length; i++) {
            var attribute = element.attributes[i];

            if (attribute.name === directive || attribute.name.indexOf(directive + '.') === 0) {
                return (attribute.value || '').trim().split(/[\s(]/)[0];
            }
        }

        return '';
    }

    function hasNativeAdminPasswordField(formElement) {
        var fields = formElement.querySelectorAll('input');

        for (var i = 0; i < fields.length; i++) {
            for (var j = 0; j < fields[i].attributes.length; j++) {
                var attribute = fields[i].attributes[j];

                if ((attribute.name === 'wire:model' || attribute.name.indexOf('wire:model.') === 0)
                    && attribute.value === 'adminPassword') {
                    return true;
                }
            }
        }

        return false;
    }

    function setError(message) {
        if (! error) {
            return;
        }

        if (message) {
            error.textContent = message;
            error.classList.remove('hidden');
        } else {
            error.textContent = '';
            error.classList.add('hidden');
        }
    }

    function resetSubmitState() {
        submitting = false;

        if (submit) {
            submit.disabled = false;
        }

        if (submitLabel) {
            submitLabel.textContent = 'Konfirmasi';
        }
    }

    function closeGate() {
        gateOpen = false;
        pendingCallback = null;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.documentElement.style.overflow = '';
        input.value = '';
        input.type = 'password';
        eyeClosed.classList.remove('hidden');
        eyeOpen.classList.add('hidden');
        setError('');
        resetSubmitState();

        if (lastFocused && typeof lastFocused.focus === 'function') {
            try {
                lastFocused.focus();
            } catch (error) {}
        }

        lastFocused = null;
    }

    function openGate(gateTitle, gateDescription, callback) {
        lastFocused = document.activeElement;
        pendingCallback = callback;
        gateOpen = true;
        title.textContent = gateTitle;
        description.textContent = gateDescription;
        input.value = '';
        input.type = 'password';
        eyeClosed.classList.remove('hidden');
        eyeOpen.classList.add('hidden');
        setError('');
        resetSubmitState();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.documentElement.style.overflow = 'hidden';

        window.setTimeout(function () {
            input.focus();
        }, 30);
    }

    modal.querySelectorAll('[data-password-gate-cancel]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (! submitting) {
                closeGate();
            }
        });
    });

    function handleDocumentKeydown(event) {
        if (event.key === 'Escape' && gateOpen && ! submitting) {
            closeGate();
        }
    }

    document.addEventListener('keydown', handleDocumentKeydown);

    if (toggle) {
        toggle.addEventListener('click', function () {
            if (input.type === 'password') {
                input.type = 'text';
                eyeClosed.classList.add('hidden');
                eyeOpen.classList.remove('hidden');
                toggle.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                input.type = 'password';
                eyeClosed.classList.remove('hidden');
                eyeOpen.classList.add('hidden');
                toggle.setAttribute('aria-label', 'Tampilkan password');
            }

            input.focus();
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        if (submitting) {
            return;
        }

        var password = input.value;

        if (! password) {
            setError('Password wajib diisi.');
            input.focus();

            return;
        }

        submitting = true;
        submit.disabled = true;
        submitLabel.textContent = 'Memeriksa…';
        setError('');

        fetch(confirmUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'password=' + encodeURIComponent(password),
            credentials: 'same-origin'
        }).then(function (response) {
            return response.json().catch(function () {
                return {};
            }).then(function (data) {
                if (! response.ok) {
                    var message = data && data.message ? data.message : 'Gagal memverifikasi password.';

                    if (data && data.errors && data.errors.password && data.errors.password[0]) {
                        message = data.errors.password[0];
                    }

                    throw new Error(message);
                }

                if (! data || ! data.ok) {
                    throw new Error('Gagal memverifikasi password.');
                }

                var callback = pendingCallback;
                closeGate();

                if (typeof callback === 'function') {
                    callback();
                }
            });
        }).catch(function (requestError) {
            resetSubmitState();
            setError((requestError && requestError.message) ? requestError.message : 'Terjadi kesalahan.');
            input.focus();
            input.select();
        });
    });

    function handleDocumentClick(event) {
        if (gateOpen || event.defaultPrevented || event.button !== 0) {
            return;
        }

        var target = event.target instanceof Element ? event.target : null;

        if (! target) {
            return;
        }

        var actionElement = findWireClick(target);

        if (! actionElement) {
            return;
        }

        if (window.__assetaPasswordGateBypass === actionElement) {
            window.__assetaPasswordGateBypass = null;

            return;
        }

        var method = wireMethod(actionElement, 'wire:click');

        if (! protectedMethods[method]) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        openGate(
            'Konfirmasi Password untuk Hapus',
            'Masukkan password akun Anda untuk menghapus data ini.',
            function () {
                window.__assetaPasswordGateBypass = actionElement;
                actionElement.click();
            }
        );
    }

    document.addEventListener('click', handleDocumentClick, true);

    function handleDocumentSubmit(event) {
        if (gateOpen || event.defaultPrevented) {
            return;
        }

        var form = event.target instanceof HTMLFormElement ? event.target : null;

        if (! form) {
            return;
        }

        if (window.__assetaPasswordGateBypass === form) {
            window.__assetaPasswordGateBypass = null;

            return;
        }

        if (form.hasAttribute('data-password-gate-skip') || hasNativeAdminPasswordField(form)) {
            return;
        }

        var method = wireMethod(form, 'wire:submit');

        if (! method) {
            return;
        }

        var isEditPage = /\/edit\/?$/.test(window.location.pathname);
        var needsEditPassword = !! editSaveMethods[method] && (isEditPage || form.hasAttribute('data-edit-password'));
        var needsProtectedAction = !! protectedMethods[method] || method === 'updatePassword';

        if (! needsEditPassword && ! needsProtectedAction) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        var submitter = event.submitter || null;
        var gateTitle = needsEditPassword ? 'Konfirmasi Password untuk Simpan Perubahan' : 'Konfirmasi Password';
        var gateDescription = method === 'updatePassword'
            ? 'Masukkan password akun Anda untuk mengubah password pengguna.'
            : (needsEditPassword
                ? 'Masukkan password akun Anda untuk menyimpan perubahan ini.'
                : 'Masukkan password akun Anda untuk melanjutkan aksi ini.');

        openGate(
            gateTitle,
            gateDescription,
            function () {
                window.__assetaPasswordGateBypass = form;

                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit(submitter);
                } else {
                    form.submit();
                }
            }
        );
    }

    document.addEventListener('submit', handleDocumentSubmit, true);

    window.__assetaPasswordGateCleanup = function () {
        document.removeEventListener('keydown', handleDocumentKeydown);
        document.removeEventListener('click', handleDocumentClick, true);
        document.removeEventListener('submit', handleDocumentSubmit, true);

        if (gateOpen) {
            gateOpen = false;
            document.documentElement.style.overflow = '';
        }

        pendingCallback = null;
        window.__assetaPasswordGateBypass = null;
    };
})();
</script>
