<?php
/**
 * Página de ajustes (Ajustes → Imagina Login).
 */

if (!defined('ABSPATH')) {
    exit;
}

function il_create_admin_menu() {
    add_options_page('Imagina Login', 'Imagina Login', 'manage_options', 'imagina-login-settings', 'il_settings_page_html');
}
add_action('admin_menu', 'il_create_admin_menu');

/**
 * Enlace "Ajustes" en la lista de plugins
 */
add_filter('plugin_action_links_' . plugin_basename(IL_FILE), function ($links) {
    array_unshift($links, '<a href="' . esc_url(admin_url('options-general.php?page=imagina-login-settings')) . '">' . esc_html__('Ajustes', 'imagina-login') . '</a>');
    return $links;
});

/**
 * Registrar los ajustes: cada uno se limpia al guardarse según su tipo (ver il_option_schema)
 */
function il_register_settings() {
    foreach (il_option_schema() as $key => list($default, $type)) {
        register_setting('imagina_login_options', $key, [
            'type' => is_array($default) ? 'array' : 'string',
            'default' => $default,
            'sanitize_callback' => function ($value) use ($type, $default) {
                return il_sanitize_value($type, $value, $default);
            },
        ]);
    }
}
add_action('admin_init', 'il_register_settings');

/**
 * Pestañas: icono, título y descripción
 */
function il_admin_tabs() {
    return [
        'design'     => ['dashicons-layout', __('Diseño', 'imagina-login'), __('Elige la plantilla del login o empieza con un diseño completo.', 'imagina-login')],
        'background' => ['dashicons-format-image', __('Fondo', 'imagina-login'), __('Lo que se ve detrás del formulario: color, degradado, imagen, video o presentación.', 'imagina-login')],
        'logo'       => ['dashicons-id', __('Logo', 'imagina-login'), __('Tu logo, su tamaño y el área donde aparece.', 'imagina-login')],
        'style'      => ['dashicons-art', __('Estilo', 'imagina-login'), __('Colores, forma del formulario, tipografía y modo oscuro.', 'imagina-login')],
        'form'       => ['dashicons-feedback', __('Textos y enlaces', 'imagina-login'), __('Lo que dice cada pantalla y qué enlaces se muestran.', 'imagina-login')],
        'access'     => ['dashicons-lock', __('Acceso', 'imagina-login'), __('A dónde va cada persona al entrar o salir, y qué dicen los errores.', 'imagina-login')],
        'animations' => ['dashicons-controls-play', __('Animaciones', 'imagina-login'), __('Cómo aparecen el logo y el formulario al cargar la página.', 'imagina-login')],
        'advanced'   => ['dashicons-editor-code', __('CSS propio', 'imagina-login'), __('Para cambios que no están en las demás pestañas.', 'imagina-login')],
        'tools'      => ['dashicons-migrate', __('Importar y exportar', 'imagina-login'), __('Copia tus ajustes a otro sitio, guarda una copia o vuelve a empezar.', 'imagina-login')],
    ];
}

/**
 * Plantillas: nombre, descripción y miniatura
 */
function il_template_choices() {
    $form = '<div class="mock-input"></div><div class="mock-input"></div><div class="mock-button"></div>';
    return [
        'classic'           => [__('Clásico Dos Columnas', 'imagina-login'), __('Logo a la izquierda, formulario a la derecha. Ideal para empresas corporativas.', 'imagina-login'),
            '<div class="template-mockup classic-mockup"><div class="mockup-left"></div><div class="mockup-right">' . $form . '</div></div>'],
        'boxed'             => [__('Centrado Compacto', 'imagina-login'), __('Caja pequeña flotante sobre fondo. Ideal para sitios minimalistas.', 'imagina-login'),
            '<div class="template-mockup boxed-mockup"><div class="mockup-boxed-container"><div class="mockup-boxed-header"></div><div class="mockup-boxed-content">' . $form . '</div></div></div>'],
        'glass'             => [__('Glassmorphism', 'imagina-login'), __('Efecto cristal moderno sobre fondo. Para startups tech y apps premium.', 'imagina-login'),
            '<div class="template-mockup glass-mockup"><div class="mockup-glass-header"></div><div class="mockup-glass-content">' . $form . '</div></div>'],
        'fullscreen'        => [__('Pantalla Completa', 'imagina-login'), __('Login cubre toda la pantalla. Ideal para aplicaciones web y SaaS.', 'imagina-login'),
            '<div class="template-mockup fullscreen-mockup"><div class="mockup-full-header"></div><div class="mockup-full-content">' . $form . '</div><div class="mockup-full-footer"></div></div>'],
        'split'             => [__('Pantalla Dividida', 'imagina-login'), __('Split 60/40 con efecto visual impactante. Para agencias creativas.', 'imagina-login'),
            '<div class="template-mockup split-mockup"><div class="mockup-left-big"></div><div class="mockup-right-small">' . $form . '</div></div>'],
        'sidebar-left'      => [__('Sidebar Izquierda', 'imagina-login'), __('Panel lateral izquierdo full height. Variante invertida del sidebar.', 'imagina-login'),
            '<div class="template-mockup sidebar-mockup is-third-left"><div class="mockup-sidebar-panel is-left">' . $form . '</div><div class="mockup-sidebar-bg"></div></div>'],
        'sidebar'           => [__('Sidebar Derecha', 'imagina-login'), __('Panel lateral derecho full height. Perfecto para intranets y sistemas de gestión.', 'imagina-login'),
            '<div class="template-mockup sidebar-mockup"><div class="mockup-sidebar-bg"></div><div class="mockup-sidebar-panel">' . $form . '</div></div>'],
        'sidebar-half-left' => [__('Sidebar 50/50 Izquierda', 'imagina-login'), __('Diseño equilibrado 50/50 con sidebar izquierdo. Balance con énfasis izquierdo.', 'imagina-login'),
            '<div class="template-mockup sidebar-mockup is-half"><div class="mockup-sidebar-panel is-left">' . $form . '</div><div class="mockup-sidebar-bg"></div></div>'],
        'sidebar-half'      => [__('Sidebar 50/50 Derecha', 'imagina-login'), __('Diseño equilibrado 50/50 con sidebar derecho. Perfecto para balance visual.', 'imagina-login'),
            '<div class="template-mockup sidebar-mockup is-half"><div class="mockup-sidebar-bg"></div><div class="mockup-sidebar-panel">' . $form . '</div></div>'],
    ];
}

