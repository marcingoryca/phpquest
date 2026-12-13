/* PHPQuest — opakowanie CodeMirror 5 */

import { Store } from './store.js';

export function createEditor(container, value, onChange = null) {
    if (!container) return null;
    if (!window.CodeMirror) {
        const pre = document.createElement('pre');
        pre.className = 'console';
        pre.textContent = value;
        container.appendChild(pre);
        return {
            getValue: () => pre.textContent,
            setValue: (next) => { pre.textContent = next; },
            focus: () => pre.focus(),
            refresh: () => {},
            getWrapper: () => pre,
            destroy: () => pre.remove(),
        };
    }

    const editor = window.CodeMirror(container, {
        value: value || '',
        mode: 'application/x-httpd-php',
        theme: 'phpquest',
        lineNumbers: Store.state.settings.lineNumbers !== false,
        lineWrapping: Boolean(Store.state.profile.wordWrap),
        indentUnit: Number(Store.state.profile.tabSize) || 4,
        tabSize: Number(Store.state.profile.tabSize) || 4,
        indentWithTabs: false,
        autoCloseBrackets: true,
        matchBrackets: true,
        styleActiveLine: true,
        viewportMargin: 30,
        extraKeys: {
            'Ctrl-Space': 'autocomplete',
            'Cmd-/': 'toggleComment',
            'Ctrl-/': 'toggleComment',
            Tab: (cm) => {
                if (cm.somethingSelected()) {
                    cm.indentSelection('add');
                } else {
                    cm.replaceSelection(' '.repeat(Number(Store.state.profile.tabSize) || 4), 'end');
                }
            },
        },
    });

    const applyFont = () => {
        const size = Number(Store.state.profile.editorFontSize) || 13;
        const wrap = editor.getWrapperElement();
        wrap.style.fontSize = `${size}px`;
        editor.refresh();
    };
    applyFont();

    if (typeof onChange === 'function') {
        editor.on('change', () => onChange(editor.getValue()));
    }

    return {
        getValue: () => editor.getValue(),
        setValue: (next) => {
            editor.setValue(next || '');
            editor.clearHistory();
        },
        replaceValue: (next) => {
            editor.setValue(next || '');
            editor.setCursor(editor.lineCount(), 0);
            editor.focus();
        },
        focus: () => editor.focus(),
        refresh: () => {
            applyFont();
            editor.refresh();
        },
        setOption: (name, val) => {
            editor.setOption(name, val);
            editor.refresh();
        },
        getWrapper: () => editor.getWrapperElement(),
        destroy: () => {
            const wrapper = editor.getWrapperElement();
            wrapper?.remove();
        },
        _cm: editor,
    };
}
