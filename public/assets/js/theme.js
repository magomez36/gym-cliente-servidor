(() => {
    const storageKey = 'pulso-theme';
    const themes = ['system', 'light', 'dark'];
    let theme = 'system';

    try {
        const stored = localStorage.getItem(storageKey);
        if (themes.includes(stored)) {
            theme = stored;
        }
    } catch {
        // El tema del sistema funciona aunque el almacenamiento esté bloqueado.
    }

    document.documentElement.dataset.theme = theme;

    document.addEventListener('DOMContentLoaded', () => {
        const selector = document.getElementById('pulso-theme');
        selector.value = theme;
        selector.closest('.theme-control').hidden = false;
        selector.addEventListener('change', () => {
            theme = selector.value;
            document.documentElement.dataset.theme = theme;
            try {
                localStorage.setItem(storageKey, theme);
            } catch {
                // La selección sigue activa en esta página.
            }
        });

        const toggle = document.querySelector('.menu-toggle');
        if (!toggle) {
            return;
        }

        const panel = document.getElementById(toggle.getAttribute('aria-controls'));
        const mobile = matchMedia('(max-width: 56rem)');
        const setExpanded = (expanded) => {
            panel.hidden = !expanded;
            toggle.setAttribute('aria-expanded', String(expanded));
        };
        const updateMenu = () => {
            if (mobile.matches) {
                toggle.hidden = false;
                if (panel.contains(document.activeElement)) {
                    toggle.focus();
                }
                setExpanded(false);
                return;
            }

            setExpanded(true);
            if (document.activeElement === toggle) {
                (panel.querySelector('[aria-current="page"]') ?? panel.querySelector('.nav-link')).focus();
            }
            toggle.hidden = true;
        };

        updateMenu();
        mobile.addEventListener('change', updateMenu);
        toggle.addEventListener('click', () => setExpanded(panel.hidden));
        toggle.closest('.sidebar').addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mobile.matches && !panel.hidden) {
                setExpanded(false);
                toggle.focus();
            }
        });
    });
})();
