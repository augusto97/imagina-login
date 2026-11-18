<?php
/**
 * Plugin Name: Imagina Login
 * Plugin URI:  https://imaginawp.com
 * Description: Personaliza la página de login de WordPress: 9 diseños, fondos con imagen, video o presentación, vista previa en vivo, modo oscuro, tipografías y textos propios.
 * Version:     2.5.0
 * Author:      IMAGINA WP
 * Author URI:  https://imaginawp.com/
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: imagina-login
 * Domain Path: /languages
 * Requires at least: 6.1
 * Requires PHP: 7.4
 */

if(!defined('ABSPATH')) {
    die;
}

define('IL_VERSION', '2.5.0');

/**
 * Traducciones: el idioma base del plugin es el español; en /languages hay traducción al inglés
 * y la plantilla .pot para crear otras.
 */
function il_load_textdomain() {
    load_plugin_textdomain('imagina-login', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('init', 'il_load_textdomain');

/**
 * Función para ajustar el brillo de un color hexadecimal.
 */
if (!function_exists('il_adjust_brightness')) {
    function il_adjust_brightness($hex, $steps) {
        $steps = max(-255, min(255, $steps));
        $hex = str_replace('#', '', $hex);
        if (strlen($hex) == 3) {
            $hex = str_repeat(substr($hex,0,1), 2).str_repeat(substr($hex,1,1), 2).str_repeat(substr($hex,2,1), 2);
        }
        $r = hexdec(substr($hex,0,2));
        $g = hexdec(substr($hex,2,2));
        $b = hexdec(substr($hex,4,2));
        $r = max(0, min(255, $r + $steps));
        $g = max(0, min(255, $g + $steps));
        $b = max(0, min(255, $b + $steps));
        $r_hex = str_pad(dechex($r), 2, '0', STR_PAD_LEFT);
        $g_hex = str_pad(dechex($g), 2, '0', STR_PAD_LEFT);
        $b_hex = str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
        return '#' . $r_hex . $g_hex . $b_hex;
    }
}

/**
 * Esquema de opciones: valor por defecto y tipo de cada ajuste.
 * El tipo define cómo se limpia el valor al guardarlo y al leerlo.
 */
function il_option_schema() {
    $templates = 'classic|sidebar-left|sidebar-half|sidebar-half-left|split|fullscreen|glass|sidebar|boxed';
    $directions = 'vertical|horizontal|diagonal1|diagonal2';
    return [
        'il_login_template'           => ['classic', 'choice:' . $templates],
        'il_body_bg_type'             => ['color', 'choice:color|gradient|image|video|slideshow'],
        'il_body_slides'              => ['', 'ids'],
        'il_slide_interval'           => ['6', 'int:3:30'],
        'il_body_bg_color'            => ['#009bde', 'hex'],
        'il_body_background_image'    => ['', 'id'],
        'il_body_background_video'    => ['', 'id'],
        'il_body_video_url'           => ['', 'url'],
        'il_body_gradient_type'       => ['linear', 'choice:linear|radial'],
        'il_body_gradient_direction'  => ['vertical', 'choice:' . $directions],
        'il_body_gradient_color1'     => ['#009bde', 'hex'],
        'il_body_gradient_color2'     => ['#0056b3', 'hex'],
        'il_video_overlay_color'      => ['rgba(0,0,0,0.3)', 'css_color'],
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
        'il_use_custom_colors'        => [false, 'bool'],
        'il_label_color'              => ['#009bde', 'hex'],
        'il_button_color'             => ['#009bde', 'hex'],
        'il_button_hover_color'       => ['#007ab8', 'hex'],
        'il_link_color'               => ['#009bde', 'hex'],
        'il_enable_transitions'       => [true, 'bool'],
        'il_transition_type'          => ['fade', 'choice:fade|slidedown|zoom'],
        'il_transition_duration'      => ['0.5', 'float:0.1:2'],
        'il_logo_transition_duration' => ['0.4', 'float:0.1:1.5'],
        'il_logo_transition_delay'    => ['0.05', 'float:0:1'],
        'il_form_transition_duration' => ['0.4', 'float:0.1:1.5'],
        'il_form_transition_delay'    => ['0.15', 'float:0:1'],

        // Textos del formulario (vacío = texto de WordPress)
        'il_text_username'            => ['', 'text'],
        'il_text_password'            => ['', 'text'],
        'il_text_button'              => ['', 'text'],
        'il_text_remember'            => ['', 'text'],
        'il_placeholder_username'     => ['', 'text'],
        'il_placeholder_password'     => ['', 'text'],
        'il_login_message'            => ['', 'html'],
        'il_generic_errors'           => [false, 'bool'],
        'il_error_message'            => ['', 'text'],

        // Elementos visibles y comportamiento
        'il_hide_remember'            => [false, 'bool'],
        'il_hide_lostpassword'        => [false, 'bool'],
        'il_hide_backtoblog'          => [false, 'bool'],
        'il_hide_privacy'             => [false, 'bool'],
        'il_show_language'            => [false, 'bool'],
        'il_logo_link_url'            => ['', 'url'],
        'il_disable_shake'            => [false, 'bool'],
        'il_disable_autofocus'        => [false, 'bool'],

        // Apariencia avanzada
        'il_dark_mode'                => ['off', 'choice:off|auto|always'],
        'il_font'                     => ['', 'choice:' . implode('|', array_keys(il_font_choices()))],
        'il_custom_css'               => ['', 'css'],
    ];
}

/**
 * Fuentes disponibles (Google Fonts). Se descargan y se sirven desde el propio sitio:
 * los visitantes no se conectan a Google (privacidad / RGPD).
 * Clave vacía = tipografía del tema o del sistema.
 */
function il_font_choices() {
    return [
        ''                 => ['Del tema / sistema', ''],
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
 * Limpiar un valor según su tipo. Si no es válido, devuelve el valor por defecto.
 * Evita que un valor manipulado se imprima dentro de <style> (inyección de CSS/HTML).
 */
function il_sanitize_value($type, $value, $default) {
    $parts = explode(':', $type);
    $value = is_string($value) ? trim(wp_unslash($value)) : $value;

    switch ($parts[0]) {
        case 'choice':
            return in_array($value, explode('|', $parts[1]), true) ? $value : $default;
        case 'hex':
            $hex = sanitize_hex_color($value);
            return $hex ? $hex : $default;
        case 'hex_or_empty':
            if ($value === '' || $value === null) return '';
            $hex = sanitize_hex_color($value);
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
 * Limpiar el CSS personalizado: solo CSS, nada que cierre la etiqueta <style>
 * ni que cargue o ejecute código (@import, javascript:, expression(), etc.).
 */
function il_sanitize_css($css) {
    $css = wp_strip_all_tags($css);
    $css = substr($css, 0, 20000);
    // Repetir hasta que no quede nada peligroso (evita trucos como "@imp@importort")
    $patterns = ['/@import/i', '/javascript\s*:/i', '/vbscript\s*:/i', '/expression\s*\(/i', '/behavior\s*:/i', '/-moz-binding/i', '/<\/?\s*style/i'];
    do {
        $before = $css;
        $css = preg_replace($patterns, '', $css);
    } while ($css !== $before);
    return trim($css);
}

/**
 * Obtener todas las opciones de Imagina Login, ya limpias (memoria estática por petición)
 */
function il_get_all_options($reset = false) {
    static $cached_options = null;

    if ($reset) {
        $cached_options = null;
        return [];
    }

    if ($cached_options !== null) {
        return $cached_options;
    }

    $options = [];
    foreach (il_option_schema() as $key => list($default, $type)) {
        $value = get_option($key);
        // false = la opción nunca se guardó: usar el valor por defecto
        $options[$key] = ($value === false) ? $default : il_sanitize_value($type, $value, $default);
    }

    // Vista previa en vivo: aplicar los ajustes sin guardar del panel (ya limpios)
    if (!empty($_GET['il_live']) && il_is_preview()) {
        $draft = get_transient('il_preview_' . get_current_user_id());
        if (is_array($draft)) {
            foreach ($draft as $key => $value) {
                if (isset($options[$key])) {
                    $options[$key] = $value;
                }
            }
        }
    }

    $cached_options = $options;
    return $options;
}

/**
 * Función para generar CSS de degradado - CORREGIDA
 */
function il_generate_gradient_css($type, $direction, $color1, $color2) {
    // Solo colores hex válidos: este texto se imprime dentro de <style> y de atributos style
    $color1 = sanitize_hex_color($color1);
    $color2 = sanitize_hex_color($color2);
    if (!$color1 || !$color2) return '';

    $direction_map = [
        'horizontal' => 'to right',
        'vertical' => 'to bottom',
        'diagonal1' => '45deg',
        'diagonal2' => '-45deg'
    ];

    if ($type === 'radial') {
        return "radial-gradient(circle, {$color1}, {$color2})";
    } else {
        $css_direction = isset($direction_map[$direction]) ? $direction_map[$direction] : 'to bottom';
        return "linear-gradient({$css_direction}, {$color1}, {$color2})";
    }
}

/**
 * Cache para los estilos dinámicos (OPTIMIZADO)
 */
function il_get_cached_dynamic_styles() {
    // La vista previa usa ajustes temporales: no se guardan en caché
    if (il_is_preview()) {
        return il_generate_dynamic_styles();
    }

    // La clave incluye un hash de los ajustes: cualquier cambio (desde el admin, WP-CLI o REST)
    // genera una clave nueva, así que la caché nunca queda desactualizada y no hace falta limpiarla.
    $cache_key = 'il_dyn_styles_' . substr(md5(serialize(il_get_all_options()) . IL_VERSION), 0, 16);
    $cached = get_transient($cache_key);

    if ($cached !== false) {
        return $cached;
    }

    // Generar estilos dinámicos
    $styles = il_generate_dynamic_styles();

    // Cache por 1 hora
    set_transient($cache_key, $styles, HOUR_IN_SECONDS);

    return $styles;
}

/**
 * Generar estilos dinámicos - OPTIMIZADA
 */
function il_generate_dynamic_styles() {
    // Obtener todas las opciones de una vez (OPTIMIZACIÓN)
    $opts = il_get_all_options();

    // Configuración del fondo del body
    $body_bg_type = $opts['il_body_bg_type'];
    $body_bg_color = $opts['il_body_bg_color'];
    $body_bg_image = $opts['il_body_background_image'];
    $body_gradient_type = $opts['il_body_gradient_type'];
    $body_gradient_direction = $opts['il_body_gradient_direction'];
    $body_gradient_color1 = $opts['il_body_gradient_color1'];
    $body_gradient_color2 = $opts['il_body_gradient_color2'];
    $video_overlay_color = $opts['il_video_overlay_color'];

    // Configuración del fondo del logo
    $logo_bg_type = $opts['il_logo_bg_type'];
    $logo_bg_color = $opts['il_logo_bg_color'];
    $logo_bg_image = $opts['il_logo_background_image'];
    $logo_gradient_type = $opts['il_logo_gradient_type'];
    $logo_gradient_direction = $opts['il_logo_gradient_direction'];
    $logo_gradient_color1 = $opts['il_logo_gradient_color1'];
    $logo_gradient_color2 = $opts['il_logo_gradient_color2'];
    $logo_overlay_color = $opts['il_logo_overlay_color'];

    $css = ':root {';
    
    // Variables CSS para fondos del body
    switch ($body_bg_type) {
        case 'color':
            $css .= '--background-fallback: ' . esc_attr($body_bg_color) . ';';
            break;
        case 'gradient':
            $gradient_css = il_generate_gradient_css($body_gradient_type, $body_gradient_direction, $body_gradient_color1, $body_gradient_color2);
            if ($gradient_css) {
                $css .= '--background-fallback: ' . $gradient_css . ';';
            }
            break;
        case 'image':
            if ($body_bg_image) {
                $image_url = wp_get_attachment_image_url($body_bg_image, 'full');
                if ($image_url) {
                    $css .= '--background-fallback: url(' . esc_url($image_url) . ');';
                    $css .= '--bg-size: cover;';
                    $css .= '--bg-repeat: no-repeat;';
                }
            }
            break;
        case 'slideshow':
            // La primera imagen es el fondo inmediato (sin parpadeo mientras carga el script)
            $slide_ids = array_filter(explode(',', (string) $opts['il_body_slides']));
            $first = $slide_ids ? wp_get_attachment_image_url((int) reset($slide_ids), 'full') : '';
            $css .= '--background-fallback: ' . ($first ? 'url(' . esc_url($first) . ')' : esc_attr($body_bg_color)) . ';';
            break;
        case 'video':
            $css .= '--background-fallback: ' . esc_attr($body_bg_color) . ';';
            if ($video_overlay_color) {
                $css .= '--video-overlay: ' . esc_attr($video_overlay_color) . ';';
            }
            break;
    }

    // Variables CSS para fondos del logo - CORREGIDAS
    $has_logo_image = false;
    switch ($logo_bg_type) {
        case 'color':
            $css .= '--logo-background-fallback: ' . esc_attr($logo_bg_color) . ';';
            break;
        case 'gradient':
            $gradient_css = il_generate_gradient_css($logo_gradient_type, $logo_gradient_direction, $logo_gradient_color1, $logo_gradient_color2);
            if ($gradient_css) {
                $css .= '--logo-background-fallback: ' . $gradient_css . ';';
            }
            break;
        case 'image':
            if ($logo_bg_image) {
                $image_url = wp_get_attachment_image_url($logo_bg_image, 'full');
                if ($image_url) {
                    $css .= '--logo-background-fallback: url(' . esc_url($image_url) . ');';
                    $css .= '--logo-bg-size: cover;';
                    $css .= '--logo-bg-repeat: no-repeat;';
                    $has_logo_image = true;
                }
            }
            break;
    }

    // Solo aplicar overlay si hay imagen Y si el overlay no es transparente
    if ($has_logo_image && $logo_overlay_color && $logo_overlay_color !== 'transparent') {
        $css .= '--logo-overlay: ' . esc_attr($logo_overlay_color) . ';';
    }

    $css .= '}';

    return [
        'css' => $css,
        'has_logo_image' => $has_logo_image,
        'logo_overlay_color' => $logo_overlay_color,
        'body_bg_type' => $body_bg_type,
        'logo_bg_type' => $logo_bg_type,
        'body_bg_video' => $opts['il_body_background_video'],
        'body_video_url' => $opts['il_body_video_url'],
        'body_slides' => $opts['il_body_slides'],
        'slide_interval' => $opts['il_slide_interval'],
        'template' => $opts['il_login_template']
    ];
}

/**
 * Inyectar estilos críticos en el head TEMPRANO
 * (styles.css ya se encola en il_enqueue_login_assets; precargarlo aquí lo descargaba dos veces)
 */
function il_inject_critical_styles() {
    $cached_styles = il_get_cached_dynamic_styles();

    echo '<style id="imagina-login-critical-css">' . $cached_styles['css'] . '</style>';

    // Sin JavaScript las animaciones nunca terminan y el logo y el formulario quedaban invisibles:
    // nadie podía iniciar sesión. Este respaldo los muestra siempre.
    echo '<noscript><style>body.login div#login > h1, body.login div#login form { opacity: 1 !important; transform: none !important; }</style></noscript>';
}
add_action('login_head', 'il_inject_critical_styles', 1);

/**
 * Función para añadir los estilos y scripts a la página de login - OPTIMIZADA
 */
function il_enqueue_login_assets() {
    // Obtener todas las opciones de una vez (OPTIMIZACIÓN)
    $opts = il_get_all_options();
    $cached_styles = il_get_cached_dynamic_styles();

    // Dependencias de core que otros plugins (2FA, seguridad) y WordPress 7+ esperan en el login.
    // Se quita login.css (lo reemplaza el diseño del plugin) pero se mantienen los botones,
    // los iconos y el tooltip de "Recuérdame"; sin ellos esos elementos salían sin estilo.
    $core_deps = array('dashicons', 'buttons');
    if (wp_style_is('wp-tooltip', 'registered')) {
        $core_deps[] = 'wp-tooltip';
    }

    // Cargar CSS base
    wp_enqueue_style(
        'imagina-login',
        plugin_dir_url( __FILE__ ) . 'css/styles.css',
        $core_deps,
        IL_VERSION
    );

    // Cargar CSS del template seleccionado
    $template = $cached_styles['template'];
    $template_file = '';
    switch ($template) {
        case 'split':
            $template_file = 'template-split.css';
            break;
        case 'fullscreen':
            $template_file = 'template-fullscreen.css';
            break;
        case 'glass':
            $template_file = 'template-glass.css';
            break;
        case 'sidebar':
            $template_file = 'template-sidebar.css';
            break;
        case 'sidebar-left':
            $template_file = 'template-sidebar-left.css';
            break;
        case 'sidebar-half':
            $template_file = 'template-sidebar-half.css';
            break;
        case 'sidebar-half-left':
            $template_file = 'template-sidebar-half-left.css';
            break;
        case 'boxed':
            $template_file = 'template-boxed.css';
            break;
        case 'classic':
        default:
            $template_file = 'template-classic.css';
            break;
    }

    wp_enqueue_style(
        'imagina-login-template',
        plugin_dir_url( __FILE__ ) . 'css/templates/' . $template_file,
        array('imagina-login'),
        IL_VERSION
    );

    // Agregar clase del template al body y clase de transiciones
    add_filter('login_body_class', function($classes) use ($template, $opts) {
        $classes[] = 'template-' . $template;

        // Agregar clase si las transiciones están activas
        if ($opts['il_enable_transitions']) {
            $classes[] = 'has-transitions';
        }

        // Elementos ocultos desde los ajustes
        foreach (['remember', 'backtoblog', 'privacy'] as $part) {
            if (!empty($opts['il_hide_' . $part])) {
                $classes[] = 'il-hide-' . $part;
            }
        }

        // Modo oscuro: "auto" sigue la preferencia del sistema del visitante
        if ($opts['il_dark_mode'] === 'auto') {
            $classes[] = 'il-dark-auto';
        } elseif ($opts['il_dark_mode'] === 'always') {
            $classes[] = 'il-dark';
        }

        return $classes;
    });

    // --- Lógica de logo: prioridad custom > tema > icono ---
    $logo_url = '';
    $plugin_logo_id = $opts['il_custom_logo'];
    if ($plugin_logo_id) {
        $logo_data = wp_get_attachment_image_src($plugin_logo_id, 'full');
        if ($logo_data && isset($logo_data[0])) {
            $logo_url = $logo_data[0];
        }
    }
    if (empty($logo_url)) {
        $custom_logo_id = get_theme_mod('custom_logo');
        if ($custom_logo_id) {
            $logo_data = wp_get_attachment_image_src($custom_logo_id, 'full');
            if ($logo_data && isset($logo_data[0])) {
                $logo_url = $logo_data[0];
            }
        }
    }
    if (empty($logo_url)) {
        $site_icon_url = get_site_icon_url();
        if (!empty($site_icon_url)) {
            $logo_url = $site_icon_url;
        }
    }

    // *** SISTEMA DE COLORES OPTIMIZADO ***
    $use_custom_colors = $opts['il_use_custom_colors'];

    if ($use_custom_colors) {
        // Usar colores personalizados del plugin
        $primary_color = $opts['il_label_color'];
        $button_color = $opts['il_button_color'];
        $button_hover_color = $opts['il_button_hover_color'];
        $link_color = $opts['il_link_color'];
    } else {
        // Usar colores del tema (comportamiento original)
        $primary_color = get_theme_mod('primary_color', '#009bde');
        if (!$primary_color) {
            $primary_color = '#009bde';
        }
        $button_color = $primary_color;
        $button_hover_color = il_adjust_brightness($primary_color, -30);
        $link_color = $primary_color;
    }

    // *** TAMAÑO DEL LOGO ***
    $logo_max_size = $opts['il_logo_max_size'];
    $logo_height = $opts['il_logo_height'];
    $logo_area_height = $opts['il_logo_area_height'];
    $logo_area_border_color = $opts['il_logo_area_border_color'];

    // *** CONFIGURACIÓN DE TRANSICIONES ***
    $enable_transitions = $opts['il_enable_transitions'];
    $transition_type = $opts['il_transition_type'];
    $transition_duration = $opts['il_transition_duration'];
    $logo_duration = $opts['il_logo_transition_duration'];
    $logo_delay = $opts['il_logo_transition_delay'];
    $form_duration = $opts['il_form_transition_duration'];
    $form_delay = $opts['il_form_transition_delay'];

    // --- SVGs para los iconos (URL-encoded) ---
    $svg_eye_visible = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z'%3E%3C/path%3E%3Ccircle cx='12' cy='12' r='3'%3E%3C/circle%3E%3C/svg%3E";
    $svg_eye_hidden = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24'%3E%3C/path%3E%3Cline x1='1' y1='1' x2='23' y2='23'%3E%3C/line%3E%3C/svg%3E";

    // CSS dinámico con colores personalizados y transiciones
    $custom_css = "
        :root {
            --primary-color: " . esc_attr($primary_color) . ";
            --button-color: " . esc_attr($button_color) . ";
            --button-hover-color: " . esc_attr($button_hover_color) . ";
            --link-color: " . esc_attr($link_color) . ";
            --logo-url: url('" . esc_url($logo_url) . "');
            --svg-eye-visible: url(\"" . $svg_eye_visible . "\");
            --svg-eye-hidden: url(\"" . $svg_eye_hidden . "\");
            --fallback-font: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen-Sans, Ubuntu, Cantarell, 'Helvetica Neue', sans-serif;
            --transition-duration: " . esc_attr($transition_duration) . "s;
            --logo-duration: " . esc_attr($logo_duration) . "s;
            --logo-delay: " . esc_attr($logo_delay) . "s;
            --form-duration: " . esc_attr($form_duration) . "s;
            --form-delay: " . esc_attr($form_delay) . "s;
        }
        
        /* Aplicar colores personalizados */
        .login label {
            color: var(--primary-color) !important;
        }
        
        body.login div#login form .button-primary {
            background-color: var(--button-color) !important;
        }
        
        body.login div#login form .button-primary:hover,
        body.login div#login form .button-primary:focus {
            background-color: var(--button-hover-color) !important;
        }
        
        .login #nav a, 
        .login #backtoblog a {
            color: #6c757d;
        }
        
        .login #nav a:hover, 
        .login #backtoblog a:hover {
            color: var(--link-color) !important;
        }
        
        .login input[type=\"text\"]:focus,
        .login input[type=\"password\"]:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(0, 155, 222, 0.1) !important;
        }
        
        body.login div#login form input[type=checkbox]:checked {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        /* Forzar tamaño del logo solo si el usuario lo configuró */
        /* Tamaño del logo */
        body.login div#login > h1 a {
            width: " . intval($logo_max_size) . "px !important;
            height: " . intval($logo_height) . "px !important;
            max-width: 100% !important;
        }

        /* Padding del área del logo solo si se configuró */
        " . (intval($logo_area_height) > 0 ? "
        body.login div#login > h1 {
            padding-top: " . intval($logo_area_height) . "px !important;
            padding-bottom: " . intval($logo_area_height) . "px !important;
            min-height: auto !important;
        }" : "") . "

        /* Borde del área del logo solo si se configuró */
        " . (!empty($logo_area_border_color) ? "
        body.login div#login > h1 {
            border-bottom: 1px solid " . esc_attr($logo_area_border_color) . " !important;
        }" : "") . "
    ";

    // *** CSS DE TRANSICIONES CORREGIDO CON TRANSICIÓN DEL LOGO ***
    if ($enable_transitions) {
        $transition_css = "";
        
        switch ($transition_type) {
            case 'fade':
                $transition_css = "
                    /* Fondo del body cuando hay transiciones - aparece inmediatamente */
                    body.login.has-transitions::after {
                        content: '';
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: var(--background-fallback, #009bde);
                        background-size: cover;
                        background-position: center center;
                        background-repeat: no-repeat;
                        background-attachment: fixed;
                        opacity: 1;
                        z-index: -3;
                        pointer-events: none;
                    }

                    /* Transición específica para videos */
                    body.login #login-background-video {
                        opacity: 0;
                        transition: opacity var(--transition-duration) ease-in-out;
                        z-index: -2;
                    }

                    body.login #login-background-video.loaded {
                        opacity: 1;
                    }

                    /* Transición del logo - aparece primero con movimiento sutil */
                    body.login div#login > h1 {
                        opacity: 0;
                        transform: translateY(20px) scale(0.95);
                        transition: opacity var(--logo-duration) cubic-bezier(0.4, 0, 0.2, 1) var(--logo-delay),
                                    transform var(--logo-duration) cubic-bezier(0.34, 1.56, 0.64, 1) var(--logo-delay);
                    }

                    body.login.logo-loaded div#login > h1 {
                        opacity: 1;
                        transform: translateY(0) scale(1);
                    }

                    /* Transición del formulario - aparece después con slide suave */
                    body.login div#login form {
                        opacity: 0;
                        transform: translateX(20px);
                        transition: opacity var(--form-duration) cubic-bezier(0.4, 0, 0.2, 1) var(--form-delay),
                                    transform var(--form-duration) cubic-bezier(0.34, 1.56, 0.64, 1) var(--form-delay);
                    }

                    body.login.form-loaded div#login form {
                        opacity: 1;
                        transform: translateX(0);
                    }
                ";
                break;
                
            case 'slidedown':
                $transition_css = "
                    /* Fondo del body cuando hay transiciones - aparece inmediatamente */
                    body.login.has-transitions::after {
                        content: '';
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: var(--background-fallback, #009bde);
                        background-size: cover;
                        background-position: center center;
                        background-repeat: no-repeat;
                        background-attachment: fixed;
                        opacity: 1;
                        z-index: -3;
                        pointer-events: none;
                    }

                    body.login #login-background-video {
                        opacity: 0;
                        transition: opacity var(--transition-duration) ease-in-out;
                        z-index: -2;
                    }

                    body.login #login-background-video.loaded {
                        opacity: 1;
                    }

                    /* Transición del logo deslizando desde arriba - más natural */
                    body.login div#login > h1 {
                        opacity: 0;
                        transform: translateY(-60px);
                        transition: opacity var(--logo-duration) cubic-bezier(0.4, 0, 0.2, 1) var(--logo-delay),
                                    transform var(--logo-duration) cubic-bezier(0.34, 1.56, 0.64, 1) var(--logo-delay);
                    }

                    body.login.logo-loaded div#login > h1 {
                        opacity: 1;
                        transform: translateY(0);
                    }

                    /* Transición del formulario deslizando desde arriba - sincronizado */
                    body.login div#login form {
                        opacity: 0;
                        transform: translateY(-40px);
                        transition: opacity var(--form-duration) cubic-bezier(0.4, 0, 0.2, 1) var(--form-delay),
                                    transform var(--form-duration) cubic-bezier(0.34, 1.56, 0.64, 1) var(--form-delay);
                    }

                    body.login.form-loaded div#login form {
                        opacity: 1;
                        transform: translateY(0);
                    }
                ";
                break;
                
            case 'zoom':
                $transition_css = "
                    /* Fondo del body cuando hay transiciones - aparece inmediatamente */
                    body.login.has-transitions::after {
                        content: '';
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: var(--background-fallback, #009bde);
                        background-size: cover;
                        background-position: center center;
                        background-repeat: no-repeat;
                        background-attachment: fixed;
                        opacity: 1;
                        z-index: -3;
                        pointer-events: none;
                    }

                    body.login #login-background-video {
                        opacity: 0;
                        transition: opacity var(--transition-duration) ease-in-out;
                        z-index: -2;
                    }

                    body.login #login-background-video.loaded {
                        opacity: 1;
                    }

                    /* Transición del logo con zoom - más sutil y suave */
                    body.login div#login > h1 {
                        opacity: 0;
                        transform: scale(0.85);
                        transition: opacity var(--logo-duration) cubic-bezier(0.4, 0, 0.2, 1) var(--logo-delay),
                                    transform var(--logo-duration) cubic-bezier(0.34, 1.56, 0.64, 1) var(--logo-delay);
                    }

                    body.login.logo-loaded div#login > h1 {
                        opacity: 1;
                        transform: scale(1);
                    }

                    /* Transición del formulario con zoom - sincronizado */
                    body.login div#login form {
                        opacity: 0;
                        transform: scale(0.92);
                        transition: opacity var(--form-duration) cubic-bezier(0.4, 0, 0.2, 1) var(--form-delay),
                                    transform var(--form-duration) cubic-bezier(0.34, 1.56, 0.64, 1) var(--form-delay);
                    }

                    body.login.form-loaded div#login form {
                        opacity: 1;
                        transform: scale(1);
                    }
                ";
                break;
        }
        
        $custom_css .= $transition_css;
    }

    // Si no hay logo de imagen, mostrar el nombre del sitio como texto.
    // (Antes también se añadía con ::before y el nombre salía duplicado.)
    if (empty($logo_url)) {
        $custom_css .= "
            body.login div#login > h1 a {
                background-image: none !important;
                text-indent: 0;
                height: auto !important;
                width: auto !important;
                max-width: 100% !important;
                color: var(--primary-color, #009bde);
                font-weight: bold;
                font-size: 24px;
                line-height: 1.25;
                text-align: center;
                padding: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
        ";
    }

    wp_add_inline_style('imagina-login', $custom_css);

    // Capas que deben ir DESPUÉS del CSS del diseño (se adjuntan a su hoja): modo oscuro,
    // tipografía y, al final, el CSS personalizado del usuario para que siempre tenga prioridad.
    $late_css = il_dark_mode_css($opts) . il_font_css($opts);
    if ($opts['il_custom_css'] !== '') {
        // "</" nunca debe aparecer dentro de <style>
        $late_css .= "\n/* CSS personalizado */\n" . str_replace('</', '<\/', $opts['il_custom_css']);
    }
    if ($late_css !== '') {
        wp_add_inline_style('imagina-login-template', $late_css);
    }

    // Activar las animaciones de entrada.
    // El botón de mostrar/ocultar contraseña lo maneja WordPress (user-profile.js); antes el plugin
    // lo reemplazaba y además lo añadía a cualquier campo de contraseña, incluidos los de plugins
    // de 2FA, y forzaba a mostrarse campos que esos plugins tenían ocultos.
    // Placeholders opcionales (WordPress no ofrece un filtro para ellos)
    $placeholders = array_filter([
        'user_login' => $opts['il_placeholder_username'],
        'user_pass'  => $opts['il_placeholder_password'],
    ]);

    $script = "(function () {
        var placeholders = " . wp_json_encode($placeholders ? $placeholders : new stdClass()) . ";
        function start() {
            Object.keys(placeholders).forEach(function (id) {
                var field = document.getElementById(id);
                if (field) { field.setAttribute('placeholder', placeholders[id]); }
            });
            // El mensaje de bienvenida va al inicio del formulario (los diseños ubican los mensajes debajo)
            var welcome = document.querySelector('.il-welcome-message'), form = document.getElementById('loginform');
            if (welcome && form) { form.insertBefore(welcome, form.firstChild); }
            // El selector de idioma está fuera de #login y desplazaba la tarjeta: se integra al pie
            var lang = document.querySelector('.language-switcher'), box = document.getElementById('login');
            if (lang && box) { box.appendChild(lang); }
            " . ($enable_transitions
                ? "setTimeout(function () { document.body.classList.add('logo-loaded', 'form-loaded'); }, 50);"
                : "document.body.classList.add('logo-loaded', 'form-loaded');") . "
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', start);
        } else {
            start();
        }
    })();";

    wp_register_script('imagina-login-toggle', '', array(), IL_VERSION, true);
    wp_enqueue_script('imagina-login-toggle');
    wp_add_inline_script('imagina-login-toggle', $script);
}
add_action('login_enqueue_scripts', 'il_enqueue_login_assets', 10);

