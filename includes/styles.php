<?php
/**
 * Estilos de la página de login que dependen de los ajustes.
 * css/login.css define todo con variables; aquí solo se calculan sus valores.
 */

if (!defined('ABSPATH')) {
    exit;
}

function il_css_url($url) {
    return "url('" . str_replace(["'", '\\', '(', ')'], ['%27', '%5C', '%28', '%29'], esc_url_raw($url)) . "')";
}

/**
 * Regla CSS a partir de "propiedad => valor". Los valores ya llegan limpios (il_sanitize_value).
 */
function il_css_rule($selector, $declarations) {
    $css = '';
    foreach ($declarations as $property => $value) {
        if ($value !== '' && $value !== null) {
            $css .= $property . ': ' . $value . '; ';
        }
    }
    return $css === '' ? '' : $selector . ' { ' . $css . "}\n";
}

/**
 * Familia de cada diseño, como clases del <body>
 */
function il_template_classes($template) {
    $families = [
        'classic'           => ['il-columns'],
        'split'             => ['il-columns'],
        'sidebar'           => ['il-sidebar'],
        'sidebar-left'      => ['il-sidebar', 'il-side-left'],
        'sidebar-half'      => ['il-sidebar', 'il-half'],
        'sidebar-half-left' => ['il-sidebar', 'il-half', 'il-side-left'],
        'fullscreen'        => ['il-overlay'],
        'glass'             => ['il-overlay'],
        'boxed'             => [],
    ];
    return array_merge(['template-' . $template], isset($families[$template]) ? $families[$template] : []);
}

/**
 * Color principal del tema activo (el que se usa mientras no haya colores propios)
 */
function il_theme_primary() {
    $color = il_with_source(function () {
        return get_theme_mod('primary_color', '');
    });
    $color = is_string($color) ? sanitize_hex_color($color) : '';
    return $color ? $color : '#009bde';
}

/**
 * Colores del formulario. Los que el usuario no eligió se calculan para que el texto
 * siempre se lea (contraste de 4,5 o más); los que eligió se respetan tal cual.
 */
function il_palette($opts, $dark = false) {
    $auto_card = $opts['il_card_color'] === '';
    $card = $auto_card ? '#ffffff' : $opts['il_card_color'];
    if ($dark && !il_is_dark($card)) {
        $card = '#1c1d22';
        $auto_card = false;
    }
    $is_dark = il_is_dark($card);
    $toward = $is_dark ? '#ffffff' : '#000000';
    $footer = $auto_card ? '#f8f9fa' : il_mix($card, $toward, 0.04);
    $line = $auto_card ? '#e9ecef' : il_mix($card, $toward, 0.12);

    $custom = $opts['il_use_custom_colors'];
    $primary = il_theme_primary();

    // Etiquetas y enlaces
    $label = $custom ? $opts['il_label_color'] : $primary;
    $link = $custom ? $opts['il_link_color'] : $primary;
    if (!$custom || $dark) {
        $label = il_readable($label, $card);
        $link = il_readable($link, $footer);
    }

    // Botón: un color muy claro (p. ej. amarillo) se mantiene y lleva el texto oscuro
    if ($custom) {
        $button = $opts['il_button_color'];
        $button_hover = $opts['il_button_hover_color'];
        $button_text = $opts['il_button_text_color'];
    } else {
        $light = il_contrast('#ffffff', $primary) < 2.2;
        $button = $light ? $primary : il_readable($primary, '#ffffff');
        $button_hover = il_adjust_brightness($button, -30);
        $button_text = $light ? '#1d2327' : '#ffffff';
    }

    $vars = [
        '--primary-color'      => $label,
        '--button-color'       => $button,
        '--button-hover-color' => $button_hover,
        '--link-color'         => $link,
        '--il-button-text'     => $button_text,
        '--il-focus'           => il_readable($label, $card, 3),
        '--il-focus-soft'      => il_rgba($label, 0.25),
    ];
    // Sin fondo propio, la etiqueta es blanca: el borde del campo activo usa el color del botón
    $overlay = in_array('il-overlay', il_template_classes($opts['il_login_template']), true);
    $field_focus = $overlay ? $button : $label;

    if (!$auto_card) {
        $vars += [
            '--il-card-bg'     => $card,
            '--il-text'        => $is_dark ? '#e6e7ea' : il_readable('#5f6368', $card),
            '--il-muted'       => il_readable($is_dark ? '#a5a9b1' : '#5c636a', $footer),
            '--il-line'        => $line,
            '--il-footer-bg'   => $footer,
            '--il-footer-line' => $line,
            '--il-focus-halo'  => $card,
        ];
        // El gris claro por defecto del área del logo acompaña a la tarjeta
        if ($opts['il_logo_bg_type'] === 'color' && in_array(strtolower($opts['il_logo_bg_color']), $is_dark ? ['#f9f9f9', '#f8f9fa', '#ffffff', '#fff'] : ['#f9f9f9'], true)) {
            $vars['--logo-background-fallback'] = $footer;
        }
    }

    // Campos
    $field = $opts['il_field_bg_color'];
    if ($dark && $field !== '' && !il_is_dark($field)) {
        $field = '';
    }
    $field_auto = $field === '';
    if ($field_auto && $is_dark) {
        $field = il_mix($card, '#ffffff', 0.05);
    }
    if ($field !== '') {
        $field_dark = il_is_dark($field);
        $vars['--il-field-bg'] = $field;
        $vars['--il-field-text'] = $field_dark ? '#e6e7ea' : '#333333';
        if ($field_dark || !$field_auto) {
            $vars['--il-field-border'] = il_mix($field, $field_dark ? '#ffffff' : '#000000', 0.12);
        }
    }
    if (!$dark || ($opts['il_field_bg_color'] !== '' && !$field_auto)) {
        if ($opts['il_field_text_color'] !== '') {
            $vars['--il-field-text'] = $opts['il_field_text_color'];
        }
    }
    if ($opts['il_field_border_color'] !== '' && !$dark) {
        $vars['--il-field-border'] = $opts['il_field_border_color'];
    }

    $vars['--il-field-focus'] = il_readable($field_focus, $field !== '' ? $field : '#ffffff', 3);

    if ($is_dark) {
        $vars += [
            'color-scheme'    => 'dark', // casillas y listas del navegador
            '--il-info-bg'    => '#10324a',
            '--il-info-text'  => '#cfe8ff',
            '--il-error-bg'   => '#4a1d22',
            '--il-error-text' => '#ffd7dc',
        ];
    }
    return $vars;
}

