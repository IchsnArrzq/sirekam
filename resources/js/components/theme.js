const STORAGE_KEY = 'sirekam-theme';

function storedTheme() {
    try {
        return localStorage.getItem(STORAGE_KEY);
    } catch {
        return null;
    }
}

function preferredTheme() {
    return storedTheme() ?? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
}

export function applyStoredTheme() {
    document.documentElement.dataset.theme = preferredTheme();
}

export function themeToggle() {
    return {
        dark: preferredTheme() === 'dark',

        toggle() {
            this.dark = !this.dark;
            const theme = this.dark ? 'dark' : 'light';
            document.documentElement.dataset.theme = theme;

            try {
                localStorage.setItem(STORAGE_KEY, theme);
            } catch {
                // Penyimpanan tidak tersedia (mode privat); tema tetap berlaku untuk sesi ini.
            }
        },
    };
}