/**
 * CSS del modo oscuro. "always" lo aplica siempre; "auto" solo si el sistema del visitante
 * está en modo oscuro (prefers-color-scheme). El fondo de la página no cambia: es del usuario.
 */
function il_dark_mode_css($opts) {
    if ($opts['il_dark_mode'] === 'off') {
        return '';
    }
    $card = '#1c1d22';
    $soft = '#24262c';
    $line = '#363941';
    $text = '#e6e7ea';
    $muted = '#a5a9b1';

    // Si el área del logo usa el gris claro por defecto, también se oscurece
    $default_logo_bg = $opts['il_logo_bg_type'] === 'color' && in_array(strtolower($opts['il_logo_bg_color']), ['#f9f9f9', '#f8f9fa', '#ffffff', '#fff'], true);

    $rules = "
        {C} div#login { background-color: {$card} !important; box-shadow: 0 10px 40px rgba(0,0,0,.45); }
        {C} div#login form { background: {$card} !important; }
        {C} div#login form [id*='overlay'], {C} div#login form [class*='overlay'] { background-color: inherit !important; color: {$text}; }
        " . ($default_logo_bg ? "{C} div#login > h1 { background: {$soft} !important; }" : '') . "
        {P}.template-glass div#login { background: rgba(20, 22, 28, 0.55) !important; border-color: rgba(255,255,255,.12) !important; }
        {C} div#login form p, {C} div#login form .description, {C} #reg_passmail, {C} .indicator-hint { color: {$muted}; }
        {C} div#login .forgetmenot label { color: {$muted} !important; }
        {P} div#login form .input, {P} div#login form input[type=text], {P} div#login form input[type=email], {P} div#login form input[type=password] {
            background: {$soft} !important; border-color: {$line} !important; color: {$text} !important; }
        {P} div#login form .input:focus, {P} div#login form input[type=text]:focus, {P} div#login form input[type=email]:focus, {P} div#login form input[type=password]:focus {
            border-color: var(--primary-color, #009bde) !important; }
        {P} div#login form input[type=checkbox] { background: {$soft}; border-color: {$line}; }
        {P} .admin-email__heading { border-color: {$line}; }
        {C} .admin-email__heading { color: {$text}; }
        {C} div#login > p:not(#nav):not(#backtoblog):not(.message):not(.privacy-policy-page-link) { color: {$text}; }
        {P} .wp-hide-pw span { filter: invert(1); }
        {P} #nav, {P} #backtoblog, {P} .privacy-policy-page-link, {P} div#login .language-switcher { background: {$soft} !important; border-color: {$line} !important; }
        {P} #nav a, {P} #backtoblog a, {P} .privacy-policy-page-link a { color: {$muted} !important; }
        {P} .language-switcher form { background: {$card}; color: {$text}; }
        {P} p.message:not(.il-welcome-message), {P} .notice.notice-info.message, {P} #login-message { background: #10324a !important; color: #cfe8ff !important; }
        {P} #loginform .il-welcome-message { color: {$text}; }
        {LOGO}
        {P} #login_error { background: #4a1d22 !important; color: #ffd7dc !important; }
        {P} #login_error a { color: #ff9aa8 !important; }
        {P} .wp-core-ui .button:not(.button-primary):not(.wp-hide-pw) { background: {$soft}; color: {$text}; border-color: {$line}; }
    ";

    // Logo alternativo para fondo oscuro (opcional)
    $dark_logo = $opts['il_custom_logo_dark'] ? wp_get_attachment_image_url((int) $opts['il_custom_logo_dark'], 'full') : '';
    $rules = str_replace('{LOGO}', $dark_logo ? "{P} div#login > h1 a { background-image: url('" . esc_url($dark_logo) . "') !important; }" : '', $rules);

    $build = function ($prefix) use ($rules) {
        $card_prefix = $prefix . ':not(.template-fullscreen):not(.template-glass)';
        return str_replace(['{C}', '{P}'], [$card_prefix, $prefix], $rules);
    };

    if ($opts['il_dark_mode'] === 'always') {
        return "\n/* Modo oscuro */\n" . $build('body.login.il-dark');
    }
    return "\n/* Modo oscuro automático */\n@media (prefers-color-scheme: dark) {" . $build('body.login.il-dark-auto') . "}\n";
}

