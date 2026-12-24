<?php
/**
 * Traducciones. El idioma base del plugin es el español; en /languages hay traducción al inglés
 * y la plantilla .pot para crear otras.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Cargar la traducción del idioma actual. Si no es español y no hay una traducción propia
 * (francés, inglés británico…), se usa la inglesa en lugar de dejar los textos en español.
 */
function il_load_textdomain() {
    load_plugin_textdomain('imagina-login', false, dirname(plugin_basename(IL_FILE)) . '/languages');

    if (strpos(determine_locale(), 'es') !== 0 && !is_textdomain_loaded('imagina-login')) {
        load_textdomain('imagina-login', IL_DIR . 'languages/imagina-login-en_US.mo');
    }
}
add_action('init', 'il_load_textdomain');
add_action('change_locale', 'il_load_textdomain');
