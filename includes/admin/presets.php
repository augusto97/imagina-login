<?php
/**
 * Diseños rápidos.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Diseños completos de un clic: diseño + fondo + colores + tipografía.
 * No tocan el logo ni los textos del usuario.
 */
function il_presets() {
    $gradient = function ($type, $dir, $c1, $c2) {
        return ['il_body_bg_type' => 'gradient', 'il_body_gradient_type' => $type, 'il_body_gradient_direction' => $dir, 'il_body_gradient_color1' => $c1, 'il_body_gradient_color2' => $c2];
    };
    $colors = function ($label, $button, $hover, $link) {
        return [
            'il_use_custom_colors' => true, 'il_label_color' => $label, 'il_button_color' => $button, 'il_button_hover_color' => $hover, 'il_button_text_color' => '#ffffff', 'il_link_color' => $link,
            // Los demás colores vuelven a ser los de la plantilla
            'il_card_color' => '', 'il_field_bg_color' => '', 'il_field_border_color' => '', 'il_field_text_color' => '',
        ];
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
                + $gradient('linear', 'diagonal2', '#f97316', '#db2777') + $colors('#c2410c', '#c2410c', '#9a3412', '#c2410c'),
        ],
    ];
}
