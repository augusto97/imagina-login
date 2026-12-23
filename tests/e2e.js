/**
 * Pruebas en el navegador (Playwright). CAMBIAN LOS AJUSTES: solo en un sitio de pruebas.
 *
 *   WP_URL=http://localhost:8080 WP_USER=admin WP_PASS=admin node tests/e2e.js
 */
const { chromium } = require('playwright');

const URL_BASE = process.env.WP_URL || 'http://localhost:8080';
const USER = process.env.WP_USER || 'admin';
const PASS = process.env.WP_PASS || 'admin';
const SETTINGS = URL_BASE + '/wp-admin/options-general.php?page=imagina-login-settings';
const TEMPLATES = ['classic', 'boxed', 'glass', 'fullscreen', 'split', 'sidebar-left', 'sidebar', 'sidebar-half-left', 'sidebar-half'];

let failed = 0;
function check(name, ok, detail) {
    if (!ok) { failed++; }
    console.log((ok ? 'OK    ' : 'FALLA ') + name + (!ok && detail !== undefined ? '  → ' + detail : ''));
}

async function login(page) {
    await page.goto(URL_BASE + '/wp-login.php');
    await page.fill('#user_login', USER);
    await page.fill('#user_pass', PASS);
    await Promise.all([page.waitForNavigation(), page.click('#wp-submit')]);
}

(async () => {
    const browser = await chromium.launch(process.env.CHROMIUM ? { executablePath: process.env.CHROMIUM } : {});
    const admin = await (await browser.newContext({ viewport: { width: 1400, height: 900 } })).newPage();
    const errors = [];
    admin.on('pageerror', (e) => errors.push(e.message));
    admin.on('dialog', (d) => d.accept());

    await login(admin);
    check('se puede entrar', /wp-admin/.test(admin.url()), admin.url());

    // Guardar conserva los valores
    await admin.goto(SETTINGS + '&il_tab=form');
    await admin.fill('[name="il_text_button"]', 'Entrar "ya" \\o/');
    await admin.fill('[name="il_placeholder_username"]', 'nombre@ejemplo.com');
    await admin.click('#il-tab-advanced');
    const css = '.x::before { content: "\\2192"; }\n@media (width <= 600px) { .x { color: red; } }';
    await admin.fill('[name="il_custom_css"]', css);
    await Promise.all([admin.waitForNavigation(), admin.click('.imagina-save-btn')]);
    check('vuelve a la misma pestaña al guardar', await admin.isVisible('#il-panel-advanced'));
    check('el CSS se guarda sin cambios', (await admin.inputValue('[name="il_custom_css"]')).replace(/\r/g, '') === css);
    check('los textos se guardan sin cambios', await admin.inputValue('[name="il_text_button"]') === 'Entrar "ya" \\o/');

    // Contraste
    await admin.click('#il-tab-style');
    if (!(await admin.isChecked('[name="il_use_custom_colors"]'))) { await admin.check('[name="il_use_custom_colors"]'); }
    await admin.fill('[name="il_button_color"]', '#ffd000');
    await admin.click('[data-il-contrast="il_button_color"] button');
    // El aviso se repinta en el siguiente fotograma
    const fixed = await admin.waitForSelector('[data-il-contrast="il_button_color"]:not(.is-low)', { timeout: 3000 }).then(() => true, () => false);
    check('"Corregir" deja un color legible', fixed);

    // Vista previa
    await admin.click('#il-live-preview-toggle');
    const frame = admin.frameLocator('#il-preview-drawer iframe');
    await frame.locator('#wp-submit').waitFor({ timeout: 10000 });
    check('la vista previa muestra el login', await frame.locator('#wp-submit').inputValue() === 'Entrar "ya" \\o/');
    await admin.keyboard.press('Escape');
    check('Escape cierra la vista previa', await admin.isHidden('#il-preview-drawer'));
    check('el panel no tiene errores de JavaScript', !errors.length, errors.join(' | '));

    // Todas las plantillas: el formulario cabe, se puede usar y el pie es accesible en un móvil bajo
    for (const template of TEMPLATES) {
        await admin.goto(SETTINGS + '&il_tab=design');
        await admin.check(`[name="il_login_template"][value="${template}"]`, { force: true });
        await Promise.all([admin.waitForNavigation(), admin.click('.imagina-save-btn')]);
        for (const [width, height] of [[1280, 800], [360, 560]]) {
            const page = await (await browser.newContext({ viewport: { width, height }, reducedMotion: 'reduce' })).newPage();
            await page.goto(URL_BASE + '/wp-login.php');
            const result = await page.evaluate(() => {
                const problems = [];
                if (document.documentElement.scrollWidth > innerWidth) { problems.push('desborda a lo ancho'); }
                for (const selector of ['#user_login', '#user_pass', '#wp-submit', '#backtoblog a']) {
                    const element = document.querySelector(selector);
                    element.scrollIntoView({ block: 'center' });
                    const box = element.getBoundingClientRect();
                    const top = document.elementFromPoint(box.left + box.width / 2, box.top + box.height / 2);
                    if (!top || !(element === top || element.contains(top))) { problems.push(selector + ' tapado o fuera de la pantalla'); }
                }
                return { problems, name: document.body.className };
            });
            check(`${template} en ${width}×${height}`, !result.problems.length && result.name.includes('template-' + template), result.problems.join(', ') || result.name);
            await page.context().close();
        }
    }

    // Error de contraseña: aparece encima del formulario
    const page = await (await browser.newContext()).newPage();
    await page.goto(URL_BASE + '/wp-login.php');
    await page.fill('#user_login', 'no-existe');
    await page.fill('#user_pass', 'x');
    await Promise.all([page.waitForNavigation(), page.click('#wp-submit')]);
    check('el error se ve encima del formulario', await page.evaluate(() => {
        const error = document.querySelector('#login_error').getBoundingClientRect();
        return error.height > 0 && error.bottom <= document.querySelector('#loginform').getBoundingClientRect().top + 1;
    }));

    await browser.close();
    console.log(failed ? `\n${failed} pruebas fallaron` : '\nTodo correcto');
    process.exit(failed ? 1 : 0);
})().catch((error) => { console.error(error); process.exit(1); });