/**
 * Carpeta local de una fuente descargada (dentro de uploads)
 */
function il_font_dir($key) {
    $uploads = wp_upload_dir();
    return [
        'path' => trailingslashit($uploads['basedir']) . 'imagina-login/fonts/' . $key,
        'url'  => trailingslashit($uploads['baseurl']) . 'imagina-login/fonts/' . $key,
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

/**
 * Función para quitar los estilos CSS por defecto de la página de login.
 */
function il_dequeue_default_login_styles() {
    wp_dequeue_style('l10n');
    wp_dequeue_style('forms');
    wp_dequeue_style('login');
}
add_action('login_enqueue_scripts', 'il_dequeue_default_login_styles', 11);

/**
 * ¿Es esta petición una vista previa del login?
 * Solo en wp-login.php, para un administrador con sesión y con un nonce válido.
 */
function il_is_preview() {
    static $is_preview = null;
    if ($is_preview !== null) {
        return $is_preview;
    }
    $is_preview = false;
    if (empty($_GET['il_preview']) || !isset($GLOBALS['pagenow']) || $GLOBALS['pagenow'] !== 'wp-login.php') {
        return $is_preview;
    }
    if (!is_user_logged_in() || !current_user_can('manage_options')) {
        return $is_preview;
    }
    $is_preview = (bool) wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['il_preview'])), 'il_preview');
    return $is_preview;
}

/**
 * URL de la vista previa. Con $live = true usa los ajustes sin guardar del panel.
 */
function il_preview_url($live = false) {
    $args = ['il_preview' => wp_create_nonce('il_preview')];
    if ($live) {
        $args['il_live'] = '1';
    }
    return add_query_arg($args, wp_login_url());
}

/**
 * Vista previa: mostrar el wp-login.php real como lo ve un visitante, sin tocar la sesión
 * del administrador. (Antes se usaba una copia hecha a mano que no coincidía con el login real.)
 */
function il_preview_setup() {
    if (!il_is_preview()) {
        return;
    }
    // Nunca crear ni borrar cookies de sesión desde la vista previa
    add_filter('send_auth_cookies', '__return_false', 999);

    // WordPress identifica al admin por su cookie y lo redirige al escritorio.
    // En la vista previa, un acceso sin usuario ni contraseña se trata como el de un visitante.
    add_filter('authenticate', function ($user, $username, $password) {
        if ($username === '' && $password === '') {
            $error = new WP_Error();
            $error->add('empty_username', '');
            $error->add('empty_password', '');
            return $error;
        }
        return $user;
    }, 100, 3);

    nocache_headers();

    // Es solo una vista previa: no enviar formularios ni salir de la página
    add_action('login_footer', function () {
        echo '<script>
            document.addEventListener("submit", function (e) { e.preventDefault(); }, true);
            document.addEventListener("click", function (e) { if (e.target.closest("a")) { e.preventDefault(); } }, true);
        </script>';
    }, 99);
}
add_action('login_init', 'il_preview_setup', 1);

/**
 * Guardar temporalmente los ajustes sin guardar del panel para la vista previa en vivo
 */