/**
 * Textos de WordPress, para mostrarlos como ejemplo en los campos vacíos
 */
function il_core_text($text) {
    return translate($text, 'default'); // phpcs:ignore WordPress.WP.I18n -- textos de WordPress, no del plugin
}

/**
 * HTML de la página de ajustes
 */
function il_settings_page_html() {
    $tabs = il_admin_tabs();
    $tab = isset($_GET['il_tab']) ? sanitize_key(wp_unslash($_GET['il_tab'])) : 'design'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo elige la pestaña visible
    if (!isset($tabs[$tab])) {
        $tab = 'design';
    }
    $shared = il_source_blog_id() > 0;
    ?>
    <div class="wrap imagina-login-admin">
        <div class="il-topbar">
            <div class="il-brand">
                <span class="il-brand-mark dashicons dashicons-admin-network" aria-hidden="true"></span>
                <div>
                    <h1>Imagina Login</h1>
                    <span class="il-brand-sub"><?php esc_html_e('Personaliza tu página de login de WordPress', 'imagina-login'); ?></span>
                </div>
            </div>
            <?php if (!$shared) : ?>
                <span class="il-dirty" aria-live="polite"><span class="dashicons dashicons-warning" aria-hidden="true"></span> <span><?php esc_html_e('Cambios sin guardar', 'imagina-login'); ?></span></span>
                <button type="button" class="il-btn" id="il-live-preview-toggle" aria-controls="il-preview-drawer" aria-pressed="false" aria-label="<?php esc_attr_e('Vista previa en vivo', 'imagina-login'); ?>">
                    <span class="dashicons dashicons-desktop" aria-hidden="true"></span>
                    <span class="il-btn-text"><?php esc_html_e('Vista previa en vivo', 'imagina-login'); ?></span>
                </button>
            <?php endif; ?>
            <a href="<?php echo esc_url(il_preview_url()); ?>" target="_blank" rel="noopener" class="il-btn" aria-label="<?php esc_attr_e('Ver Login (se abre en una pestaña nueva)', 'imagina-login'); ?>" title="<?php esc_attr_e('Abre el login con los ajustes guardados en una pestaña nueva', 'imagina-login'); ?>">
                <span class="dashicons dashicons-external" aria-hidden="true"></span>
                <span class="il-btn-text"><?php esc_html_e('Ver Login', 'imagina-login'); ?></span>
            </a>
            <?php if (!$shared) : ?>
                <button type="submit" form="il-settings-form" class="il-btn il-btn-primary imagina-save-btn">
                    <span class="dashicons dashicons-saved" aria-hidden="true"></span>
                    <?php esc_html_e('Guardar cambios', 'imagina-login'); ?>
                </button>
            <?php endif; ?>
        </div>
        <hr class="wp-header-end">

        <?php
        if ($shared) {
            il_render_shared_notice();
            echo '</div>';
            return;
        }
        ?>

        <div class="il-layout">
            <nav class="il-nav" role="tablist" aria-orientation="vertical" aria-label="<?php esc_attr_e('Secciones de ajustes', 'imagina-login'); ?>">
                <?php foreach ($tabs as $key => list($icon, $title)) : ?>
                    <button type="button" role="tab" id="il-tab-<?php echo esc_attr($key); ?>" data-tab="<?php echo esc_attr($key); ?>" aria-controls="il-panel-<?php echo esc_attr($key); ?>" aria-selected="<?php echo $key === $tab ? 'true' : 'false'; ?>" tabindex="<?php echo $key === $tab ? '0' : '-1'; ?>">
                        <span class="dashicons <?php echo esc_attr($icon); ?>" aria-hidden="true"></span>
                        <span><?php echo esc_html($title); ?></span>
                    </button>
                <?php endforeach; ?>
            </nav>

            <div class="il-panels">
                <form action="options.php" method="post" class="imagina-form" id="il-settings-form">
                    <?php
                    settings_fields('imagina_login_options');
                    foreach (array_keys($tabs) as $key) {
                        if ($key !== 'tools') {
                            il_render_panel($key, $tab);
                        }
                    }
                    ?>
                </form>
                <?php il_render_panel('tools', $tab); // Tiene sus propios formularios ?>
            </div>
        </div>

        <?php il_render_preview_drawer(); ?>
    </div>
    <?php
}

/**
 * Una pestaña: cabecera + contenido (función il_panel_{nombre})
 */
function il_render_panel($key, $current) {
    $info = il_admin_tabs()[$key];
    printf(
        '<section class="il-panel" id="il-panel-%1$s" data-tab="%1$s" role="tabpanel" aria-labelledby="il-tab-%1$s" tabindex="0"%2$s><header class="il-panel-head"><h2>%3$s</h2><p>%4$s</p></header>',
        esc_attr($key),
        $key === $current ? '' : ' hidden',
        esc_html($info[1]),
        esc_html($info[2])
    );
    call_user_func('il_panel_' . $key, il_get_all_options());
    echo '</section>';
}

