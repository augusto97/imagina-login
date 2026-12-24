<?php
/**
 * Utilidades de color y contraste (WCAG 2.x).
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Convertir un color hexadecimal (#abc o #aabbcc) en [r, g, b]
 */
function il_hex_to_rgb($hex) {
    $hex = ltrim((string) $hex, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
}

function il_rgb_to_hex($rgb) {
    return '#' . implode('', array_map(function ($c) {
        return str_pad(dechex((int) max(0, min(255, round($c)))), 2, '0', STR_PAD_LEFT);
    }, $rgb));
}

function il_rgba($hex, $alpha) {
    return sprintf('rgba(%d, %d, %d, %s)', ...array_merge(il_hex_to_rgb($hex), [rtrim(rtrim(number_format((float) $alpha, 2, '.', ''), '0'), '.')]));
}

/**
 * Mezclar dos colores: $amount = 0 devuelve $a; 1 devuelve $b
 */
function il_mix($a, $b, $amount) {
    $a = il_hex_to_rgb($a);
    $b = il_hex_to_rgb($b);
    return il_rgb_to_hex([
        $a[0] + ($b[0] - $a[0]) * $amount,
        $a[1] + ($b[1] - $a[1]) * $amount,
        $a[2] + ($b[2] - $a[2]) * $amount,
    ]);
}

/**
 * Ajustar el brillo de un color hexadecimal (-255 a 255)
 */
if (!function_exists('il_adjust_brightness')) {
    function il_adjust_brightness($hex, $steps) {
        $steps = max(-255, min(255, $steps));
        return il_rgb_to_hex(array_map(function ($c) use ($steps) {
            return $c + $steps;
        }, il_hex_to_rgb($hex)));
    }
}

function il_luminance($hex) {
    $c = array_map(function ($v) {
        $v /= 255;
        return $v <= 0.03928 ? $v / 12.92 : pow(($v + 0.055) / 1.055, 2.4);
    }, il_hex_to_rgb($hex));
    return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}

/**
 * Contraste entre dos colores (1 a 21). Para texto normal hace falta 4,5 o más.
 */
function il_contrast($a, $b) {
    $a = il_luminance($a);
    $b = il_luminance($b);
    return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
}

/**
 * Devolver $color, oscurecido o aclarado lo justo para que se lea sobre $background
 */
function il_readable($color, $background, $ratio = 4.5) {
    $target = il_contrast('#000000', $background) > il_contrast('#ffffff', $background) ? '#000000' : '#ffffff';
    for ($i = 0; $i <= 50; $i++) {
        $candidate = il_mix($color, $target, $i / 50);
        if (il_contrast($candidate, $background) >= $ratio) {
            return $candidate;
        }
    }
    return $target;
}

function il_is_dark($hex) {
    return il_contrast('#ffffff', $hex) > il_contrast('#000000', $hex);
}

/**
 * CSS de un degradado. Solo acepta colores hex válidos: el texto se imprime dentro de <style>.
 */
function il_generate_gradient_css($type, $direction, $color1, $color2) {
    $color1 = sanitize_hex_color($color1);
    $color2 = sanitize_hex_color($color2);
    if (!$color1 || !$color2) {
        return '';
    }
    if ($type === 'radial') {
        return "radial-gradient(circle, {$color1}, {$color2})";
    }
    $directions = ['horizontal' => 'to right', 'vertical' => 'to bottom', 'diagonal1' => '45deg', 'diagonal2' => '-45deg'];
    $css_direction = isset($directions[$direction]) ? $directions[$direction] : 'to bottom';
    return "linear-gradient({$css_direction}, {$color1}, {$color2})";
}