/**
 * Pantalla completa y Cristal: el texto va sobre el fondo de la página. Elige texto blanco u
 * oscuro y, si hace falta, una capa negra translúcida mínima para que se lea.
 */
function il_overlay_vars($opts, $bg, $dark = false) {
    $glass = $opts['il_login_template'] === 'glass';

    if ($glass && $dark) {
        return ['--il-card-bg' => 'rgba(20, 22, 28, 0.62)', '--il-card-border' => '1px solid rgba(255, 255, 255, 0.12)'];
    }
    if ($glass && $opts['il_card_color'] !== '') {
        return il_overlay_scheme(il_is_dark($opts['il_card_color'])) + ['--il-card-bg' => il_rgba($opts['il_card_color'], 0.82)];
    }
    if ($bg['type'] !== 'color' && $bg['type'] !== 'gradient') {
        return []; // Sobre una foto o un video no se puede calcular: texto blanco con sombra
    }

    $stops = $bg['type'] === 'gradient' ? [$opts['il_body_gradient_color1'], $opts['il_body_gradient_color2']] : [$opts['il_body_bg_color']];
    // Peor contraste del texto entre los colores del fondo, con una capa encima ($layer, $alpha)
    $worst = function ($text, $layer, $alpha) use ($stops) {
        return min(array_map(function ($c) use ($text, $layer, $alpha) {
            return il_contrast($text, il_mix($c, $layer, $alpha));
        }, $stops));
    };
    if ($worst('#ffffff', '#ffffff', $glass ? 0.15 : 0) >= 4.5) {
        return []; // Con el fondo tal cual ya se lee
    }
    $scrim = 0.02;
    while ($scrim < 0.9 && $worst('#ffffff', '#000000', $scrim) < 4.5) {
        $scrim += 0.02;
    }
    if (!$dark && $scrim > 0.45 && $worst('#1d2327', '#ffffff', $glass ? 0.15 : 0) >= 4.5) {
        return il_overlay_scheme(false);
    }
    return ['--il-card-bg' => il_rgba('#000000', $scrim)];
}

function il_overlay_scheme($white_text) {
    if ($white_text) {
        return [];
    }
    return [
        '--il-page-text'    => '#1d2327',
        '--il-page-shadow'  => 'none',
        '--il-line'         => 'rgba(0, 0, 0, 0.15)',
        '--il-logo-line'    => '1px solid rgba(0, 0, 0, 0.1)',
        '--il-footer-bg'    => 'rgba(255, 255, 255, 0.25)',
        '--il-footer-line'  => 'rgba(0, 0, 0, 0.1)',
        '--il-field-border' => 'rgba(0, 0, 0, 0.25)',
        '--il-button-shadow' => '0 2px 6px rgba(0, 0, 0, 0.15)',
        '--il-focus'        => '#1d2327',
        '--il-focus-halo'   => 'rgba(255, 255, 255, 0.85)',
    ];
}

