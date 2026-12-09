/**
 * Select dengan pencarian, terhubung ke wire:model lewat x-modelable.
 *
 * Konfigurasi dibaca dari atribut data-* (bukan dari ekspresi x-data) agar
 * x-data tetap statis: bila x-data berubah antar render, morph Livewire akan
 * menginisialisasi ulang komponen dan nilai terpilih bisa hilang.
 *
 * Mode statis : data-options berisi [{ value, label }], difilter di browser.
 * Mode remote : data-search berisi nama method Livewire (mis. "searchPatients")
 *               yang mengembalikan [{ value, label }], cocok untuk data besar.
 */
export default function searchSelect() {
    return {
        value: null,
        options: [],
        selected: null,
        query: '',
        open: false,
        loading: false,
        highlighted: 0,
        requestId: 0,

        init() {
            this.options = this.isRemote ? [] : this.readData('options', []);
            this.selected = this.readData('selected', null);

            this.$watch('value', (value) => {
                this.selected = this.isEmpty(value) ? null : this.resolveOption(value);
            });
        },

        get isRemote() {
            return Boolean(this.$root.dataset.search);
        },

        get placeholder() {
            return this.$root.dataset.placeholder ?? '';
        },

        get label() {
            if (this.isEmpty(this.value)) {
                return '';
            }

            return this.selected?.label ?? this.resolveOption(this.value)?.label ?? '';
        },

        get filtered() {
            if (this.isRemote) {
                return this.options;
            }

            const term = this.query.trim().toLowerCase();

            return term === ''
                ? this.options
                : this.options.filter((option) => String(option.label).toLowerCase().includes(term));
        },

        readData(key, fallback) {
            try {
                return JSON.parse(this.$root.dataset[key] ?? 'null') ?? fallback;
            } catch {
                return fallback;
            }
        },

        isEmpty(value) {
            return value === null || value === undefined || value === '';
        },

        isSame(a, b) {
            return String(a) === String(b);
        },

        /**
         * Cari label untuk sebuah nilai dari opsi terakhir atau data-selected dari server.
         */
        resolveOption(value) {
            const fromOptions = this.options.find((option) => this.isSame(option.value, value));
            if (fromOptions) {
                return fromOptions;
            }

            const fromServer = this.readData('selected', null);
            if (fromServer && this.isSame(fromServer.value, value)) {
                return fromServer;
            }

            return this.selected && this.isSame(this.selected.value, value) ? this.selected : null;
        },

        async fetch() {
            this.highlighted = 0;

            if (!this.isRemote) {
                return;
            }

            const requestId = ++this.requestId;
            this.loading = true;

            try {
                const results = await this.$wire.call(this.$root.dataset.search, this.query);

                // Abaikan respons lama bila user sudah mengetik lagi.
                if (requestId === this.requestId) {
                    this.options = results ?? [];
                }
            } finally {
                if (requestId === this.requestId) {
                    this.loading = false;
                }
            }
        },

        toggle() {
            this.open ? this.close() : this.show();
        },

        show() {
            // Opsi statis dibaca ulang agar mengikuti render terbaru (mis. dokter per poli).
            if (!this.isRemote) {
                this.options = this.readData('options', []);
            }

            this.open = true;
            this.query = '';
            this.fetch();
            this.$nextTick(() => this.$refs.search?.focus());
        },

        close() {
            this.open = false;
        },

        move(step) {
            if (!this.open) {
                this.show();
                return;
            }

            const total = this.filtered.length;
            if (total === 0) {
                return;
            }

            this.highlighted = (this.highlighted + step + total) % total;
            this.$nextTick(() => {
                this.$refs.list?.querySelector('[data-highlighted="true"]')?.scrollIntoView({ block: 'nearest' });
            });
        },

        choose(option) {
            if (!option) {
                return;
            }

            this.selected = option;
            this.value = option.value;
            this.close();
            this.$refs.trigger?.focus();
        },

        clear() {
            this.selected = null;
            this.value = null;
        },
    };
}
