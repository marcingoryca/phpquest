/* PHPQuest — app shell, routing and bootstrap */

import { bootstrap } from './api.js';
import { Data } from './data.js';
import { Store } from './store.js';
import { icon, brandMark } from './icons.js';
import { dashboardView } from './views/dashboard.js';
import { modulesView, mountModules, moduleView } from './views/modules.js';
import { lessonView } from './views/lesson.js';
import { playgroundView } from './views/playground.js';
import { achievementsView } from './views/achievements.js';
import { settingsView, mountSettings } from './views/settings.js';
import { openSearch, closeSearch } from './search.js';
import { escapeHtml, formatNumber, go, initials, scrollTop, toast } from './util.js';
import { t, getLang, syncButtons, onLangChange } from './i18n.js';

const app = document.getElementById('app');
let currentRoute = '';

function navLink(route, label, iconName, badge = '') {
    return `<a class="nav-link" href="#/${route}" data-nav="${route}">${icon(iconName)}<span>${label}</span>${badge ? `<span class="nav-badge">${badge}</span>` : ''}</a>`;
}

function shellHtml() {
    const done = Store.completedCount();
    const total = Data.totals.lessons || 50;
    const xp = Store.totalXp();
    const streak = Store.currentStreak();
    const pct = Math.round((done / total) * 100);
    return `
    <div class="app-shell">
        <div class="sidebar-scrim" data-scrim></div>
        <aside class="sidebar" data-sidebar aria-label="${t('Nawigacja główna', 'Main navigation')}">
            <a class="brand" href="#/dashboard">
                ${brandMark()}
                <span class="brand-text">
                    <span class="brand-name">PHPQuest</span>
                    <span class="brand-tag">${t('Interaktywna akademia', 'Interactive academy')}</span>
                </span>
            </a>
            <nav class="nav">
                <div class="nav-section">${t('Nauka', 'Learn')}</div>
                ${navLink('dashboard', t('Pulpit', 'Dashboard'), 'dashboard')}
                ${navLink('modules', t('Moduły', 'Modules'), 'modules', String(Data.modules.length))}
                ${navLink('playground', 'Playground', 'playground')}
                <div class="nav-section">${t('Postęp', 'Progress')}</div>
                ${navLink('achievements', t('Osiągnięcia', 'Achievements'), 'trophy')}
                ${navLink('settings', t('Ustawienia', 'Settings'), 'settings')}
            </nav>
            <div class="sidebar-foot">
                <div class="sidebar-progress">
                    <div class="sidebar-progress-head">
                        <span>${t('Twój postęp', 'Your progress')}</span>
                        <strong data-side-pct>${pct}%</strong>
                    </div>
                    <div class="progress" role="progressbar" aria-valuenow="${pct}" aria-valuemin="0" aria-valuemax="100">
                        <span class="progress-fill" data-side-bar style="width:${pct}%"></span>
                    </div>
                    <div class="sidebar-progress-foot">
                        <span data-side-lessons>${done} / ${total} ${t('lekcji', 'lessons')}</span>
                        <span data-side-xp>${formatNumber(xp)} XP</span>
                    </div>
                </div>
                <div class="sidebar-theme">
                    <span class="sidebar-theme-label">${icon('sun')} <span>${t('Motyw', 'Theme')}</span></span>
                    <button class="icon-btn" type="button" data-theme-toggle aria-label="${t('Przełącz motyw', 'Toggle theme')}">${icon('moon')}</button>
                </div>
                <div class="tiny muted" style="padding:0 8px;font-size:10.5px">PHPQuest 1.0 · ${total} ${t('lekcji', 'lessons')} · PHP ${escapeHtml(window.PHPQUEST?.php || '8.4')}</div>
            </div>
        </aside>

        <div class="main-wrap">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="icon-btn menu-btn" type="button" data-menu aria-label="${t('Otwórz menu', 'Open menu')}">${icon('menu')}</button>
                    <div class="crumbs" data-crumbs>
                        <span class="current">${t('Pulpit', 'Dashboard')}</span>
                    </div>
                </div>
                <div class="topbar-right">
                    <div class="lang-switch" role="group" aria-label="${t('Język interfejsu', 'Interface language')}">
                        <button class="lang-btn" type="button" data-lang-btn="pl" aria-pressed="${getLang() === 'pl' ? 'true' : 'false'}">PL</button>
                        <button class="lang-btn" type="button" data-lang-btn="en" aria-pressed="${getLang() === 'en' ? 'true' : 'false'}">EN</button>
                    </div>
                    <button class="search-trigger" type="button" data-search aria-label="${t('Szukaj (Ctrl+K)', 'Search (Ctrl+K)')}">
                        ${icon('search')}
                        <span>${t('Szukaj…', 'Search…')}</span>
                        <kbd class="kbd">Ctrl K</kbd>
                    </button>
                    <span class="pill pill-streak" title="${t('Seria dni nauki', 'Learning streak')}">${icon('flame')} <span data-streak>${streak}</span></span>
                    <span class="pill pill-xp" title="${t('Punkty doświadczenia', 'Experience points')}">${icon('bolt')} <span data-xp>${formatNumber(xp)} XP</span></span>
                    <a class="icon-btn" href="#/settings" aria-label="${t('Profil i ustawienia', 'Profile and settings')}">${icon('user')}</a>
                </div>
            </header>
            <main id="main-content" class="main" tabindex="-1" data-view></main>
        </div>
    </div>`;
}

