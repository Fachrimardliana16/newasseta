<script>
    (function () {
        var DEFAULT_MAX_DIMENSION = 1920;
        var DEFAULT_QUALITY = 0.82;
        var SKIP_BELOW_BYTES = 500 * 1024;
        var SERVER_MAX_BYTES = 5 * 1024 * 1024;

        function canvasToBlob(canvas, type, quality) {
            return new Promise(function (resolve) {
                canvas.toBlob(resolve, type, quality);
            });
        }

        function decodeImage(file) {
            if (window.createImageBitmap) {
                return createImageBitmap(file, { imageOrientation: 'from-image' })
                    .catch(function () { return createImageBitmap(file); });
            }

            return new Promise(function (resolve, reject) {
                var url = URL.createObjectURL(file);
                var image = new Image();

                image.onload = function () {
                    URL.revokeObjectURL(url);
                    resolve(image);
                };
                image.onerror = function () {
                    URL.revokeObjectURL(url);
                    reject(new Error('Foto tidak dapat dibaca.'));
                };
                image.src = url;
            });
        }

        function outputName(file, type) {
            var base = (file.name || 'foto').replace(/\.[^.]+$/, '');
            var extension = type === 'image/webp' ? 'webp' : (type === 'image/png' ? 'png' : 'jpg');

            return base + '.' + extension;
        }

        /**
         * Shrink and re-encode a photo in the browser before Livewire uploads it.
         * Cuts multi-megabyte camera shots to a few hundred kilobytes.
         */
        window.prepareImageUpload = async function (file, options) {
            options = options || {};

            var maxDimension = options.maxDimension || DEFAULT_MAX_DIMENSION;
            var quality = options.quality || DEFAULT_QUALITY;

            if (! file || ! /^image\//.test(file.type) || file.type === 'image/gif') {
                return file;
            }

            var source;
            var width;
            var height;

            try {
                source = await decodeImage(file);
                width = source.width || source.naturalWidth;
                height = source.height || source.naturalHeight;
            } catch (error) {
                return file;
            }

            if (! width || ! height) {
                if (source.close) source.close();

                return file;
            }

            var scale = Math.min(1, maxDimension / Math.max(width, height));

            if (scale === 1 && file.size <= SKIP_BELOW_BYTES) {
                if (source.close) source.close();

                return file;
            }

            var targetWidth = Math.max(1, Math.round(width * scale));
            var targetHeight = Math.max(1, Math.round(height * scale));
            var canvas = document.createElement('canvas');
            canvas.width = targetWidth;
            canvas.height = targetHeight;

            var context = canvas.getContext('2d');

            if (! context) {
                if (source.close) source.close();

                return file;
            }

            context.drawImage(source, 0, 0, targetWidth, targetHeight);

            if (source.close) source.close();

            var blob = await canvasToBlob(canvas, 'image/webp', quality);

            if (! blob || blob.type !== 'image/webp') {
                blob = await canvasToBlob(canvas, 'image/jpeg', quality);
            }

            if (! blob || blob.size === 0 || (blob.size >= file.size && file.size <= SERVER_MAX_BYTES)) {
                return file;
            }

            return new File([blob], outputName(file, blob.type), {
                type: blob.type,
                lastModified: Date.now(),
            });
        };
    })();
</script>
