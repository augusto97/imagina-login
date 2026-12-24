<?php
/**
 * Multisitio: opción para usar el diseño del sitio principal en toda la red.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Sitio del que se leen los ajustes: el principal si la red comparte diseño, o 0 = el actual.
 */
function il_source_blog_id() {
    if (!is_multisite() || !get_site_option('il_network_design')) {
        return 0;
    }
    $main = (int) get_main_site_id();
    return get_current_blog_id() === $main ? 0 : $main;
}

/**
 * Ejecutar una función en el sitio del que se leen los ajustes
 * (los IDs de las imágenes y la carpeta de fuentes son de ese sitio).
 */
function il_with_source($callback) {
    $source = il_source_blog_id();
    if (!$source) {
        return $callback();
    }
    switch_to_blog($source);
    try {
        return $callback();
    } finally {
        restore_current_blog();
    }
}
