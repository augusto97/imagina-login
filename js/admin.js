/* Imagina Login — comportamiento del panel de ajustes */
jQuery(function ($) {
    'use strict';

    var $form = $('#il-settings-form');
    if (!$form.length) { return; }

    function t(key) { return (ilAdmin.i18n && ilAdmin.i18n[key]) || key; }
    function field(name) { return $form.find('[name="' + name + '"]'); }
    function value(name) {
        var $f = field(name);
        if ($f.is('[type="radio"]')) { return $f.filter(':checked').val(); }
        if ($f.is('[type="checkbox"]')) { return $f.prop('checked'); }
        return $f.val();
    }
    /** Cambiar un valor como si lo hiciera el usuario (avisa a la vista previa y a "sin guardar") */
    function setValue(name, newValue) {
        var $f = field(name);
        if (!$f.length) { return; }
        if ($f.is('[type="radio"]')) {
            $f = $f.filter('[value="' + newValue + '"]').prop('checked', true);
        } else if ($f.is('[type="checkbox"]')) {
            $f.prop('checked', !!newValue);
        } else {
            $f.val(newValue);
        }
        if ($f.length) {
            $f[0].dispatchEvent(new Event('input', { bubbles: true }));
            $f[0].dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    // ===== Lo que se ve según lo elegido =====
    function refreshVisibility() {
        $('.imagina-template-card').each(function () {
            $(this).toggleClass('active', $(this).find('input').prop('checked'));
        });
        ['body', 'logo'].forEach(function (target) {
            var type = value('il_' + target + '_bg_type');
            $('.imagina-option-panel[data-target="' + target + '"]').each(function () {
                $(this).toggleClass('active', this.dataset.type.split(' ').indexOf(type) !== -1);
            });
        });
        var overPhoto = isOverlay() && ['image', 'slideshow', 'video'].indexOf(value('il_body_bg_type')) !== -1;
        $('.il-overlay-hint').prop('hidden', !overPhoto);
    }
    function isOverlay() { return ilAdmin.overlayTemplates.indexOf(value('il_login_template')) !== -1; }

    $(document).on('change', '[data-il-reveal]', function () {
        $(this.dataset.ilReveal).prop('hidden', !this.checked);
    });

    // ===== Sliders =====
    $(document).on('input change', '.imagina-slider', function () {
        var atMin = this.dataset.minLabel && Number(this.value) <= Number(this.min);
        $(this).siblings('.imagina-slider-value').text(atMin ? this.dataset.minLabel : this.value + (this.dataset.unit || ''));
    });

    // ===== Colores =====
    $(document).on('input change', '.imagina-color-picker input[name]', function () {
        $(this).closest('.imagina-color-picker').find('.imagina-color-value').text(this.value.toUpperCase());
    });
    // Colores opcionales: el campo oculto guarda el valor (vacío = el de la plantilla)
    $(document).on('input', '[data-il-color-for]', function () { setValue(this.dataset.ilColorFor, this.value); });
    $(document).on('click', '[data-il-color-clear]', function () {
        setValue(this.dataset.ilColorClear, '');
        $(this).closest('.il-optional-color').find('[data-il-color-for]').trigger('focus');
    });
    $(document).on('change', '.il-optional-color input[type="hidden"]', function () {
        var $box = $(this).closest('.il-optional-color');
        if (this.value) { $box.find('[data-il-color-for]').val(this.value); }
        $box.find('.imagina-color-value').text(this.value ? this.value.toUpperCase() : t('auto'));
        $box.find('[data-il-color-clear]').prop('hidden', !this.value);
    });
    // Capa sobre la imagen o el video: color + opacidad → rgba()
    $(document).on('input', '.il-overlay input[type="color"], .il-overlay input[type="range"]', function () {
        var $box = $(this).closest('.il-overlay');
        var $color = $box.find('input[type="color"]');
        var $range = $box.find('input[type="range"]');
        if (this.type === 'color' && Number($range.val()) === 0) { $range.val(40).trigger('change'); }
        var rgb = toRgb($color.val());
        var alpha = Number($range.val()) / 100;
        setValue($box.find('input[type="hidden"]').attr('name'), alpha ? 'rgba(' + rgb.join(', ') + ', ' + alpha + ')' : 'transparent');
    });

    // ===== Degradados =====
    function refreshGradients() {
        var angles = { vertical: 'to bottom', horizontal: 'to right', diagonal1: '45deg', diagonal2: '-45deg' };
        $('[data-il-gradient]').each(function () {
            var p = this.dataset.ilGradient;
            var stops = value(p + 'color1') + ', ' + value(p + 'color2');
            this.style.background = value(p + 'type') === 'radial'
                ? 'radial-gradient(circle, ' + stops + ')'
                : 'linear-gradient(' + (angles[value(p + 'direction')] || 'to bottom') + ', ' + stops + ')';
            // Un degradado radial no tiene dirección
            field(p + 'direction').prop('disabled', false).closest('.il-field').toggle(value(p + 'type') !== 'radial');
        });
    }

    // ===== Contraste: ¿se lee bien? (WCAG: 4,5:1 para texto normal) =====
    function toRgb(hex) {
        return [1, 3, 5].map(function (i) { return parseInt(hex.substr(i, 2), 16); });
    }
    function luminance(hex) {
        var c = toRgb(hex).map(function (v) { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); });
        return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
    }
    function contrast(a, b) {
        a = luminance(a); b = luminance(b);
        return (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
    }
    /** Oscurecer o aclarar $color lo justo para que se lea sobre (o debajo de) $against */
    function readable(color, against) {
        var target = contrast('#000000', against) > contrast('#ffffff', against) ? 0 : 255;
        var rgb = toRgb(color);
        for (var i = 0; i <= 50; i++) {
            var hex = '#' + rgb.map(function (c) { return ('0' + Math.round(c + (target - c) * i / 50).toString(16)).slice(-2); }).join('');
            if (contrast(hex, against) >= 4.5) { return hex; }
        }
        return target ? '#ffffff' : '#000000';
    }
    /** Con qué color se compara cada uno, o null si en este diseño no aplica */
    function against(name) {
        if (name === 'il_button_color' || name === 'il_button_hover_color') { return value('il_button_text_color'); }
        if (name === 'il_field_text_color') { return value(name) ? (value('il_field_bg_color') || '#ffffff') : null; }
        if (isOverlay()) { return null; } // Etiquetas y enlaces se ajustan solos al fondo
        return value('il_card_color') || (name === 'il_link_color' ? '#f8f9fa' : '#ffffff');
    }
    function refreshContrast() {
        $('[data-il-contrast]').each(function () {
            var name = this.dataset.ilContrast;
            var other = against(name);
            var $box = $(this).empty();
            if (!other) { return; }
            var ratio = contrast(value(name), other);
            var ok = ratio >= 4.5;
            $box.toggleClass('is-low', !ok).append(
                $('<span>').text((ok ? '✓ ' : '⚠ ') + t(ok ? 'contrastOk' : 'contrastLow').replace('%s', (Math.floor(ratio * 10) / 10).toFixed(1)))
            );
            if (!ok) {
                $('<button type="button" class="il-link-btn">').text(t('contrastFix')).on('click', function () {
                    setValue(name, readable(value(name), other));
                }).appendTo($box);
            }
        });
    }

    // ===== Secuencia de animación =====
    function refreshSequence() {
        ['logo', 'form'].forEach(function (part) {
            var delay = parseFloat(value('il_' + part + '_transition_delay')) || 0;
            var duration = parseFloat(value('il_' + part + '_transition_duration')) || 0;
            $('[data-il-seq="' + part + '"]').text(t(part) + ': ' + delay.toFixed(2) + 's → ' + (delay + duration).toFixed(2) + 's');
        });
    }

    // ===== Imágenes y videos =====
    $(document).on('click', '.il-media-pick', function () {
        var $box = $(this).closest('.imagina-media-uploader');
        var kind = this.dataset.kind;
        var frame = wp.media({
            title: t(kind === 'video' ? 'selectVideo' : 'selectImage'),
            button: { text: t(kind === 'video' ? 'useVideo' : 'useImage') },
            multiple: false,
            library: { type: kind }
        });
        frame.on('select', function () {
            var file = frame.state().get('selection').first().toJSON();
            var $preview = $box.find('.imagina-media-preview').empty();
            if (kind === 'video') {
                $preview.append($('<video controls muted preload="metadata">').attr('src', file.url));
                var heavy = file.filesizeInBytes > 15 * 1024 * 1024;
                $('<p class="imagina-help">').text(file.filename + ' · ' + (file.filesizeHumanReadable || '') + (heavy ? '. ' + t('videoHeavy') : ''))
                    .toggleClass('il-status-error', heavy).appendTo($preview);
            } else {
                $preview.append($('<img alt="">').attr('src', (file.sizes && file.sizes.medium ? file.sizes.medium : file).url));
            }
            $box.find('.il-media-action').text(t('change'));
            $box.find('.il-media-remove').show();
            setValue($box.find('input[type="hidden"]').attr('name'), file.id);
        });
        frame.open();
    });
    // Quitar no pide confirmación: no borra el archivo y nada cambia hasta guardar
    $(document).on('click', '.il-media-remove', function () {
        var $box = $(this).closest('.imagina-media-uploader');
        var video = $box.find('.il-media-pick').data('kind') === 'video';
        $box.find('.imagina-media-preview').html(
            '<div class="imagina-media-empty"><span class="dashicons dashicons-' + (video ? 'video-alt3' : 'format-image') + '" aria-hidden="true"></span><p></p></div>'
        ).find('p').text(t(video ? 'noVideo' : 'noImage'));
        $box.find('.il-media-action').text(t('upload'));
        $(this).hide();
        setValue($box.find('input[type="hidden"]').attr('name'), '');
        $box.find('.il-media-pick').trigger('focus');
    });
    $(document).on('click', '.il-slides-button', function () {
        var $group = $(this).closest('.imagina-control-group');
        var frame = wp.media({ title: t('slidesTitle'), button: { text: t('slidesButton') }, multiple: 'add', library: { type: 'image' } });
        frame.on('open', function () {
            var selection = frame.state().get('selection');
            (value('il_body_slides') || '').split(',').filter(Boolean).forEach(function (id) {
                var attachment = wp.media.attachment(id);
                attachment.fetch();
                selection.add(attachment);
            });
        });
        frame.on('select', function () {
            var items = frame.state().get('selection').toJSON();
            $group.find('.il-slides-preview').empty().append(items.map(function (item) {
                return $('<img alt="">').attr('src', (item.sizes && item.sizes.thumbnail ? item.sizes.thumbnail : item).url);
            }));
            setValue('il_body_slides', items.map(function (item) { return item.id; }).join(','));
        });
        frame.open();
    });

    // ===== Diseños rápidos: rellenan el formulario; el usuario lo ve y decide si guarda =====
    $(document).on('click', '.il-preset', function () {
        var settings = ilAdmin.presets[this.dataset.preset];
        if (!settings) { return; }
        Object.keys(settings).forEach(function (name) { setValue(name, settings[name]); });
        $('.il-preset').removeClass('is-active');
        $(this).addClass('is-active');
        $('.il-preset-notice').text(t('presetApplied'));
    });

    $('.imagina-reset-btn').on('click', function () {
        if (window.confirm(t('confirmReset'))) {
            saving = true;
            window.location.href = ilAdmin.resetUrl;
        }
    });

    // ===== Pestañas =====
    // La pestaña activa viaja en la URL (il_tab) y en el "referer" del formulario:
    // al guardar se vuelve a la misma pestaña.
    var $tabs = $('.il-nav [role="tab"]');
    function showTab(id, focus) {
        var $tab = $tabs.filter('[data-tab="' + id + '"]');
        $tabs.attr({ 'aria-selected': 'false', tabindex: '-1' });
        $tab.attr({ 'aria-selected': 'true', tabindex: '0' });
        $('.il-panel').each(function () { this.hidden = this.dataset.tab !== id; });
        if (focus) { $tab.trigger('focus'); }
        var nav = $tab.parent()[0];
        if (nav.scrollWidth > nav.clientWidth) { nav.scrollLeft = $tab[0].offsetLeft - nav.offsetLeft - 40; }

        var url = new URL(window.location.href);
        ['settings-updated', 'il_reset', 'il_import', 'il_network'].forEach(function (k) { url.searchParams.delete(k); });
        url.searchParams.set('il_tab', id);
        window.history.replaceState(null, '', url);
        $form.find('input[name="_wp_http_referer"]').val(url.pathname + url.search);

        var top = $('.il-layout').offset().top - 100;
        if (window.scrollY > top) { window.scrollTo({ top: Math.max(top, 0) }); }
    }
    $tabs.on('click', function () { showTab(this.dataset.tab, false); });
    $tabs.on('keydown', function (e) {
        var step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
        var i = $tabs.index(this);
        var next = step ? (i + step + $tabs.length) % $tabs.length : (e.key === 'Home' ? 0 : (e.key === 'End' ? $tabs.length - 1 : null));
        if (next === null) { return; }
        e.preventDefault();
        showTab($tabs[next].dataset.tab, true);
    });

    // ===== Vista previa: el login real con los ajustes sin guardar =====
    var $drawer = $('#il-preview-drawer');
    var $iframe = $drawer.find('iframe');
    var $stage = $drawer.find('.il-preview-stage');
    var $toggle = $('#il-live-preview-toggle');
    var devices = { desktop: [1280, 800], tablet: [820, 1100], mobile: [390, 844] };
    var device = 'desktop';
    var timer = null;
    var request = null;
    var previewUrl = '';

    function fitPreview() {
        var size = devices[device];
        var scale = Math.min($stage.width() / size[0], $stage.height() / size[1], 1);
        $iframe.css({ width: size[0], height: size[1], transform: 'scale(' + scale + ')' });
    }
    function loadPreview() {
        if (!previewUrl) { return; }
        var url = new URL(previewUrl);
        var screen = $drawer.find('.il-preview-screen').val();
        if (screen !== 'login') { url.searchParams.set('action', screen); }
        $iframe.attr('src', url.toString());
    }
    function refreshPreview() {
        if ($drawer.prop('hidden')) { return; }
        if (request) { request.abort(); }
        $drawer.find('.il-preview-status').text(t('updating'));
        var settings = {};
        $form.serializeArray().forEach(function (f) {
            // Las redirecciones (nombres con "[") no se ven en la vista previa
            if (f.name.indexOf('il_') === 0 && f.name.indexOf('[') === -1) { settings[f.name] = f.value; }
        });
        request = $.post(window.ajaxurl, { action: 'il_preview_store', _ajax_nonce: ilAdmin.previewNonce, settings: settings })
            .done(function (res) {
                if (!res || !res.success) { $drawer.find('.il-preview-status').text(t('updateFailed')); return; }
                previewUrl = res.data.url;
                loadPreview();
            })
            .fail(function (xhr) {
                if (xhr.statusText !== 'abort') { $drawer.find('.il-preview-status').text(t('updateFailed')); }
            });
    }
    function togglePreview(open) {
        $drawer.prop('hidden', !open);
        $toggle.attr('aria-pressed', String(open));
        $('body').toggleClass('il-preview-open', open);
        if (open) {
            fitPreview();
            refreshPreview();
            $drawer.trigger('focus');
        } else {
            $toggle.trigger('focus');
        }
    }
    $iframe.on('load', function () {
        if (!this.src) { return; }
        $drawer.find('.il-preview-status').text(t('updated'));
        // Con el foco dentro del login de muestra, las teclas no llegan a esta página
        $(this.contentDocument).on('keydown', closeOnEscape);
    });
    $toggle.on('click', function () { togglePreview($drawer.prop('hidden')); });
    $drawer.on('click', '.il-preview-close', function () { togglePreview(false); });
    function closeOnEscape(e) {
        // Salvo que haya una ventana de medios abierta encima
        if (e.key === 'Escape' && !$drawer.prop('hidden') && !$('.media-modal:visible').length) { togglePreview(false); }
    }
    $(document).on('keydown', closeOnEscape);
    $drawer.on('click', '[data-device]', function () {
        device = this.dataset.device;
        $drawer.find('[data-device]').attr('aria-pressed', 'false');
        $(this).attr('aria-pressed', 'true');
        fitPreview();
    });
    $drawer.on('change', '.il-preview-screen', loadPreview);
    $(window).on('resize', fitPreview);

    // ===== Cambios sin guardar =====
    function formState() {
        // Solo cuentan los ajustes del plugin (el "referer" cambia al cambiar de pestaña)
        return $.param($form.serializeArray().filter(function (f) { return f.name.indexOf('il_') === 0; }));
    }
    var savedState = formState();
    var saving = false;

    function refreshAll() {
        refreshVisibility();
        refreshGradients();
        refreshContrast();
        refreshSequence();
    }
    var frameRequest = null;
    $form.on('input change', function () {
        // Un diseño rápido cambia muchos campos a la vez: se repinta una sola vez
        cancelAnimationFrame(frameRequest);
        frameRequest = requestAnimationFrame(function () {
            refreshAll();
            $('.imagina-login-admin').toggleClass('is-dirty', formState() !== savedState);
        });
        clearTimeout(timer);
        timer = setTimeout(refreshPreview, 600);
    });
    $form.on('submit', function () { saving = true; });
    $(window).on('beforeunload', function (e) {
        if (saving || formState() === savedState) { return; }
        e.preventDefault();
        e.returnValue = '';
        return '';
    });

    refreshAll();
    showTab($tabs.filter('[aria-selected="true"]').data('tab'), false);
});