function il_panel_design($opts) {
    il_card_start(__('Plantilla', 'imagina-login'), __('La estructura del login. Todas se adaptan a móviles.', 'imagina-login'));
    ?>
    <div class="imagina-template-grid">
        <?php foreach (il_template_choices() as $key => list($name, $desc, $mockup)) : ?>
            <label class="imagina-template-card <?php echo $opts['il_login_template'] === $key ? 'active' : ''; ?>" title="<?php echo esc_attr($desc); ?>">
                <input type="radio" name="il_login_template" value="<?php echo esc_attr($key); ?>" <?php checked($opts['il_login_template'], $key); ?>>
                <span class="template-preview<?php echo $key === 'glass' ? ' glass-preview' : ''; ?>"><?php echo $mockup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML fijo del plugin ?></span>
                <span class="template-name"><?php echo esc_html($name); ?></span>
                <span class="template-check dashicons dashicons-yes" aria-hidden="true"></span>
            </label>
        <?php endforeach; ?>
    </div>
    <?php
    il_card_end();

    il_card_start(__('Diseños rápidos', 'imagina-login'), __('Aplica plantilla, fondo, colores y tipografía de una vez; luego ajústalo a tu gusto. No cambia tu logo ni tus textos.', 'imagina-login'));
    ?>
    <div class="il-presets">
        <?php foreach (il_presets() as $preset_key => $preset) : ?>
            <button type="button" class="il-preset" data-preset="<?php echo esc_attr($preset_key); ?>" title="<?php echo esc_attr($preset['desc']); ?>">
                <span class="il-preset-swatch" style="background: <?php echo esc_attr($preset['swatch']); ?>"></span>
                <strong><?php echo esc_html($preset['name']); ?></strong>
            </button>
        <?php endforeach; ?>
    </div>
    <p class="il-preset-notice imagina-help" aria-live="polite"></p>
    <?php
    il_card_end();
}

function il_panel_background($opts) {
    il_card_start(__('Tipo de fondo', 'imagina-login'));
    il_type_selector('il_body_bg_type', __('Tipo de fondo', 'imagina-login'), [
        'color'     => ['dashicons-art', __('Color', 'imagina-login')],
        'gradient'  => ['dashicons-image-filter', __('Degradado', 'imagina-login')],
        'image'     => ['dashicons-format-image', __('Imagen', 'imagina-login')],
        'video'     => ['dashicons-video-alt3', __('Video', 'imagina-login')],
        'slideshow' => ['dashicons-images-alt2', __('Presentación', 'imagina-login')],
    ]);

    il_type_panel_start('body', 'color');
    il_field_color('il_body_bg_color', __('Color de fondo de la página', 'imagina-login'));
    echo '</div></div>';

    echo '<div class="imagina-option-panel" data-type="gradient" data-target="body">';
    il_render_gradient_fields('body');
    echo '</div>';

    il_type_panel_start('body', 'image');
    il_field_image('il_body_background_image', __('Imagen de fondo', 'imagina-login'), __('No hay imagen seleccionada', 'imagina-login'), __('JPG, PNG o WebP de 1920×1080 px o más. Cada visitante recibe una copia del tamaño de su pantalla.', 'imagina-login'));
    echo '</div></div>';

    il_type_panel_start('body', 'video');
    il_field_video('il_body_background_video', __('Video de tu biblioteca', 'imagina-login'));
    il_field_video_url($opts['il_body_video_url']);
    il_field_image('il_video_poster', __('Imagen mientras carga', 'imagina-login'), __('Se verá el color de fondo', 'imagina-login'), __('Es también lo que ven los móviles (el video no se carga en ellos) y quien pide menos movimiento en su sistema.', 'imagina-login'));
    il_field_overlay('il_video_overlay_color', __('Capa sobre el video', 'imagina-login'), __('Oscurece el video para que el formulario se lea mejor.', 'imagina-login'));
    echo '</div><p class="imagina-help">' . esc_html__('El video se reproduce sin sonido y en bucle. Los visitantes tienen un botón para pausarlo.', 'imagina-login') . '</p></div>';

    il_type_panel_start('body', 'slideshow');
    il_field_slides($opts['il_body_slides']);
    il_field_range('il_slide_interval', __('Segundos por imagen', 'imagina-login'), 3, 30, 1, 's', __('Los visitantes tienen un botón para pausar. Quien pide menos movimiento en su sistema ve solo la primera imagen.', 'imagina-login'));
    echo '</div></div>';

    // Compartida por imagen y presentación
    il_type_panel_start('body', 'image slideshow', 'il-panel-extra');
    il_field_overlay('il_body_overlay_color', __('Capa sobre la imagen', 'imagina-login'), __('Oscurece o tiñe la imagen para que el formulario se lea mejor.', 'imagina-login'));
    echo '</div></div>';

    echo '<p class="imagina-help il-overlay-hint" hidden><span class="dashicons dashicons-info-outline" aria-hidden="true"></span> ' . esc_html__('En esta plantilla el texto blanco va directamente sobre la imagen o el video. Si es claro o tiene mucho detalle, usa una capa oscura del 40 % o más.', 'imagina-login') . '</p>';
    il_card_end();
}

