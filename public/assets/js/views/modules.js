/* PHPQuest — lista modułów i widok modułu */

import { t } from '../i18n.js';

import { Data } from '../data.js';
import { Store } from '../store.js';
import { icon } from '../icons.js';
import { escapeHtml, formatMinutes, formatNumber, pct, renderProgress } from '../util.js';
import { breadcrumbs, lessonRow, moduleCard, sectionHead } from '../components.js';

export function modulesView() {
    const done = Store.completedCount();
    const total = Data.totals.lessons || Data.lessons.length;
    const minutes = Data.totals.minutes || Data.modules.reduce((sum, m) => sum + (m.totalMinutes || 0), 0);
    const xp = Data.totals.xp || Data.lessons.reduce((sum, lesson) => sum + lesson.xp, 0);

    return `
        <div class="page">
            <div class="playground-hero">
                <div>
                    <span class="eyebrow">${icon('modules')} ${t("Program nauczania", "Curriculum")}</span>
                    <h1>${t("Wszystkie moduły", "All modules")}</h1>
                    <p>${t("Kompletny kurs PHP 8.4: składnia, kolekcje, funkcje, sieć, OOP, bazy danych, testy, bezpieczeństwo i architektura. Każda lekcja kończy się realnym zadaniem sprawdzanym przez serwer.", "Complete PHP 8.4 course: syntax, collections, functions, networking, OOP, databases, tests, security and architecture. Each lesson ends with a real task checked by the server.")}</p>
                </div>
                <div class="hero-actions">
                    <span class="pill pill-xp">${icon('bolt')} ${formatNumber(xp)} XP ${t("do zdobycia", "to earn")}</span>
                    <span class="pill">${icon('clock')} ${formatMinutes(minutes)}</span>
                </div>
            </div>

            <div class="stats-grid stats-grid--3">
                <div class="stat-card">
                    <span class="stat-icon green">${icon('checkCircle')}</span>
                    <div class="stat-body"><div class="stat-value">${done}<small>/ ${total}</small></div><div class="stat-label">${t("Ukończone lekcje", "Completed lessons")}</div></div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon">${icon('layers')}</span>
                    <div class="stat-body"><div class="stat-value">${Data.modules.length}</div><div class="stat-label">${t("Modułów tematycznych", "Thematic modules")}</div></div>
                </div>
                <div class="stat-card">
                    <span class="stat-icon cyan">${icon('code')}</span>
                    <div class="stat-body"><div class="stat-value">${total}</div><div class="stat-label">${t("Zadań z testami", "Test tasks")}</div></div>
                </div>
            </div>

            <div class="filter-row" style="margin-top:22px">
                <button class="chip is-active" type="button" data-module-filter="all">${t("Wszystkie", "All")}</button>
                <button class="chip" type="button" data-module-filter="Początkujący">${t("Początkujący", "Beginner")}</button>
                <button class="chip" type="button" data-module-filter="Średni">${t("Średni", "Medium")}</button>
                <button class="chip" type="button" data-module-filter="Zaawansowany">${t("Zaawansowany", "Advanced")}</button>
                <button class="chip" type="button" data-module-filter="Ekspert">${t("Ekspert", "Expert")}</button>
                <span class="spacer"></span>
                <a class="link-more" href="#/dashboard">${icon('dashboard')} ${t("Pulpit", "Dashboard")}</a>
            </div>

            <div class="cards-grid" style="margin-top:14px" data-module-grid>
                ${Data.modules.map((module) => `<div data-module-level="${escapeHtml(module.level)}">${moduleCard(module)}</div>`).join('')}
            </div>
        </div>`;
}

export function mountModules(root) {
    const grid = root.querySelector('[data-module-grid]');
    if (!grid) return;
    const chips = Array.from(root.querySelectorAll('[data-module-filter]'));
    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            chips.forEach((item) => item.classList.toggle('is-active', item === chip));
            const level = chip.dataset.moduleFilter;
            Array.from(grid.children).forEach((wrapper) => {
                const matches = level === 'all' || wrapper.dataset.moduleLevel === level;
                wrapper.style.display = matches ? '' : 'none';
            });
        });
    });
}

