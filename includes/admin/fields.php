<?php
/**
 * Piezas del panel de ajustes: tarjetas y campos.
 */

if (!defined('ABSPATH')) {
    exit;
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
 * Texto de ayuda bajo un campo
 */
function il_help($help) {
    return $help ? '<p class="imagina-help">' . esc_html($help) . '</p>' : '';
}

function il_field_text($key, $label, $placeholder = '', $help = '', $type = 'text') {
    $opts = il_get_all_options();
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-control-label" for="%1$s">%2$s</label><input type="%5$s" id="%1$s" name="%1$s" value="%3$s" placeholder="%4$s" class="imagina-text-input">%6$s</div>',
        esc_attr($key),
        esc_html($label),
        esc_attr($opts[$key]),
        esc_attr($placeholder),
        esc_attr($type),
        il_help($help) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- il_help() ya escapa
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
        il_help($help) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- il_help() ya escapa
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
        '<div class="imagina-control-group il-field" role="group" aria-label="%1$s"><span class="imagina-control-label">%1$s</span><div class="imagina-media-uploader">'
        . '<div class="imagina-media-preview">%7$s</div>'
        . '<input type="hidden" name="%2$s" value="%3$s">'
        . '<button type="button" class="imagina-upload-btn il-media-pick" data-kind="image"><span class="dashicons dashicons-upload" aria-hidden="true"></span> <span class="il-media-action">%4$s</span></button> '
        . '<button type="button" class="imagina-upload-btn imagina-remove-btn il-media-remove"%5$s><span class="dashicons dashicons-trash" aria-hidden="true"></span> %6$s</button>'
        . '</div>%8$s</div>',
        esc_html($label),
        esc_attr($key),
        esc_attr($id),
        esc_html($id ? __('Cambiar', 'imagina-login') : __('Subir', 'imagina-login')),
        $id ? '' : ' style="display:none"',
        esc_html__('Quitar', 'imagina-login'),
        $preview, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba
        il_help($help) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- il_help() ya escapa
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
        '<div class="imagina-control-group il-field" role="group" aria-label="%1$s"><span class="imagina-control-label">%1$s</span><div class="imagina-media-uploader">'
        . '<div class="imagina-media-preview">%7$s</div>'
        . '<input type="hidden" name="%2$s" value="%3$s">'
        . '<button type="button" class="imagina-upload-btn il-media-pick" data-kind="video"><span class="dashicons dashicons-video-alt3" aria-hidden="true"></span> <span class="il-media-action">%4$s</span></button> '
        . '<button type="button" class="imagina-upload-btn imagina-remove-btn il-media-remove"%5$s><span class="dashicons dashicons-trash" aria-hidden="true"></span> %6$s</button>'
        . '</div><p class="imagina-help">%8$s</p></div>',
        esc_html($label),
        esc_attr($key),
        esc_attr($id),
        esc_html($id ? __('Cambiar', 'imagina-login') : __('Subir', 'imagina-login')),
        $id ? '' : ' style="display:none"',
        esc_html__('Quitar', 'imagina-login'),
        $preview, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba
        esc_html__('MP4 o WebM. Mejor si dura 10-30 segundos y pesa menos de 10 MB.', 'imagina-login')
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
        $options_html, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba
        il_help($help) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- il_help() ya escapa
    );
}


/**
 * Color obligatorio. $contrast activa el aviso de legibilidad bajo el campo (ver js/admin.js).
 */
function il_field_color($key, $label, $contrast = false) {
    $value = il_get_all_options()[$key];
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-color-picker"><input type="color" name="%1$s" value="%2$s" class="imagina-color-input"><span class="imagina-color-info"><span class="imagina-color-label">%3$s</span><span class="imagina-color-value">%4$s</span></span></label>%5$s</div>',
        esc_attr($key),
        esc_attr(il_hex6($value)),
        esc_html($label),
        esc_html(strtoupper($value)),
        $contrast ? '<div class="il-contrast" data-il-contrast="' . esc_attr($key) . '"></div>' : ''
    );
}

/**
 * Color opcional: vacío = el de la plantilla
 */