function il_panel_logo($opts) {
    il_card_start(__('Imagen del logo', 'imagina-login'));
    echo '<div class="il-grid il-grid-3">';
    il_field_image('il_custom_logo', __('Logo', 'imagina-login'), __('Usa el logo del tema', 'imagina-login'), __('Si no subes uno, se usa el logo del tema o el icono del sitio.', 'imagina-login'));
    il_field_image('il_custom_logo_dark', __('Logo para modo oscuro (opcional)', 'imagina-login'), __('Usa el mismo logo', 'imagina-login'), __('Versión clara del logo para fondos oscuros. Solo se usa con el modo oscuro activo.', 'imagina-login'));
    il_field_text('il_logo_link_url', __('Enlace del logo', 'imagina-login'), home_url('/'), __('A dónde lleva el clic en el logo. Vacío = página de inicio.', 'imagina-login'), 'url');
    echo '</div>';
    il_card_end();

    il_card_start(__('Tamaño y espacio', 'imagina-login'));
    echo '<div class="il-grid">';
    il_field_range('il_logo_max_size', __('Ancho del logo', 'imagina-login'), 40, 400, 10, 'px');
    il_field_range('il_logo_height', __('Alto del logo', 'imagina-login'), 30, 300, 10, 'px', __('El logo se ajusta dentro del ancho y el alto sin deformarse.', 'imagina-login'));
    il_field_range('il_logo_area_height', __('Espacio vertical del logo', 'imagina-login'), 0, 80, 5, 'px', __('Espacio arriba y abajo del logo.', 'imagina-login'), __('Auto', 'imagina-login'));
    il_field_color_optional('il_logo_area_border_color', __('Línea bajo el logo', 'imagina-login'), '#e3e8ee');
    echo '</div>';
    il_card_end();

    il_card_start(__('Fondo del área del logo', 'imagina-login'), __('Las plantillas Pantalla Completa y Glassmorphism no usan este fondo: allí el logo va sobre el fondo de la página.', 'imagina-login'));
    il_type_selector('il_logo_bg_type', __('Fondo del área del logo', 'imagina-login'), [
        'color'    => ['dashicons-art', __('Color', 'imagina-login')],
        'gradient' => ['dashicons-image-filter', __('Degradado', 'imagina-login')],
        'image'    => ['dashicons-format-image', __('Imagen', 'imagina-login')],
    ]);
    il_type_panel_start('logo', 'color');
    il_field_color('il_logo_bg_color', __('Color de fondo del logo', 'imagina-login'));
    echo '</div></div>';
    echo '<div class="imagina-option-panel" data-type="gradient" data-target="logo">';
    il_render_gradient_fields('logo');
    echo '</div>';
    il_type_panel_start('logo', 'image');
    il_field_image('il_logo_background_image', __('Imagen de fondo del área', 'imagina-login'), __('No hay imagen seleccionada', 'imagina-login'), __('Mejor una imagen cuadrada de 1000×1000 px o más.', 'imagina-login'));
    il_field_overlay('il_logo_overlay_color', __('Capa sobre la imagen', 'imagina-login'), __('Para que tu logo resalte sobre la imagen.', 'imagina-login'));
    echo '</div></div>';
    il_card_end();
}

function il_panel_style($opts) {
    il_card_start(__('Colores principales', 'imagina-login'));
    echo '<div class="il-switch-list">';
    il_field_switch('il_use_custom_colors', __('Usar colores personalizados', 'imagina-login'), __('Si está apagado, el login usa el color principal de tu tema, ajustado para que siempre se lea.', 'imagina-login'), '#custom-color-controls');
    echo '</div><div id="custom-color-controls" class="il-reveal"' . ($opts['il_use_custom_colors'] ? '' : ' hidden') . '><div class="il-grid il-grid-3">';
    il_field_color('il_button_color', __('Botón', 'imagina-login'), true);
    il_field_color('il_button_hover_color', __('Botón al pasar el cursor', 'imagina-login'), true);
    il_field_color('il_button_text_color', __('Texto del botón', 'imagina-login'));
    il_field_color('il_label_color', __('Etiquetas de los campos', 'imagina-login'), true);
    il_field_color('il_link_color', __('Enlaces del pie', 'imagina-login'), true);
    echo '</div></div>';
    il_card_end();

    il_card_start(__('Forma del formulario', 'imagina-login'));
    $corners = [
        'auto'   => __('De la plantilla', 'imagina-login'),
        'square' => __('Rectas', 'imagina-login'),
        'soft'   => __('Suaves', 'imagina-login'),
        'round'  => __('Redondeadas', 'imagina-login'),
    ];
    $pill = $corners + ['pill' => __('Píldora', 'imagina-login')];
    echo '<div class="il-grid il-grid-2">';
    il_field_range('il_form_width', __('Ancho en pantallas grandes', 'imagina-login'), 300, 1000, 10, 'px', __('En móvil siempre ocupa el ancho disponible. Con dos columnas, el mínimo es 600 px.', 'imagina-login'), __('Auto', 'imagina-login'));
    il_field_select('il_card_corners', __('Esquinas de la tarjeta', 'imagina-login'), $corners);
    il_field_select('il_field_corners', __('Esquinas de los campos', 'imagina-login'), $pill);
    il_field_select('il_button_corners', __('Esquinas del botón', 'imagina-login'), $pill);
    echo '</div>';
    il_card_end();

    il_card_start(__('Tarjeta y campos', 'imagina-login'), __('Los textos se aclaran u oscurecen solos según el color de la tarjeta.', 'imagina-login'));
    echo '<div class="il-grid il-grid-2">';
    il_field_color_optional('il_card_color', __('Fondo de la tarjeta', 'imagina-login'), '#ffffff', __('En Pantalla Completa no hay tarjeta; en Glassmorphism se ve translúcido.', 'imagina-login'));
    il_field_color_optional('il_field_bg_color', __('Fondo de los campos', 'imagina-login'), '#ffffff');
    il_field_color_optional('il_field_border_color', __('Borde de los campos', 'imagina-login'), '#e9ecef');
    il_field_color_optional('il_field_text_color', __('Texto de los campos', 'imagina-login'), '#333333', '', true);
    echo '</div>';
    il_card_end();

    il_card_start(__('Tipografía y modo oscuro', 'imagina-login'));
    echo '<div class="il-grid il-grid-2">';
    $fonts = array_map(function ($font) { return $font[0]; }, il_font_choices());
    il_field_select('il_font', __('Fuente', 'imagina-login'), $fonts, __('Se descarga una vez y se sirve desde tu sitio: los visitantes no se conectan a Google (cumple RGPD).', 'imagina-login'));
    il_field_select('il_dark_mode', __('Modo oscuro', 'imagina-login'), [
        'off'    => __('Desactivado', 'imagina-login'),
        'auto'   => __('Automático (según el sistema del visitante)', 'imagina-login'),
        'always' => __('Siempre oscuro', 'imagina-login'),
    ], __('Oscurece el formulario y el pie; el fondo de la página no cambia. Si tu logo es oscuro, sube una versión clara en la pestaña Logo.', 'imagina-login'));
    echo '</div>';
    il_card_end();
}

