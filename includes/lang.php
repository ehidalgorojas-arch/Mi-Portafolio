<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$available = ['es', 'en', 'ja'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $available, true)) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('lang', $_GET['lang'], time() + 31536000, '/');
    // Vuelve a la misma página sin el ?lang= en la URL
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$cookieLang = $_COOKIE['lang'] ?? '';
$lang = $_SESSION['lang'] ?? (in_array($cookieLang, $available, true) ? $cookieLang : 'es');
$translations = require __DIR__ . '/../lang/' . $lang . '.php';

function t(string $key): string {
    global $translations;
    return htmlspecialchars($translations[$key] ?? $key);
}