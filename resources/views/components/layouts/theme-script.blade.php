{{-- Terapkan tema sebelum render untuk mencegah kedipan (FOUC). Sinkron dengan resources/js/components/theme.js --}}
<script>
    (() => {
        let theme = null;
        try {
            theme = localStorage.getItem('sirekam-theme');
        } catch (e) {}
        document.documentElement.dataset.theme = theme ?? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    })();
</script>