function il_ajax_preview_store() {
    check_ajax_referer('il_preview_store');
    if (!current_user_can('manage_options')) {
        wp_send_json_error(null, 403);
    }
    $raw = isset($_POST['settings']) && is_array($_POST['settings']) ? wp_unslash($_POST['settings']) : [];
    $data = [];
    foreach (il_option_schema() as $key => list($default, $type)) {
        if ($type === 'bool') {
            // Las casillas desmarcadas no se envían
            $data[$key] = !empty($raw[$key]);
        } elseif (array_key_exists($key, $raw)) {
            $data[$key] = il_sanitize_value($type, $raw[$key], $default);
        }
    }
    set_transient('il_preview_' . get_current_user_id(), $data, HOUR_IN_SECONDS);
    wp_send_json_success(['url' => add_query_arg('t', time(), il_preview_url(true))]);
}
add_action('wp_ajax_il_preview_store', 'il_ajax_preview_store');

// Selector de idioma: oculto salvo que se active en los ajustes
add_filter('login_display_language_dropdown', function () {
    $opts = il_get_all_options();
    return (bool) $opts['il_show_language'];
});

function il_login_logo_url() {
    $opts = il_get_all_options();
    return $opts['il_logo_link_url'] ? $opts['il_logo_link_url'] : home_url();
}
add_filter('login_headerurl', 'il_login_logo_url');

/**
 * Textos, elementos visibles y comportamiento del formulario de login.
 * Solo se activa en wp-login.php.
 */
function il_apply_login_customizations() {
    $opts = il_get_all_options();
    $action = isset($_REQUEST['action']) ? sanitize_key(wp_unslash($_REQUEST['action'])) : 'login';
    $is_login_screen = in_array($action, ['login', ''], true);

    // Textos de etiquetas y botón. Solo se cambian los textos de WordPress (dominio "default"),
    // así no se tocan los de plugins de 2FA u otros que usan palabras iguales como "Password".
    $texts = array_filter([
        'Username or Email Address' => $opts['il_text_username'],
        'Password'                  => $opts['il_text_password'],
        'Log In'                    => $opts['il_text_button'],
        'Remember Me'               => $opts['il_text_remember'],
    ]);
    if ($texts && $is_login_screen) {
        add_filter('gettext', function ($translation, $text, $domain) use ($texts) {
            return ('default' === $domain && isset($texts[$text])) ? $texts[$text] : $translation;
        }, 20, 3);
    }

    // Mensaje de bienvenida sobre el formulario
    if ($opts['il_login_message'] && $is_login_screen) {
        add_filter('login_message', function ($message) use ($opts) {
            return $message . '<p class="message il-welcome-message">' . wp_kses_post($opts['il_login_message']) . '</p>';
        });
    }

    // Error genérico: no revela si el usuario existe (evita enumerar usuarios).
    // Solo reemplaza los errores de usuario/contraseña; los de 2FA u otros plugins se mantienen.
    if ($opts['il_generic_errors']) {
        add_filter('wp_login_errors', function ($errors) use ($opts) {
            $codes = ['invalid_username', 'incorrect_password', 'invalid_email'];
            if (!is_wp_error($errors) || !array_intersect($errors->get_error_codes(), $codes)) {
                return $errors;
            }
            $message = $opts['il_error_message'] ? $opts['il_error_message'] : __('Usuario o contraseña incorrectos.', 'imagina-login');
            $generic = new WP_Error();
            foreach ($errors->get_error_codes() as $code) {
                if (!in_array($code, $codes, true)) {
                    foreach ($errors->get_error_messages($code) as $m) {
                        $generic->add($code, $m);
                    }
                }
            }
            $generic->add('il_generic_error', '<strong>' . esc_html__('Error:', 'imagina-login') . '</strong> ' . esc_html($message));
            return $generic;
        });
    }

    // Ocultar "¿Olvidaste tu contraseña?" (y el separador que quedaría suelto)
    if ($opts['il_hide_lostpassword']) {
        add_filter('lost_password_html_link', '__return_empty_string');
        if ($is_login_screen) {
            add_filter('login_link_separator', '__return_empty_string');
        }
    }

    // Ocultar "← Ir a …"
    if ($opts['il_hide_backtoblog']) {
        add_filter('login_site_html_link', '__return_empty_string');
    }

    if ($opts['il_disable_shake']) {
        add_filter('shake_error_codes', '__return_empty_array');
    }
    if ($opts['il_disable_autofocus']) {
        add_filter('enable_login_autofocus', '__return_false');
    }
}
add_action('login_init', 'il_apply_login_customizations');

function il_login_logo_title() {
    return get_bloginfo('name');
}
add_filter('login_headertext', 'il_login_logo_title');

/**
 * Inyectar elementos dinámicos (videos, overlays, etc.)
 */
function il_inject_dynamic_elements() {
    $cached_styles = il_get_cached_dynamic_styles();
    
    // Script para overlay del logo (solo si es necesario)
    if ($cached_styles['has_logo_image'] && $cached_styles['logo_overlay_color'] && $cached_styles['logo_overlay_color'] !== 'transparent') {
        echo '<script>
            (function() {
                function addLogoOverlay() {
                    const logoContainer = document.querySelector("body.login div#login > h1");
                    if (logoContainer) {
                        logoContainer.classList.add("has-image-background");
                    }
                }
                if (document.readyState === "loading") {
                    document.addEventListener("DOMContentLoaded", addLogoOverlay);
                } else {
                    addLogoOverlay();
                }
            })();
        </script>';
    }

    // Presentación de imágenes de fondo
    if ($cached_styles['body_bg_type'] === 'slideshow') {
        il_render_slideshow($cached_styles);
        return;
    }

    // Video de fondo (lazy load): URL externa tiene prioridad sobre el video subido
    if ($cached_styles['body_bg_type'] !== 'video') {
        return;
    }

    $source = il_parse_video_url(isset($cached_styles['body_video_url']) ? $cached_styles['body_video_url'] : '');
    if (!$source && $cached_styles['body_bg_video']) {
        $uploaded_url = wp_get_attachment_url($cached_styles['body_bg_video']);
        if ($uploaded_url) {
            $source = ['type' => 'file', 'url' => $uploaded_url];
        }
    }
    if (!$source) {
        return;
    }

    if ($source['type'] === 'file') {
        $create_js = '
            var el = document.createElement("video");
            el.src = ' . wp_json_encode(esc_url_raw($source['url'])) . ';
            el.autoplay = true;
            el.loop = true;
            el.muted = true;
            el.playsInline = true;
            el.setAttribute("muted", "");
            el.setAttribute("playsinline", "");
            el.setAttribute("preload", "metadata");
            el.addEventListener("canplay", markLoaded);
            wrap.appendChild(el);';
    } else {
        $create_js = '
            var el = document.createElement("iframe");
            el.src = ' . wp_json_encode($source['embed']) . ';
            el.setAttribute("frameborder", "0");
            el.setAttribute("allow", "autoplay; encrypted-media; picture-in-picture");
            el.setAttribute("tabindex", "-1");
            el.setAttribute("aria-hidden", "true");
            el.setAttribute("title", "");
            // Retrasar la aparición para ocultar la interfaz de carga del reproductor
            el.addEventListener("load", function() { setTimeout(markLoaded, 1200); });
            wrap.appendChild(el);';
    }

    echo '<script>
        (function() {
            function loadVideo() {
                // Solo cargar video si no está en móvil (para performance)
                if (window.innerWidth <= 768) return;
                var wrap = document.createElement("div");
                wrap.id = "login-background-video";
                wrap.className = "il-video-' . esc_js($source['type']) . '";
                function markLoaded() { wrap.classList.add("loaded"); }
                ' . $create_js . '
                document.body.appendChild(wrap);
                // Respaldo por si el evento de carga nunca llega
                setTimeout(markLoaded, 4000);
            }
            if (document.readyState === "loading") {
                document.addEventListener("DOMContentLoaded", loadVideo);
            } else {
                loadVideo();
            }
        })();
    </script>';
}

/**
 * Presentación de fondo: capas de imagen que se alternan con un fundido.
 * La primera imagen ya está puesta como fondo de la página desde el CSS crítico.
 * Con "reducir movimiento" activado en el sistema, se queda en la primera imagen.
 */
function il_render_slideshow($cached_styles) {
    $ids = array_filter(array_map('absint', explode(',', (string) $cached_styles['body_slides'])));
    $urls = [];
    foreach ($ids as $id) {
        $url = wp_get_attachment_image_url($id, 'full');
        if ($url) {
            $urls[] = $url;
        }
    }
    if (count($urls) < 2) {
        return; // Con una sola imagen basta el fondo del CSS crítico
    }
    $interval = max(3, min(30, (int) $cached_styles['slide_interval'])) * 1000;

    echo '<div id="il-slideshow" aria-hidden="true">';
    foreach ($urls as $i => $url) {
        printf('<div class="il-slide%s" style="background-image:url(%s)"></div>', $i === 0 ? ' is-active' : '', esc_url($url));
    }
    echo '</div>';
    echo '<script>
        (function () {
            var slides = document.querySelectorAll("#il-slideshow .il-slide");
            if (slides.length < 2 || (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches)) return;
            var current = 0;
            setInterval(function () {
                slides[current].classList.remove("is-active");
                current = (current + 1) % slides.length;
                slides[current].classList.add("is-active");
            }, ' . (int) $interval . ');
        })();
    </script>';
}

/**
 * Interpretar una URL de video: YouTube, Vimeo o archivo directo.
 * Devuelve null si la URL está vacía o no se reconoce.
 */
function il_parse_video_url($url) {
    $url = trim((string) $url);
    if ($url === '') {
        return null;
    }

    if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $m)) {
        $id = $m[1];
        $params = http_build_query([
            'autoplay' => 1, 'mute' => 1, 'loop' => 1, 'playlist' => $id,
            'controls' => 0, 'rel' => 0, 'playsinline' => 1, 'modestbranding' => 1,
            'iv_load_policy' => 3, 'disablekb' => 1, 'fs' => 0,
        ]);
        return [
            'type' => 'youtube',
            'label' => 'YouTube',
            'embed' => 'https://www.youtube-nocookie.com/embed/' . $id . '?' . $params,
        ];
    }

    if (preg_match('~vimeo\.com/(?:[^?#]*/)?(\d+)(?:/([a-f0-9]+))?(?:[/?#]|$)~i', $url, $m)) {
        // Videos no listados necesitan su hash de privacidad (vimeo.com/ID/HASH o ?h=HASH)
        $hash = !empty($m[2]) ? $m[2] : '';
        if (!$hash) {
            parse_str((string) wp_parse_url($url, PHP_URL_QUERY), $query);
            $hash = isset($query['h']) ? preg_replace('~[^a-f0-9]~i', '', $query['h']) : '';
        }
        return [
            'type' => 'vimeo',
            'label' => 'Vimeo',
            'embed' => 'https://player.vimeo.com/video/' . $m[1] . '?' . ($hash ? 'h=' . $hash . '&' : '') . 'background=1&autoplay=1&loop=1&muted=1&dnt=1',
        ];
    }

    $path = (string) wp_parse_url($url, PHP_URL_PATH);
    if (preg_match('~\.(mp4|webm|ogg|ogv|mov|m4v)$~i', $path)) {
        return ['type' => 'file', 'label' => __('Archivo de video', 'imagina-login'), 'url' => $url];
    }

    return null;
}
add_action('login_footer', 'il_inject_dynamic_elements', 5);

/**
 * Crear la página dentro del menú de Ajustes
 */
function il_create_admin_menu() {
    add_options_page(
        'Imagina Login',
        'Imagina Login',
        'manage_options',
        'imagina-login-settings',
        'il_settings_page_html'
    );
}
add_action('admin_menu', 'il_create_admin_menu');

/**
 * Diseños completos de un clic: diseño + fondo + colores + tipografía.
 * No tocan el logo ni los textos del usuario.
 */
