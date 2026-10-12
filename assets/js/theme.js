// Objeto global para gestionar el tema
window.ThemeManager = {
    // Aplicar tema inmediatamente (evita parpadeo)
    init: function() {
        try {
            const storedTheme = localStorage.getItem('theme') || 'dark';
            console.log('[Theme] Tema guardado:', storedTheme);
            this.applyTheme(storedTheme);
        } catch (e) {
            console.error('[Theme] Error al aplicar tema inicial:', e);
        }
    },

    // Aplicar el tema al documento
    applyTheme: function(theme) {
        const html = document.documentElement;
        if (theme === 'light') {
            html.setAttribute('data-theme', 'light');
            console.log('[Theme] Light mode aplicado');
        } else {
            html.removeAttribute('data-theme');
            console.log('[Theme] Dark mode aplicado');
        }
    },

    // Cambiar tema
    toggleTheme: function() {
        const current = localStorage.getItem('theme') || 'dark';
        const newTheme = current === 'dark' ? 'light' : 'dark';
        
        console.log('[Theme] Toggle: de', current, 'a', newTheme);
        
        localStorage.setItem('theme', newTheme);
        this.applyTheme(newTheme);
        this.updateIcon(newTheme);
        
        return newTheme;
    },

    // Actualizar el icono del botón
    updateIcon: function(theme) {
        const button = document.getElementById('theme-toggle');
        if (!button) {
            console.warn('[Theme] Botón no encontrado para actualizar icono');
            return;
        }
        
        const icon = button.querySelector('i');
        if (icon) {
            icon.classList.remove('fa-sun', 'fa-moon');
            const newIcon = theme === 'dark' ? 'fa-moon' : 'fa-sun';
            icon.classList.add(newIcon);
            console.log('[Theme] Icono actualizado a:', newIcon);
        }
    },

    // Inicializar event listeners
    setupListeners: function() {
        const button = document.getElementById('theme-toggle');
        
        if (!button) {
            console.warn('[Theme] Botón de tema no encontrado');
            return false;
        }
        
        console.log('[Theme] Botón de tema encontrado, agregando listeners');
        
        button.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            console.log('[Theme] Click detectado en botón');
            this.toggleTheme();
        });

        // Configurar icono inicial
        const currentTheme = localStorage.getItem('theme') || 'dark';
        this.updateIcon(currentTheme);
        
        return true;
    }
};

// Aplicar tema INMEDIATAMENTE (antes de que se pinte nada)
window.ThemeManager.init();

// Configurar listeners cuando el DOM esté listo
if (document.readyState === 'loading') {
    // El DOM aún se está cargando
    document.addEventListener('DOMContentLoaded', () => {
        console.log('[Theme] DOMContentLoaded detectado');
        window.ThemeManager.setupListeners();
    });
} else {
    // El DOM ya está listo (el script se cargó muy tarde)
    console.log('[Theme] DOM ya está listo, configurando listeners inmediatamente');
    window.ThemeManager.setupListeners();
}

// Fallback: Si por alguna razón los listeners no se configuran en 2 segundos, intentar de nuevo
setTimeout(() => {
    const button = document.getElementById('theme-toggle');
    if (button && !button.hasAttribute('data-theme-listener-set')) {
        console.warn('[Theme] Reintentando configurar listeners (fallback)');
        window.ThemeManager.setupListeners();
        button.setAttribute('data-theme-listener-set', 'true');
    }
}, 2000);