function updateNav(route) {
    document.querySelectorAll('[data-nav]').forEach((link) => {
        const key = link.dataset.nav;
        const active = route === key || (route === 'lesson' && key === 'modules') || (route === 'module' && key === 'modules');
        link.classList.toggle('is-active', active);
    });
}

function updateCrumbs(items) {
    const crumbs = document.querySelector('[data-crumbs]');
    if (!crumbs) return;
    crumbs.innerHTML = items.map((item, index) => {
        const last = index === items.length - 1;
        if (last) return `<span class="current">${escapeHtml(item.label)}</span>`;
        return item.href
            ? `<a href="${escapeHtml(item.href)}">${escapeHtml(item.label)}</a><span class="sep">/</span>`
            : `<span>${escapeHtml(item.label)}</span><span class="sep">/</span>`;
    }).join('');
}

export function refreshShell() {
    const done = Store.completedCount();
    const total = Data.totals.lessons || 50;
    const xp = Store.totalXp();
    const streak = Store.currentStreak();
    const pct = Math.round((done / total) * 100);

    const set = (selector, value) => {
        const node = document.querySelector(selector);
        if (node) node.textContent = value;
    };
    set('[data-side-pct]', `${pct}%`);
    set('[data-side-lessons]', `${done} / ${total} ${t('lekcji', 'lessons')}`);
    set('[data-side-xp]', `${formatNumber(xp)} XP`);
    set('[data-xp]', `${formatNumber(xp)} XP`);
    set('[data-streak]', String(streak));
    const bar = document.querySelector('[data-side-bar]');
    if (bar) bar.style.width = `${pct}%`;
    const progress = bar?.closest('.progress');
    if (progress) progress.setAttribute('aria-valuenow', String(pct));

    const themeButton = document.querySelector('[data-theme-toggle]');
    if (themeButton) {
        const resolved = document.documentElement.dataset.theme;
        themeButton.innerHTML = icon(resolved === 'light' ? 'sun' : 'moon');
    }
}

function notFoundView(message = t('Nie znaleźliśmy tej strony.', 'We could not find this page.')) {
    return `
        <div class="page">
            <div class="error-card">
                <div class="error-icon">${icon('compass')}</div>
                <h1>${t('Zabłądziliśmy w kodzie', 'We took a wrong turn')}</h1>
                <p>${escapeHtml(message)}</p>
                <a class="btn btn-primary" href="#/dashboard">${icon('dashboard')} ${t('Wróć na pulpit', 'Back to dashboard')}</a>
            </div>
        </div>`;
}