function il_presets() {
    $gradient = function ($type, $dir, $c1, $c2) {
        return ['il_body_bg_type' => 'gradient', 'il_body_gradient_type' => $type, 'il_body_gradient_direction' => $dir, 'il_body_gradient_color1' => $c1, 'il_body_gradient_color2' => $c2];
    };
    $colors = function ($label, $button, $hover, $link) {
        return ['il_use_custom_colors' => true, 'il_label_color' => $label, 'il_button_color' => $button, 'il_button_hover_color' => $hover, 'il_link_color' => $link];
    };
    return [
        'corporativo' => [
            'name' => __('Corporativo', 'imagina-login'),
            'desc' => __('Dos columnas, azul sobrio, tipografía Inter.', 'imagina-login'),
            'swatch' => 'linear-gradient(135deg,#0f4c81,#1e88e5)',
            'settings' => ['il_login_template' => 'classic', 'il_logo_bg_type' => 'color', 'il_logo_bg_color' => '#f5f7fa', 'il_font' => 'inter', 'il_dark_mode' => 'off']
                + $gradient('linear', 'diagonal1', '#0f4c81', '#1e88e5') + $colors('#0f4c81', '#0f4c81', '#0b3a63', '#0f4c81'),
        ],
        'medianoche' => [
            'name' => __('Medianoche', 'imagina-login'),
            'desc' => __('Caja compacta en modo oscuro con acentos violeta.', 'imagina-login'),
            'swatch' => 'radial-gradient(circle,#334155,#0f172a)',
            'settings' => ['il_login_template' => 'boxed', 'il_logo_bg_type' => 'color', 'il_logo_bg_color' => '#f9f9f9', 'il_font' => 'dm-sans', 'il_dark_mode' => 'always']
                + $gradient('radial', 'vertical', '#334155', '#0f172a') + $colors('#a78bfa', '#7c3aed', '#6d28d9', '#a78bfa'),
        ],
        'minimal' => [
            'name' => __('Minimalista', 'imagina-login'),
            'desc' => __('Fondo gris claro, todo en negro, sin distracciones.', 'imagina-login'),
            'swatch' => 'linear-gradient(135deg,#f4f4f5,#d4d4d8)',
            'settings' => ['il_login_template' => 'boxed', 'il_body_bg_type' => 'color', 'il_body_bg_color' => '#f4f4f5', 'il_logo_bg_type' => 'color', 'il_logo_bg_color' => '#ffffff', 'il_font' => 'inter', 'il_dark_mode' => 'off']
                + $colors('#18181b', '#18181b', '#000000', '#18181b'),
        ],
        'startup' => [
            'name' => __('Startup', 'imagina-login'),
            'desc' => __('Efecto cristal sobre degradado vibrante, tipografía Poppins.', 'imagina-login'),
            'swatch' => 'linear-gradient(45deg,#6366f1,#ec4899)',
            'settings' => ['il_login_template' => 'glass', 'il_font' => 'poppins', 'il_dark_mode' => 'off']
                + $gradient('linear', 'diagonal1', '#6366f1', '#ec4899') + $colors('#ffffff', '#4f46e5', '#4338ca', '#4f46e5'),
        ],
        'naturaleza' => [
            'name' => __('Naturaleza', 'imagina-login'),
            'desc' => __('Panel lateral 50/50 en verdes, tipografía Nunito.', 'imagina-login'),
            'swatch' => 'linear-gradient(135deg,#134e4a,#14b8a6)',
            'settings' => ['il_login_template' => 'sidebar-half-left', 'il_logo_bg_type' => 'color', 'il_logo_bg_color' => '#ecfdf5', 'il_font' => 'nunito', 'il_dark_mode' => 'off']
                + $gradient('linear', 'diagonal2', '#134e4a', '#14b8a6') + $colors('#0f766e', '#0f766e', '#115e59', '#0f766e'),
        ],
        'atardecer' => [
            'name' => __('Atardecer', 'imagina-login'),
            'desc' => __('Pantalla dividida en naranjas y rosas, tipografía Montserrat.', 'imagina-login'),
            'swatch' => 'linear-gradient(-45deg,#f97316,#db2777)',
            'settings' => ['il_login_template' => 'split', 'il_logo_bg_type' => 'gradient', 'il_logo_gradient_type' => 'linear', 'il_logo_gradient_direction' => 'vertical', 'il_logo_gradient_color1' => '#fff7ed', 'il_logo_gradient_color2' => '#ffe4e6', 'il_font' => 'montserrat', 'il_dark_mode' => 'off']
                + $gradient('linear', 'diagonal2', '#f97316', '#db2777') + $colors('#c2410c', '#ea580c', '#c2410c', '#c2410c'),
        ],
    ];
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
        $media[$key] = array_values(array_filter(array_map('wp_get_attachment_url', array_map('intval', $ids))));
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
 * Ajustes que guardan IDs de la biblioteca de medios
 */
function il_media_option_keys() {
    return ['il_custom_logo', 'il_custom_logo_dark', 'il_body_background_image', 'il_logo_background_image', 'il_body_background_video', 'il_body_slides'];
}

/**
 * Importar ajustes desde un JSON exportado. Solo acepta claves conocidas y limpia cada valor.
 */
function il_import_settings() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('No tienes permisos para hacer esto.', 'imagina-login'), 403);
    }
    check_admin_referer('il_import_settings');
    $back = admin_url('options-general.php?page=imagina-login-settings&il_tab=tools');

    $file = isset($_FILES['il_import_file']) ? $_FILES['il_import_file'] : null;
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
 * Avisos en la página de ajustes (restauración completada)
 */
