document.addEventListener('DOMContentLoaded', () => {
    // Animación interactiva de la lista de secciones en index
    const sectionLinks = document.querySelectorAll('.index-section-link, .sections-list a');

    sectionLinks.forEach(link => {
        link.addEventListener('mouseenter', (e) => {
            e.target.style.transition = 'transform 0.2s ease, opacity 0.2s ease';
            e.target.style.transform = 'translateX(6px)';
        });

        link.addEventListener('mouseleave', (e) => {
            e.target.style.transform = 'translateX(0px)';
        });
    });
});