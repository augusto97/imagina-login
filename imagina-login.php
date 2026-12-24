<?php
/**
 * Plugin Name: Imagina Login
 * Plugin URI:  https://imaginawp.com
 * Description: Personaliza la página de login de WordPress: 9 diseños, fondos con imagen, video o presentación, vista previa en vivo, modo oscuro, tipografías, textos propios y redirección por rol.
 * Version:     2.6.0
 * Author:      IMAGINA WP
 * Author URI:  https://imaginawp.com/
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: imagina-login
 * Domain Path: /languages
 * Requires at least: 6.1
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    die;
}

define('IL_VERSION', '2.6.0');
define('IL_FILE', __FILE__);
define('IL_DIR', plugin_dir_path(__FILE__));
define('IL_URL', plugin_dir_url(__FILE__));

require IL_DIR . 'includes/i18n.php';
require IL_DIR . 'includes/network.php';
require IL_DIR . 'includes/colors.php';
require IL_DIR . 'includes/options.php';
require IL_DIR . 'includes/fonts.php';
require IL_DIR . 'includes/background.php';
require IL_DIR . 'includes/styles.php';
require IL_DIR . 'includes/preview.php';
require IL_DIR . 'includes/login.php';
require IL_DIR . 'includes/redirects.php';

if (is_admin()) {
    require IL_DIR . 'includes/admin/presets.php';
    require IL_DIR . 'includes/admin/tools.php';
    require IL_DIR . 'includes/admin/fields.php';
    require IL_DIR . 'includes/admin/page.php';
}
