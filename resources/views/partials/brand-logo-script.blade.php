<script>
    (function () {
        function applyBrandLogo(url) {
            document.querySelectorAll('[data-brand-logo-box]').forEach(function (box) {
                if (url) {
                    var image = box.querySelector('img');

                    if (!image) {
                        image = document.createElement('img');
                        image.alt = 'Logo';
                        image.className = 'h-full w-full object-contain';
                        box.replaceChildren(image);
                    }

                    image.src = url;
                } else {
                    box.textContent = 'A';
                }
            });
        }

        if (!window.assetaBrandLogoSyncBound) {
            window.assetaBrandLogoSyncBound = true;

            window.addEventListener('brand-logo-updated', function (event) {
                applyBrandLogo(event.detail && event.detail.url ? event.detail.url : null);
            });
        }
    })();
</script>
