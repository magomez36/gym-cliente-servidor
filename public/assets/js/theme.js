(() => {
    const storageKey = 'pulso-theme';
    const themes = ['system', 'light', 'dark'];
    const labels = { light: 'claro', dark: 'oscuro', system: 'del sistema' };
    let theme = 'system';

    try {
        const stored = localStorage.getItem(storageKey);
        if (themes.includes(stored)) {
            theme = stored;
        }
    } catch {
        // El tema del sistema funciona aunque el almacenamiento esté bloqueado.
    }

    // Se aplica antes de cargar la hoja de estilos para evitar un destello del tema incorrecto.
    document.documentElement.dataset.theme = theme;

    const render = () => {
        document.querySelectorAll('[data-theme-switch]').forEach((group) => {
            group.hidden = false;
            group.querySelectorAll('[data-theme-value]').forEach((option) => {
                const selected = option.dataset.themeValue === theme;
                option.setAttribute('aria-pressed', String(selected));
            });
            group.dataset.current = theme;
            group.setAttribute('aria-label', 'Tema de color: ' + labels[theme]);
        });
    };

    const select = (value) => {
        if (!themes.includes(value)) {
            return;
        }
        theme = value;
        document.documentElement.dataset.theme = theme;
        try {
            localStorage.setItem(storageKey, theme);
        } catch {
            // La selección sigue activa en esta página.
        }
        render();
    };

    document.addEventListener('DOMContentLoaded', () => {
        render();
        document.querySelectorAll('[data-theme-switch]').forEach((group) => {
            group.addEventListener('click', (event) => {
                const option = event.target.closest('[data-theme-value]');
                if (option) {
                    select(option.dataset.themeValue);
                }
            });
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
                (panel.querySelector('[aria-current="page"]') ?? panel.querySelector('a, button'))?.focus();
            }
            toggle.hidden = true;
        };

        updateMenu();
        mobile.addEventListener('change', updateMenu);
        toggle.addEventListener('click', () => setExpanded(panel.hidden));
        toggle.closest('[data-menu-root]').addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mobile.matches && !panel.hidden) {
                setExpanded(false);
                toggle.focus();
            }
        });
    });
})();
