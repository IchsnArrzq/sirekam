/**
 * Notifikasi toast global.
 * - Dari Livewire: $this->dispatch('notify', message: '...', type: 'success')
 * - Dari redirect: session()->flash('toast', ['message' => '...', 'type' => 'success'])
 */
export default function toaster(initial = null) {
    return {
        items: [],
        nextId: 1,

        init() {
            if (initial?.message) {
                this.add(initial);
            }
        },

        add({ message, type = 'success', timeout = 4000 }) {
            const id = this.nextId++;
            this.items.push({ id, message, type });
            setTimeout(() => this.remove(id), timeout);
        },

        remove(id) {
            this.items = this.items.filter((item) => item.id !== id);
        },
    };
}
