<script>
    (function () {
        if (window.assetaFormatTitle) {
            return;
        }

        var ACRONYMS = {
            AC: true, APAR: true, APD: true, ASN: true, ATK: true, BBM: true, BHP: true,
            BUMN: true, BUMD: true, BPKB: true, CCTV: true, CV: true, GA: true, HP: true,
            HR: true, IT: true, KM: true, KTP: true, LCD: true, LED: true, OB: true,
            P3K: true, PC: true, PDAM: true, PK: true, PLN: true, PNS: true, POLRI: true,
            PPPK: true, PT: true, RKA: true, RKAP: true, RT: true, RW: true, SD: true,
            SIM: true, SMA: true, SMK: true, SMP: true, SOP: true, SPBU: true, STNK: true,
            TBK: true, TNI: true, TV: true, UPT: true, UPTD: true, UPS: true, VIP: true,
            WA: true, WC: true
        };

        function titleCaseWord(word) {
            var letters = word.replace(/[^\p{L}]/gu, '');

            if (letters !== '' && ACRONYMS[letters.toUpperCase()] === true) {
                return word.toUpperCase();
            }

            return word.toLowerCase().replace(/(^|[^\p{L}\p{N}'’])(\p{L})/gu, function (match, prefix, letter) {
                return prefix + letter.toUpperCase();
            });
        }

        window.assetaFormatTitle = function (input) {
            if (!input || input._assetaFormatting) {
                return;
            }

            var original = input.value;
            var caret = input.selectionStart === null ? original.length : input.selectionStart;
            var formatted = original.replace(/\S+/g, titleCaseWord);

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