function route() {
    const main = document.querySelector('[data-view]');
    if (!main) return;
    const hash = location.hash.replace(/^#\/?/, '');
    const [name, param] = hash.split('/');
    const routeName = name || 'dashboard';
    currentRoute = routeName;

    let view = '';
    let title = t('PHPQuest — interaktywna akademia PHP', 'PHPQuest — an interactive PHP academy');
    let crumbs = [{ label: t('Pulpit', 'Dashboard') }];

    switch (routeName) {
        case 'dashboard':
            view = dashboardView();
            crumbs = [{ label: t('Pulpit', 'Dashboard') }];
            break;

        case 'modules':
            view = modulesView();
            title = t('Moduły — PHPQuest', 'Modules — PHPQuest');
            crumbs = [{ label: t('Pulpit', 'Dashboard'), href: '#/dashboard' }, { label: t('Moduły', 'Modules') }];
            break;

        case 'module': {
            view = moduleView(param) || notFoundView(t('Taki moduł nie istnieje w programie.', 'This module does not exist in the curriculum.'));
            const module = Data.module(param);
            if (module) {
                title = `${module.title} — PHPQuest`;
                crumbs = [{ label: t('Pulpit', 'Dashboard'), href: '#/dashboard' }, { label: t('Moduły', 'Modules'), href: '#/modules' }, { label: module.title }];
            }
            break;
        }

        case 'lesson': {
            view = lessonView(param) || notFoundView(t('Ta lekcja nie istnieje. Może adres jest nieaktualny?', 'This lesson does not exist. The address may be out of date.'));
            const lesson = Data.lesson(param);
            if (lesson) {
                title = `${lesson.title} — PHPQuest`;
                crumbs = [{ label: t('Pulpit', 'Dashboard'), href: '#/dashboard' }, { label: lesson.moduleTitle, href: `#/module/${lesson.moduleId}` }, { label: lesson.title }];
            }
            break;
        }

        case 'playground':
            view = playgroundView();
            title = t('Playground PHP — PHPQuest', 'PHP Playground — PHPQuest');
            crumbs = [{ label: t('Pulpit', 'Dashboard'), href: '#/dashboard' }, { label: 'Playground' }];
            break;

        case 'achievements':
            view = achievementsView();
            title = t('Osiągnięcia — PHPQuest', 'Achievements — PHPQuest');
            crumbs = [{ label: t('Pulpit', 'Dashboard'), href: '#/dashboard' }, { label: t('Osiągnięcia', 'Achievements') }];
            break;

        case 'settings':
            view = settingsView();
            title = t('Ustawienia — PHPQuest', 'Settings — PHPQuest');
            crumbs = [{ label: t('Pulpit', 'Dashboard'), href: '#/dashboard' }, { label: t('Ustawienia', 'Settings') }];
            break;

        default:
            view = notFoundView();
            crumbs = [{ label: t('Nie znaleziono', 'Not found') }];
    }

    document.title = title;
    updateNav(routeName);
    updateCrumbs(crumbs);
    document.querySelector('[data-sidebar]')?.classList.remove('is-open');
    document.querySelector('[data-scrim]')?.classList.remove('is-open');
    closeSearch();

    if (view && typeof view === 'object' && typeof view.html === 'string') {
        main.innerHTML = view.html;
        if (typeof view.mount === 'function') view.mount(main);
    } else {
        main.innerHTML = typeof view === 'string' ? view : notFoundView();
    }

    if (routeName === 'modules') mountModules(main);
    if (routeName === 'settings') mountSettings(main);

    syncButtons();
    scrollTop(false);
}

function bindShell() {
    document.querySelector('[data-search]')?.addEventListener('click', openSearch);
    document.querySelector('[data-menu]')?.addEventListener('click', () => {
        document.querySelector('[data-sidebar]')?.classList.add('is-open');
        document.querySelector('[data-scrim]')?.classList.add('is-open');
    });
    document.querySelector('[data-scrim]')?.addEventListener('click', () => {
        document.querySelector('[data-sidebar]')?.classList.remove('is-open');
        document.querySelector('[data-scrim]')?.classList.remove('is-open');
    });
    document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
        const current = document.documentElement.dataset.theme;
        Store.setTheme(current === 'light' ? 'dark' : 'light');
        refreshShell();
    });

    if (window.__phpquestShellBound) return;
    window.__phpquestShellBound = true;

    document.addEventListener('keydown', (event) => {
        const key = event.key.toLowerCase();
        if ((event.ctrlKey || event.metaKey) && key === 'k') {
            event.preventDefault();
            openSearch();
        }
        if ((event.ctrlKey || event.metaKey) && event.shiftKey && key === 'l') {
            event.preventDefault();
            const current = document.documentElement.dataset.theme;
            Store.setTheme(current === 'light' ? 'dark' : 'light');
            refreshShell();
        }
        if (event.key === 'Escape') {
            document.querySelector('[data-sidebar]')?.classList.remove('is-open');
            document.querySelector('[data-scrim]')?.classList.remove('is-open');
        }
    });

    window.addEventListener('hashchange', route);
}

function renderError(message) {
    app.innerHTML = `
        <div class="page">
            <div class="error-card">
                <div class="error-icon">${icon('alert')}</div>
                <h1>${t('Nie udało się wczytać PHPQuest', 'PHPQuest could not be loaded')}</h1>
                <p>${escapeHtml(message)}</p>
                <p class="tiny muted">${t('Sprawdź, czy serwer PHP działa i czy plik', 'Check that the PHP server is running and that')} <code>public/api.php</code> ${t('odpowiada. Odśwież stronę, aby spróbować ponownie.', 'responds. Reload the page to try again.')}</p>
                <button class="btn btn-primary" type="button" data-retry>${icon('refresh')} ${t('Spróbuj ponownie', 'Try again')}</button>
            </div>
        </div>`;
    app.classList.remove('is-booting');
    app.removeAttribute('aria-busy');
    app.querySelector('[data-retry]')?.addEventListener('click', () => location.reload());
}

async function loadCurriculum(lang) {
    const data = await bootstrap(lang);
    window.PHPQUEST = {
        php: data.server?.php || '8.4',
        time: data.server?.time || null,
        totals: data.curriculum?.totals || null,
    };
    Data.load(data.curriculum);
}

function mountShell() {
    app.innerHTML = shellHtml();
    app.classList.remove('is-booting');
    app.removeAttribute('aria-busy');
    bindShell();
    refreshShell();
    syncButtons();
    route();
}

async function boot() {
    try {
        Store.load();
        await loadCurriculum(getLang());
        if (!location.hash) {
            location.replace('#/dashboard');
        }
        mountShell();
        Store.subscribe(() => refreshShell());
        document.addEventListener('pq:progress', () => {
            refreshShell();
        });
    } catch (error) {
        renderError(error.message || t('Nieznany błąd.', 'Unknown error.'));
    }
}

onLangChange(async () => {
    try {
        await loadCurriculum(getLang());
        mountShell();
    } catch (error) {
        renderError(error.message || t('Nieznany błąd.', 'Unknown error.'));
    }
});

boot();
