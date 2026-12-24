<?php
/**
 * Página de login: estilos, textos, elementos visibles y mensajes.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Pantalla actual de wp-login.php ("login", "register", "lostpassword"…)
 */
function il_login_action() {
    $action = isset($_REQUEST['action']) && is_string($_REQUEST['action']) ? sanitize_key(wp_unslash($_REQUEST['action'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo se lee
    if ($action === 'retrievepassword') {
        return 'lostpassword';
    }
    if (isset($_GET['checkemail'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        return 'checkemail';
    }
    return $action === '' ? 'login' : $action;
}

/**
 * Estilos y script de la página de login
 */
function il_enqueue_login_assets() {
    $opts = il_get_all_options();

    // Dependencias de WordPress que otros plugins (2FA, seguridad) esperan en el login.
    // Se quita login.css (lo reemplaza el diseño del plugin) pero se mantienen los botones,
    // los iconos y el tooltip de "Recuérdame"; sin ellos esos elementos salían sin estilo.
    $core_deps = ['dashicons', 'buttons'];
    if (wp_style_is('wp-tooltip', 'registered')) {
        $core_deps[] = 'wp-tooltip';
    }
    wp_enqueue_style('imagina-login', IL_URL . 'css/login.css', $core_deps, IL_VERSION);
    wp_add_inline_style('imagina-login', il_generate_dynamic_styles($opts));

    // Un archivo aparte (no un <script> en la página) también funciona en sitios cuya política
    // de seguridad bloquea el código en línea. El login se ve y funciona aunque no se cargue.
    wp_enqueue_script('imagina-login', IL_URL . 'js/login.js', [], IL_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
}
add_action('login_enqueue_scripts', 'il_enqueue_login_assets', 10);

/**
 * Quitar los estilos de WordPress que reemplaza el diseño del plugin
 */
function il_dequeue_default_login_styles() {
    wp_dequeue_style('l10n');
    wp_dequeue_style('forms');
    wp_dequeue_style('login');
}
add_action('login_enqueue_scripts', 'il_dequeue_default_login_styles', 11);

/**
 * Clases del <body>: diseño, animaciones y elementos ocultos
 */
function il_login_body_class($classes) {
    $opts = il_get_all_options();
    $classes = array_merge($classes, il_template_classes($opts['il_login_template']));

    // La animación de entrada no se repite cuando la página vuelve con un error
    $is_post = isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
    if ($opts['il_enable_transitions'] && !$is_post) {
        $classes[] = 'has-transitions';
    }
    if ($opts['il_hide_remember']) {
        $classes[] = 'il-hide-remember';
    }
    if ($opts['il_dark_mode'] !== 'off') {
        $classes[] = $opts['il_dark_mode'] === 'auto' ? 'il-dark-auto' : 'il-dark';
    }
    return $classes;
}
add_filter('login_body_class', 'il_login_body_class');

/**
 * Datos para js/login.js, en un atributo (no en un <script>)
 */
function il_print_login_config() {
    $opts = il_get_all_options();
    $config = [
        'placeholders' => array_filter([
            'user_login' => $opts['il_placeholder_username'],
            'user_pass'  => $opts['il_placeholder_password'],
        ]),
        'background' => il_background_config($opts, il_background($opts)),
    ];
    if ($config['background']) {
        $config['i18n'] = [
            'pause' => __('Pausar el fondo en movimiento', 'imagina-login'),
            'play'  => __('Reproducir el fondo en movimiento', 'imagina-login'),
        ];
    }
    printf('<div id="il-config" hidden data-config="%s"></div>', esc_attr(wp_json_encode(array_filter($config))));
}
add_action('login_footer', 'il_print_login_config', 5);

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

function il_login_logo_title() {
    return get_bloginfo('name');
}
add_filter('login_headertext', 'il_login_logo_title');

/**
 * Cambiar el texto de un enlace HTML sin tocar su destino
 */
function il_replace_link_text($html, $text) {
    if ($text === '') {
        return $html;
    }
    return preg_replace_callback('~(<a\b[^>]*>).*?(</a>)~s', function ($m) use ($text) {
        return $m[1] . esc_html($text) . $m[2];
    }, $html, 1);
}

/**
 * Textos, elementos visibles y mensajes. Solo se activa en wp-login.php.
 */
function il_apply_login_customizations() {
    $opts = il_get_all_options();
    $action = il_login_action();

    // Textos de WordPress (dominio "default"): así no se tocan los de plugins de 2FA u otros
    // que usan palabras iguales como "Password".
    $texts = [];
    if ($action === 'login') {
        $texts = [
            'Username or Email Address' => $opts['il_text_username'],
            'Password'                  => $opts['il_text_password'],
            'Log In'                    => $opts['il_text_button'],
            'Remember Me'               => $opts['il_text_remember'],
        ];
    } elseif ($action === 'lostpassword') {
        $texts = [
            'Username or Email Address' => $opts['il_text_username'],
            'Get New Password'          => $opts['il_text_lost_button'],
        ];
    } elseif ($action === 'register') {
        $texts = ['Register' => $opts['il_text_register_button']];
    }
    $texts = array_filter($texts);
    if ($texts) {
        add_filter('gettext', function ($translation, $text, $domain) use ($texts) {
            return ('default' === $domain && isset($texts[$text])) ? $texts[$text] : $translation;
        }, 20, 3);
    }

    // Mensajes propios: bienvenida en el login; en las otras pantallas sustituye al de WordPress
    add_filter('login_message', function ($message) use ($opts, $action) {
        if ($action === 'login' && $opts['il_login_message']) {
            return $message . '<div class="message il-welcome-message">' . wp_kses_post($opts['il_login_message']) . '</div>';
        }
        $own = ['lostpassword' => $opts['il_lost_message'], 'register' => $opts['il_register_message']];
        if (empty($own[$action])) {
            return $message;
        }
        $core = $action === 'register'
            ? __('Register For This Site') // phpcs:ignore WordPress.WP.I18n.MissingArgDomain -- texto de WordPress
            : __('Please enter your username or email address. You will receive an email message with instructions on how to reset your password.'); // phpcs:ignore WordPress.WP.I18n.MissingArgDomain
        $own_html = wp_kses_post($own[$action]);
        if (strpos($message, $core) !== false) {
            return str_replace($core, $own_html, $message);
        }
        return $message . '<div class="notice notice-info message"><p>' . $own_html . '</p></div>';
    });

    // Enlaces: textos propios y elementos ocultos
    add_filter('register', function ($link) use ($opts) {
        return il_replace_link_text($link, $opts['il_text_register_link']);
    });
    add_filter('lost_password_html_link', function ($link) use ($opts) {
        return $opts['il_hide_lostpassword'] ? '' : il_replace_link_text($link, $opts['il_text_lost_link']);
    });
    add_filter('login_site_html_link', function ($link) use ($opts) {
        return $opts['il_hide_backtoblog'] ? '' : il_replace_link_text($link, $opts['il_text_back_link']);
    });
    if ($opts['il_hide_lostpassword'] && $action === 'login') {
        add_filter('login_link_separator', '__return_empty_string'); // Quedaría suelto
    }

    // Pie: enlace de privacidad y enlace de ayuda
    add_filter('the_privacy_policy_link', function ($link) use ($opts) {
        if ($opts['il_hide_privacy']) {
            $link = '';
        }
        if ($opts['il_help_text'] !== '' && $opts['il_help_url'] !== '') {
            $link = sprintf('<a class="il-help-link" href="%s">%s</a>', esc_url($opts['il_help_url'], ['http', 'https', 'mailto', 'tel']), esc_html($opts['il_help_text'])) . $link;
        }
        return $link;
    });

    if ($opts['il_generic_errors']) {
        add_filter('wp_login_errors', 'il_generic_login_errors');
        add_filter('lostpassword_errors', 'il_generic_lostpassword', 99, 2);
    }
    if ($opts['il_disable_shake']) {
        add_filter('shake_error_codes', '__return_empty_array');
    }
    if ($opts['il_disable_autofocus']) {
        add_filter('enable_login_autofocus', '__return_false');
    }
}
add_action('login_init', 'il_apply_login_customizations');

/**
 * Error genérico: no revela si el usuario existe (evita que se averigüen nombres de usuario).
 * Solo reemplaza los errores de usuario/contraseña; los de 2FA u otros plugins se mantienen.
 */
function il_generic_login_errors($errors) {
    if (!is_wp_error($errors)) {
        return $errors;
    }
    $opts = il_get_all_options();

    // Después de pedir una contraseña nueva: mismo aviso exista o no la cuenta
    if (il_login_action() === 'checkemail' && in_array('confirm', $errors->get_error_codes(), true)) {
        $errors->remove('confirm');
        $errors->add('confirm', esc_html__('Si existe una cuenta con esos datos, recibirás un correo con las instrucciones para cambiar la contraseña.', 'imagina-login'), 'message');
        return $errors;
    }

    $codes = ['invalid_username', 'incorrect_password', 'invalid_email'];
    if (!array_intersect($errors->get_error_codes(), $codes)) {
        return $errors;
    }
    $message = $opts['il_error_message'] ? $opts['il_error_message'] : __('Usuario o contraseña incorrectos.', 'imagina-login');
    $generic = new WP_Error();
    foreach ($errors->get_error_codes() as $code) {
        if (!in_array($code, $codes, true)) {
            foreach ($errors->get_error_messages($code) as $m) {
                $generic->add($code, $m, $errors->get_error_data($code));
            }
        }
    }
    $generic->add('il_generic_error', '<strong>' . esc_html__('Error:', 'imagina-login') . '</strong> ' . esc_html($message));
    return $generic;
}

// El error genérico también sacude el formulario, como los de WordPress a los que reemplaza
add_filter('shake_error_codes', function ($codes) {
    $codes[] = 'il_generic_error';
    return $codes;
}, 5);

/**
 * "¿Olvidaste tu contraseña?" con una cuenta que no existe: misma respuesta que si existiera.
 * WordPress decía "no hay ninguna cuenta con ese usuario o correo", lo que anulaba el error genérico.
 */
function il_generic_lostpassword($errors, $user_data) {
    if ($user_data || !is_wp_error($errors) || !in_array(il_login_action(), ['lostpassword'], true)) {
        return $errors;
    }
    // Campo vacío o errores de otros plugins (captcha…): se muestran
    if (array_diff($errors->get_error_codes(), ['invalid_email', 'invalidcombo'])) {
        return $errors;
    }
    $redirect = isset($_REQUEST['redirect_to']) && is_string($_REQUEST['redirect_to']) ? esc_url_raw(wp_unslash($_REQUEST['redirect_to'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- mismo criterio que WordPress
    wp_safe_redirect($redirect ? $redirect : 'wp-login.php?checkemail=confirm');
    exit;
}
