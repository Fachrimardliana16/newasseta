<script>
    (function () {
        function preferredTheme() {
            try {
                var saved = localStorage.getItem('asseta-theme');

                if (saved === 'dark' || saved === 'light') {
                    return saved;
                }
            } catch (e) {}

            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }

        function applyTheme(theme) {
            var root = document.documentElement;

            root.dataset.theme = theme;
            root.style.colorScheme = theme;

            var meta = document.querySelector('meta[name="theme-color"]');

            if (meta) {
                meta.content = theme === 'dark' ? '#020617' : '#1e3a8a';
            }
        }

        applyTheme(preferredTheme());

        window.appToggleTheme = function () {
            var next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';

            try { localStorage.setItem('asseta-theme', next); } catch (e) {}

            applyTheme(next);
        };

        if (! window.appThemeNavigationBound) {
            window.appThemeNavigationBound = true;

            // wire:navigate morphs the document and can strip attributes from <html>.
            document.addEventListener('livewire:navigated', function () {
                applyTheme(preferredTheme());
            });

            window.addEventListener('pageshow', function () {
                applyTheme(preferredTheme());
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            applyTheme(document.documentElement.dataset.theme || preferredTheme());
        });
    })();
</script>