function il_panel_form($opts) {
    il_card_start(__('Pantalla de acceso', 'imagina-login'), __('Deja un campo vacío para usar el texto de WordPress.', 'imagina-login'));
    echo '<div class="il-grid il-grid-2">';
    il_field_text('il_text_username', __('Etiqueta del usuario', 'imagina-login'), il_core_text('Username or Email Address'));
    il_field_text('il_placeholder_username', __('Texto de ejemplo en el campo usuario', 'imagina-login'), __('ej: nombre@empresa.com', 'imagina-login'));
    il_field_text('il_text_password', __('Etiqueta de la contraseña', 'imagina-login'), il_core_text('Password'));
    il_field_text('il_placeholder_password', __('Texto de ejemplo en el campo contraseña', 'imagina-login'));
    il_field_text('il_text_remember', __('Texto de "Recuérdame"', 'imagina-login'), il_core_text('Remember Me'));
    il_field_text('il_text_button', __('Texto del botón', 'imagina-login'), il_core_text('Log In'));
    echo '</div><div class="il-field-wide">';
    il_field_textarea('il_login_message', __('Mensaje de bienvenida', 'imagina-login'), __('ej: ¡Hola de nuevo! Ingresa con tu cuenta.', 'imagina-login'), __('Aparece arriba del formulario. Admite HTML básico (negrita, enlaces).', 'imagina-login'), 2);
    echo '</div>';
    il_card_end();

    il_card_start(__('Recuperar contraseña y registro', 'imagina-login'), get_option('users_can_register') || is_multisite() ? '' : __('El registro está cerrado en este sitio (Ajustes → Generales), así que sus textos no se ven por ahora.', 'imagina-login'));
    echo '<div class="il-grid il-grid-2">';
    il_field_textarea('il_lost_message', __('Mensaje para recuperar la contraseña', 'imagina-login'), il_core_text('Please enter your username or email address. You will receive an email message with instructions on how to reset your password.'));
    il_field_textarea('il_register_message', __('Mensaje de la página de registro', 'imagina-login'), il_core_text('Register For This Site'));
    il_field_text('il_text_lost_button', __('Botón para recuperar la contraseña', 'imagina-login'), il_core_text('Get New Password'));
    il_field_text('il_text_register_button', __('Botón de registro', 'imagina-login'), il_core_text('Register'));
    echo '</div>';
    il_card_end();

    il_card_start(__('Enlaces del pie', 'imagina-login'));
    echo '<div class="il-grid il-grid-3">';
    il_field_text('il_text_lost_link', __('Enlace "¿Olvidaste tu contraseña?"', 'imagina-login'), il_core_text('Lost your password?'));
    il_field_text('il_text_register_link', __('Enlace de registro', 'imagina-login'), il_core_text('Register'));
    il_field_text('il_text_back_link', __('Enlace para volver al sitio', 'imagina-login'), wp_strip_all_tags(sprintf(_x('&larr; Go to %s', 'site'), get_bloginfo('name')))); // phpcs:ignore WordPress.WP.I18n -- texto de WordPress
    echo '</div><div class="il-grid il-grid-2 il-field-wide">';
    il_field_text('il_help_text', __('Enlace de ayuda (opcional)', 'imagina-login'), __('ej: ¿Necesitas ayuda? Escríbenos', 'imagina-login'));
    il_field_text('il_help_url', __('A dónde lleva el enlace de ayuda', 'imagina-login'), __('https://… , un correo o tel:+57300…', 'imagina-login'), __('Una página, un correo o un teléfono. Aparece cuando llenas los dos campos.', 'imagina-login'));
    echo '</div><div class="il-switch-list il-field-wide">';
    il_field_switch('il_hide_lostpassword', __('Ocultar "¿Olvidaste tu contraseña?"', 'imagina-login'));
    il_field_switch('il_hide_backtoblog', __('Ocultar "Ir al sitio"', 'imagina-login'));
    il_field_switch('il_hide_privacy', __('Ocultar enlace de privacidad', 'imagina-login'));
    il_field_switch('il_hide_remember', __('Ocultar "Recuérdame"', 'imagina-login'));
    il_field_switch('il_show_language', __('Mostrar selector de idioma', 'imagina-login'), __('Solo aparece si el sitio tiene más de un idioma instalado.', 'imagina-login'));
    echo '</div>';
    il_card_end();
}

function il_panel_access($opts) {
    il_card_start(__('A dónde va cada persona', 'imagina-login'), __('Escribe una ruta de tu sitio ("/mi-cuenta/") o una dirección completa. Vacío = lo normal de WordPress. Si alguien iba a una página concreta del escritorio, se respeta.', 'imagina-login'));
    $roles = array_map('translate_user_role', wp_roles()->get_names());
    $roles['*'] = __('Resto de roles', 'imagina-login');
    echo '<div class="il-roles" role="group" aria-label="' . esc_attr__('Redirección por rol', 'imagina-login') . '">';
    echo '<div class="il-role il-role-head" aria-hidden="true"><span>' . esc_html__('Rol', 'imagina-login') . '</span><span>' . esc_html__('Al entrar', 'imagina-login') . '</span><span>' . esc_html__('Al salir', 'imagina-login') . '</span></div>';
    foreach ($roles as $role => $name) {
        echo '<div class="il-role"><span class="il-role-name">' . esc_html($name) . '</span>';
        $columns = [
            'il_login_redirects'  => [__('Al entrar', 'imagina-login'), __('Escritorio', 'imagina-login')],
            'il_logout_redirects' => [__('Al salir', 'imagina-login'), __('Página de acceso', 'imagina-login')],
        ];
        foreach ($columns as $key => list($label, $placeholder)) {
            printf(
                '<input type="text" name="%1$s[%2$s]" value="%3$s" placeholder="%4$s" aria-label="%5$s" class="imagina-text-input" spellcheck="false" autocapitalize="off">',
                esc_attr($key),
                esc_attr($role),
                esc_attr(isset($opts[$key][$role]) ? $opts[$key][$role] : ''),
                esc_attr($placeholder),
                esc_attr($name . ': ' . $label)
            );
        }
        echo '</div>';
    }
    echo '</div>';
    echo '<p class="imagina-help">' . esc_html__('"Resto de roles" no se aplica a los administradores, para que nadie se quede sin escritorio por error. Estas reglas valen para esta página de acceso, no para formularios de otros plugins (como "Mi cuenta" de WooCommerce).', 'imagina-login') . '</p>';
    il_card_end();

    il_card_start(__('Errores al entrar', 'imagina-login'));
    echo '<div class="il-switch-list">';
    il_field_switch('il_generic_errors', __('No revelar qué usuarios existen', 'imagina-login'), __('Muestra el mismo error si el usuario no existe o la contraseña es incorrecta, y la misma respuesta al recuperar la contraseña. No cambia los mensajes de plugins de 2FA.', 'imagina-login'), '#il-generic-error-text');
    echo '</div><div id="il-generic-error-text" class="il-reveal"' . ($opts['il_generic_errors'] ? '' : ' hidden') . '>';
    il_field_text('il_error_message', __('Texto del error', 'imagina-login'), __('Usuario o contraseña incorrectos.', 'imagina-login'));
    echo '</div><div class="il-switch-list il-switch-more">';
    il_field_switch('il_disable_shake', __('Sin sacudida al fallar', 'imagina-login'), __('Desactiva la animación de "temblor" cuando la contraseña es incorrecta.', 'imagina-login'));
    il_field_switch('il_disable_autofocus', __('Sin foco automático', 'imagina-login'), __('El cursor no salta solo al campo de usuario al cargar la página.', 'imagina-login'));
    echo '</div>';
    il_card_end();
}

