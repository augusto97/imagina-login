/**
 * Imagina Login — página de acceso.
 * El login se ve y funciona sin este archivo; aquí solo van los detalles:
 * textos de ejemplo, orden de algunos elementos y fondo en movimiento.
 */
(function () {
    'use strict';

    var holder = document.getElementById('il-config');
    var config = {};
    try {
        config = JSON.parse((holder && holder.getAttribute('data-config')) || '{}');
    } catch (e) { /* sin datos: no hay nada que añadir */ }

    var box = document.getElementById('login');
    if (box && !document.querySelector('main, [role="main"]')) {
        box.setAttribute('role', 'main');
    }

    // Textos de ejemplo dentro de los campos (WordPress no ofrece un filtro para ellos)
    var placeholders = config.placeholders || {};
    Object.keys(placeholders).forEach(function (id) {
        var field = document.getElementById(id);
        if (field) { field.setAttribute('placeholder', placeholders[id]); }
    });

    // El mensaje de bienvenida es parte del formulario
    var welcome = document.querySelector('.il-welcome-message');
    var form = document.getElementById('loginform');
    if (welcome && form) { form.insertBefore(welcome, form.firstChild); }

    // El selector de idioma está fuera de #login y desplazaba la tarjeta: pasa a ser parte del pie
    var language = document.querySelector('.language-switcher');
    if (language && box) { box.appendChild(language); }

    if (config.background) { startBackground(config.background, config.i18n || {}); }

    function startBackground(bg, i18n) {
        var mobile = window.matchMedia('(max-width: 768px)').matches;
        var connection = navigator.connection || {};
        // Sin movimiento para quien lo pidió en su sistema, ni descargas extra con ahorro de datos
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || connection.saveData) { return; }
        // En móvil la barra lateral tapa el fondo, y un video gasta demasiados datos
        if (mobile && (bg.type !== 'slideshow' || document.body.classList.contains('il-sidebar'))) { return; }

        var player = bg.type === 'slideshow' ? slideshow(bg) : video(bg);
        var paused = false;
        try { paused = localStorage.getItem('il-bg-paused') === '1'; } catch (e) { /* navegación privada */ }

        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'il-bg-toggle';
        button.innerHTML = '<svg class="il-icon-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4h4v16H6zM14 4h4v16h-4z"/></svg>' +
            '<svg class="il-icon-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4l13 8-13 8z"/></svg>';
        document.body.appendChild(button);
        document.body.classList.add('il-has-bg-toggle');

        function render() {
            button.classList.toggle('is-paused', paused);
            button.setAttribute('aria-label', paused ? i18n.play : i18n.pause);
            button.title = paused ? i18n.play : i18n.pause;
            if (paused) { player.pause(); } else { player.play(); }
        }
        button.addEventListener('click', function () {
            paused = !paused;
            try { localStorage.setItem('il-bg-paused', paused ? '1' : '0'); } catch (e) { /* se olvida al recargar */ }
            render();
        });
        render();
    }

    /**
     * Presentación: la primera imagen ya es el fondo de la página. Cada una de las siguientes
     * se descarga justo antes de mostrarla (antes se descargaban todas al abrir el login).
     */
    function slideshow(bg) {
        var small = Math.max(window.innerWidth, window.innerHeight * 1.5) * Math.min(window.devicePixelRatio || 1, 1.5) <= 1536;
        var urls = bg.slides.map(function (slide) { return slide[small ? 1 : 0]; });
        var stage = document.createElement('div');
        var layers = [];
        var current = 0;
        var timer = null;
        stage.id = 'il-slideshow';
        stage.setAttribute('aria-hidden', 'true');
        document.body.appendChild(stage);
        layers[0] = addLayer(0);
        layers[0].classList.add('is-active');

        function addLayer(index) {
            var layer = document.createElement('div');
            layer.className = 'il-slide';
            layer.style.backgroundImage = 'url("' + urls[index].replace(/"/g, '%22') + '")';
            stage.appendChild(layer);
            return layer;
        }
        function show(index) {
            layers[index] = layers[index] || addLayer(index);
            layers[index].getBoundingClientRect(); // fuerza el estado inicial para que haya fundido
            layers[current].classList.remove('is-active');
            layers[index].classList.add('is-active');
            current = index;
        }
        function next() {
            var index = (current + 1) % urls.length;
            if (document.hidden) { return schedule(); }
            if (layers[index]) { show(index); return schedule(); }
            var image = new Image();
            image.onload = function () {
                if (timer) { show(index); schedule(); }
            };
            image.onerror = function () {
                urls.splice(index, 1);
                layers.splice(index, 1);
                if (index < current) { current--; }
                if (timer && urls.length > 1) { schedule(); }
            };
            image.src = urls[index];
        }
        function schedule() {
            clearTimeout(timer);
            timer = setTimeout(next, bg.interval);
        }
        return {
            play: schedule,
            pause: function () { clearTimeout(timer); timer = null; }
        };
    }

    /**
     * Video: archivo propio, YouTube o Vimeo. No se descarga nada si se dejó en pausa.
     */
    function video(bg) {
        var wrap = null;
        var el = null;
        var playing = false;

        function load() {
            wrap = document.createElement('div');
            wrap.id = 'login-background-video';
            wrap.className = 'il-video-' + bg.type;
            wrap.setAttribute('aria-hidden', 'true');
            var ready = function () { wrap.classList.add('loaded'); };
            if (bg.type === 'file') {
                el = document.createElement('video');
                el.muted = el.loop = el.autoplay = el.playsInline = true;
                el.setAttribute('muted', '');
                el.setAttribute('playsinline', '');
                el.setAttribute('disablepictureinpicture', '');
                el.addEventListener('canplay', ready);
            } else {
                el = document.createElement('iframe');
                el.setAttribute('allow', 'autoplay; encrypted-media');
                el.setAttribute('tabindex', '-1');
                el.title = '';
                // Espera a que desaparezca la interfaz de carga del reproductor
                el.addEventListener('load', function () {
                    setTimeout(ready, 1200);
                    if (!playing) { send(false); }
                });
                setTimeout(ready, 4000);
            }
            el.src = bg.src;
            wrap.appendChild(el);
            document.body.appendChild(wrap);
        }
        function send(play) {
            if (bg.type === 'file') {
                if (play) {
                    var started = el.play();
                    if (started && started.catch) { started.catch(function () { /* el navegador no permite reproducir */ }); }
                } else {
                    el.pause();
                }
                return;
            }
            var youtube = bg.type === 'youtube';
            el.contentWindow.postMessage(
                JSON.stringify(youtube ? { event: 'command', func: play ? 'playVideo' : 'pauseVideo', args: '' } : { method: play ? 'play' : 'pause' }),
                youtube ? 'https://www.youtube-nocookie.com' : 'https://player.vimeo.com'
            );
        }
        return {
            play: function () { playing = true; if (el) { send(true); } else { load(); } },
            pause: function () { playing = false; if (el) { send(false); } }
        };
    }
})();
