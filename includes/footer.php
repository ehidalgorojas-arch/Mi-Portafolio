</main> <!-- Fin de .site-content -->

        <footer class="site-footer">
            <div class="footer-left">
                <span><?php echo t('footer_built'); ?></span>
            </div>
            <div class="footer-right">
                <span class="footer-copy">© <?php echo date('Y'); ?> — <?php echo t('footer_copy'); ?> <a href="profile.php">PuruR_In</a></span>
            </div>
        </footer>
    </div>
    <?php
    $bgmFiles = glob(__DIR__ . '/../assets/media/*.mp3');
    if ($bgmFiles):
        $bgmSrc = 'assets/media/' . rawurlencode(basename($bgmFiles[0]));
    ?>
    <audio id="bgm" src="<?php echo $bgmSrc; ?>" loop preload="auto"></audio>
    <div class="bgm-player" role="group" aria-label="Música de fondo">
        <button type="button" id="bgmToggle" class="bgm-btn" aria-label="Pausar / reproducir">❚❚</button>
        <button type="button" id="bgmRestart" class="bgm-btn" aria-label="Repetir canción">↻</button>
        <input type="range" id="bgmVolume" class="bgm-volume" min="0" max="100" step="1" value="10" aria-label="Volumen">
    </div>
    <script src="assets/js/music.js?v=<?php echo time(); ?>"></script>
    <?php endif; ?>
    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>
    <script src="assets/js/spotify.js?v=<?php echo time(); ?>"></script>
    <script src="assets/js/nav.js?v=<?php echo time(); ?>"></script>
</body>
</html>