function il_panel_animations($opts) {
    il_card_start(__('Animación de entrada', 'imagina-login'));
    echo '<div class="il-switch-list">';
    il_field_switch('il_enable_transitions', __('Activar transiciones suaves', 'imagina-login'), __('El fondo aparece primero, luego el logo y después el formulario.', 'imagina-login'), '#transition-controls');
    echo '</div><div id="transition-controls" class="il-reveal"' . ($opts['il_enable_transitions'] ? '' : ' hidden') . '>';
    il_render_transition_controls();
    echo '</div>';
    il_card_end();
}

function il_panel_advanced($opts) {
    il_card_start(__('CSS personalizado', 'imagina-login'), __('Se aplica al final, por encima del diseño elegido. Por seguridad se eliminan etiquetas HTML, @import y javascript:.', 'imagina-login'));
    il_field_textarea('il_custom_css', __('CSS personalizado', 'imagina-login'), "body.login div#login form .button-primary {\n    border-radius: 999px;\n}", '', 14, 'imagina-code');
    il_card_end();
}

function il_panel_tools($opts) {
    echo '<div class="il-grid il-grid-2">';
    il_card_start(__('Exportar', 'imagina-login'), __('Incluye los ajustes guardados y las direcciones de las imágenes usadas.', 'imagina-login'));
    ?>
    <a class="imagina-upload-btn" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=il_export_settings'), 'il_export_settings')); ?>"><span class="dashicons dashicons-download" aria-hidden="true"></span> <?php esc_html_e('Descargar ajustes (.json)', 'imagina-login'); ?></a>
    <?php
    il_card_end();
    il_card_start(__('Importar', 'imagina-login'), __('Reemplaza los ajustes actuales. Las imágenes se buscan en tu biblioteca de medios por su dirección; si no existen, quedan vacías.', 'imagina-login'));
    ?>
    <form class="il-import" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="il_import_settings">
        <?php wp_nonce_field('il_import_settings'); ?>
        <label class="screen-reader-text" for="il-import-file"><?php esc_html_e('Archivo de ajustes (.json)', 'imagina-login'); ?></label>
        <input type="file" id="il-import-file" name="il_import_file" accept="application/json,.json" required>
        <button type="submit" class="imagina-upload-btn"><span class="dashicons dashicons-upload" aria-hidden="true"></span> <?php esc_html_e('Importar ajustes', 'imagina-login'); ?></button>
    </form>
    <?php
    il_card_end();
    echo '</div>';

    if (is_multisite() && is_main_site() && current_user_can('manage_network_options')) {
        il_card_start(__('Red de sitios', 'imagina-login'), __('El login de todos los sitios de la red usa el diseño, los textos y las redirecciones de este sitio. Sus propios ajustes se conservan por si lo desactivas.', 'imagina-login'));
        ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="il-network">
            <input type="hidden" name="action" value="il_network_design">
            <?php wp_nonce_field('il_network_design'); ?>
            <label class="il-switch-row"><span class="il-switch-text"><strong><?php esc_html_e('Usar este diseño en toda la red', 'imagina-login'); ?></strong></span><input type="checkbox" class="il-switch" name="il_network_design" value="1" <?php checked((bool) get_site_option('il_network_design')); ?>></label>
            <button type="submit" class="imagina-upload-btn"><?php esc_html_e('Guardar para la red', 'imagina-login'); ?></button>
        </form>
        <?php
        il_card_end();
    }

    il_card_start(__('Restaurar por defecto', 'imagina-login'), __('Vuelve a los ajustes de fábrica. Tu logo y tus imágenes siguen en la biblioteca de medios, pero dejan de usarse. No se puede deshacer.', 'imagina-login'), 'il-card-danger');
    ?>
    <button type="button" class="imagina-reset-btn">
        <span class="dashicons dashicons-image-rotate" aria-hidden="true"></span>
        <?php esc_html_e('Restaurar por Defecto', 'imagina-login'); ?>
    </button>
    <?php
    il_card_end();
}

/**
 * Aviso en los sitios de una red que usan el diseño del sitio principal
 */
