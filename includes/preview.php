<?php
/**
 * Vista previa del login con los ajustes sin guardar.
 */

if (!defined('ABSPATH')) {
    exit;
}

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

    // WordPress rellena el campo de usuario con el del administrador conectado: un visitante lo ve vacío
    $GLOBALS['user_login'] = '';

    // Dentro del panel, el login de muestra no debe quitarle el foco a lo que se está editando
    if (!empty($_GET['il_live'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- verificado en il_is_preview()
        add_filter('enable_login_autofocus', '__return_false');
    }

    nocache_headers();

    // Es solo una vista previa: no enviar formularios ni salir de la página
    add_action('login_footer', function () {
        wp_print_inline_script_tag('
            document.addEventListener("submit", function (e) { e.preventDefault(); }, true);
            document.addEventListener("click", function (e) { if (e.target.closest("a")) { e.preventDefault(); } }, true);
        ');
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
    // Cada valor se limpia abajo según su tipo (il_sanitize_value)
    $raw = isset($_POST['settings']) && is_array($_POST['settings']) ? wp_unslash($_POST['settings']) : []; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    $data = [];
    foreach (il_option_schema() as $key => list($default, $type)) {
        if ($type === 'role_urls') {
            continue; // No se ven en la vista previa
        }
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
