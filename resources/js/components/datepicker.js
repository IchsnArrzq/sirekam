import flatpickr from 'flatpickr';

/**
 * Datepicker berbasis flatpickr yang terhubung ke wire:model lewat x-modelable.
 * Nilai model memakai format ISO (Y-m-d / Y-m-d H:i), tampilan memakai format lokal.
 */
export default function datepicker({ enableTime = false, minDate = null, maxDate = null } = {}) {
    const modelFormat = enableTime ? 'Y-m-d H:i' : 'Y-m-d';

    return {
        value: null,
        picker: null,

        init() {
            this.picker = flatpickr(this.$refs.input, {
                dateFormat: enableTime ? 'd/m/Y H:i' : 'd/m/Y',
                enableTime,
                time_24hr: true,
                allowInput: true,
                disableMobile: true,
                minDate,
                maxDate,
                monthSelectorType: 'dropdown',
                defaultDate: this.value ? flatpickr.parseDate(this.value, modelFormat) : null,
                onChange: (dates) => {
                    this.value = dates.length ? flatpickr.formatDate(dates[0], modelFormat) : null;
                },
                onClose: (dates, dateString, instance) => {
                    // Sinkronkan ketikan manual yang belum memicu onChange.
                    if (instance.input.value === '' && this.value) {
                        this.value = null;
                    }
                },
            });

            this.$watch('value', (value) => {
                const current = this.picker.selectedDates[0];
                const currentValue = current ? flatpickr.formatDate(current, modelFormat) : null;

                if ((value || null) !== currentValue) {
                    this.picker.setDate(value || null, false, modelFormat);
                }
            });
        },

        clear() {
            this.picker.clear();
            this.value = null;
        },

        destroy() {
            this.picker?.destroy();
        },
    };
}