function il_render_shared_notice() {
    echo '<div class="il-layout il-layout-single"><div class="il-panels">';
    il_card_start(__('Este sitio usa el diseño de la red', 'imagina-login'), __('El login se configura en el sitio principal y se aplica a todos los sitios de la red.', 'imagina-login'));
    if (current_user_can('manage_network_options')) {
        printf(
            '<a class="imagina-upload-btn" href="%s">%s</a>',
            esc_url(get_admin_url(get_main_site_id(), 'options-general.php?page=imagina-login-settings')),
            esc_html__('Abrir los ajustes del sitio principal', 'imagina-login')
        );
    } else {
        echo '<p class="imagina-help">' . esc_html__('Si necesitas un cambio, pídeselo a quien administra la red.', 'imagina-login') . '</p>';
    }
    il_card_end();
    echo '</div></div>';
}

/**
 * Cajón de vista previa en vivo
 */
function il_render_preview_drawer() {
    $screens = ['login' => __('Acceso', 'imagina-login'), 'lostpassword' => __('Recuperar contraseña', 'imagina-login')];
    if (get_option('users_can_register') && !is_multisite()) {
        $screens['register'] = __('Registro', 'imagina-login');
    }
    $devices = [
        'desktop' => ['dashicons-desktop', __('Escritorio', 'imagina-login')],
        'tablet'  => ['dashicons-tablet', __('Tableta', 'imagina-login')],
        'mobile'  => ['dashicons-smartphone', __('Móvil', 'imagina-login')],
    ];
    ?>
    <aside id="il-preview-drawer" aria-label="<?php esc_attr_e('Vista previa en vivo', 'imagina-login'); ?>" tabindex="-1" hidden>
        <div class="il-preview-toolbar">
            <div class="il-preview-devices" role="group" aria-label="<?php esc_attr_e('Tamaño de pantalla', 'imagina-login'); ?>">
                <?php foreach ($devices as $device => list($icon, $name)) : ?>
                    <button type="button" data-device="<?php echo esc_attr($device); ?>" aria-pressed="<?php echo $device === 'desktop' ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr($name); ?>" title="<?php echo esc_attr($name); ?>"><span class="dashicons <?php echo esc_attr($icon); ?>" aria-hidden="true"></span></button>
                <?php endforeach; ?>
            </div>
            <select class="imagina-select il-preview-screen" aria-label="<?php esc_attr_e('Pantalla que se muestra', 'imagina-login'); ?>">
                <?php foreach ($screens as $screen => $name) : ?>
                    <option value="<?php echo esc_attr($screen); ?>"><?php echo esc_html($name); ?></option>
                <?php endforeach; ?>
            </select>
            <span class="il-preview-status" role="status"></span>
            <button type="button" class="il-preview-close" aria-label="<?php esc_attr_e('Cerrar vista previa', 'imagina-login'); ?>" title="<?php esc_attr_e('Cerrar', 'imagina-login'); ?>"><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button>
        </div>
        <div class="il-preview-stage"><iframe title="<?php esc_attr_e('Vista previa del login', 'imagina-login'); ?>"></iframe></div>
        <p class="il-preview-note"><?php esc_html_e('Muestra el login real con los cambios sin guardar. Recuerda pulsar "Guardar cambios".', 'imagina-login'); ?></p>
    </aside>
    <?php
}

/**
 * Bloque de opciones de un tipo de fondo (se muestra solo el del tipo elegido)
 */
function il_type_panel_start($target, $types, $class = '') {
    printf('<div class="imagina-option-panel %3$s" data-type="%1$s" data-target="%2$s"><div class="il-grid il-grid-2">', esc_attr($types), esc_attr($target), esc_attr($class));
}

/**
 * Enlace a un video externo, con aviso de si se reconoce
 */
function il_field_video_url($url) {
    $info = il_parse_video_url($url);
    if ($url && $info) {
        /* translators: %s: video service name (YouTube, Vimeo or video file) */
        $status = '<span class="il-status-ok">✓ ' . esc_html(sprintf(__('Detectado: %s. Se usará en lugar del video subido.', 'imagina-login'), $info['label'])) . '</span>';
    } elseif ($url) {
        $status = '<span class="il-status-error">✗ ' . esc_html__('Enlace no reconocido. Usa un link de YouTube, Vimeo o un archivo .mp4/.webm.', 'imagina-login') . '</span>';
    } else {
        $status = esc_html__('YouTube, Vimeo o un archivo directo (.mp4, .webm). Tiene prioridad sobre el video subido.', 'imagina-login');
    }
    printf(
        '<div class="imagina-control-group il-field"><label class="imagina-control-label" for="il_body_video_url">%1$s</label><input type="url" id="il_body_video_url" name="il_body_video_url" value="%2$s" placeholder="https://www.youtube.com/watch?v=..." class="imagina-text-input"><p class="imagina-help">%3$s</p></div>',
        esc_html__('O un video externo (enlace)', 'imagina-login'),
        esc_attr($url),
        $status // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba
    );
}

/**
 * Imágenes de la presentación
 */
function il_field_slides($value) {
    $thumbs = '';
    foreach (array_filter(explode(',', (string) $value)) as $id) {
        $thumb = wp_get_attachment_image_url((int) $id, 'thumbnail');
        if ($thumb) {
            $thumbs .= '<img src="' . esc_url($thumb) . '" alt="">';
        }
    }
    printf(
        '<div class="imagina-control-group il-field" role="group" aria-label="%1$s"><span class="imagina-control-label">%1$s</span><input type="hidden" name="il_body_slides" value="%2$s"><button type="button" class="imagina-upload-btn il-slides-button"><span class="dashicons dashicons-images-alt2" aria-hidden="true"></span> %3$s</button><div class="il-slides-preview">%4$s</div></div>',
        esc_attr__('Imágenes de la presentación', 'imagina-login'),
        esc_attr($value),
        esc_html__('Elegir imágenes', 'imagina-login'),
        $thumbs ? $thumbs : il_help(__('Elige 2 o más imágenes. Se alternan con un fundido suave.', 'imagina-login')) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba
    );
}

/**
 * Controles de un degradado (página o área del logo)
 */
