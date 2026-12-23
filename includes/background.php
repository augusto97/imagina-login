<?php
/**
 * Fondo de la página: imagen, presentación o video.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * URL de la copia más pequeña de una imagen que cubre bien el tamaño pedido (en píxeles reales).
 * WordPress ya crea varias copias al subirla; antes se cargaba siempre la más grande.
 *
 * @param string $fit "cover" = la imagen llena el hueco; "contain" = cabe entera dentro.
 */
function il_image_url($id, $width, $height, $fit = 'cover') {
    $id = (int) $id;
    $full = $id ? wp_get_attachment_image_url($id, 'full') : '';
    if (!$full) {
        return '';
    }
    $meta = wp_get_attachment_metadata($id);
    if (empty($meta['sizes']) || empty($meta['width']) || empty($meta['height'])) {
        return $full; // SVG u otra imagen sin copias
    }
    $ratio = $meta['width'] / $meta['height'];
    $scales = [$width / $meta['width'], $height / $meta['height']];
    $needed = $meta['width'] * ($fit === 'cover' ? max($scales) : min($scales));

    $best = null;
    foreach ($meta['sizes'] as $name => $size) {
        $same_ratio = !empty($size['height']) && abs($size['width'] / $size['height'] - $ratio) < 0.02 * $ratio;
        if ($same_ratio && $size['width'] >= $needed && (!$best || $size['width'] < $best['width'])) {
            $best = ['name' => $name, 'width' => $size['width']];
        }
    }
    $url = $best ? wp_get_attachment_image_url($id, $best['name']) : '';
    return $url ? $url : $full;
}

/**
 * Copias de una imagen de fondo: para pantallas grandes y para el resto (portátiles y móviles).
 * Si no hay una copia intermedia, ambas son la original.
 */
function il_background_image($id) {
    $large = il_image_url($id, 1920, 1080);
    return $large ? ['large' => $large, 'small' => il_image_url($id, 1366, 800)] : null;
}

/**
 * Imágenes, video o presentación elegidos, ya resueltos a direcciones.
 * Devuelve ['type' => color|gradient|image|slideshow|video, 'image' => …, 'slides' => […], 'video' => …].
 */
function il_background($opts) {
    return il_with_source(function () use ($opts) {
        $bg = ['type' => $opts['il_body_bg_type'], 'image' => null, 'slides' => [], 'video' => null];
        switch ($bg['type']) {
            case 'image':
                $bg['image'] = il_background_image($opts['il_body_background_image']);
                break;
            case 'slideshow':
                $bg['slides'] = array_values(array_filter(array_map('il_background_image', explode(',', (string) $opts['il_body_slides']))));
                $bg['image'] = $bg['slides'] ? $bg['slides'][0] : null;
                break;
            case 'video':
                $bg['image'] = il_background_image($opts['il_video_poster']);
                // Un enlace externo tiene prioridad sobre el video subido
                $bg['video'] = il_parse_video_url($opts['il_body_video_url']);
                if (!$bg['video'] && $opts['il_body_background_video']) {
                    $url = wp_get_attachment_url($opts['il_body_background_video']);
                    $bg['video'] = $url ? ['type' => 'file', 'url' => $url] : null;
                }
                break;
        }
        // Sin contenido elegido todavía, el fondo es el color
        if (!$bg['image'] && !$bg['video'] && $bg['type'] !== 'gradient') {
            $bg['type'] = 'color';
        }
        return $bg;
    });
}

/**
 * Variables CSS del fondo de la página
 */
function il_background_css($opts, $bg) {
    $color = $opts['il_body_bg_color'];
    $vars = ['--background-fallback' => $color];
    $media = '';

    if ($bg['type'] === 'gradient') {
        $color = $opts['il_body_gradient_color1'];
        $vars['--background-fallback'] = il_generate_gradient_css($opts['il_body_gradient_type'], $opts['il_body_gradient_direction'], $color, $opts['il_body_gradient_color2']);
    } elseif ($bg['image']) {
        $vars['--background-fallback'] = il_css_url($bg['image']['large']);
        if ($bg['image']['small'] !== $bg['image']['large']) {
            $media .= '@media (max-width: 1400px) and (max-resolution: 1.4dppx), (max-width: 1024px) { :root { --background-fallback: ' . il_css_url($bg['image']['small']) . '; } }';
        }
        if (in_array('il-sidebar', il_template_classes($opts['il_login_template']), true)) {
            // En móvil la barra lateral cubre toda la pantalla: no descargar una imagen que no se ve
            $media .= '@media (max-width: 768px) { :root { --background-fallback: none; } }';
        }
    }
    $vars['--il-page-color'] = $color;

    $overlay = $bg['type'] === 'video' ? $opts['il_video_overlay_color'] : ($bg['image'] ? $opts['il_body_overlay_color'] : '');
    if ($overlay && $overlay !== 'transparent') {
        $vars['--video-overlay'] = $overlay;
    }
    return il_css_rule(':root', $vars) . $media;
}

/**
 * Datos que necesita js/login.js para mostrar el fondo en movimiento
 */
function il_background_config($opts, $bg) {
    if ($bg['type'] === 'slideshow' && count($bg['slides']) > 1) {
        return [
            'type'     => 'slideshow',
            'slides'   => array_map(function ($slide) {
                return [esc_url_raw($slide['large']), esc_url_raw($slide['small'])];
            }, $bg['slides']),
            'interval' => (int) $opts['il_slide_interval'] * 1000,
        ];
    }
    if ($bg['type'] === 'video' && $bg['video']) {
        return ['type' => $bg['video']['type'], 'src' => esc_url_raw($bg['video']['type'] === 'file' ? $bg['video']['url'] : $bg['video']['embed'])];
    }
    return null;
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
            'iv_load_policy' => 3, 'disablekb' => 1, 'fs' => 0, 'enablejsapi' => 1,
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
