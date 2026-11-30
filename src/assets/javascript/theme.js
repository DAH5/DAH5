// JavaScript only stores manual choices. CSS handles system detection and colours.
(() => {
    const key = 'dah5-theme';
    const root = document.documentElement;
    function apply(value) {
        if (value === 'light' || value === 'dark') root.dataset.theme = value;
        else root.removeAttribute('data-theme');
    }
    try { apply(localStorage.getItem(key)); } catch { /* System mode works without storage. */ }
    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('theme-choice');
        if (!select) return;
        select.value = root.dataset.theme || 'system';
        select.closest('.theme-control').hidden = false;
        select.addEventListener('change', () => {
            apply(select.value);
            try {
                if (select.value === 'system') localStorage.removeItem(key);
                else localStorage.setItem(key, select.value);
            } catch { /* The choice still works for this page if storage is unavailable. */ }
        });
        window.addEventListener('storage', event => {
            if (event.key !== key && event.key !== null) return;
            apply(event.newValue);
            select.value = root.dataset.theme || 'system';
        });
    });
})();
