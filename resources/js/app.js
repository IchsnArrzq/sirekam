import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';

import datepicker from './components/datepicker';
import searchSelect from './components/search-select';
import toaster from './components/toaster';
import { applyStoredTheme, themeToggle } from './components/theme';

flatpickr.localize(Indonesian);

// Livewire 4 sudah membundel Alpine; cukup daftarkan komponen saat Alpine init.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('datepicker', datepicker);
    window.Alpine.data('searchSelect', searchSelect);
    window.Alpine.data('toaster', toaster);
    window.Alpine.data('themeToggle', themeToggle);
});

document.addEventListener('livewire:navigated', applyStoredTheme);