/**
 * Variables de color de una variante (clara u oscura), según el diseño
 */
function il_color_vars($opts, $bg, $dark = false) {
    $vars = il_palette($opts, $dark);
    if (!in_array('il-overlay', il_template_classes($opts['il_login_template']), true)) {
        return $vars;
    }
    // En estos diseños el formulario no tiene fondo propio: solo valen los colores del botón y los campos
    $user_fields = array_filter([
        '--il-field-bg'     => $opts['il_field_bg_color'],
        '--il-field-text'   => $opts['il_field_text_color'],
        '--il-field-border' => $opts['il_field_border_color'],
    ]);
    $keep = ['--primary-color', '--button-color', '--button-hover-color', '--link-color', '--il-button-text', '--il-field-focus'];
    if ($user_fields || $dark) {
        $keep = array_merge($keep, ['color-scheme', '--il-field-bg', '--il-field-text', '--il-field-border']);
    }
    return array_merge(array_intersect_key($vars, array_flip($keep)), il_overlay_vars($opts, $bg, $dark), $dark ? [] : $user_fields);
}

/**
 * Logo: el propio, el del tema o el icono del sitio
 */
function il_logo_url($opts) {
    return il_with_source(function () use ($opts) {
        $ids = [$opts['il_custom_logo'], get_theme_mod('custom_logo')];
        foreach ($ids as $id) {
            $url = $id ? il_image_url($id, $opts['il_logo_max_size'] * 2, $opts['il_logo_height'] * 2, 'contain') : '';
            if ($url) {
                return $url;
            }
        }
        return get_site_icon_url();
    });
}

/**
 * Color de fondo del área del logo, para calcular el contraste del nombre del sitio
 */
function il_logo_background_vars($opts) {
    switch ($opts['il_logo_bg_type']) {
        case 'gradient':
            return ['--logo-background-fallback' => il_generate_gradient_css($opts['il_logo_gradient_type'], $opts['il_logo_gradient_direction'], $opts['il_logo_gradient_color1'], $opts['il_logo_gradient_color2'])];
        case 'image':
            $url = il_with_source(function () use ($opts) {
                return il_image_url($opts['il_logo_background_image'], 1100, 1000);
            });
            if (!$url) {
                return [];
            }
            return [
                '--logo-background-fallback' => il_css_url($url),
                '--logo-overlay' => $opts['il_logo_overlay_color'] !== 'transparent' ? $opts['il_logo_overlay_color'] : '',
            ];
    }
    return ['--logo-background-fallback' => $opts['il_logo_bg_color']];
}

/**
 * Todo el CSS que depende de los ajustes
 */
