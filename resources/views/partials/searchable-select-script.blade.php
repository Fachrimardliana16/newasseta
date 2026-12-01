<script>
    window.assetSearchSelect = function (config) {
        return {
            open: false,
            search: '',
            value: config.value === undefined || config.value === null ? '' : String(config.value),
            options: Array.isArray(config.options) ? config.options : [],
            placeholder: config.placeholder || 'Pilih…',
            allowEmpty: config.allowEmpty !== false,
            activeIndex: 0,

            get selectedOption() {
                return this.options.find((option) => String(option.value) === String(this.value)) || null;
            },

            get selectedLabel() {
                return this.selectedOption ? this.selectedOption.label : '';
            },

            get filteredOptions() {
                const term = this.search.trim().toLowerCase();

                if (term === '') {
                    return this.options;
                }

                return this.options.filter((option) => String(option.label).toLowerCase().includes(term));
            },

            toggle() {
                if (this.open) {
                    this.close();
                    return;
                }

                this.openAndFocus();
            },

            openAndFocus() {
                this.open = true;
                this.activeIndex = 0;
                this.$nextTick(() => {
                    if (this.$refs.searchInput) {
                        this.$refs.searchInput.focus();
                    }
                });
            },

            close() {
                this.open = false;
                this.search = '';
                this.activeIndex = 0;
            },

            move(step) {
                const count = this.filteredOptions.length;

                if (count === 0) {
                    return;
                }

                this.activeIndex = (this.activeIndex + step + count) % count;
            },

            chooseActive() {
                const option = this.filteredOptions[this.activeIndex];

                if (option) {
                    this.choose(option);
                }
            },

            choose(option) {
                this.value = option.value === undefined || option.value === null ? '' : String(option.value);
                this.syncModel(this.value);
                this.close();
                this.$nextTick(() => {
                    if (this.$refs.trigger) {
                        this.$refs.trigger.focus();
                    }
                });
            },

            clear() {
                this.value = '';
                this.syncModel('');
                this.close();
            },

            syncModel(value) {
                const input = this.$refs.modelInput;

                if (!input) {
                    return;
                }

                input.value = value;
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            },

            isSelected(value) {
                return String(value) === String(this.value);
            },
        };
    };
</script>
