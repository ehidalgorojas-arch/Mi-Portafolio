async function updateSpotifyWidget() {
    const spotifyWidget = document.getElementById('spotify-widget');
    if (!spotifyWidget) return;

    try {
        const response = await fetch('api/spotify.php');
        const data = await response.json();

        if (data.isPlaying) {
            const formatTime = (ms) => {
                const s = Math.floor(ms / 1000);
                const m = Math.floor(s / 60);
                const rem = s % 60;
                return `${m}:${rem < 10 ? '0' : ''}${rem}`;
            };
            const progress = data.progressMs ? formatTime(data.progressMs) : '--:--';
            const duration = data.durationMs ? formatTime(data.durationMs) : '--:--';
            const pct = (data.durationMs > 0 && data.progressMs) ? Math.min(100, (data.progressMs / data.durationMs) * 100) : 0;

            spotifyWidget.innerHTML = `
                <div class="spotify-cover-art">
                    <img src="${data.albumArt}" alt="${data.album || data.title}" class="spotify-cover-img">
                </div>
                <div class="spotify-content">
                    <div class="spotify-header">
                        <span class="spotify-badge">● live on spotify</span>
                        <a href="${data.songUrl}" target="_blank" rel="noopener" class="spotify-link-icon" title="Abrir en Spotify">↗</a>
                    </div>
                    <a href="${data.songUrl}" target="_blank" rel="noopener" class="spotify-title-link">
                        <h3 class="spotify-title">${data.title}</h3>
                    </a>
                    <p class="spotify-artist">${data.artist}</p>
                    <p class="spotify-subtext">${data.album}</p>
                    <div class="spotify-timeline">
                        <div class="spotify-line"><div class="spotify-line-fill" style="width: ${pct}%"></div></div>
                        <div class="spotify-times">
                            <span>${progress}</span>
                            <span>${duration}</span>
                        </div>
                    </div>
                </div>
            `;
            spotifyWidget.classList.remove('quiet');
            spotifyWidget.classList.add('active');
        } else {
            spotifyWidget.classList.remove('active');
            spotifyWidget.classList.add('quiet');
        }
    } catch (error) {
        console.error('Error fetching Spotify data:', error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    updateSpotifyWidget();
    setInterval(updateSpotifyWidget, 12000);
});