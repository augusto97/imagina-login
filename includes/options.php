<?php
/**
 * Ajustes del plugin: valores por defecto, limpieza y lectura.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Esquema de opciones: valor por defecto y tipo de cada ajuste.
 * El tipo define cómo se limpia el valor al guardarlo y al leerlo.
 */
function il_option_schema() {
    static $schema = null;
    if ($schema !== null) {
        return $schema;
    }
    $templates = 'classic|sidebar-left|sidebar-half|sidebar-half-left|split|fullscreen|glass|sidebar|boxed';
    $directions = 'vertical|horizontal|diagonal1|diagonal2';
    $schema = [
        'il_login_template'           => ['classic', 'choice:' . $templates],

        // Fondo de la página
        'il_body_bg_type'             => ['color', 'choice:color|gradient|image|video|slideshow'],
        'il_body_slides'              => ['', 'ids'],
        'il_slide_interval'           => ['6', 'int:3:30'],
        'il_body_bg_color'            => ['#009bde', 'hex'],
        'il_body_background_image'    => ['', 'id'],
        'il_body_background_video'    => ['', 'id'],
        'il_body_video_url'           => ['', 'url'],
        'il_video_poster'             => ['', 'id'],
        'il_body_gradient_type'       => ['linear', 'choice:linear|radial'],
        'il_body_gradient_direction'  => ['vertical', 'choice:' . $directions],
        'il_body_gradient_color1'     => ['#009bde', 'hex'],
        'il_body_gradient_color2'     => ['#0056b3', 'hex'],
        'il_video_overlay_color'      => ['rgba(0,0,0,0.3)', 'css_color'],
        'il_body_overlay_color'       => ['transparent', 'css_color'],

        // Logo
        'il_logo_bg_type'             => ['color', 'choice:color|gradient|image'],
        'il_logo_bg_color'            => ['#f9f9f9', 'hex'],
        'il_logo_background_image'    => ['', 'id'],
        'il_logo_gradient_type'       => ['linear', 'choice:linear|radial'],
        'il_logo_gradient_direction'  => ['vertical', 'choice:' . $directions],
        'il_logo_gradient_color1'     => ['#f9f9f9', 'hex'],
        'il_logo_gradient_color2'     => ['#e9ecef', 'hex'],
        'il_logo_overlay_color'       => ['transparent', 'css_color'],
        'il_logo_max_size'            => ['200', 'int:40:400'],
        'il_logo_height'              => ['80', 'int:30:300'],
        'il_custom_logo'              => ['', 'id'],
        'il_custom_logo_dark'         => ['', 'id'],
        'il_logo_area_height'         => ['0', 'int:0:80'],
        'il_logo_area_border_color'   => ['', 'hex_or_empty'],
        'il_logo_link_url'            => ['', 'url'],

        // Colores
        'il_use_custom_colors'        => [false, 'bool'],
        'il_label_color'              => ['#007ab8', 'hex'],
        'il_button_color'             => ['#007ab8', 'hex'],
        'il_button_hover_color'       => ['#005f91', 'hex'],
        'il_button_text_color'        => ['#ffffff', 'hex'],
        'il_link_color'               => ['#0074af', 'hex'],

        // Estilo del formulario (vacío o "auto" = el de la plantilla)
        'il_form_width'               => ['300', 'int:300:1000'], // 300 = automático
        'il_card_corners'             => ['auto', 'choice:auto|square|soft|round'],
        'il_field_corners'            => ['auto', 'choice:auto|square|soft|round|pill'],
        'il_button_corners'           => ['auto', 'choice:auto|square|soft|round|pill'],
        'il_card_color'               => ['', 'hex_or_empty'],
        'il_field_bg_color'           => ['', 'hex_or_empty'],
        'il_field_border_color'       => ['', 'hex_or_empty'],
        'il_field_text_color'         => ['', 'hex_or_empty'],

        // Animaciones
        'il_enable_transitions'       => [true, 'bool'],
        'il_transition_type'          => ['fade', 'choice:fade|slidedown|zoom'],
        'il_transition_duration'      => ['0.5', 'float:0.1:2'],
        'il_logo_transition_duration' => ['0.4', 'float:0.1:1.5'],
        'il_logo_transition_delay'    => ['0.05', 'float:0:1'],
        'il_form_transition_duration' => ['0.4', 'float:0.1:1.5'],
        'il_form_transition_delay'    => ['0.15', 'float:0:1'],

        // Textos (vacío = texto de WordPress)
        'il_text_username'            => ['', 'text'],
        'il_text_password'            => ['', 'text'],
        'il_text_button'              => ['', 'text'],
        'il_text_remember'            => ['', 'text'],
        'il_placeholder_username'     => ['', 'text'],
        'il_placeholder_password'     => ['', 'text'],
        'il_login_message'            => ['', 'html'],
        'il_text_lost_link'           => ['', 'text'],
        'il_text_register_link'       => ['', 'text'],
        'il_text_back_link'           => ['', 'text'],
        'il_lost_message'             => ['', 'html'],
        'il_text_lost_button'         => ['', 'text'],
        'il_register_message'         => ['', 'html'],
        'il_text_register_button'     => ['', 'text'],
        'il_help_text'                => ['', 'text'],
        'il_help_url'                 => ['', 'link'],

        // Elementos visibles y comportamiento
        'il_hide_remember'            => [false, 'bool'],
        'il_hide_lostpassword'        => [false, 'bool'],
        'il_hide_backtoblog'          => [false, 'bool'],
        'il_hide_privacy'             => [false, 'bool'],
        'il_show_language'            => [false, 'bool'],
        'il_disable_shake'            => [false, 'bool'],
        'il_disable_autofocus'        => [false, 'bool'],

        // Acceso
        'il_generic_errors'           => [false, 'bool'],
        'il_error_message'            => ['', 'text'],
        'il_login_redirects'          => [[], 'role_urls'],
        'il_logout_redirects'         => [[], 'role_urls'],

        // Apariencia avanzada
        'il_dark_mode'                => ['off', 'choice:off|auto|always'],
        'il_font'                     => ['', 'choice:' . implode('|', array_keys(il_font_choices()))],
        'il_custom_css'               => ['', 'css'],
    ];
    return $schema;
}

