(function () {
    const audio = document.getElementById('bgm');
    const toggle = document.getElementById('bgmToggle');
    const restart = document.getElementById('bgmRestart');
    if (!audio || !toggle) return;

    const KEY = 'bgm-state-v2';

    let state = { time: 0, paused: false, volume: 0.1 };
    try { state = Object.assign(state, JSON.parse(localStorage.getItem(KEY)) || {}); } catch (e) {}

    const volume = document.getElementById('bgmVolume');
    audio.volume = state.volume;
    if (volume) {
        volume.value = Math.round(state.volume * 100);
        volume.addEventListener('input', () => {
            state.volume = volume.value / 100;
            audio.volume = state.volume;
            save();
        });
    }

    function save() {
        localStorage.setItem(KEY, JSON.stringify({ time: audio.currentTime, paused: state.paused, volume: state.volume }));
    }

    function render() {
        const playing = !audio.paused;
        toggle.textContent = playing ? '\u275a\u275a' : '\u25b6';
        toggle.classList.toggle('is-paused', !playing);
    }

    // Retoma donde se quedó al cambiar de página
    audio.addEventListener('loadedmetadata', () => {
        if (state.time && state.time < audio.duration) audio.currentTime = state.time;
    });
    if (audio.readyState >= 1 && state.time && state.time < audio.duration) audio.currentTime = state.time;

    function tryPlay() {
        return audio.play().then(render).catch(() => {
            // Autoplay con sonido bloqueado: arranca en silencio y activa el sonido con la primera interacción
            audio.muted = true;
            audio.play().then(render).catch(render);
            const unmute = (e) => {
                audio.muted = false;
                const onPlayer = e.target.closest && e.target.closest('.bgm-player');
                if (audio.paused && !state.paused && !onPlayer) audio.play().then(render).catch(() => {});
                ['pointerdown', 'keydown', 'touchstart'].forEach(ev => document.removeEventListener(ev, unmute));
            };
            ['pointerdown', 'keydown', 'touchstart'].forEach(ev => document.addEventListener(ev, unmute));
        });
    }

    if (!state.paused) tryPlay(); else render();

    toggle.addEventListener('click', () => {
        if (audio.paused) {
            state.paused = false;
            audio.play().then(render);
        } else {
            state.paused = true;
            audio.pause();
            render();
        }
        save();
    });

    restart.addEventListener('click', () => {
        audio.currentTime = 0;
        state.paused = false;
        audio.play().then(render);
        save();
    });

    setInterval(() => { if (!audio.paused) save(); }, 1000);
    window.addEventListener('pagehide', save);
})();
