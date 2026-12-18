<script>
    (function () {
        if (window.assetaFormatUppercase) {
            return;
        }

        window.assetaFormatUppercase = function (input) {
            if (!input || input._assetaFormatting) {
                return;
            }

            var original = input.value;
            var caret = input.selectionStart === null ? original.length : input.selectionStart;
            var formatted = original.toUpperCase();

            if (formatted === original) {
                return;
            }

            input._assetaFormatting = true;
            input.value = formatted;

            try {
                input.setSelectionRange(caret, caret);
            } catch (error) {}

            input.dispatchEvent(new Event('input', { bubbles: true }));
            input._assetaFormatting = false;
        };

        function formatPlateValue(value) {
            var upper = value.toUpperCase();
            var compact = upper.replace(/[^A-Z0-9]/g, '');

            if (compact === '') {
                return '';
            }

            var match = compact.match(/^([A-Z]{1,2})(?:([0-9]{1,4})(?:([A-Z]{1,3}))?)?$/);

            if (!match) {
                return upper.replace(/\s+/g, ' ').trim();
            }

            var parts = [match[1]];

            if (match[2]) {
                parts.push(match[2]);
            }

            if (match[3]) {
                parts.push(match[3]);
            }

            return parts.join(' ');
        }

        window.assetaFormatPlate = function (input) {
            if (!input || input._assetaFormatting) {
                return;
            }

            var original = input.value;
            var caret = input.selectionStart === null ? original.length : input.selectionStart;
            var formatted = formatPlateValue(original);

            if (formatted === original) {
                return;
            }

            var alnumBefore = (original.slice(0, caret).match(/[A-Za-z0-9]/g) || []).length;
            var position = 0;
            var seen = 0;

            input._assetaFormatting = true;
            input.value = formatted;

            while (position < formatted.length && seen < alnumBefore) {
                if (/[A-Za-z0-9]/.test(formatted.charAt(position))) {
                    seen++;
                }

                position++;
            }

            try {
                input.setSelectionRange(position, position);
            } catch (error) {}

            input.dispatchEvent(new Event('input', { bubbles: true }));
            input._assetaFormatting = false;
        };
    })();
</script>
