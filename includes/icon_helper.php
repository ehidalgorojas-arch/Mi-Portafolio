<?php

/**
 * Reemplaza emojis con iconos de Font Awesome
 */
function render_icon($emoji) {
    $icons = [
        '📍' => '<i class="fas fa-map-pin" title="Location"></i>',
        '📅' => '<i class="fas fa-calendar" title="Date"></i>',
        '⚡' => '<i class="fas fa-bolt" title="Lightning"></i>',
    ];
    
    return $icons[$emoji] ?? $emoji;
}

/**
 * Procesa un texto y reemplaza los emojis conocidos con iconos
 */
function process_icons_in_text($text) {
    $emojis = ['📍', '📅', '⚡'];
    
    foreach ($emojis as $emoji) {
        $text = str_replace($emoji, render_icon($emoji), $text);
    }
    
    return $text;
}
?>
