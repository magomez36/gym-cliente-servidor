const { readFileSync } = require('node:fs');
const { runInNewContext } = require('node:vm');
const assert = require('node:assert/strict');
const { test } = require('node:test');
const { join } = require('node:path');

const script = readFileSync(join(__dirname, '../public/assets/js/theme.js'), 'utf8');

// DOM mínimo con un selector de tres botones: sol, luna y monitor.
function loadTheme(storage) {
    const attributes = (element) => {
        element.attrs = {};
        element.setAttribute = (name, value) => { element.attrs[name] = value; };
        element.getAttribute = (name) => element.attrs[name];
        return element;
    };
    const options = ['light', 'dark', 'system'].map((value) => attributes({ dataset: { themeValue: value } }));
    for (const option of options) {
        option.closest = () => option;
    }
    const group = attributes({
        hidden: true,
        dataset: {},
        querySelectorAll: () => options,
        addEventListener: (_, listener) => { group.click = listener; },
    });
    const document = {
        documentElement: { dataset: {} },
        addEventListener: (_, listener) => listener(),
        querySelectorAll: () => [group],
        querySelector: () => null,
    };
    runInNewContext(script, { document, localStorage: storage });
    const choose = (value) => group.click({ target: options.find((option) => option.dataset.themeValue === value) });
    const pressed = () => options.filter((option) => option.attrs['aria-pressed'] === 'true')
        .map((option) => option.dataset.themeValue);
    return { group, choose, pressed, root: document.documentElement.dataset };
}

function memoryStorage(initial = {}) {
    const values = new Map(Object.entries(initial));
    return { getItem: (key) => values.get(key) ?? null, setItem: (key, value) => values.set(key, value), values };
}

test('sin preferencia guardada usa el tema del sistema y muestra el selector', () => {
    const page = loadTheme(memoryStorage());
    assert.equal(page.root.theme, 'system');
    assert.equal(page.group.hidden, false);
    assert.deepEqual(page.pressed(), ['system']);
});

test('sol, luna y sistema se aplican, se marcan y persisten al navegar', () => {
    const storage = memoryStorage();
    const page = loadTheme(storage);
    for (const theme of ['dark', 'light', 'system']) {
        page.choose(theme);
        assert.equal(page.root.theme, theme);
        assert.deepEqual(page.pressed(), [theme]);
        assert.equal(storage.values.get('pulso-theme'), theme);
        const next = loadTheme(storage);
        assert.equal(next.root.theme, theme);
        assert.deepEqual(next.pressed(), [theme]);
    }
});

test('ignora valores guardados inválidos', () => {
    const page = loadTheme(memoryStorage({ 'pulso-theme': 'neon' }));
    assert.equal(page.root.theme, 'system');
});

test('tolera almacenamiento bloqueado y mantiene el tema para la página actual', () => {
    const blocked = () => { throw new Error('almacenamiento bloqueado'); };
    const page = loadTheme({ getItem: blocked, setItem: blocked });
    assert.equal(page.root.theme, 'system');
    page.choose('dark');
    assert.equal(page.root.theme, 'dark');
    assert.deepEqual(page.pressed(), ['dark']);
});
