function openCdModal(card) {
    const modal = document.getElementById('cdModal');
    if (!modal) return;

    document.getElementById('modalImg').src = card.getAttribute('data-img');
    document.getElementById('modalTitle').textContent = card.getAttribute('data-title');
    document.getElementById('modalArtist').textContent = card.getAttribute('data-artist');
    document.getElementById('modalNote').textContent = card.getAttribute('data-note');

    const rating = parseInt(card.getAttribute('data-rating') || '5');
    let stars = '';
    for (let i = 1; i <= 5; i++) {
        stars += (i <= rating) ? '★' : '☆';
    }
    document.getElementById('modalRating').textContent = stars;

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeCdModal(event) {
    const modal = document.getElementById('cdModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Búsqueda en tiempo real dentro del catálogo CD Archive
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('.cd-search-input');
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.cd-card');

            cards.forEach(card => {
                const title = card.getAttribute('data-title').toLowerCase();
                const artist = card.getAttribute('data-artist').toLowerCase();
                const genre = card.getAttribute('data-genre').toLowerCase();

                if (title.includes(query) || artist.includes(query) || genre.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
});