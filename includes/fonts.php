<?php
/**
 * Tipografías: se descargan de Google Fonts una vez y se sirven desde el propio sitio.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Fuentes disponibles (Google Fonts). Se descargan y se sirven desde el propio sitio:
 * los visitantes no se conectan a Google (privacidad / RGPD).
 * Clave vacía = tipografía del tema o del sistema.
 */
function il_font_choices() {
    return [
        ''                 => [__('Del tema / sistema', 'imagina-login'), ''],
        'inter'            => ['Inter', 'Inter'],
        'poppins'          => ['Poppins', 'Poppins'],
        'montserrat'       => ['Montserrat', 'Montserrat'],
        'roboto'           => ['Roboto', 'Roboto'],
        'open-sans'        => ['Open Sans', 'Open Sans'],
        'lato'             => ['Lato', 'Lato'],
        'nunito'           => ['Nunito', 'Nunito'],
        'raleway'          => ['Raleway', 'Raleway'],
        'dm-sans'          => ['DM Sans', 'DM Sans'],
        'playfair-display' => ['Playfair Display', 'Playfair Display'],
    ];
}

/**
 * Carpeta local de una fuente descargada (dentro de uploads)
 */
function il_font_dir($key) {
    $uploads = il_with_source('wp_upload_dir');
    return [
        'path' => trailingslashit($uploads['basedir']) . 'imagina-login/fonts/' . $key,
        // En sitios con HTTPS, wp_upload_dir() puede devolver http:// y el navegador bloquea la fuente
        'url'  => set_url_scheme(trailingslashit($uploads['baseurl']) . 'imagina-login/fonts/' . $key),
    ];
}

/**
 * Descargar una fuente de Google Fonts al propio sitio (solo latin y latin-ext, woff2).
 * Se ejecuta al guardar los ajustes, nunca al cargar el login.
 */
function il_download_font($key) {
    $choices = il_font_choices();
    if ($key === '' || !isset($choices[$key])) {
        return true;
    }
    $dir = il_font_dir($key);
    if (file_exists($dir['path'] . '/font.css')) {
        return true;
    }

    $family = $choices[$key][1];
    $weights = ($key === 'lato') ? '400;700' : '400;600;700';
    $api = 'https://fonts.googleapis.com/css2?family=' . rawurlencode($family) . ':wght@' . $weights . '&display=swap';
    // Con un navegador moderno como user-agent, Google entrega woff2
    $args = ['timeout' => 20, 'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36'];

    $response = wp_remote_get($api, $args);
    if (is_wp_error($response)) {
        return $response;
    }
    if (200 !== (int) wp_remote_retrieve_response_code($response)) {
        return new WP_Error('il_font_http', sprintf(/* translators: %d: HTTP status code */ __('Google Fonts respondió %d', 'imagina-login'), wp_remote_retrieve_response_code($response)));
    }

    preg_match_all('#/\*\s*([a-z-]+)\s*\*/\s*(@font-face\s*\{[^}]+\})#i', wp_remote_retrieve_body($response), $blocks, PREG_SET_ORDER);
    wp_mkdir_p($dir['path']);

    $css = '';
    foreach ($blocks as $block) {
        if (!in_array($block[1], ['latin', 'latin-ext'], true)) {
            continue;
        }
        if (!preg_match('#url\((https://fonts\.gstatic\.com/[^)\s]+\.woff2)\)#', $block[2], $url)) {
            continue;
        }
        $file = md5($url[1]) . '.woff2';
        if (!file_exists($dir['path'] . '/' . $file)) {
            $font = wp_remote_get($url[1], ['timeout' => 30]);
            if (is_wp_error($font) || 200 !== (int) wp_remote_retrieve_response_code($font)) {
                return is_wp_error($font) ? $font : new WP_Error('il_font_file', sprintf(/* translators: %s: font file name */ __('No se pudo descargar %s', 'imagina-login'), $file));
            }
            file_put_contents($dir['path'] . '/' . $file, wp_remote_retrieve_body($font));
        }
        $css .= str_replace($url[1], $file, $block[2]) . "\n";
    }

    if ($css === '') {
        return new WP_Error('il_font_empty', __('Google Fonts no devolvió archivos para esta fuente', 'imagina-login'));
    }
    file_put_contents($dir['path'] . '/font.css', $css);
    return true;
}

/**
 * Al cambiar la fuente en los ajustes: descargarla y avisar si falla
 */
function il_handle_font_change($key) {
    $result = il_download_font($key);
    if (is_wp_error($result)) {
        set_transient('il_font_error', $result->get_error_message(), 10 * MINUTE_IN_SECONDS);
    } else {
        delete_transient('il_font_error');
    }
}
add_action('update_option_il_font', function ($old, $new) { il_handle_font_change($new); }, 10, 2);
add_action('add_option_il_font', function ($name, $value) { il_handle_font_change($value); }, 10, 2);

/**
 * Cargar la fuente local en el login y aplicarla
 */
function il_font_css($opts) {
    $choices = il_font_choices();
    if ($opts['il_font'] === '' || !isset($choices[$opts['il_font']])) {
        return '';
    }
    $dir = il_font_dir($opts['il_font']);
    $file = $dir['path'] . '/font.css';
    if (file_exists($file)) {
        wp_enqueue_style('imagina-login-font', $dir['url'] . '/font.css', [], (string) filemtime($file));
    }
    $family = $choices[$opts['il_font']][1];
    return "\n/* Tipografía */\nbody.login, body.login input, body.login button, body.login select, body.login textarea, body.login .button { font-family: '" . esc_attr($family) . "', var(--fallback-font) !important; }\n";
}
