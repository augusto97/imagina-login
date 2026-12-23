<?php
/**
 * Exportar, importar, restaurar y avisos del panel.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Exportar los ajustes guardados como JSON
 */
function il_export_settings() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('No tienes permisos para hacer esto.', 'imagina-login'), 403);
    }
    check_admin_referer('il_export_settings');

    $settings = il_get_all_options();
    // Las imágenes se identifican por ID, que cambia entre sitios: se guarda también su dirección
    $media = [];
    foreach (il_media_option_keys() as $key) {
        $ids = array_filter(explode(',', (string) $settings[$key]));
        // Una imagen borrada queda como '' para que las demás conserven su posición
        $media[$key] = array_map('strval', array_map('wp_get_attachment_url', array_map('intval', array_values($ids))));
    }

    $payload = [
        'plugin'   => 'imagina-login',
        'version'  => IL_VERSION,
        'exported' => gmdate('c'),
        'site'     => home_url(),
        'settings' => $settings,
        'media'    => $media,
    ];

    nocache_headers();
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="imagina-login-' . gmdate('Y-m-d') . '.json"');
    echo wp_json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}
add_action('admin_post_il_export_settings', 'il_export_settings');

/**
 * Importar ajustes desde un JSON exportado. Solo acepta claves conocidas y limpia cada valor.
 */
function il_import_settings() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('No tienes permisos para hacer esto.', 'imagina-login'), 403);
    }
    check_admin_referer('il_import_settings');
    $back = admin_url('options-general.php?page=imagina-login-settings&il_tab=tools');

    $file = isset($_FILES['il_import_file']) ? $_FILES['il_import_file'] : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- solo se lee como JSON y cada valor se limpia después
    if (!$file || !empty($file['error']) || empty($file['tmp_name']) || $file['size'] > 512000) {
        wp_safe_redirect(add_query_arg('il_import', 'file', $back));
        exit;
    }
    $data = json_decode(file_get_contents($file['tmp_name']), true);
    if (!is_array($data) || ($data['plugin'] ?? '') !== 'imagina-login' || !is_array($data['settings'] ?? null)) {
        wp_safe_redirect(add_query_arg('il_import', 'invalid', $back));
        exit;
    }

    $media_keys = il_media_option_keys();
    foreach (il_option_schema() as $key => list($default, $type)) {
        if (!array_key_exists($key, $data['settings'])) {
            continue;
        }
        $value = $data['settings'][$key];
        if (in_array($key, $media_keys, true)) {
            // Usar el ID solo si es un adjunto de este sitio con la misma dirección; si no, buscar por dirección
            $urls = isset($data['media'][$key]) && is_array($data['media'][$key]) ? $data['media'][$key] : [];
            $ids = [];
            foreach (array_values(array_filter(explode(',', (string) $value))) as $i => $id) {
                $url = isset($urls[$i]) ? esc_url_raw($urls[$i]) : '';
                if (get_post_type((int) $id) === 'attachment' && (!$url || wp_get_attachment_url((int) $id) === $url)) {
                    $ids[] = (int) $id;
                } elseif ($url && ($found = attachment_url_to_postid($url))) {
                    $ids[] = $found;
                }
            }
            $value = implode(',', $ids);
        }
        update_option($key, il_sanitize_value($type, $value, $default));
    }

    wp_safe_redirect(add_query_arg('il_import', 'ok', $back));
    exit;
}
add_action('admin_post_il_import_settings', 'il_import_settings');

/**
 * Restaurar todos los ajustes del plugin a sus valores por defecto
 */
function il_reset_settings() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('No tienes permisos para hacer esto.', 'imagina-login'), 403);
    }
    check_admin_referer('il_reset_settings');

    foreach (array_keys(il_option_schema()) as $key) {
        delete_option($key);
    }

    wp_safe_redirect(add_query_arg('il_reset', '1', admin_url('options-general.php?page=imagina-login-settings')));
    exit;
}
add_action('admin_post_il_reset_settings', 'il_reset_settings');

/**
 * Multisitio: usar (o dejar de usar) el diseño del sitio principal en toda la red
 */
function il_save_network_design() {
    if (!is_multisite() || !current_user_can('manage_network_options')) {
        wp_die(esc_html__('No tienes permisos para hacer esto.', 'imagina-login'), 403);
    }
    check_admin_referer('il_network_design');
    update_site_option('il_network_design', empty($_POST['il_network_design']) ? 0 : 1);
    wp_safe_redirect(add_query_arg('il_network', '1', admin_url('options-general.php?page=imagina-login-settings&il_tab=tools')));
    exit;
}
add_action('admin_post_il_network_design', 'il_save_network_design');

/**
 * Avisos en la página de ajustes (restauración, importación, red y fuente)
 */
function il_admin_notices() {
    // phpcs:disable WordPress.Security.NonceVerification.Recommended -- solo elige qué aviso mostrar
    if (!isset($_GET['page']) || $_GET['page'] !== 'imagina-login-settings') {
        return;
    }
    if (isset($_GET['il_reset'])) {
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Ajustes restaurados a sus valores por defecto.', 'imagina-login') . '</p></div>';
    }
    if (isset($_GET['il_network'])) {
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Ajuste de la red guardado.', 'imagina-login') . '</p></div>';
    }
    if (isset($_GET['il_import'])) {
        $import_messages = [
            'ok'      => ['success', __('Ajustes importados correctamente.', 'imagina-login')],
            'file'    => ['error', __('No se pudo leer el archivo. Sube un .json exportado desde Imagina Login (máximo 500 KB).', 'imagina-login')],
            'invalid' => ['error', __('El archivo no es una exportación válida de Imagina Login.', 'imagina-login')],
        ];
        $code = sanitize_key(wp_unslash($_GET['il_import']));
        if (isset($import_messages[$code])) {
            printf('<div class="notice notice-%s is-dismissible"><p>%s</p></div>', esc_attr($import_messages[$code][0]), esc_html($import_messages[$code][1]));
        }
    }
    // phpcs:enable
    $font_error = get_transient('il_font_error');
    if ($font_error) {
        echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html__('No se pudo descargar la fuente elegida; el login usará la tipografía del sistema hasta que se descargue.', 'imagina-login') . ' (' . esc_html($font_error) . ')</p></div>';
    }
}
add_action('admin_notices', 'il_admin_notices');
