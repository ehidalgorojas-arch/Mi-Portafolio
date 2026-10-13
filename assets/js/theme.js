// Objeto global para gestionar el tema claro/oscuro
window.ThemeManager = {
    // Aplicar tema inmediatamente (evita parpadeo inicial)
    init: function() {
        try {
            const storedTheme = localStorage.getItem('theme') || 'dark';
            this.applyTheme(storedTheme);
        } catch (e) {
            console.error('[Theme] Error al aplicar tema inicial:', e);
        }
    },

    // Aplicar el tema al documento HTML
    applyTheme: function(theme) {
        const html = document.documentElement;
        if (theme === 'light') {
            html.setAttribute('data-theme', 'light');
        } else {
            html.removeAttribute('data-theme');
        }
        this.updateSwitch(theme);
    },

    // Cambiar tema de forma segura
    toggleTheme: function() {
        const current = document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
        const newTheme = current === 'dark' ? 'light' : 'dark';

        try {
            localStorage.setItem('theme', newTheme);
        } catch (e) {}

        this.applyTheme(newTheme);
        return newTheme;
    },

    // Actualizar estado visual del switch
    updateSwitch: function(theme) {
        const toggle = document.getElementById('theme-toggle');
        if (!toggle) return;

        const isLight = theme === 'light';
        toggle.setAttribute('aria-checked', isLight ? 'true' : 'false');
        toggle.classList.toggle('light-active', isLight);
        toggle.setAttribute('title', isLight ? 'Cambiar a modo oscuro' : 'Cambiar a modo claro');
        toggle.setAttribute('aria-label', isLight ? 'Cambiar a modo oscuro' : 'Cambiar a modo claro');

        const icon = toggle.querySelector('i');
        if (icon) {
            icon.className = isLight ? 'fas fa-sun' : 'fas fa-moon';
        }
    },

    // Inicializar listener global único a nivel de documento (delegación permanente)
    setupListeners: function() {
        if (window.__themeListenerAttached) {
            const currentTheme = localStorage.getItem('theme') || (document.documentElement.getAttribute('data-theme') || 'dark');
            this.updateSwitch(currentTheme);
            return;
        }
        window.__themeListenerAttached = true;

        // Clic en cualquier parte del switch o de sus elementos hijos
        document.addEventListener('click', (e) => {
            const toggle = e.target.closest('#theme-toggle');
            if (!toggle) return;

            e.preventDefault();
            window.ThemeManager.toggleTheme();
        });

        // Soporte de accesibilidad por teclado (Enter / Espacio)
        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            const toggle = e.target.closest('#theme-toggle');
            if (!toggle) return;

            e.preventDefault();
            window.ThemeManager.toggleTheme();
        });

        // Sincronizar estado visual al cargar
        const currentTheme = localStorage.getItem('theme') || (document.documentElement.getAttribute('data-theme') || 'dark');
        this.updateSwitch(currentTheme);
    }
};

// 1. Aplicar tema de inmediato antes de que el navegador renderice
window.ThemeManager.init();

// 2. Adjuntar listener único
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.ThemeManager.setupListeners();
    });
} else {
    window.ThemeManager.setupListeners();
}