function il_field_color_optional($key, $label, $fallback, $help = '', $contrast = false) {
    $value = il_get_all_options()[$key];
    printf(
        '<div class="imagina-control-group il-field il-optional-color"><div class="il-color-row"><label class="imagina-color-picker"><input type="color" value="%2$s" class="imagina-color-input" data-il-color-for="%1$s"><span class="imagina-color-info"><span class="imagina-color-label">%3$s</span><span class="imagina-color-value">%4$s</span></span></label>'
        . '<button type="button" class="il-icon-btn" data-il-color-clear="%1$s" aria-label="%5$s" title="%6$s"%7$s><span class="dashicons dashicons-undo" aria-hidden="true"></span></button></div>'
        . '<input type="hidden" name="%1$s" value="%8$s">%9$s%10$s</div>',
        esc_attr($key),
        esc_attr(il_hex6($value ? $value : $fallback)),
        esc_html($label),
        esc_html($value ? strtoupper($value) : __('De la plantilla', 'imagina-login')),
        /* translators: %s: color field name */
        esc_attr(sprintf(__('%s: volver al de la plantilla', 'imagina-login'), $label)),
        esc_attr__('Volver al de la plantilla', 'imagina-login'),
        $value ? '' : ' hidden',
        esc_attr($value),
        $contrast ? '<div class="il-contrast" data-il-contrast="' . esc_attr($key) . '"></div>' : '',
        il_help($help) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado en il_help()
    );
}

/**
 * Deslizador. $min_label: texto cuando está al mínimo (p. ej. "Auto").
 */
function il_field_range($key, $label, $min, $max, $step, $unit, $help = '', $min_label = '') {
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
        $min_label !== '' ? ' data-min-label="' . esc_attr($min_label) . '"' : '',
        esc_html(($min_label !== '' && (float) $value <= (float) $min) ? $min_label : $value . $unit),
        il_help($help) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado en il_help()
    );
}

/**
 * Capa de color sobre una imagen o un video: color + opacidad.
 * Antes había que escribir a mano un valor como "rgba(0,0,0,0.3)".
 */
function il_field_overlay($key, $label, $help) {
    $value = il_get_all_options()[$key];
    list($hex, $alpha) = il_parse_css_color($value);
    $percent = (int) round($alpha * 100);
    printf(
        '<div class="imagina-control-group il-field il-overlay" role="group" aria-label="%2$s"><span class="imagina-control-label">%2$s</span><div class="il-overlay-row"><input type="color" value="%3$s" class="imagina-color-input" aria-label="%4$s"><div class="imagina-slider-container"><input type="range" class="imagina-slider" min="0" max="95" step="5" value="%5$d" data-unit="%%" data-min-label="%6$s" aria-label="%7$s"><output class="imagina-slider-value">%8$s</output></div></div><input type="hidden" name="%1$s" value="%9$s">%10$s</div>',
        esc_attr($key),
        esc_html($label),
        esc_attr($hex),
        esc_attr__('Color de la capa', 'imagina-login'),
        (int) $percent,
        esc_attr__('Sin capa', 'imagina-login'),
        esc_attr__('Opacidad de la capa', 'imagina-login'),
        esc_html($percent ? $percent . '%' : __('Sin capa', 'imagina-login')),
        esc_attr($value),
        il_help($help) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado en il_help()
    );
}

/**
 * #abc → #aabbcc (el selector de color del navegador solo acepta 6 cifras)
 */
function il_hex6($hex) {
    return il_rgb_to_hex(il_hex_to_rgb($hex));
}

/**
 * Separar un color CSS guardado en [hex, opacidad 0-1]
 */
function il_parse_css_color($value) {
    $value = strtolower(trim((string) $value));
    if (preg_match('/^#([0-9a-f]{3,8})$/', $value, $m)) {
        $hex = $m[1];
        if (strlen($hex) < 6) {
            $hex = preg_replace('/(.)/', '$1$1', $hex);
        }
        return ['#' . substr($hex, 0, 6), strlen($hex) === 8 ? hexdec(substr($hex, 6, 2)) / 255 : 1];
    }
    if (preg_match('/^(rgb|hsl)a?\(([^)]*)\)$/', $value, $m)) {
        $parts = preg_split('/[\s,]+/', trim($m[2]));
        $number = array_map('floatval', $parts);
        if (count($number) >= 3) {
            $alpha = isset($parts[3]) ? (strpos($parts[3], '%') !== false ? $number[3] / 100 : $number[3]) : 1;
            $rgb = $m[1] === 'rgb' ? array_slice($number, 0, 3) : il_hsl_to_rgb($number[0], $number[1] / 100, $number[2] / 100);
            return [il_rgb_to_hex($rgb), max(0, min(1, $alpha))];
        }
    }
    return ['#000000', 0];
}

function il_hsl_to_rgb($h, $s, $l) {
    $f = function ($n) use ($h, $s, $l) {
        $k = fmod($n + $h / 30, 12);
        return 255 * ($l - $s * min($l, 1 - $l) * max(-1, min($k - 3, 9 - $k, 1)));
    };
    return [$f(0), $f(8), $f(4)];
}