/**
 * Ajustes que guardan IDs de la biblioteca de medios
 */
function il_media_option_keys() {
    return ['il_custom_logo', 'il_custom_logo_dark', 'il_body_background_image', 'il_logo_background_image', 'il_body_background_video', 'il_video_poster', 'il_body_slides'];
}

/**
 * Limpiar un valor según su tipo. Si no es válido, devuelve el valor por defecto.
 * Evita que un valor manipulado se imprima dentro de <style> (inyección de CSS/HTML).
 *
 * El valor debe llegar ya sin las barras que añade PHP/WordPress a $_POST: quitarlas aquí
 * borraba también las barras del propio usuario ("\2192" en el CSS quedaba en "2192").
 */
function il_sanitize_value($type, $value, $default) {
    $parts = explode(':', $type);
    if ($parts[0] === 'role_urls') {
        return il_sanitize_role_urls($value);
    }
    if (is_array($value)) {
        return $default;
    }
    $value = is_string($value) ? trim($value) : $value;

    switch ($parts[0]) {
        case 'choice':
            return in_array($value, explode('|', $parts[1]), true) ? $value : $default;
        case 'hex':
            $hex = sanitize_hex_color((string) $value);
            return $hex ? $hex : $default;
        case 'hex_or_empty':
            $hex = sanitize_hex_color((string) $value);
            return $hex ? $hex : '';
        case 'css_color':
            // Hex, rgb(), rgba(), hsl(), hsla() o "transparent" — nada más
            if (is_string($value) && preg_match('/^(#[0-9a-f]{3,8}|(rgba?|hsla?)\(\s*[0-9.\s,%deg]+\)|transparent)$/i', $value)) {
                return $value;
            }
            return $default;
        case 'id':
            $id = absint($value);
            return $id ? $id : '';
        case 'ids':
            // Lista de IDs de adjuntos separados por coma ("12,15,20")
            $ids = array_filter(array_map('absint', explode(',', (string) $value)));
            return implode(',', array_slice(array_unique($ids), 0, 20));
        case 'text':
            return sanitize_text_field((string) $value);
        case 'html':
            return wp_kses_post((string) $value);
        case 'css':
            return il_sanitize_css((string) $value);
        case 'url':
            return $value ? esc_url_raw($value, ['http', 'https']) : '';
        case 'link':
            return il_sanitize_link((string) $value);
        case 'bool':
            return !empty($value) && $value !== 'false';
        case 'int':
            if (!is_numeric($value)) return $default;
            return (string) max((int) $parts[1], min((int) $parts[2], (int) $value));
        case 'float':
            if (!is_numeric($value)) return $default;
            return (string) max((float) $parts[1], min((float) $parts[2], round((float) $value, 2)));
    }
    return $default;
}

