<script>
(function () {
    if (window.assetaPageSkeletonBound) {
        return;
    }

    window.assetaPageSkeletonBound = true;

    var state = { pending: 0, timer: null };
    var selectionState = { pending: 0 };

    function ensureSelectionStyle() {
        if (document.getElementById('selection-busy-style')) {
            return;
        }

        var style = document.createElement('style');
        style.id = 'selection-busy-style';
        style.textContent = '@keyframes selection-busy-spin{to{transform:rotate(360deg)}}'
            + 'html.selection-pending input[type="checkbox"][wire\\:model\\.live="selected"],'
            + 'html.selection-pending input[type="checkbox"][wire\\:model\\.live="selectPage"],'
            + 'html.selection-pending .bulk-action-bar button,'
            + 'html.selection-pending .bulk-action-bar form,'
            + 'html.selection-pending button[wire\\:click="clearSelection"],'
            + 'html.selection-pending button[wire\\:click="bulkDelete"],'
            + 'html.selection-pending button[wire\\:click="requestBulkDelete"]'
            + '{pointer-events:none;cursor:wait;opacity:.55}'
            + '@media (max-width: 1023px){#selection-busy-indicator{bottom:calc(env(safe-area-inset-bottom,0px) + 5.5rem) !important}}';
        document.head.appendChild(style);
    }

    function selectionIndicator() {
        var existing = document.getElementById('selection-busy-indicator');

        if (existing) {
            return existing;
        }

        ensureSelectionStyle();

        var element = document.createElement('div');
        element.id = 'selection-busy-indicator';
        element.setAttribute('role', 'status');
        element.setAttribute('aria-live', 'polite');
        element.style.cssText = 'position:fixed;left:50%;bottom:1.25rem;transform:translateX(-50%);z-index:9999;display:none;align-items:center;gap:0.5rem;border:1px solid #bfdbfe;border-radius:9999px;background:#eff6ff;color:#1e3a8a;padding:0.5rem 0.85rem;font:600 12px/1.2 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;box-shadow:0 10px 25px -12px rgba(30,58,138,0.45)';

        var spinner = document.createElement('span');
        spinner.style.cssText = 'width:0.85rem;height:0.85rem;border-radius:9999px;border:2px solid #93c5fd;border-top-color:#1e3a8a;animation:selection-busy-spin 0.7s linear infinite;flex:0 0 auto';

        var label = document.createElement('span');
        label.textContent = 'Memproses pilihan…';

        element.appendChild(spinner);
        element.appendChild(label);
        document.body.appendChild(element);

        return element;
    }

    function setSelectionBusy(active) {
        document.documentElement.classList.toggle('selection-pending', active);

        var element = selectionIndicator();

        if (element) {
            element.style.display = active ? 'flex' : 'none';
        }
    }

    function overlay() {
        return document.getElementById('page-loading-skeleton');
    }

    function show() {
        var element = overlay();

        if (element) {
            element.classList.remove('hidden');
            element.setAttribute('aria-hidden', 'false');
        }
    }

    function hide() {
        if (state.timer) {
            clearTimeout(state.timer);
            state.timer = null;
        }

        var element = overlay();

        if (element) {
            element.classList.add('hidden');
            element.setAttribute('aria-hidden', 'true');
        }
    }

    function start() {
        state.pending++;

        if (state.pending === 1) {
            state.timer = setTimeout(function () {
                if (state.pending > 0) {
                    show();
                }
            }, 180);
        }
    }

    function end() {
        state.pending = Math.max(0, state.pending - 1);

        if (state.pending === 0) {
            hide();
        }
    }

    function blockPendingSelectionClick(event) {
        if (! document.documentElement.classList.contains('selection-pending')) {
            return;
        }

        var target = event.target;

        if (! target || ! target.matches) {
            return;
        }

        if (target.matches('input[type="checkbox"][wire\\:model\\.live="selected"], input[type="checkbox"][wire\\:model\\.live="selectPage"]')) {
            event.preventDefault();
            event.stopPropagation();
        }
    }

    document.addEventListener('click', blockPendingSelectionClick, true);
    document.addEventListener('livewire:navigating', function () {
        selectionState.pending = 0;
        setSelectionBusy(false);
    });

    function register() {
        if (! window.Livewire || ! window.Livewire.hook) {
            return;
        }

        window.Livewire.hook('commit', function (payload) {
            var commit = payload.commit || {};
            var updates = commit.updates || {};
            var keys = Object.keys(updates);
            var onlySelection = keys.length > 0 && keys.every(function (key) {
                return key === 'selected' || key === 'selectPage' || key.indexOf('selected.') === 0;
            });

            if (onlySelection && (! commit.calls || commit.calls.length === 0)) {
                selectionState.pending++;
                setSelectionBusy(true);

                var finishedSelection = false;
                var selectionSafetyTimer = setTimeout(function () {
                    finishSelection();
                }, 30000);

                function finishSelection() {
                    if (finishedSelection) {
                        return;
                    }

                    finishedSelection = true;
                    clearTimeout(selectionSafetyTimer);
                    selectionState.pending = Math.max(0, selectionState.pending - 1);

                    if (selectionState.pending === 0) {
                        setSelectionBusy(false);
                    }
                }

                if (payload.succeed) {
                    payload.succeed(finishSelection);
                }

                if (payload.fail) {
                    payload.fail(finishSelection);
                }

                return;
            }

            start();

            var finished = false;

            function finish() {
                if (finished) {
                    return;
                }

                finished = true;
                end();
            }

            if (payload.succeed) {
                payload.succeed(finish);
            }

            if (payload.fail) {
                payload.fail(finish);
            }
        });
    }

    if (window.Livewire && window.Livewire.hook) {
        register();
    } else {
        document.addEventListener('livewire:init', register);
    }
})();
</script>