function il_admin_notices() {
    if (!isset($_GET['page']) || $_GET['page'] !== 'imagina-login-settings') {
        return;
    }
    if (isset($_GET['il_reset'])) {
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Ajustes restaurados a sus valores por defecto.', 'imagina-login') . '</p></div>';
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
    $font_error = get_transient('il_font_error');
    if ($font_error) {
        echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html__('No se pudo descargar la fuente elegida; el login usará la tipografía del sistema hasta que se descargue.', 'imagina-login') . ' (' . esc_html($font_error) . ')</p></div>';
    }
}
add_action('admin_notices', 'il_admin_notices');

/**
 * Registrar todos los ajustes
 */
function il_register_settings() {
    // Cada ajuste se limpia al guardarse según su tipo (ver il_option_schema)
    foreach (il_option_schema() as $key => list($default, $type)) {
        register_setting('imagina_login_options', $key, [
            'type' => 'string',
            'default' => $default,
            'sanitize_callback' => function ($value) use ($type, $default) {
                return il_sanitize_value($type, $value, $default);
            },
        ]);
    }

    // Secciones
    add_settings_section('il_template_section', __('Diseño del Login', 'imagina-login'), null, 'imagina-login-settings');
    add_settings_section('il_body_section', __('Configuración del Fondo de la Página', 'imagina-login'), null, 'imagina-login-settings');
    add_settings_section('il_logo_section', __('Configuración del Fondo del Logo', 'imagina-login'), null, 'imagina-login-settings');
    add_settings_section('il_colors_section', __('Colores del Formulario', 'imagina-login'), null, 'imagina-login-settings');
    add_settings_section('il_transitions_section', __('Transiciones y Animaciones', 'imagina-login'), null, 'imagina-login-settings');
}
add_action('admin_init', 'il_register_settings');

/**
 * Pestañas del panel de ajustes: icono, título y descripción
 */
function il_admin_tabs() {
    return [
        'design'     => ['dashicons-layout', __('Diseño', 'imagina-login'), __('Elige la plantilla del login o empieza con un diseño completo.', 'imagina-login')],
        'background' => ['dashicons-format-image', __('Fondo', 'imagina-login'), __('Lo que se ve detrás del formulario: color, degradado, imagen, video o presentación.', 'imagina-login')],
        'logo'       => ['dashicons-id', __('Logo', 'imagina-login'), __('Tu logo, su tamaño y el área donde aparece.', 'imagina-login')],
        'style'      => ['dashicons-art', __('Colores y fuente', 'imagina-login'), __('Colores del formulario, tipografía y modo oscuro.', 'imagina-login')],
        'form'       => ['dashicons-feedback', __('Formulario', 'imagina-login'), __('Textos del formulario y qué enlaces se muestran.', 'imagina-login')],
        'animations' => ['dashicons-controls-play', __('Animaciones', 'imagina-login'), __('Cómo aparecen el logo y el formulario al cargar la página.', 'imagina-login')],
        'advanced'   => ['dashicons-admin-generic', __('Avanzado', 'imagina-login'), __('Seguridad, comportamiento y CSS propio.', 'imagina-login')],
        'tools'      => ['dashicons-migrate', __('Importar y exportar', 'imagina-login'), __('Copia tus ajustes a otro sitio, guarda una copia o vuelve a empezar.', 'imagina-login')],
    ];
}

/**
 * Plantillas: nombre, descripción y miniatura
 */
function il_template_choices() {
    $form = '<div class="mock-input"></div><div class="mock-input"></div><div class="mock-button"></div>';
    return [
        'classic'           => [__('Clásico Dos Columnas', 'imagina-login'), __('Logo a la izquierda, formulario a la derecha. Ideal para empresas corporativas.', 'imagina-login'),
            '<div class="template-mockup classic-mockup"><div class="mockup-left"></div><div class="mockup-right">' . $form . '</div></div>'],
        'boxed'             => [__('Centrado Compacto', 'imagina-login'), __('Caja pequeña flotante sobre fondo. Ideal para sitios minimalistas.', 'imagina-login'),
            '<div class="template-mockup boxed-mockup"><div class="mockup-boxed-container"><div class="mockup-boxed-header"></div><div class="mockup-boxed-content">' . $form . '</div></div></div>'],
        'glass'             => [__('Glassmorphism', 'imagina-login'), __('Efecto cristal moderno sobre fondo. Para startups tech y apps premium.', 'imagina-login'),
            '<div class="template-mockup glass-mockup"><div class="mockup-glass-header"></div><div class="mockup-glass-content">' . $form . '</div></div>'],
        'fullscreen'        => [__('Pantalla Completa', 'imagina-login'), __('Login cubre toda la pantalla. Ideal para aplicaciones web y SaaS.', 'imagina-login'),
            '<div class="template-mockup fullscreen-mockup"><div class="mockup-full-header"></div><div class="mockup-full-content">' . $form . '</div><div class="mockup-full-footer"></div></div>'],
        'split'             => [__('Pantalla Dividida', 'imagina-login'), __('Split 60/40 con efecto visual impactante. Para agencias creativas.', 'imagina-login'),
            '<div class="template-mockup split-mockup"><div class="mockup-left-big"></div><div class="mockup-right-small">' . $form . '</div></div>'],
        'sidebar-left'      => [__('Sidebar Izquierda', 'imagina-login'), __('Panel lateral izquierdo full height. Variante invertida del sidebar.', 'imagina-login'),
            '<div class="template-mockup sidebar-mockup is-third-left"><div class="mockup-sidebar-panel is-left">' . $form . '</div><div class="mockup-sidebar-bg"></div></div>'],
        'sidebar'           => [__('Sidebar Derecha', 'imagina-login'), __('Panel lateral derecho full height. Perfecto para intranets y sistemas de gestión.', 'imagina-login'),
            '<div class="template-mockup sidebar-mockup"><div class="mockup-sidebar-bg"></div><div class="mockup-sidebar-panel">' . $form . '</div></div>'],
        'sidebar-half-left' => [__('Sidebar 50/50 Izquierda', 'imagina-login'), __('Diseño equilibrado 50/50 con sidebar izquierdo. Balance con énfasis izquierdo.', 'imagina-login'),
            '<div class="template-mockup sidebar-mockup is-half"><div class="mockup-sidebar-panel is-left">' . $form . '</div><div class="mockup-sidebar-bg"></div></div>'],
        'sidebar-half'      => [__('Sidebar 50/50 Derecha', 'imagina-login'), __('Diseño equilibrado 50/50 con sidebar derecho. Perfecto para balance visual.', 'imagina-login'),
            '<div class="template-mockup sidebar-mockup is-half"><div class="mockup-sidebar-bg"></div><div class="mockup-sidebar-panel">' . $form . '</div></div>'],
    ];
}

/**
 * Tarjetas que agrupan los ajustes dentro de cada pestaña
 */
function il_card_start($title, $desc = '', $class = '') {
    printf(
        '<div class="il-card %3$s"><div class="il-card-head"><h3>%1$s</h3>%2$s</div><div class="il-card-body">',
        esc_html($title),
        $desc ? '<p>' . esc_html($desc) . '</p>' : '',
        esc_attr($class)
    );
}

function il_card_end() {
    echo '</div></div>';
}

/**
 * Selector de tipo de fondo (control segmentado con radios)
 */
function il_type_selector($name, $label, $choices) {
    $current = il_get_all_options()[$name];
    echo '<div class="imagina-type-tabs" role="radiogroup" aria-label="' . esc_attr($label) . '">';
    foreach ($choices as $value => list($icon, $text)) {
        $id = str_replace('_', '-', $name) . '-' . $value;
        printf(
            '<input type="radio" name="%1$s" value="%2$s" id="%3$s"%4$s><label for="%3$s" class="imagina-tab"><span class="dashicons %5$s" aria-hidden="true"></span>%6$s</label>',
            esc_attr($name),
            esc_attr($value),
            esc_attr($id),
            checked($current, $value, false),
            esc_attr($icon),
            esc_html($text)
        );
    }
    echo '</div>';
}

/**
 * HTML de la página de ajustes
 */
function il_settings_page_html() {
    $opts = il_get_all_options();
    $tabs = il_admin_tabs();
    $tab = isset($_GET['il_tab']) ? sanitize_key(wp_unslash($_GET['il_tab'])) : 'design';
    if (!isset($tabs[$tab])) {
        $tab = 'design';
    }
    $panel_head = function ($key) use ($tabs, $tab) {
        printf(
            '<section class="il-panel" id="il-panel-%1$s" data-tab="%1$s" role="tabpanel" aria-labelledby="il-tab-%1$s" tabindex="0"%2$s><header class="il-panel-head"><h2>%3$s</h2><p>%4$s</p></header>',
            esc_attr($key),
            $key === $tab ? '' : ' hidden',
            esc_html($tabs[$key][1]),
            esc_html($tabs[$key][2])
        );
    };
    ?>
    <div class="wrap imagina-login-admin">
        <div class="il-topbar">
            <div class="il-brand">
                <span class="il-brand-mark dashicons dashicons-admin-network" aria-hidden="true"></span>
                <div>
                    <h1>Imagina Login</h1>
                    <span class="il-brand-sub"><?php esc_html_e('Personaliza tu página de login de WordPress', 'imagina-login'); ?></span>
                </div>
            </div>
            <span class="il-dirty" aria-live="polite"><span class="dashicons dashicons-warning" aria-hidden="true"></span> <span><?php esc_html_e('Cambios sin guardar', 'imagina-login'); ?></span></span>
            <button type="button" class="il-btn" id="il-live-preview-toggle" aria-controls="il-preview-drawer">
                <span class="dashicons dashicons-desktop" aria-hidden="true"></span>
                <span class="il-btn-text"><?php esc_html_e('Vista previa en vivo', 'imagina-login'); ?></span>
            </button>
            <a href="<?php echo esc_url(il_preview_url()); ?>" target="_blank" rel="noopener" class="il-btn" title="<?php esc_attr_e('Abre el login con los ajustes guardados en una pestaña nueva', 'imagina-login'); ?>">
                <span class="dashicons dashicons-external" aria-hidden="true"></span>
                <span class="il-btn-text"><?php esc_html_e('Ver Login', 'imagina-login'); ?></span>
            </a>
            <button type="submit" form="il-settings-form" class="il-btn il-btn-primary imagina-save-btn">
                <span class="dashicons dashicons-saved" aria-hidden="true"></span>
                <?php esc_html_e('Guardar cambios', 'imagina-login'); ?>
            </button>
        </div>
        <hr class="wp-header-end">

        <div class="il-layout">
            <nav class="il-nav" role="tablist" aria-orientation="vertical" aria-label="<?php esc_attr_e('Secciones de ajustes', 'imagina-login'); ?>">
                <?php foreach ($tabs as $key => list($icon, $title)) : ?>
                    <button type="button" role="tab" id="il-tab-<?php echo esc_attr($key); ?>" data-tab="<?php echo esc_attr($key); ?>" aria-controls="il-panel-<?php echo esc_attr($key); ?>" aria-selected="<?php echo $key === $tab ? 'true' : 'false'; ?>" tabindex="<?php echo $key === $tab ? '0' : '-1'; ?>">
                        <span class="dashicons <?php echo esc_attr($icon); ?>" aria-hidden="true"></span>
                        <span><?php echo esc_html($title); ?></span>
                    </button>
                <?php endforeach; ?>
            </nav>

            <div class="il-panels">
                <form action="options.php" method="post" class="imagina-form" id="il-settings-form">
                    <?php settings_fields('imagina_login_options'); ?>

                    <?php $panel_head('design'); ?>
                        <?php il_card_start(__('Plantilla', 'imagina-login'), __('La estructura del login. Todas se adaptan a móviles.', 'imagina-login')); ?>
                            <div class="imagina-template-grid">
                                <?php foreach (il_template_choices() as $key => list($name, $desc, $mockup)) : ?>
                                    <label class="imagina-template-card <?php echo $opts['il_login_template'] === $key ? 'active' : ''; ?>" title="<?php echo esc_attr($desc); ?>">
                                        <input type="radio" name="il_login_template" value="<?php echo esc_attr($key); ?>" <?php checked($opts['il_login_template'], $key); ?>>
                                        <span class="template-preview<?php echo $key === 'glass' ? ' glass-preview' : ''; ?>"><?php echo $mockup; // HTML fijo del plugin ?></span>
                                        <span class="template-name"><?php echo esc_html($name); ?></span>
                                        <span class="template-check dashicons dashicons-yes" aria-hidden="true"></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php il_card_end(); ?>

                        <?php il_card_start(__('Diseños rápidos', 'imagina-login'), __('Aplica plantilla, fondo, colores y tipografía de una vez; luego ajústalo a tu gusto. No cambia tu logo ni tus textos.', 'imagina-login')); ?>
                            <div class="il-presets">
                                <?php foreach (il_presets() as $preset_key => $preset) : ?>
                                    <button type="button" class="il-preset" data-preset="<?php echo esc_attr($preset_key); ?>" title="<?php echo esc_attr($preset['desc']); ?>">
                                        <span class="il-preset-swatch" style="background: <?php echo esc_attr($preset['swatch']); ?>"></span>
                                        <strong><?php echo esc_html($preset['name']); ?></strong>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <p class="il-preset-notice imagina-help" aria-live="polite"></p>
                        <?php il_card_end(); ?>
                    </section>

                    <?php $panel_head('background'); ?>
                        <?php il_card_start(__('Tipo de fondo', 'imagina-login')); ?>
                            <?php
                            il_type_selector('il_body_bg_type', __('Tipo de fondo', 'imagina-login'), [
                                'color'     => ['dashicons-art', __('Color', 'imagina-login')],
                                'gradient'  => ['dashicons-image-filter', __('Degradado', 'imagina-login')],
                                'image'     => ['dashicons-format-image', __('Imagen', 'imagina-login')],
                                'video'     => ['dashicons-video-alt3', __('Video', 'imagina-login')],
                                'slideshow' => ['dashicons-images-alt2', __('Presentación', 'imagina-login')],
                            ]);
                            ?>
                            <div class="imagina-options-container">
                                <?php il_render_modern_body_options(); ?>
                            </div>
                        <?php il_card_end(); ?>
                    </section>

                    <?php $panel_head('logo'); ?>
                        <?php il_card_start(__('Imagen del logo', 'imagina-login')); ?>
                            <div class="il-grid il-grid-3">
                                <?php
                                il_field_image('il_custom_logo', __('Logo', 'imagina-login'), __('Usa el logo del tema', 'imagina-login'), __('Si no subes uno, se usa el logo del tema o el icono del sitio.', 'imagina-login'));
                                il_field_image('il_custom_logo_dark', __('Logo para modo oscuro (opcional)', 'imagina-login'), __('Usa el mismo logo', 'imagina-login'), __('Versión clara del logo para fondos oscuros. Solo se usa con el modo oscuro activo.', 'imagina-login'));
                                il_field_text('il_logo_link_url', __('Enlace del logo', 'imagina-login'), home_url('/'), __('A dónde lleva el clic en el logo. Vacío = página de inicio.', 'imagina-login'), 'url');
                                ?>
                            </div>
                        <?php il_card_end(); ?>

                        <?php il_card_start(__('Tamaño y espacio', 'imagina-login')); ?>
                            <div class="il-grid">
                                <?php
                                il_field_range('il_logo_max_size', __('Ancho del logo', 'imagina-login'), 40, 400, 10, 'px');
                                il_field_range('il_logo_height', __('Alto del logo', 'imagina-login'), 30, 300, 10, 'px');
                                il_field_range('il_logo_area_height', __('Espacio vertical del logo', 'imagina-login'), 0, 80, 5, 'px', __('Espacio arriba y abajo del logo. Auto = el de la plantilla.', 'imagina-login'), __('Auto', 'imagina-login'));
                                $border_color = $opts['il_logo_area_border_color'];
                                ?>
                                <div class="imagina-control-group il-field">
                                    <label class="imagina-control-label" for="il_border_toggle"><?php esc_html_e('Línea separadora', 'imagina-login'); ?></label>
                                    <div class="il-inline">
                                        <input type="checkbox" class="il-switch" id="il_border_toggle" <?php checked(!empty($border_color)); ?> onchange="toggleBorderColor(this)">
                                        <input type="<?php echo empty($border_color) ? 'hidden' : 'color'; ?>" name="il_logo_area_border_color" value="<?php echo esc_attr($border_color); ?>" class="imagina-color-input il-color-solo" aria-label="<?php esc_attr_e('Color de la línea', 'imagina-login'); ?>">
                                    </div>
                                    <p class="imagina-help"><?php esc_html_e('Línea entre el logo y el formulario.', 'imagina-login'); ?></p>
                                </div>
                            </div>
                        <?php il_card_end(); ?>

                        <?php il_card_start(__('Fondo del área del logo', 'imagina-login'), __('Las plantillas Pantalla Completa y Glassmorphism no usan este fondo: allí el logo va sobre el fondo de la página.', 'imagina-login')); ?>
                            <?php
                            il_type_selector('il_logo_bg_type', __('Fondo del área del logo', 'imagina-login'), [
                                'color'    => ['dashicons-art', __('Color', 'imagina-login')],
                                'gradient' => ['dashicons-image-filter', __('Degradado', 'imagina-login')],
                                'image'    => ['dashicons-format-image', __('Imagen', 'imagina-login')],
                            ]);
                            ?>
                            <div class="imagina-options-container">
                                <?php il_render_modern_logo_options(); ?>
                            </div>
                        <?php il_card_end(); ?>
                    </section>

                    <?php $panel_head('style'); ?>
                        <?php il_card_start(__('Colores del formulario', 'imagina-login')); ?>
                            <div class="il-switch-list">
                                <?php il_field_switch('il_use_custom_colors', __('Usar colores personalizados', 'imagina-login'), __('Si está apagado, el login usa los colores de la plantilla elegida.', 'imagina-login'), '#custom-color-controls'); ?>
                            </div>
                            <div id="custom-color-controls" class="il-reveal"<?php echo $opts['il_use_custom_colors'] ? '' : ' hidden'; ?>>
                                <?php il_render_color_controls(); ?>
                            </div>
                        <?php il_card_end(); ?>

                        <?php il_card_start(__('Tipografía y modo oscuro', 'imagina-login')); ?>
                            <div class="il-grid il-grid-2">
                                <?php
                                $font_choices = [];
                                foreach (il_font_choices() as $font_key => $font_info) {
                                    $font_choices[$font_key] = $font_info[0];
                                }
                                il_field_select('il_font', __('Fuente', 'imagina-login'), $font_choices, __('Se descarga una vez y se sirve desde tu sitio: los visitantes no se conectan a Google (cumple RGPD).', 'imagina-login'));
                                il_field_select('il_dark_mode', __('Modo oscuro', 'imagina-login'), [
                                    'off'    => __('Desactivado', 'imagina-login'),
                                    'auto'   => __('Automático (según el sistema del visitante)', 'imagina-login'),
                                    'always' => __('Siempre oscuro', 'imagina-login'),
                                ], __('Oscurece el formulario y el pie; el fondo de la página no cambia. Si tu logo es oscuro, sube una versión clara en la pestaña Logo.', 'imagina-login'));
                                ?>
                            </div>
                        <?php il_card_end(); ?>
                    </section>

                    <?php $panel_head('form'); ?>
                        <?php il_card_start(__('Textos', 'imagina-login'), __('Déjalos vacíos para usar los textos de WordPress.', 'imagina-login')); ?>
                            <div class="il-grid il-grid-2">
                                <?php
                                il_field_text('il_text_username', __('Etiqueta del usuario', 'imagina-login'), __('Username or Email Address'));
                                il_field_text('il_placeholder_username', __('Texto de ejemplo en el campo usuario', 'imagina-login'), __('ej: nombre@empresa.com', 'imagina-login'));
                                il_field_text('il_text_password', __('Etiqueta de la contraseña', 'imagina-login'), __('Password'));
                                il_field_text('il_placeholder_password', __('Texto de ejemplo en el campo contraseña', 'imagina-login'), '');
                                il_field_text('il_text_remember', __('Texto de "Recuérdame"', 'imagina-login'), __('Remember Me'));
                                il_field_text('il_text_button', __('Texto del botón', 'imagina-login'), __('Log In'));
                                ?>
                            </div>
                        <?php il_card_end(); ?>

                        <?php il_card_start(__('Mensaje de bienvenida', 'imagina-login')); ?>
                            <?php il_field_textarea('il_login_message', __('Mensaje', 'imagina-login'), __('ej: ¡Hola de nuevo! Ingresa con tu cuenta.', 'imagina-login'), __('Aparece arriba del formulario. Admite HTML básico (negrita, enlaces).', 'imagina-login'), 2); ?>
                        <?php il_card_end(); ?>

                        <?php il_card_start(__('Enlaces y elementos visibles', 'imagina-login')); ?>
                            <div class="il-switch-list">
                                <?php
                                il_field_switch('il_hide_remember', __('Ocultar "Recuérdame"', 'imagina-login'));
                                il_field_switch('il_hide_lostpassword', __('Ocultar "¿Olvidaste tu contraseña?"', 'imagina-login'));
                                il_field_switch('il_hide_backtoblog', __('Ocultar "Ir al sitio"', 'imagina-login'));
                                il_field_switch('il_hide_privacy', __('Ocultar enlace de privacidad', 'imagina-login'));
                                il_field_switch('il_show_language', __('Mostrar selector de idioma', 'imagina-login'), __('Solo aparece si el sitio tiene más de un idioma instalado.', 'imagina-login'));
                                ?>
                            </div>
                        <?php il_card_end(); ?>
                    </section>

                    <?php $panel_head('animations'); ?>
                        <?php il_card_start(__('Animación de entrada', 'imagina-login')); ?>
                            <div class="il-switch-list">
                                <?php il_field_switch('il_enable_transitions', __('Activar transiciones suaves', 'imagina-login'), __('El fondo aparece primero, luego el logo y después el formulario.', 'imagina-login'), '#transition-controls'); ?>
                            </div>
                            <div id="transition-controls" class="il-reveal"<?php echo $opts['il_enable_transitions'] ? '' : ' hidden'; ?>>
                                <?php il_render_transition_controls(); ?>
                            </div>
                        <?php il_card_end(); ?>
                    </section>

                    <?php $panel_head('advanced'); ?>
                        <?php il_card_start(__('Seguridad', 'imagina-login')); ?>
                            <div class="il-switch-list">
                                <?php il_field_switch('il_generic_errors', __('Mensaje de error genérico', 'imagina-login'), __('Muestra el mismo error si el usuario no existe o la contraseña es incorrecta, para que nadie pueda adivinar qué usuarios existen. No afecta los mensajes de 2FA.', 'imagina-login'), '#il-generic-error-text'); ?>
                            </div>
                            <div id="il-generic-error-text" class="il-reveal il-grid"<?php echo $opts['il_generic_errors'] ? '' : ' hidden'; ?>>
                                <?php il_field_text('il_error_message', __('Texto del error genérico', 'imagina-login'), __('Usuario o contraseña incorrectos.', 'imagina-login')); ?>
                            </div>
                        <?php il_card_end(); ?>

                        <?php il_card_start(__('Comportamiento', 'imagina-login')); ?>
                            <div class="il-switch-list">
                                <?php
                                il_field_switch('il_disable_shake', __('Sin sacudida al fallar', 'imagina-login'), __('Desactiva la animación de "temblor" cuando la contraseña es incorrecta.', 'imagina-login'));
                                il_field_switch('il_disable_autofocus', __('Sin foco automático', 'imagina-login'), __('El cursor no salta solo al campo de usuario al cargar la página.', 'imagina-login'));
                                ?>
                            </div>
                        <?php il_card_end(); ?>

                        <?php il_card_start(__('CSS personalizado', 'imagina-login'), __('Se aplica al final, por encima del diseño elegido. Por seguridad se eliminan etiquetas HTML, @import y javascript:.', 'imagina-login')); ?>
                            <?php il_field_textarea('il_custom_css', __('CSS personalizado', 'imagina-login'), "body.login div#login form .button-primary {\n    border-radius: 999px;\n}", '', 10, 'imagina-code'); ?>
                        <?php il_card_end(); ?>
                    </section>
                </form>

                <?php $panel_head('tools'); ?>
                    <div class="il-grid il-grid-2">
                        <?php il_card_start(__('Exportar', 'imagina-login'), __('Incluye los ajustes guardados y las direcciones de las imágenes usadas.', 'imagina-login')); ?>
                            <a class="imagina-upload-btn" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=il_export_settings'), 'il_export_settings')); ?>"><span class="dashicons dashicons-download" aria-hidden="true"></span> <?php esc_html_e('Descargar ajustes (.json)', 'imagina-login'); ?></a>
                        <?php il_card_end(); ?>

                        <?php il_card_start(__('Importar', 'imagina-login'), __('Reemplaza los ajustes actuales. Las imágenes se buscan en tu biblioteca de medios por su dirección; si no existen, quedan vacías.', 'imagina-login')); ?>
                            <form class="il-import" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                <input type="hidden" name="action" value="il_import_settings">
                                <?php wp_nonce_field('il_import_settings'); ?>
                                <label class="screen-reader-text" for="il-import-file"><?php esc_html_e('Archivo de ajustes (.json)', 'imagina-login'); ?></label>
                                <input type="file" id="il-import-file" name="il_import_file" accept="application/json,.json" required>
                                <button type="submit" class="imagina-upload-btn"><span class="dashicons dashicons-upload" aria-hidden="true"></span> <?php esc_html_e('Importar ajustes', 'imagina-login'); ?></button>
                            </form>
                        <?php il_card_end(); ?>
                    </div>

                    <?php il_card_start(__('Restaurar por defecto', 'imagina-login'), __('Vuelve a los ajustes de fábrica. Tu logo y tus imágenes siguen en la biblioteca de medios, pero dejan de usarse. No se puede deshacer.', 'imagina-login'), 'il-card-danger'); ?>
                        <button type="button" class="imagina-reset-btn" onclick="confirmReset()">
                            <span class="dashicons dashicons-image-rotate" aria-hidden="true"></span>
                            <?php esc_html_e('Restaurar por Defecto', 'imagina-login'); ?>
                        </button>
                    <?php il_card_end(); ?>
                </section>
            </div>
        </div>

        <!-- Panel de vista previa en vivo -->
        <aside id="il-preview-drawer" aria-label="<?php esc_attr_e('Vista previa en vivo', 'imagina-login'); ?>" hidden>
            <div class="il-preview-toolbar">
                <strong><?php esc_html_e('Vista previa en vivo', 'imagina-login'); ?></strong>
                <div class="il-preview-devices" role="group">
                    <button type="button" data-device="desktop" class="is-active" title="<?php esc_attr_e('Escritorio', 'imagina-login'); ?>"><span class="dashicons dashicons-desktop"></span></button>
                    <button type="button" data-device="tablet" title="<?php esc_attr_e('Tableta', 'imagina-login'); ?>"><span class="dashicons dashicons-tablet"></span></button>
                    <button type="button" data-device="mobile" title="<?php esc_attr_e('Móvil', 'imagina-login'); ?>"><span class="dashicons dashicons-smartphone"></span></button>
                </div>
                <span class="il-preview-status" aria-live="polite"></span>
                <button type="button" class="il-preview-close" title="<?php esc_attr_e('Cerrar', 'imagina-login'); ?>"><span class="dashicons dashicons-no-alt"></span></button>
            </div>
            <div class="il-preview-stage"><iframe title="<?php esc_attr_e('Vista previa del login', 'imagina-login'); ?>"></iframe></div>
            <p class="il-preview-note"><?php esc_html_e('Muestra el login real con los cambios sin guardar. Recuerda pulsar "Guardar cambios".', 'imagina-login'); ?></p>
        </aside>
    </div>
    <?php
}

/**
 * Opciones del fondo de la página (un panel por tipo)
 */
function il_render_modern_body_options() {
    $opts = il_get_all_options();

    echo '<div class="imagina-option-panel" data-type="color" data-target="body"><div class="il-grid">';
    il_field_color('il_body_bg_color', __('Color de fondo de la página', 'imagina-login'));
    echo '</div></div>';

    echo '<div class="imagina-option-panel" data-type="gradient" data-target="body">';
    il_render_gradient_fields('body');
    echo '</div>';

    echo '<div class="imagina-option-panel" data-type="image" data-target="body"><div class="il-grid">';
    il_field_image('il_body_background_image', __('Imagen de fondo', 'imagina-login'), __('No hay imagen seleccionada', 'imagina-login'), __('JPG, PNG o WebP. Para que se vea nítida, usa al menos 1920×1080 px.', 'imagina-login'));
    echo '</div></div>';

    echo '<div class="imagina-option-panel" data-type="video" data-target="body"><div class="il-grid">';
    il_field_video('il_body_background_video', __('Video de tu biblioteca', 'imagina-login'));
    $video_url = $opts['il_body_video_url'];
    $video_info = il_parse_video_url($video_url);
    if ($video_url && $video_info) {
        $video_status = '<span class="il-status-ok">✓ ' . esc_html(sprintf(/* translators: %s: video service name (YouTube, Vimeo or video file) */ __('Detectado: %s. Se usará en lugar del video subido.', 'imagina-login'), $video_info['label'])) . '</span>';
    } elseif ($video_url) {
        $video_status = '<span class="il-status-error">✗ ' . esc_html__('Enlace no reconocido. Usa un link de YouTube, Vimeo o un archivo .mp4/.webm.', 'imagina-login') . '</span>';
    } else {
        $video_status = esc_html__('Pega un enlace de YouTube, Vimeo o un archivo directo (.mp4, .webm). Si lo llenas, tiene prioridad sobre el video subido.', 'imagina-login');
    }
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-control-label" for="il_body_video_url">%1$s</label><input type="url" id="il_body_video_url" name="il_body_video_url" value="%2$s" placeholder="https://www.youtube.com/watch?v=..." class="imagina-text-input"><p class="imagina-help">%3$s</p></div>',
        esc_html__('O un video externo (enlace)', 'imagina-login'),
        esc_attr($video_url),
        $video_status
    );
    il_field_overlay('il_video_overlay_color', __('Capa sobre el video', 'imagina-login'), __('Oscurece el video para que el formulario se lea mejor. Ej.: rgba(0,0,0,0.5) = negro al 50 %.', 'imagina-login'));
    echo '</div><p class="imagina-help">' . esc_html__('Los videos se reproducen automáticamente sin sonido. Recomendamos videos cortos (10-30 segundos) en loop.', 'imagina-login') . '</p></div>';

    $thumbs = '';
    foreach (array_filter(explode(',', (string) $opts['il_body_slides'])) as $slide_id) {
        $thumb = wp_get_attachment_image_url((int) $slide_id, 'thumbnail');
        if ($thumb) {
            $thumbs .= '<img src="' . esc_url($thumb) . '" alt="">';
        }
    }
    echo '<div class="imagina-option-panel" data-type="slideshow" data-target="body"><div class="il-grid">';
    printf(
        '<div class="imagina-control-group il-field"><span class="imagina-control-label">%1$s</span><input type="hidden" name="il_body_slides" value="%2$s"><button type="button" class="imagina-upload-btn il-slides-button"><span class="dashicons dashicons-images-alt2" aria-hidden="true"></span> %3$s</button><div class="il-slides-preview">%4$s</div></div>',
        esc_html__('Imágenes de la presentación', 'imagina-login'),
        esc_attr($opts['il_body_slides']),
        esc_html__('Elegir imágenes', 'imagina-login'),
        $thumbs ? $thumbs : '<p class="imagina-help">' . esc_html__('Elige 2 o más imágenes. Se alternan con un fundido suave.', 'imagina-login') . '</p>'
    );
    il_field_range('il_slide_interval', __('Segundos por imagen', 'imagina-login'), 3, 30, 1, 's', __('Si el visitante tiene activado "reducir movimiento" en su sistema, se queda en la primera imagen.', 'imagina-login'));
    echo '</div></div>';
}