function il_generate_dynamic_styles($opts = null) {
    $opts = $opts ? $opts : il_get_all_options();
    $bg = il_background($opts);
    $classes = il_template_classes($opts['il_login_template']);
    // Tres clases: gana a los valores de cada diseño, incluidos los de tableta y móvil
    $root = 'body.login.login.login';

    $css = il_background_css($opts, $bg);
    $css .= il_css_rule(':root', il_logo_background_vars($opts) + [
        '--fallback-font'       => "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen-Sans, Ubuntu, Cantarell, 'Helvetica Neue', sans-serif",
        '--svg-eye-visible'     => "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z'/%3E%3Ccircle cx='12' cy='12' r='3'/%3E%3C/svg%3E\")",
        '--svg-eye-hidden'      => "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24'/%3E%3Cline x1='1' y1='1' x2='23' y2='23'/%3E%3C/svg%3E\")",
        '--transition-duration' => $opts['il_transition_duration'] . 's',
    ]);

    $vars = il_color_vars($opts, $bg);

    // La caja centrada lleva un sombreado suave en el área del logo mientras tenga el gris por defecto
    if ($opts['il_login_template'] === 'boxed' && $opts['il_logo_bg_type'] === 'color' && strtolower($opts['il_logo_bg_color']) === '#f9f9f9' && !isset($vars['--logo-background-fallback'])) {
        $vars['--logo-overlay'] = 'linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.1) 100%)';
    }

    // Logo
    $logo = il_logo_url($opts);
    $vars['--logo-url'] = $logo ? il_css_url($logo) : 'none';
    $vars['--il-logo-width'] = (int) $opts['il_logo_max_size'] . 'px';
    $vars['--il-logo-height'] = (int) $opts['il_logo_height'] . 'px';
    if ($opts['il_logo_area_border_color'] !== '') {
        $vars['--il-logo-line'] = '1px solid ' . $opts['il_logo_area_border_color'];
    }

    // Esquinas
    $corners = ['square' => '0', 'soft' => '6px', 'round' => '14px', 'pill' => '999px'];
    $card_corners = ['square' => '0', 'soft' => '8px', 'round' => '24px'];
    if (isset($corners[$opts['il_field_corners']])) {
        $vars['--il-field-radius'] = $corners[$opts['il_field_corners']];
    }
    if (isset($corners[$opts['il_button_corners']])) {
        $vars['--il-button-radius'] = $corners[$opts['il_button_corners']];
    }
    if (isset($card_corners[$opts['il_card_corners']]) && !array_intersect(['il-sidebar', 'template-fullscreen'], $classes)) {
        $vars['--il-card-radius'] = $card_corners[$opts['il_card_corners']];
    }

    // Animaciones de entrada
    if ($opts['il_enable_transitions']) {
        $names = ['fade' => 'il-fade', 'slidedown' => 'il-slide', 'zoom' => 'il-zoom'];
        $name = $names[$opts['il_transition_type']];
        $vars += [
            '--il-logo-anim'  => $name . '-logo',
            '--il-form-anim'  => $name . '-form',
            '--logo-duration' => $opts['il_logo_transition_duration'] . 's',
            '--logo-delay'    => $opts['il_logo_transition_delay'] . 's',
            '--form-duration' => $opts['il_form_transition_duration'] . 's',
            '--form-delay'    => $opts['il_form_transition_delay'] . 's',
        ];
    }
    $css .= il_css_rule($root, $vars);

    // Ancho: en móvil el formulario siempre ocupa el ancho disponible
    if ((int) $opts['il_form_width'] > 300) {
        $width = (int) $opts['il_form_width'];
        if (in_array('il-columns', $classes, true)) {
            $width = max(600, $width); // Dos columnas no caben en menos
        }
        $target = array_intersect(['il-half', 'template-fullscreen'], $classes) ? '--il-form-max' : '--il-card-width';
        $css .= '@media (min-width: 769px) { ' . il_css_rule($root, [$target => $width . 'px']) . '}';
    }

    // Espacio alrededor del logo
    if ((int) $opts['il_logo_area_height'] > 0) {
        $pad = (int) $opts['il_logo_area_height'] . 'px';
        $css .= il_css_rule($root . ' div#login > h1', ['padding-top' => $pad, 'padding-bottom' => $pad, 'min-height' => '0']);
    }

    // Sin logo se muestra el nombre del sitio
    if (!$logo) {
        $css .= il_css_rule($root . ' div#login > h1 a', [
            'width'       => 'auto',
            'height'      => 'auto',
            'color'       => in_array('il-overlay', $classes, true) ? 'var(--il-page-text, #fff)' : il_site_name_color($opts, $vars),
            'font-size'   => '24px',
            'font-weight' => 'bold',
            'line-height' => '1.25',
            'text-align'  => 'center',
            'text-indent' => '0',
            'padding'     => '20px',
        ]);
    }

    // Modo oscuro: "always" siempre; "auto" si el sistema del visitante está en modo oscuro
    if ($opts['il_dark_mode'] !== 'off') {
        $dark = il_color_vars($opts, $bg, true);
        if (isset($vars['--logo-overlay'])) {
            $dark['--logo-overlay'] = 'transparent';
        }
        $dark_logo = $opts['il_custom_logo_dark'] ? il_with_source(function () use ($opts) {
            return il_image_url($opts['il_custom_logo_dark'], $opts['il_logo_max_size'] * 2, $opts['il_logo_height'] * 2, 'contain');
        }) : '';
        if ($dark_logo) {
            $dark['--logo-url'] = il_css_url($dark_logo);
        }
        $rules = il_css_rule($root, $dark);
        if (!$logo && !in_array('il-overlay', $classes, true)) {
            $rules .= il_css_rule($root . ' div#login > h1 a', ['color' => il_site_name_color($opts, $dark)]);
        }
        $css .= $opts['il_dark_mode'] === 'always' ? $rules : '@media (prefers-color-scheme: dark) { ' . $rules . '}';
    }

    $css .= il_font_css($opts);

    // El CSS del usuario va al final para que siempre tenga prioridad
    if ($opts['il_custom_css'] !== '') {
        // "</" nunca debe aparecer dentro de <style>
        $css .= "\n/* CSS personalizado */\n" . str_replace('</', '<\/', $opts['il_custom_css']);
    }
    return $css;
}

/**
 * Color del nombre del sitio (cuando no hay logo) legible sobre el área del logo
 */
function il_site_name_color($opts, $vars) {
    if ($opts['il_logo_bg_type'] === 'image') {
        return $vars['--primary-color'];
    }
    $background = $opts['il_logo_bg_type'] === 'gradient' ? $opts['il_logo_gradient_color1'] : $opts['il_logo_bg_color'];
    if (isset($vars['--logo-background-fallback'])) {
        $background = $vars['--logo-background-fallback'];
    }
    return il_readable($vars['--primary-color'], $background);
}
