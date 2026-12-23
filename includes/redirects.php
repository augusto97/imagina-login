<?php
/**
 * Redirección por rol al entrar y al salir.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Dirección completa de un destino guardado ("/mi-cuenta/" o "https://…")
 */
function il_redirect_url($target) {
    return strpos($target, '/') === 0 ? home_url($target) : $target;
}

/**
 * Destino configurado para un usuario, o '' si no hay.
 * "Resto de roles" (*) no se aplica a los administradores: un error ahí los dejaría sin escritorio.
 */
function il_role_target($map, $user) {
    if (!$map || !($user instanceof WP_User) || !$user->exists()) {
        return '';
    }
    foreach ((array) $user->roles as $role) {
        if (!empty($map[$role])) {
            return $map[$role];
        }
    }
    return !empty($map['*']) && !$user->has_cap('manage_options') ? $map['*'] : '';
}

/**
 * Permitir el dominio de un destino externo escrito por el administrador en los ajustes
 */
function il_allow_redirect_host($url) {
    $host = wp_parse_url($url, PHP_URL_HOST);
    if ($host) {
        add_filter('allowed_redirect_hosts', function ($hosts) use ($host) {
            $hosts[] = $host;
            return $hosts;
        });
    }
}

/**
 * Al entrar. Si la persona iba a una página concreta (un enlace a un pedido, una pantalla del
 * escritorio…), se respeta: la regla solo actúa cuando el destino era el escritorio o ninguno.
 */
function il_login_redirect($redirect_to, $requested, $user) {
    $opts = il_get_all_options();
    $target = il_role_target($opts['il_login_redirects'], $user);
    if ($target === '') {
        return $redirect_to;
    }
    $default = array_map('untrailingslashit', [admin_url(), admin_url('profile.php'), user_admin_url(), network_admin_url(), home_url()]);
    $requested = is_string($requested) ? untrailingslashit($requested) : '';
    if ($requested !== '' && !in_array($requested, $default, true) && $requested !== 'wp-admin') {
        return $redirect_to;
    }
    $url = il_redirect_url($target);
    il_allow_redirect_host($url);
    return $url;
}
// Prioridad baja: un plugin de 2FA o de membresías con su propia redirección sigue mandando
add_filter('login_redirect', 'il_login_redirect', 5, 3);

/**
 * Al salir
 */
function il_logout_redirect($redirect_to, $requested, $user) {
    $opts = il_get_all_options();
    $target = $requested ? '' : il_role_target($opts['il_logout_redirects'], $user);
    if ($target === '') {
        return $redirect_to;
    }
    $url = il_redirect_url($target);
    il_allow_redirect_host($url);
    return $url;
}
add_filter('logout_redirect', 'il_logout_redirect', 5, 3);
