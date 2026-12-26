<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="theme-color" content="#1e3a8a">
<meta name="application-name" content="Asseta">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Asseta">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192.png') }}">
<link rel="icon" type="image/png" sizes="512x512" href="{{ asset('icons/icon-512.png') }}">
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('{{ asset('sw.js') }}', { scope: '/' }).catch(function () {});
        });
    }

    (function () {
        var deferredPrompt = null;
        var DISMISS_KEY = 'asseta-install-dismissed-until';
        var DISMISS_MS = 7 * 24 * 60 * 60 * 1000;
        var userAgent = navigator.userAgent || '';
        var isIpadOs = navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1;
        var isIos = /iPad|iPhone|iPod/.test(userAgent) || isIpadOs;
        var iosOtherBrowser = /CriOS|FxiOS|EdgiOS|OPiOS|GSA|DuckDuckGo|YaBrowser|Vivaldi/i.test(userAgent);

        function isStandalone() {
            return window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
        }

        function banner() {
            return document.getElementById('pwa-install-banner');
        }

        function hide() {
            var el = banner();

            if (el) {
                el.classList.add('hidden');
            }
        }

        function isDismissed() {
            try {
                return Number(localStorage.getItem(DISMISS_KEY) || 0) > Date.now();
            } catch (error) {
                return false;
            }
        }

        function show(mode) {
            var el = banner();

            if (! el) {
                return false;
            }

            var iosBox = document.getElementById('pwa-install-ios');
            var genericBox = document.getElementById('pwa-install-generic');
            var nativeActions = document.getElementById('pwa-install-native-actions');
            var title = document.getElementById('pwa-install-title');
            var subtitle = document.getElementById('pwa-install-subtitle');
            var nonSafariNote = document.getElementById('pwa-install-ios-nonsafari');

            el.classList.remove('hidden');
            iosBox?.classList.add('hidden');
            genericBox?.classList.add('hidden');
            nativeActions?.classList.add('hidden');
            nativeActions?.classList.remove('flex');

            if (mode === 'native') {
                nativeActions?.classList.remove('hidden');
                nativeActions?.classList.add('flex');

                if (title) title.textContent = 'Pasang Asseta';
                if (subtitle) subtitle.textContent = 'Buka lebih cepat dari layar utama seperti aplikasi.';
            } else if (mode === 'ios') {
                iosBox?.classList.remove('hidden');
                nonSafariNote?.classList.toggle('hidden', ! iosOtherBrowser);

                if (title) title.textContent = 'Pasang Asseta di iPhone';
                if (subtitle) subtitle.textContent = 'Tambahkan ke Layar Utama untuk membuka Asseta seperti aplikasi.';
            } else {
                genericBox?.classList.remove('hidden');

                if (title) title.textContent = 'Pasang Asseta';
                if (subtitle) subtitle.textContent = 'Tambahkan Asseta ke layar utama atau instal sebagai aplikasi.';
            }

            return true;
        }

        function promptNative() {
            if (! deferredPrompt) {
                return false;
            }

            var promptEvent = deferredPrompt;
            deferredPrompt = null;
            promptEvent.prompt();

            if (promptEvent.userChoice && promptEvent.userChoice.finally) {
                promptEvent.userChoice.finally(function () {
                    hide();
                });
            } else {
                hide();
            }

            return true;
        }

        function showInstall() {
            if (isStandalone()) {
                try {
                    window.alert('Asseta sudah dibuka sebagai aplikasi dari Layar Utama.');
                } catch (error) {}

                return;
            }

            if (! isIos && promptNative()) {
                return;
            }

            show(isIos ? 'ios' : 'generic');

            var el = banner();

            if (el && el.scrollIntoView) {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        window.AssetaPwa = {
            isIos: isIos,
            isStandalone: isStandalone,
            showInstall: showInstall,
        };

        window.addEventListener('beforeinstallprompt', function (event) {
            event.preventDefault();
            deferredPrompt = event;

            if (! isStandalone() && ! isDismissed()) {
                show('native');
            }
        });

        window.addEventListener('appinstalled', function () {
            deferredPrompt = null;
            hide();

            try {
                localStorage.removeItem(DISMISS_KEY);
            } catch (error) {}
        });

        document.addEventListener('click', function (event) {
            var target = event.target instanceof Element
                ? event.target.closest('#pwa-install-button, #pwa-install-dismiss')
                : null;

            if (! target) {
                return;
            }

            if (target.id === 'pwa-install-button') {
                if (! promptNative()) {
                    show(isIos ? 'ios' : 'generic');
                }

                return;
            }

            hide();

            try {
                localStorage.setItem(DISMISS_KEY, String(Date.now() + DISMISS_MS));
            } catch (error) {}
        });

        document.addEventListener('DOMContentLoaded', function () {
            if (isIos && ! isStandalone() && ! isDismissed()) {
                window.setTimeout(function () {
                    if (! isStandalone() && ! isDismissed()) {
                        show('ios');
                    }
                }, 600);
            }
        });
    })();
</script>
