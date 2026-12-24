<?php
/**
 * Pruebas de las funciones del plugin. No cambian nada en el sitio.
 *
 *   wp eval-file wp-content/plugins/imagina-login/tests/run.php
 */
if (!defined('ABSPATH')) {
    exit;
}
require_once IL_DIR . 'includes/admin/presets.php';

$failed = 0;
$total = 0;
$same = function ($expected, $actual, $name) use (&$failed, &$total) {
    $total++;
    if ($expected !== $actual) {
        $failed++;
        echo "FALLA  $name\n  esperado: " . var_export($expected, true) . "\n  obtenido: " . var_export($actual, true) . "\n";
    }
};
$schema = il_option_schema();
$clean = function ($key, $value) use ($schema) {
    return il_sanitize_value($schema[$key][1], $value, $schema[$key][0]);
};

// ===== Limpieza de ajustes =====
$same('#aabbcc', $clean('il_button_color', '#aabbcc'), 'color válido');
$same($schema['il_button_color'][0], $clean('il_button_color', 'red;}</style>'), 'color no válido → por defecto');
$same('', $clean('il_card_color', 'x'), 'color opcional no válido → vacío');
$same('rgba(0, 0, 0, 0.4)', $clean('il_video_overlay_color', 'rgba(0, 0, 0, 0.4)'), 'capa rgba');
$same($schema['il_video_overlay_color'][0], $clean('il_video_overlay_color', 'url(x)'), 'capa no válida');
$same('1000', $clean('il_form_width', '99999'), 'número fuera de rango');
$same($schema['il_login_template'][0], $clean('il_login_template', '../../x'), 'plantilla desconocida');
$same('5,7', $clean('il_body_slides', '5,x,7,5'), 'lista de imágenes');
$same($schema['il_button_color'][0], $clean('il_button_color', ['a']), 'lista donde va un texto');
foreach ($schema as $key => list($default, $type)) {
    $same($default, il_sanitize_value($type, $default, $default), "el valor por defecto de $key es válido");
}

// ===== CSS propio =====
foreach (['.a::before { content: "\2192"; }', '.md\:flex { color: red; }', '@media (width <= 600px) { .a { color: red; } }', 'html { scroll-behavior: smooth; }', '.a > .b { color: red; }'] as $css) {
    $same($css, il_sanitize_css($css), 'CSS intacto: ' . $css);
}
foreach (['</style><script>alert(1)</script>', '@import url(x)', '@imp@importort url(x)', '@\69mport url(x)', 'a{background:url(javascript:x)}', '< / style >'] as $css) {
    $same(0, preg_match('#<\s*/?\s*(style|script)|@import|@\\\\69|javascript\s*:#i', il_sanitize_css($css)), 'CSS peligroso: ' . $css);
}

// ===== Enlaces y redirecciones =====
$same('mailto:a@b.co', il_sanitize_link('a@b.co'), 'ayuda: correo');
$same('tel:+573001234567', il_sanitize_link('+57 300 123-4567'), 'ayuda: teléfono');
$same('/contacto/', il_sanitize_link('/contacto/'), 'ayuda: ruta');
$same('', il_sanitize_link('javascript:alert(1)'), 'ayuda: código');
$targets = ['mi-cuenta' => '/mi-cuenta', '/mi-cuenta/' => '/mi-cuenta/', 'ejemplo.com/x' => 'https://ejemplo.com/x', '//ejemplo.com' => 'https://ejemplo.com', 'javascript:alert(1)' => '', 'wp-login.php' => '', '' => ''];
foreach ($targets as $in => $out) {
    $same($out, il_sanitize_target($in), "destino: $in");
}
$user = function ($role) {
    $user = new WP_User();
    $user->ID = PHP_INT_MAX; // no existe en la base de datos
    $user->data = (object) ['ID' => PHP_INT_MAX];
    $user->roles = [$role];
    $user->allcaps = $role === 'administrator' ? ['manage_options' => true] : ['read' => true];
    return $user;
};
$map = ['editor' => '/e/', '*' => '/otros/'];
$same('/e/', il_role_target($map, $user('editor')), 'regla del rol');
$same('/otros/', il_role_target($map, $user('subscriber')), 'resto de roles');
if (!is_multisite()) {
    $same('', il_role_target($map, $user('administrator')), 'el resto de roles no afecta a administradores');
}

// ===== Videos =====
$videos = [
    'https://www.youtube.com/watch?v=dQw4w9WgXcQ' => 'youtube', 'https://youtu.be/dQw4w9WgXcQ?t=3' => 'youtube', 'https://www.youtube.com/shorts/dQw4w9WgXcQ' => 'youtube',
    'https://vimeo.com/76979871' => 'vimeo', 'https://vimeo.com/76979871/abc123' => 'vimeo', 'https://ejemplo.com/v.mp4?x=1' => 'file', 'https://ejemplo.com/pagina' => null, '' => null,
];
foreach ($videos as $url => $type) {
    $info = il_parse_video_url($url);
    $same($type, $info ? $info['type'] : null, "video: $url");
}

// ===== Contraste =====
$same(21.0, round(il_contrast('#000000', '#ffffff'), 1), 'contraste máximo');
foreach (['#ffd000', '#009bde', '#ffffff', '#000000', '#7f7f7f'] as $color) {
    foreach (['#ffffff', '#101820', '#009bde'] as $background) {
        $same(true, il_contrast(il_readable($color, $background), $background) >= 4.5, "se lee $color sobre $background");
    }
}
foreach (['il_button_color' => '#ffffff', 'il_button_hover_color' => '#ffffff', 'il_label_color' => '#ffffff', 'il_link_color' => '#f8f9fa'] as $key => $other) {
    $same(true, il_contrast($schema[$key][0], $other) >= 4.5, "el color por defecto de $key se lee");
}
foreach (il_presets() as $name => $preset) {
    foreach ($preset['settings'] as $key => $value) {
        $same((string) $value, (string) $clean($key, $value), "diseño rápido $name: $key es válido");
    }
    $s = $preset['settings'];
    $same(true, il_contrast($s['il_button_text_color'], $s['il_button_color']) >= 4.5, "diseño rápido $name: el botón se lee");
    $same(true, il_contrast($s['il_button_text_color'], $s['il_button_hover_color']) >= 4.5, "diseño rápido $name: el botón se lee al pasar el cursor");
}

echo $failed ? "\n$failed de $total pruebas fallaron\n" : "$total pruebas correctas\n";
if ($failed) {
    exit(1);
}
