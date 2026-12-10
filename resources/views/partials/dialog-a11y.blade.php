{{--
    Generic dialog accessibility for every [aria-modal="true"] surface.

    The app has 22 hand-rolled dialogs (server-driven `@if ($deleteOpen)` and
    Alpine `x-show`). Rather than rewriting each one, this adds the four
    behaviours they all lacked:
      1. Escape closes the topmost dialog (via its close button).
      2. Body scroll is locked while a dialog is open.
      3. Tab focus stays inside the dialog.
      4. Focus is returned to the trigger on close.
--}}
<script>
    (function () {
        var SELECTOR = '[aria-modal="true"]';
        var CLOSE_SELECTOR = '[aria-label*="Tutup"], [aria-label*="tutup"], [wire\\:click^="close"], [wire\\:click="cancel"]';
        var lastFocused = null;
        var trapped = null;

        function visibleDialogs() {
            return Array.prototype.filter.call(document.querySelectorAll(SELECTOR), function (el) {
                if (el.hasAttribute('x-cloak')) return false;

                var style = window.getComputedStyle(el);

                return style.display !== 'none' && style.visibility !== 'hidden' && el.offsetParent !== null;
            });
        }

        function focusables(root) {
            return Array.prototype.filter.call(
                root.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'),
                function (el) { return el.offsetParent !== null; }
            );
        }

        function sync() {
            var dialogs = visibleDialogs();
            var top = dialogs[dialogs.length - 1] || null;

            document.body.classList.toggle('overflow-hidden', dialogs.length > 0);

            if (top && top !== trapped) {
                trapped = top;
                lastFocused = document.activeElement;

                var items = focusables(top);

                if (items.length) {
                    var target = top.querySelector('[autofocus]') || items[0];
                    window.setTimeout(function () { target.focus(); }, 60);
                }
            } else if (! top && trapped) {
                trapped = null;

                if (lastFocused && document.contains(lastFocused)) {
                    lastFocused.focus();
                }

                lastFocused = null;
            }
        }

        document.addEventListener('keydown', function (event) {
            var dialogs = visibleDialogs();

            if (! dialogs.length) return;

            var top = dialogs[dialogs.length - 1];

            if (event.key === 'Escape') {
                var closer = top.querySelector(CLOSE_SELECTOR);

                if (closer) {
                    event.preventDefault();
                    closer.click();
                }

                return;
            }

            if (event.key !== 'Tab') return;

            var items = focusables(top);

            if (! items.length) return;

            var first = items[0];
            var last = items[items.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (! event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }, true);

        var observer = new MutationObserver(sync);

        document.addEventListener('DOMContentLoaded', function () {
            observer.observe(document.body, {
                subtree: true,
                childList: true,
                attributes: true,
                attributeFilter: ['style', 'class', 'x-cloak'],
            });
            sync();
        });

        document.addEventListener('livewire:navigated', sync);
    })();
</script>
