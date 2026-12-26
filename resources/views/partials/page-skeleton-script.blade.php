<script>
(function () {
    if (window.assetaPageSkeletonBound) {
        return;
    }

    window.assetaPageSkeletonBound = true;

    var state = { pending: 0, timer: null };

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
