async function updateSpotifyWidget() {
    const spotifyWidget = document.getElementById('spotify-widget');
    if (!spotifyWidget) return;

    spotifyWidget.classList.add('loading');

    try {
        const response = await fetch('api/spotify.php');
        const data = await response.json();

        if (data.isPlaying) {
            spotifyWidget.innerHTML = `
                <div class="spotify-card active">
                    <div class="spotify-cover">
                        <img src="${data.albumArt}" alt="${data.title}">
                    </div>
                    <div class="spotify-info">
                        <span class="spotify-badge">● live on spotify</span>
                        <a href="${data.songUrl}" target="_blank" class="spotify-title-link">
                            <h3 class="spotify-title">${data.title}</h3>
                        </a>
                        <p class="spotify-artist">${data.artist}</p>
                    </div>
                </div>
            `;
        } else {
            spotifyWidget.innerHTML = `
                <div class="spotify-card quiet">
                    <div class="spotify-cover-quiet">
                        <span>spotify<br>quiet</span>
                    </div>
                    <div class="spotify-info">
                        <span class="spotify-badge muted">● live on spotify</span>
                        <h3 class="spotify-title">not listening</h3>
                        <p class="spotify-artist">nothing is playing</p>
                        <span class="spotify-subtext">spotify activity will appear here</span>
                    </div>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error fetching Spotify data:', error);
    } finally {
        spotifyWidget.classList.remove('loading');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    updateSpotifyWidget();
    setInterval(updateSpotifyWidget, 12000);
});