/**
 * Limpiar el CSS personalizado: nada que cierre la etiqueta <style> ni que cargue o ejecute código
 * (@import, javascript:, expression(), etc.). Conserva el resto tal cual, incluidos "\" y "<"
 * (escapes como "\2192" y consultas como "@media (width < 600px)").
 */
function il_sanitize_css($css) {
    $css = substr(wp_check_invalid_utf8($css), 0, 20000);
    $patterns = [
        '#<\s*/?\s*(style|script)\b[^>]*>?#i',
        '/<!--|-->/',
        '/@import/i',
        '/@(?=[a-z-]*\\\\[0-9a-f])/i', // "@\69mport" es otra forma de escribir "@import"
        '/javascript\s*:/i',
        '/vbscript\s*:/i',
        '/expression\s*\(/i',
        '/(?<![\w-])behavior\s*:/i', // no confundir con "scroll-behavior:"
        '/-moz-binding/i',
    ];
    // Repetir hasta que no quede nada peligroso (evita trucos como "@imp@importort")
    do {
        $before = $css;
        $css = preg_replace($patterns, '', $css);
    } while ($css !== $before);
    return trim($css);
}

/**
 * Enlace de ayuda: página web, correo, teléfono o ruta del propio sitio ("/contacto/")
 */
function il_sanitize_link($value) {
    if ($value === '') {
        return '';
    }
    if (is_email($value)) {
        return 'mailto:' . sanitize_email($value);
    }
    if (preg_match('~^\+?[0-9 ().-]{6,}$~', $value)) {
        return 'tel:' . preg_replace('~[^0-9+]~', '', $value);
    }
    return esc_url_raw($value, ['http', 'https', 'mailto', 'tel']);
}

/**
 * Destino de una redirección: una ruta del sitio ("/mi-cuenta/") o una dirección completa.
 */
function il_sanitize_target($value) {
    $value = trim((string) $value);
    if ($value === '' || stripos($value, 'wp-login.php') !== false) {
        return ''; // Volver al login crearía un bucle
    }
    if (strpos($value, '//') === 0) {
        $value = 'https:' . $value;
    }
    if (!preg_match('~^[a-z][a-z0-9+.-]*:~i', $value) && $value[0] !== '/') {
        // "ejemplo.com/pagina" es una dirección; "mi-cuenta" es una ruta del sitio
        $value = (preg_match('~^[a-z0-9-]+(\.[a-z0-9-]+)+(/|$)~i', $value) && !preg_match('~^[^/]+\.php~i', $value) ? 'https://' : '/') . $value;
    }
    return esc_url_raw($value, ['http', 'https']);
}

/**
 * Lista "rol => destino". La clave "*" vale para el resto de roles.
 */
function il_sanitize_role_urls($value) {
    $clean = [];
    foreach (is_array($value) ? $value : [] as $role => $url) {
        $role = $role === '*' ? '*' : sanitize_key($role);
        $url = is_scalar($url) ? il_sanitize_target($url) : '';
        if ($role !== '' && $url !== '') {
            $clean[$role] = $url;
        }
    }
    return $clean;
}

/**
 * Obtener todas las opciones de Imagina Login, ya limpias (memoria estática por petición)
 */
function il_get_all_options($reset = false) {
    static $cache = [];

    if ($reset) {
        $cache = [];
        return [];
    }

    $blog = get_current_blog_id();
    if (isset($cache[$blog])) {
        return $cache[$blog];
    }

    $options = il_with_source(function () {
        $schema = il_option_schema();
        // WordPress busca una por una en la base de datos las opciones que nunca se guardaron:
        // eran unas 60 consultas por cada carga del login. Así se piden todas en una sola.
        if (function_exists('wp_prime_option_caches')) {
            wp_prime_option_caches(array_keys($schema));
        }
        $options = [];
        foreach ($schema as $key => list($default, $type)) {
            $value = get_option($key);
            // false = la opción nunca se guardó: usar el valor por defecto
            $options[$key] = ($value === false) ? $default : il_sanitize_value($type, $value, $default);
        }
        return $options;
    });

    // Vista previa en vivo: aplicar los ajustes sin guardar del panel (ya limpios)
    if (!empty($_GET['il_live']) && il_is_preview()) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- il_is_preview() verifica el nonce
        $draft = get_transient('il_preview_' . get_current_user_id());
        if (is_array($draft)) {
            $options = array_merge($options, array_intersect_key($draft, $options));
        }
    }

    /**
     * Permite a otros plugins o al tema cambiar los ajustes del login.
     *
     * @param array $options Ajustes ya limpios.
     */
    $cache[$blog] = apply_filters('imagina_login_options', $options);
    return $cache[$blog];
}