export function moduleView(moduleId) {
    const module = Data.module(moduleId);
    if (!module) return null;
    const progress = Store.moduleProgress(module.id);
    const index = Data.modules.findIndex((item) => item.id === module.id);
    const previous = index > 0 ? Data.modules[index - 1] : null;
    const next = index >= 0 && index < Data.modules.length - 1 ? Data.modules[index + 1] : null;
    const nextLesson = module.lessons.find((lesson) => !Store.isComplete(lesson.id)) || module.lessons[0];

    return `
        <div class="page">
            <div class="crumbs" style="margin-bottom:16px">${breadcrumbs([
                { label: t("Pulpit", "Dashboard"), href: '#/dashboard' },
                { label: t("Moduły", "Modules"), href: '#/modules' },
                { label: `${t("Moduł", "Module")} ${module.number}` },
            ])}</div>

            <section class="module-hero" style="--module-color:${escapeHtml(module.color)}">
                <div class="module-hero-inner">
                    <span class="module-hero-icon">${icon(module.icon)}</span>
                    <div class="module-hero-copy">
                        <span class="eyebrow" style="color:${escapeHtml(module.color)}">${t("Moduł", "Module")} ${String(module.number).padStart(2, '0')} · ${escapeHtml(module.level)}</span>
                        <h1>${escapeHtml(module.title)}</h1>
                        <p class="module-hero-desc">${escapeHtml(module.description)}</p>
                        <div class="module-hero-stats">
                            <span class="meta-chip">${icon('book')} <strong>${module.lessons.length}</strong> ${t("lekcji", "lessons")}</span>
                            <span class="meta-chip">${icon('clock')} <strong>${formatMinutes(module.totalMinutes)}</strong></span>
                            <span class="meta-chip">${icon('bolt')} <strong>${formatNumber(module.totalXp)} XP</strong></span>
                            ${progress.complete ? `<span class="status-badge done">${icon('checkCircle')} ${t("Moduł ukończony", "Module completed")}</span>` : ''}
                        </div>
                        <div class="module-hero-progress">
                            ${renderProgress(progress.pct)}
                            <div class="progress-meta"><span>${progress.done} z ${progress.total} ${t("lekcji", "lessons")}</span><span>${progress.pct}%</span></div>
                        </div>
                    </div>
                </div>
                <div class="module-outcome">${icon('target')} <strong>${t("Efekt modułu:", "Module effect:")}</strong> ${escapeHtml(module.outcome)}</div>
            </section>

            <div class="section-head" style="margin-top:26px">
                <div>
                    <h2 class="section-title">${icon('book')} ${t("Lekcje w module", "Lessons in the module")}</h2>
                    <p class="section-sub">${escapeHtml(module.subtitle)}</p>
                </div>
                <a class="btn btn-primary" href="#/lesson/${escapeHtml(nextLesson.id)}">${icon(progress.done > 0 ? 'play' : 'arrowRight')} ${progress.done > 0 ? t("Kontynuuj moduł", "Continue module") : t("Zacznij moduł", "Start module")}</a>
            </div>

            <div class="module-lesson-list">
                ${module.lessons.map((lesson) => lessonRow(lesson)).join('')}
            </div>

            <div class="lesson-nav">
                ${previous ? `<a class="lesson-nav-link" href="#/module/${escapeHtml(previous.id)}"><span class="dir">${icon('arrowLeft')}</span><span class="lesson-nav-text"><span class="lesson-nav-label">${t("Poprzedni moduł", "Previous module")}</span><span class="lesson-nav-title">${escapeHtml(previous.title)}</span></span></a>` : `<span class="lesson-nav-link is-empty"></span>`}
                ${next ? `<a class="lesson-nav-link next" href="#/module/${escapeHtml(next.id)}"><span class="lesson-nav-text"><span class="lesson-nav-label">${t("Następny moduł", "Next module")}</span><span class="lesson-nav-title">${escapeHtml(next.title)}</span></span><span class="dir">${icon('arrowRight')}</span></a>` : `<span class="lesson-nav-link is-empty"></span>`}
            </div>
        </div>`;
}