/**
 * Opciones del fondo del área del logo
 */
function il_render_modern_logo_options() {
    echo '<div class="imagina-option-panel" data-type="color" data-target="logo"><div class="il-grid">';
    il_field_color('il_logo_bg_color', __('Color de fondo del logo', 'imagina-login'));
    echo '</div></div>';

    echo '<div class="imagina-option-panel" data-type="gradient" data-target="logo">';
    il_render_gradient_fields('logo');
    echo '</div>';

    echo '<div class="imagina-option-panel" data-type="image" data-target="logo"><div class="il-grid">';
    il_field_image('il_logo_background_image', __('Imagen de fondo del área', 'imagina-login'), __('No hay imagen seleccionada', 'imagina-login'), __('Para el área del logo, recomendamos imágenes cuadradas (ej: 500×500px)', 'imagina-login'));
    il_field_overlay('il_logo_overlay_color', __('Capa sobre la imagen', 'imagina-login'), __('Agrega una capa semitransparente sobre la imagen para que tu logo sea más visible. Usa "transparent" para quitar el overlay.', 'imagina-login'));
    echo '</div></div>';
}

/**
 * Controles de un degradado (página o área del logo)
 */
function il_render_gradient_fields($target) {
    $opts = il_get_all_options();
    $prefix = 'il_' . $target . '_gradient_';
    echo '<div class="il-grid il-grid-4">';
    il_field_select($prefix . 'type', __('Tipo de degradado', 'imagina-login'), [
        'linear' => __('Lineal', 'imagina-login'),
        'radial' => __('Radial', 'imagina-login'),
    ]);
    il_field_select($prefix . 'direction', __('Dirección', 'imagina-login'), [
        'vertical'   => __('Vertical (arriba → abajo)', 'imagina-login'),
        'horizontal' => __('Horizontal (izq → der)', 'imagina-login'),
        'diagonal1'  => __('Diagonal ↗', 'imagina-login'),
        'diagonal2'  => __('Diagonal ↙', 'imagina-login'),
    ]);
    il_field_color($prefix . 'color1', __('Color inicial', 'imagina-login'));
    il_field_color($prefix . 'color2', __('Color final', 'imagina-login'));
    echo '</div>';
    printf(
        '<div class="imagina-gradient-preview" style="background: %s;"></div>',
        esc_attr(il_generate_gradient_css($opts[$prefix . 'type'], $opts[$prefix . 'direction'], $opts[$prefix . 'color1'], $opts[$prefix . 'color2']))
    );
}

/**
 * Campos reutilizables del panel de ajustes
 */
function il_field_text($key, $label, $placeholder = '', $help = '', $type = 'text') {
    $opts = il_get_all_options();
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-control-label" for="%1$s">%2$s</label><input type="%5$s" id="%1$s" name="%1$s" value="%3$s" placeholder="%4$s" class="imagina-text-input">%6$s</div>',
        esc_attr($key),
        esc_html($label),
        esc_attr($opts[$key]),
        esc_attr($placeholder),
        esc_attr($type),
        $help ? '<p class="imagina-help">' . esc_html($help) . '</p>' : ''
    );
}

function il_field_textarea($key, $label, $placeholder = '', $help = '', $rows = 3, $class = '') {
    $opts = il_get_all_options();
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-control-label" for="%1$s">%2$s</label><textarea id="%1$s" name="%1$s" rows="%5$d" placeholder="%4$s" class="imagina-text-input %6$s">%3$s</textarea>%7$s</div>',
        esc_attr($key),
        esc_html($label),
        esc_textarea($opts[$key]),
        esc_attr($placeholder),
        (int) $rows,
        esc_attr($class),
        $help ? '<p class="imagina-help">' . esc_html($help) . '</p>' : ''
    );
}

