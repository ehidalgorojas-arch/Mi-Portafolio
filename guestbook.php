<?php
require_once __DIR__ . '/includes/lang.php';
$pageTitle = "Guestbook";
$currentPage = "guestbook";

// Ruta al archivo de almacenamiento local JSON
$dataDir = __DIR__ . '/data';
$dataFile = $dataDir . '/guestbook.json';

// Crear carpeta data y archivo JSON si no existen
if (!file_exists($dataDir)) {
    mkdir($dataDir, 0777, true);
}
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([], JSON_PRETTY_PRINT));
}

$errors = [];
$submitted = isset($_GET['submitted']);

// Procesamiento del Formulario POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $handle = trim($_POST['handle'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name)) {
        $errors[] = t('gb_err_name');
    }
    if (empty($message)) {
        $errors[] = t('gb_err_msg');
    }

    if (empty($errors)) {
        $entries = json_decode(file_get_contents($dataFile), true) ?? [];

        $newEntry = [
            'id' => uniqid(),
            'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            'handle' => htmlspecialchars($handle, ENT_QUOTES, 'UTF-8'),
            'message' => nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')),
            'date' => date('d M Y, H:i')
        ];

        array_unshift($entries, $newEntry); // Guardar arriba (más reciente primero)
        file_put_contents($dataFile, json_encode($entries, JSON_PRETTY_PRINT));

        // Redirección para evitar reenvío de formulario al recargar
        header('Location: guestbook.php?submitted=1');
        exit;
    }
}

// Cargar firmas guardadas
$entries = json_decode(file_get_contents($dataFile), true) ?? [];

include 'includes/header.php';
?>

<div class="guestbook-container">

    <!-- Header de la sección -->
    <header class="guestbook-header">
        <div>
            <span class="mono-label">guestbook / 04</span>
            <h1 class="guestbook-title"><?php echo t('gb_title'); ?></h1>
        </div>
        <p class="guestbook-description">
            <?php echo t('gb_desc'); ?>
        </p>
    </header>

    <div class="guestbook-layout">

        <!-- Columna Izquierda: Formulario de Firma (4 Columnas) -->
        <aside class="guestbook-form-card">
            <span class="mono-label"><?php echo t('gb_sign_tag'); ?></span>
            <h3><?php echo t('guest_btn'); ?></h3>

            <?php if ($submitted): ?>
                <div class="gb-alert success">
                    ✓ <?php echo t('gb_success'); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="gb-alert error">
                    <?php foreach ($errors as $error): ?>
                        <p>• <?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="guestbook.php" method="POST" class="gb-form">
                <div class="form-group">
                    <label for="name" class="form-label"><?php echo t('gb_name'); ?> <span class="required">*</span></label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="<?php echo t('gb_name_ph'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="handle" class="form-label"><?php echo t('gb_handle'); ?></label>
                    <input type="text" id="handle" name="handle" class="form-input" placeholder="<?php echo t('gb_handle_ph'); ?>">
                </div>

                <div class="form-group">
                    <label for="message" class="form-label"><?php echo t('gb_message'); ?> <span class="required">*</span></label>
                    <textarea id="message" name="message" class="form-textarea" rows="4" placeholder="<?php echo t('gb_message_ph'); ?>" required></textarea>
                </div>

                <button type="submit" class="gb-submit-btn"><?php echo t('gb_publish'); ?></button>
            </form>
        </aside>

        <!-- Columna Derecha: Lista de Firmas Públicas (8 Columnas) -->
        <main class="guestbook-entries-list">
            <div class="entries-header">
                <span class="mono-label"><?php echo t('gb_public_tag'); ?></span>
                <span class="entries-count"><?php echo count($entries); ?> <?php echo t('gb_signatures'); ?></span>
            </div>

            <?php if (empty($entries)): ?>
                <div class="gb-empty-state">
                    <p><?php echo t('gb_empty'); ?></p>
                </div>
            <?php else: ?>
                <div class="gb-cards-wrapper">
                    <?php foreach ($entries as $entry): ?>
                        <article class="gb-entry-card">
                            <div class="entry-meta-top">
                                <div class="entry-author-info">
                                    <span class="author-name"><?php echo $entry['name']; ?></span>
                                    <?php if (!empty($entry['handle'])): ?>
                                        <span class="author-handle"><?php echo $entry['handle']; ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="entry-date"><?php echo $entry['date']; ?></span>
                            </div>
                            <div class="entry-body">
                                <?php echo $entry['message']; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

    </div>

</div>

<?php include 'includes/footer.php'; ?>