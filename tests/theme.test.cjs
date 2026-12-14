const { readFileSync } = require('node:fs');
const { runInNewContext } = require('node:vm');
const assert = require('node:assert/strict');
const { test } = require('node:test');
const { join } = require('node:path');

const script = readFileSync(join(__dirname, '../public/assets/js/theme.js'), 'utf8');

function loadTheme(storage) {
    const panel = { hidden: true };
    const selector = {
        closest: () => panel,
        addEventListener: (_, listener) => { selector.change = listener; },
    };
    const document = {
        documentElement: { dataset: {} },
        addEventListener: (_, listener) => listener(),
        getElementById: () => selector,
        querySelector: () => null,
    };
    runInNewContext(script, { document, localStorage: storage });
    return { selector, panel, root: document.documentElement.dataset };
}

test('selecciona los tres temas y conserva la preferencia al navegar', () => {
    const values = new Map();
    const storage = { getItem: key => values.get(key), setItem: (key, value) => values.set(key, value) };
    const page = loadTheme(storage);
    assert.equal(page.root.theme, 'system');
    assert.equal(page.panel.hidden, false);
    for (const theme of ['dark', 'light', 'system']) {
        page.selector.value = theme;
        page.selector.change();
        assert.equal(page.root.theme, theme);
        assert.equal(loadTheme(storage).selector.value, theme);
    }
});

test('tolera almacenamiento bloqueado y mantiene el tema para la página actual', () => {
    const blocked = () => { throw new Error('almacenamiento bloqueado'); };
    const page = loadTheme({ getItem: blocked, setItem: blocked });
    assert.equal(page.root.theme, 'system');
    page.selector.value = 'dark';
    page.selector.change();
    assert.equal(page.root.theme, 'dark');
});