function il_field_image($key, $label, $empty_text, $help = '') {
    $opts = il_get_all_options();
    $id = $opts[$key];
    $url = $id ? wp_get_attachment_image_url((int) $id, 'medium') : '';
    $preview = $url
        ? '<img src="' . esc_url($url) . '" alt="">'
        : '<div class="imagina-media-empty"><span class="dashicons dashicons-format-image" aria-hidden="true"></span><p>' . esc_html($empty_text) . '</p></div>';
    printf(
        '<div class="imagina-control-group il-field"><span class="imagina-control-label">%1$s</span><div class="imagina-media-uploader">'
        . '<div class="imagina-media-preview">%7$s</div>'
        . '<input type="hidden" name="%2$s" value="%3$s">'
        . '<button type="button" class="imagina-upload-btn upload-image-button"><span class="dashicons dashicons-upload" aria-hidden="true"></span> %4$s</button> '
        . '<button type="button" class="imagina-upload-btn imagina-remove-btn remove-image-button"%5$s><span class="dashicons dashicons-trash" aria-hidden="true"></span> %6$s</button>'
        . '</div>%8$s</div>',
        esc_html($label),
        esc_attr($key),
        esc_attr($id),
        esc_html($id ? __('Cambiar', 'imagina-login') : __('Subir', 'imagina-login')),
        $id ? '' : ' style="display:none"',
        esc_html__('Quitar', 'imagina-login'),
        $preview,
        $help ? '<p class="imagina-help">' . esc_html($help) . '</p>' : ''
    );
}

function il_field_video($key, $label) {
    $opts = il_get_all_options();
    $id = $opts[$key];
    $url = $id ? wp_get_attachment_url((int) $id) : '';
    $preview = $url
        ? '<video controls muted preload="metadata"><source src="' . esc_url($url) . '"></video>'
        : '<div class="imagina-media-empty"><span class="dashicons dashicons-video-alt3" aria-hidden="true"></span><p>' . esc_html__('No hay video seleccionado', 'imagina-login') . '</p></div>';
    printf(
        '<div class="imagina-control-group il-field"><span class="imagina-control-label">%1$s</span><div class="imagina-media-uploader">'
        . '<div class="imagina-media-preview">%7$s</div>'
        . '<input type="hidden" name="%2$s" value="%3$s">'
        . '<button type="button" class="imagina-upload-btn upload-video-button"><span class="dashicons dashicons-video-alt3" aria-hidden="true"></span> %4$s</button> '
        . '<button type="button" class="imagina-upload-btn imagina-remove-btn remove-video-button"%5$s><span class="dashicons dashicons-trash" aria-hidden="true"></span> %6$s</button>'
        . '</div><p class="imagina-help">%8$s</p></div>',
        esc_html($label),
        esc_attr($key),
        esc_attr($id),
        esc_html($id ? __('Cambiar Video', 'imagina-login') : __('Subir Video', 'imagina-login')),
        $id ? '' : ' style="display:none"',
        esc_html__('Quitar', 'imagina-login'),
        $preview,
        esc_html__('Formatos: MP4, WebM, OGG | Tamaño máximo: 50MB', 'imagina-login')
    );
}

function il_field_switch($key, $label, $help = '', $reveal = '') {
    $opts = il_get_all_options();
    printf(
        '<label class="il-switch-row"><span class="il-switch-text"><strong>%3$s</strong>%4$s</span><input type="checkbox" class="il-switch" name="%1$s" value="1" %2$s%5$s></label>',
        esc_attr($key),
        checked(!empty($opts[$key]), true, false),
        esc_html($label),
        $help ? '<small>' . esc_html($help) . '</small>' : '',
        $reveal ? ' data-il-reveal="' . esc_attr($reveal) . '" aria-controls="' . esc_attr(ltrim($reveal, '#')) . '"' : ''
    );
}

function il_field_select($key, $label, $choices, $help = '') {
    $opts = il_get_all_options();
    $options_html = '';
    foreach ($choices as $value => $text) {
        $options_html .= sprintf('<option value="%s"%s>%s</option>', esc_attr($value), selected($opts[$key], $value, false), esc_html($text));
    }
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-control-label" for="%1$s">%2$s</label><select id="%1$s" name="%1$s" class="imagina-select">%3$s</select>%4$s</div>',
        esc_attr($key),
        esc_html($label),
        $options_html,
        $help ? '<p class="imagina-help">' . esc_html($help) . '</p>' : ''
    );
}

function il_field_color($key, $label) {
    $value = il_get_all_options()[$key];
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-color-picker"><input type="color" name="%1$s" value="%2$s" class="imagina-color-input"><span class="imagina-color-info"><span class="imagina-color-label">%3$s</span><span class="imagina-color-value">%4$s</span></span></label></div>',
        esc_attr($key),
        esc_attr($value),
        esc_html($label),
        esc_html(strtoupper($value))
    );
}

function il_field_range($key, $label, $min, $max, $step, $unit, $help = '', $zero_label = '') {
    $value = il_get_all_options()[$key];
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-control-label" for="%1$s">%2$s</label><div class="imagina-slider-container"><input type="range" id="%1$s" name="%1$s" class="imagina-slider" min="%3$s" max="%4$s" step="%5$s" value="%6$s" data-unit="%7$s"%8$s><output class="imagina-slider-value" for="%1$s">%9$s</output></div>%10$s</div>',
        esc_attr($key),
        esc_html($label),
        esc_attr($min),
        esc_attr($max),
        esc_attr($step),
        esc_attr($value),
        esc_attr($unit),
        $zero_label !== '' ? ' data-zero-label="' . esc_attr($zero_label) . '"' : '',
        esc_html(($zero_label !== '' && (float) $value == 0) ? $zero_label : $value . $unit),
        $help ? '<p class="imagina-help">' . esc_html($help) . '</p>' : ''
    );
}

function il_field_overlay($key, $label, $help) {
    $value = il_get_all_options()[$key];
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-control-label" for="%1$s">%2$s</label><div class="il-overlay"><input type="text" id="%1$s" name="%1$s" value="%3$s" placeholder="rgba(0,0,0,0.3)" class="imagina-text-input"><div class="il-overlay-swatch" style="background: %4$s;"></div></div><p class="imagina-help">%5$s</p></div>',
        esc_attr($key),
        esc_html($label),
        esc_attr($value),
        esc_attr($value === 'transparent' ? '#f0f0f0' : $value),
        esc_html($help)
    );
}

/**
 * Colores personalizados del formulario, con muestra en vivo
 */
function il_render_color_controls() {
    $opts = il_get_all_options();
    echo '<div class="il-grid il-grid-4">';
    il_field_color('il_label_color', __('Color de etiquetas', 'imagina-login'));
    il_field_color('il_button_color', __('Color del botón', 'imagina-login'));
    il_field_color('il_button_hover_color', __('Color botón (hover)', 'imagina-login'));
    il_field_color('il_link_color', __('Color de enlaces', 'imagina-login'));
    echo '</div>';
    printf(
        '<div class="il-color-sample" aria-hidden="true"><span class="il-color-sample-title">%1$s</span>'
        . '<span data-il-sample="il_label_color:color" style="color: %2$s; font-weight: 600;">%3$s</span>'
        . '<span class="il-sample-btn" data-il-sample="il_button_color:background" style="background: %4$s;">%5$s</span>'
        . '<span class="il-sample-btn" data-il-sample="il_button_hover_color:background" style="background: %6$s;">%7$s</span>'
        . '<span data-il-sample="il_link_color:color" style="color: %8$s; text-decoration: underline;">%9$s</span></div>',
        esc_html__('Vista previa de colores', 'imagina-login'),
        esc_attr($opts['il_label_color']),
        esc_html__('Etiqueta de ejemplo', 'imagina-login'),
        esc_attr($opts['il_button_color']),
        esc_html__('Botón de ejemplo', 'imagina-login'),
        esc_attr($opts['il_button_hover_color']),
        esc_html__('Botón hover', 'imagina-login'),
        esc_attr($opts['il_link_color']),
        esc_html__('Enlace de ejemplo', 'imagina-login')
    );
}

/**
 * Controles de las transiciones de entrada
 */
function il_render_transition_controls() {
    echo '<div class="il-grid">';
    il_field_select('il_transition_type', __('Tipo de transición', 'imagina-login'), [
        'fade'      => __('Aparición gradual (Fade)', 'imagina-login'),
        'slidedown' => __('Deslizar desde arriba', 'imagina-login'),
        'zoom'      => __('Zoom suave', 'imagina-login'),
    ]);
    echo '</div><div class="il-grid il-grid-2 il-anim-groups">';
    foreach (['logo' => __('Logo', 'imagina-login'), 'form' => __('Formulario', 'imagina-login')] as $part => $title) {
        echo '<fieldset class="il-subgroup"><legend>' . esc_html($title) . '</legend>';
        il_field_range('il_' . $part . '_transition_duration', __('Velocidad', 'imagina-login'), 0.1, 1.5, 0.05, 's');
        il_field_range('il_' . $part . '_transition_delay', __('Delay', 'imagina-login'), 0, 1, 0.05, 's');
        echo '</fieldset>';
    }
    echo '</div>';
    printf(
        '<div class="il-sequence"><span class="il-sequence-title">%1$s</span><span class="il-chip is-bg">%2$s</span><span class="il-chip is-logo" data-il-seq="logo"></span><span class="il-chip is-form" data-il-seq="form"></span></div>',
        esc_html__('Secuencia de animación', 'imagina-login'),
        esc_html__('Fondo: inmediato', 'imagina-login')
    );
}

/**
 * Enqueue scripts para el admin
 */
function il_enqueue_admin_scripts($hook_suffix) {
    if ($hook_suffix != 'settings_page_imagina-login-settings') {
        return;
    }
    
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_media();
    wp_enqueue_style('imagina-login-admin', $base . 'css/admin.css', [], IL_VERSION);
    wp_enqueue_script('imagina-login-admin-script', $base . 'js/media-uploader.js', ['jquery'], IL_VERSION, true);
    wp_enqueue_script('imagina-login-admin', $base . 'js/admin.js', ['jquery', 'imagina-login-admin-script'], IL_VERSION, true);
    wp_localize_script('imagina-login-admin', 'ilAdmin', [
        'resetUrl' => add_query_arg(['action' => 'il_reset_settings', '_wpnonce' => wp_create_nonce('il_reset_settings')], admin_url('admin-post.php')),
        'previewNonce' => wp_create_nonce('il_preview_store'),
        'presets' => array_map(function ($preset) { return $preset['settings']; }, il_presets()),
        'i18n' => [
            'loading' => __('Cargando...', 'imagina-login'),
            'uploading' => __('Subiendo...', 'imagina-login'),
            'selectImage' => __('Seleccionar imagen', 'imagina-login'),
            'useImage' => __('Usar esta imagen', 'imagina-login'),
            'imageAlt' => __('Imagen de fondo', 'imagina-login'),
            'changeImage' => __('Cambiar Imagen', 'imagina-login'),
            'uploadImage' => __('Subir Imagen', 'imagina-login'),
            'imageUploaded' => __('Imagen subida correctamente', 'imagina-login'),
            'imageRemoved' => __('Imagen eliminada', 'imagina-login'),
            'confirmRemoveImage' => __('¿Estás seguro de que quieres quitar esta imagen?', 'imagina-login'),
            'noImage' => __('No hay imagen seleccionada', 'imagina-login'),
            'selectVideo' => __('Seleccionar video de fondo', 'imagina-login'),
            'useVideo' => __('Usar este video', 'imagina-login'),
            'changeVideo' => __('Cambiar Video', 'imagina-login'),
            'uploadVideo' => __('Subir Video', 'imagina-login'),
            'videoUploaded' => __('Video subido correctamente', 'imagina-login'),
            'videoRemoved' => __('Video eliminado', 'imagina-login'),
            'confirmRemoveVideo' => __('¿Estás seguro de que quieres quitar este video?', 'imagina-login'),
            'noVideo' => __('No hay video seleccionado', 'imagina-login'),
            'videoTooBig' => __('El video es demasiado grande. Máximo permitido: 50MB', 'imagina-login'),
            'videoNoSupport' => __('Tu navegador no soporta videos HTML5.', 'imagina-login'),
            'size' => __('Tamaño', 'imagina-login'),
            'videoAutoplay' => __('El video se reproducirá automáticamente sin sonido en el login', 'imagina-login'),
            'confirmReset' => __('¿Estás seguro de que quieres restaurar todas las configuraciones por defecto? Esta acción no se puede deshacer.', 'imagina-login'),
            'slidesTitle' => __('Imágenes de la presentación', 'imagina-login'),
            'slidesButton' => __('Usar estas imágenes', 'imagina-login'),
            'logo' => __('Logo', 'imagina-login'),
            'form' => __('Formulario', 'imagina-login'),
            'updating' => __('Actualizando…', 'imagina-login'),
            'updated' => __('Actualizado', 'imagina-login'),
            'updateFailed' => __('No se pudo actualizar', 'imagina-login'),
        ],
        'presetApplied' => __('Diseño aplicado. Revísalo en la vista previa y pulsa "Guardar cambios" para conservarlo.', 'imagina-login'),
    ]);
}
add_action('admin_enqueue_scripts', 'il_enqueue_admin_scripts');