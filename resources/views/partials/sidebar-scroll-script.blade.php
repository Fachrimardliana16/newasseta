<script>
    (function () {
        var KEY = 'asseta-sidebar-scroll';
        var storage = null;

        try {
            storage = window.sessionStorage;
        } catch (error) {}

        function sidebarNav() {
            return document.querySelector('.sidebar-scroll');
        }

        function storedScroll() {
            if (!storage) {
                return 0;
            }

            try {
                return parseInt(storage.getItem(KEY) || '0', 10) || 0;
            } catch (error) {
                return 0;
            }
        }

        function saveScroll() {
            var nav = sidebarNav();

            if (!nav || !storage) {
                return;
            }

            try {
                storage.setItem(KEY, String(nav.scrollTop));
            } catch (error) {}
        }

        function restoreScroll() {
            var nav = sidebarNav();

            if (!nav) {
                return;
            }

            if (nav.dataset.sidebarScrollBound !== '1') {
                nav.dataset.sidebarScrollBound = '1';
                nav.addEventListener('scroll', saveScroll, { passive: true });
            }

            var saved = storedScroll();

            if (saved > 0) {
                nav.scrollTop = saved;
            }

            window.requestAnimationFrame(function () {
                var current = sidebarNav();
                var value = storedScroll();

                if (current && value > 0) {
                    current.scrollTop = value;
                }
            });
        }

        if (!window.assetaSidebarScrollBound) {
            window.assetaSidebarScrollBound = true;
            document.addEventListener('livewire:navigated', restoreScroll);
            window.addEventListener('pageshow', restoreScroll);
        }

        restoreScroll();
    })();
</script>