function il_render_gradient_fields($target) {
    $opts = il_get_all_options();
    $prefix = 'il_' . $target . '_gradient_';
    echo '<div class="il-grid il-grid-4">';
    il_field_select($prefix . 'type', __('Tipo de degradado', 'imagina-login'), [
        'linear' => __('Lineal', 'imagina-login'),
        'radial' => __('Radial', 'imagina-login'),
    ]);
    il_field_select($prefix . 'direction', __('Dirección', 'imagina-login'), [
        'vertical'   => __('Vertical (arriba → abajo)', 'imagina-login'),
        'horizontal' => __('Horizontal (izq → der)', 'imagina-login'),
        'diagonal1'  => __('Diagonal ↗', 'imagina-login'),
        'diagonal2'  => __('Diagonal ↙', 'imagina-login'),
    ]);
    il_field_color($prefix . 'color1', __('Color inicial', 'imagina-login'));
    il_field_color($prefix . 'color2', __('Color final', 'imagina-login'));
    echo '</div>';
    printf(
        '<div class="imagina-gradient-preview" data-il-gradient="%s" style="background: %s;"></div>',
        esc_attr($prefix),
        esc_attr(il_generate_gradient_css($opts[$prefix . 'type'], $opts[$prefix . 'direction'], $opts[$prefix . 'color1'], $opts[$prefix . 'color2']))
    );
}

/**
 * Controles de las transiciones de entrada
 */
function il_render_transition_controls() {
    echo '<div class="il-grid">';
    il_field_select('il_transition_type', __('Tipo de transición', 'imagina-login'), [
        'fade'      => __('Aparición gradual (Fade)', 'imagina-login'),
        'slidedown' => __('Deslizar desde arriba', 'imagina-login'),
        'zoom'      => __('Zoom suave', 'imagina-login'),
    ], __('Quien pide menos movimiento en su sistema no ve animaciones.', 'imagina-login'));
    echo '</div><div class="il-grid il-grid-2 il-anim-groups">';
    foreach (['logo' => __('Logo', 'imagina-login'), 'form' => __('Formulario', 'imagina-login')] as $part => $title) {
        echo '<fieldset class="il-subgroup"><legend>' . esc_html($title) . '</legend>';
        il_field_range('il_' . $part . '_transition_duration', __('Duración', 'imagina-login'), 0.1, 1.5, 0.05, 's');
        il_field_range('il_' . $part . '_transition_delay', __('Espera antes de empezar', 'imagina-login'), 0, 1, 0.05, 's');
        echo '</fieldset>';
    }
    echo '</div>';
    printf(
        '<div class="il-sequence"><span class="il-sequence-title">%1$s</span><span class="il-chip is-bg">%2$s</span><span class="il-chip is-logo" data-il-seq="logo"></span><span class="il-chip is-form" data-il-seq="form"></span></div>',
        esc_html__('Secuencia de animación', 'imagina-login'),
        esc_html__('Fondo: inmediato', 'imagina-login')
    );
}

/**
 * Estilos y script del panel
 */
function il_enqueue_admin_scripts($hook_suffix) {
    if ($hook_suffix !== 'settings_page_imagina-login-settings') {
        return;
    }
    wp_enqueue_style('imagina-login-admin', IL_URL . 'css/admin.css', [], IL_VERSION);
    if (il_source_blog_id()) {
        return; // Diseño compartido en la red: aquí no hay nada que editar
    }
    wp_enqueue_media();
    wp_enqueue_script('imagina-login-admin', IL_URL . 'js/admin.js', ['jquery'], IL_VERSION, true);
    wp_localize_script('imagina-login-admin', 'ilAdmin', [
        'resetUrl' => add_query_arg(['action' => 'il_reset_settings', '_wpnonce' => wp_create_nonce('il_reset_settings')], admin_url('admin-post.php')),
        'previewNonce' => wp_create_nonce('il_preview_store'),
        'presets' => array_map(function ($preset) { return $preset['settings']; }, il_presets()),
        'overlayTemplates' => ['fullscreen', 'glass'],
        'i18n' => [
            'selectImage' => __('Seleccionar imagen', 'imagina-login'),
            'useImage' => __('Usar esta imagen', 'imagina-login'),
            'noImage' => __('No hay imagen seleccionada', 'imagina-login'),
            'selectVideo' => __('Seleccionar video de fondo', 'imagina-login'),
            'useVideo' => __('Usar este video', 'imagina-login'),
            'noVideo' => __('No hay video seleccionado', 'imagina-login'),
            'videoHeavy' => __('Este video pesa mucho y puede tardar en verse. Si puedes, usa uno de menos de 10 MB.', 'imagina-login'),
            'change' => __('Cambiar', 'imagina-login'),
            'upload' => __('Subir', 'imagina-login'),
            'confirmReset' => __('¿Estás seguro de que quieres restaurar todas las configuraciones por defecto? Esta acción no se puede deshacer.', 'imagina-login'),
            'slidesTitle' => __('Imágenes de la presentación', 'imagina-login'),
            'slidesButton' => __('Usar estas imágenes', 'imagina-login'),
            'logo' => __('Logo', 'imagina-login'),
            'form' => __('Formulario', 'imagina-login'),
            'updating' => __('Actualizando…', 'imagina-login'),
            'updated' => __('Actualizado', 'imagina-login'),
            'updateFailed' => __('No se pudo actualizar', 'imagina-login'),
            'auto' => __('De la plantilla', 'imagina-login'),
            /* translators: %s: contrast ratio, e.g. 5.2 */
            'contrastOk' => __('Se lee bien (%s:1)', 'imagina-login'),
            /* translators: %s: contrast ratio, e.g. 2.9 */
            'contrastLow' => __('Se lee mal (%s:1, mínimo 4.5)', 'imagina-login'),
            'contrastFix' => __('Corregir', 'imagina-login'),
            'presetApplied' => __('Diseño aplicado. Revísalo en la vista previa y pulsa "Guardar cambios" para conservarlo.', 'imagina-login'),
        ],
    ]);
}
add_action('admin_enqueue_scripts', 'il_enqueue_admin_scripts');
