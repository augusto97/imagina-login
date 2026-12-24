<?php
/**
 * Limpieza al desinstalar Imagina Login: borra sus ajustes y las fuentes descargadas.
 * En una red de sitios limpia todos los sitios.
 */
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

function imagina_login_uninstall_site() {
    global $wpdb;

    // Ajustes del plugin (nombres exactos: otros plugins también podrían usar el prefijo il_)
    require_once __DIR__ . '/includes/fonts.php';
    require_once __DIR__ . '/includes/options.php';
    foreach (array_keys(il_option_schema()) as $option) {
        delete_option($option);
    }
    delete_option('il_logo_padding'); // De versiones anteriores
    delete_transient('il_font_error');

    // Datos temporales: vista previa y caché de estilos de versiones anteriores
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- no hay función de WordPress para borrar por prefijo
    $names = $wpdb->get_col("SELECT option_name FROM {$wpdb->options}
        WHERE option_name LIKE '\\_transient\\_il\\_preview\\_%'
           OR option_name LIKE '\\_transient\\_il\\_dyn\\_styles\\_%'
           OR option_name LIKE '\\_transient\\_imagina\\_login\\_dynamic\\_styles\\_%'");
    foreach ($names as $name) {
        delete_transient(substr($name, strlen('_transient_')));
    }

    // Fuentes descargadas en uploads/imagina-login
    $uploads = wp_upload_dir(null, false);
    $fonts = trailingslashit($uploads['basedir']) . 'imagina-login';
    if (is_dir($fonts)) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        if (WP_Filesystem()) {
            $GLOBALS['wp_filesystem']->delete($fonts, true);
        }
    }
}

if (is_multisite()) {
    foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $imagina_login_site) {
        switch_to_blog($imagina_login_site);
        imagina_login_uninstall_site();
        restore_current_blog();
    }
    delete_site_option('il_network_design');
} else {
    imagina_login_uninstall_site();
}
