/* Phpquest — PL / EN language layer. */
const KEY = 'phpquest-lang';

function readInitial() {
    try {
        const query = new URLSearchParams(location.search).get('lang');
        if (query === 'en' || query === 'pl') return query;
    } catch (error) { /* ignore */ }
    try {
        const saved = localStorage.getItem(KEY);
        if (saved === 'en' || saved === 'pl') return saved;
    } catch (error) { /* ignore */ }
    return 'pl';
}

let lang = readInitial();
const listeners = new Set();

export function getLang() {
    return lang;
}

export function isEn() {
    return lang === 'en';
}

export function t(pl, en) {
    return lang === 'en' ? en : pl;
}

export function onLangChange(fn) {
    listeners.add(fn);
    return () => listeners.delete(fn);
}

export function syncButtons() {
    document.querySelectorAll('[data-lang-btn]').forEach((button) => {
        const active = button.getAttribute('data-lang-btn') === lang;
        button.classList.toggle('is-active', active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
    document.documentElement.lang = lang;
}

export function setLang(next) {
    const target = next === 'en' ? 'en' : 'pl';
    if (target === lang) {
        syncButtons();
        return;
    }
    lang = target;
    try { localStorage.setItem(KEY, target); } catch (error) { /* ignore */ }
    try {
        const url = new URL(location.href);
        if (target === 'pl') url.searchParams.delete('lang');
        else url.searchParams.set('lang', target);
        history.replaceState(null, '', url.toString());
    } catch (error) { /* ignore */ }
    document.documentElement.lang = target;
    syncButtons();
    listeners.forEach((fn) => {
        try { fn(target); } catch (error) { console.error(error); }
    });
}

document.addEventListener('click', (event) => {
    const button = event.target.closest ? event.target.closest('[data-lang-btn]') : null;
    if (!button) return;
    const next = button.getAttribute('data-lang-btn');
    if (next && next !== lang) setLang(next);
});

syncButtons();
