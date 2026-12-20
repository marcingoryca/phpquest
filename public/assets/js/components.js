/* PHPQuest — wspólne komponenty widoków */

import { t } from './i18n.js';

import { icon } from './icons.js';
import { Store } from './store.js';
import { escapeHtml, formatMinutes, pct, renderProgress } from './util.js';

export function moduleCard(module) {
    const progress = Store.moduleProgress(module.id);
    return `
        <a class="module-card" href="#/module/${escapeHtml(module.id)}" style="--module-color:${escapeHtml(module.color)}">
            <div class="module-top">
                <div class="module-ident">
                    <span class="module-icon">${icon(module.icon)}</span>
                    <div>
                        <div class="module-number">${t("Moduł", "Module")} ${String(module.number).padStart(2, '0')}</div>
                        <div class="module-title">${escapeHtml(module.title)}</div>
                    </div>
                </div>
                ${progress.complete ? `<span class="status-badge done">${icon('checkCircle')} ${t("Ukończony", "Completed")}</span>` : ''}
            </div>
            <p class="module-desc">${escapeHtml(module.description)}</p>
            <div class="module-foot">
                <div class="module-meta">
                    <span>${module.lessons.length} ${module.lessons.length === 1 ? t("lekcja", "lesson") : t("lekcji", "lessons")} · ${formatMinutes(module.totalMinutes)}</span>
                    <strong>${progress.done}/${progress.total}</strong>
                </div>
                ${renderProgress(progress.pct)}
            </div>
        </a>`;
}

export function statusIcon(lessonId, inProgress = false) {
    if (Store.isComplete(lessonId)) return icon('check');
    if (inProgress) return icon('play');
    return icon('chevronRight');
}

export function lessonRow(lesson, options = {}) {
    const entry = Store.lessonState(lesson.id);
    const done = Boolean(entry?.completed);
    const started = Boolean(entry && (entry.code || entry.attempts)) && !done;
    const statusClass = done ? 'status-done' : started ? 'status-progress' : '';
    const arrow = options.arrow === false ? '' : `<span class="lesson-arrow">${icon('arrowRight')}</span>`;
    return `
        <a class="lesson-row ${statusClass}" href="#/lesson/${escapeHtml(lesson.id)}">
            <span class="lesson-status">${done ? icon('check') : started ? icon('play') : icon('code')}</span>
            <span class="lesson-info">
                <span class="lesson-title">${escapeHtml(lesson.title)}${done ? `<span class="sr-only"> ${t("— ukończona", "— completed")}</span>` : ''}</span>
                <span class="lesson-summary">${escapeHtml(lesson.summary)}</span>
            </span>
            <span class="lesson-meta">
                <span>${icon('clock')} ${lesson.minutes} min</span>
                <span>${icon('bolt')} ${lesson.xp} XP</span>
            </span>
            ${arrow}
        </a>`;
}

export function statCard(iconName, value, label, tone = '') {
    return `
        <div class="stat-card">
            <span class="stat-icon ${tone}">${icon(iconName)}</span>
            <div class="stat-body">
                <div class="stat-value">${value}</div>
                <div class="stat-label">${escapeHtml(label)}</div>
            </div>
        </div>`;
}

export function sectionHead(title, iconName, subtitle = '', action = '') {
    return `
        <div class="section-head">
            <div>
                <h2 class="section-title">${icon(iconName)} ${escapeHtml(title)}</h2>
                ${subtitle ? `<p class="section-sub">${escapeHtml(subtitle)}</p>` : ''}
            </div>
            ${action}
        </div>`;
}

export function activityCard() {
    const days = Store.activityLastDays(7);
    const streak = Store.currentStreak();
    return `
        <div class="activity-card">
            <div class="activity-head">
                <div>
                    <div class="activity-title">${t("Aktywność", "Activity")}</div>
                    <div class="activity-sub">${t("Ostatnie 7 dni nauki", "Last 7 days of learning")}</div>
                </div>
                <div class="streak-big">${icon('flame')} ${streak} ${streak === 1 ? t("dzień", "day") : t("dni", "days")}</div>
            </div>
            <div class="activity-bars">
                ${days.map((day) => `
                    <div class="day-bar ${day.isToday ? 'is-today' : ''} ${day.count === 0 ? 'is-empty' : ''}">
                        <div class="day-bar-track"><span class="day-bar-fill" style="height:${day.height}%"></span></div>
                        <span class="day-label">${day.label}</span>
                    </div>`).join('')}
            </div>
        </div>`;
}

export function breadcrumbs(items) {
    return items.map((item, index) => {
        const last = index === items.length - 1;
        if (last) return `<span class="current">${escapeHtml(item.label)}</span>`;
        return `<a href="${escapeHtml(item.href)}">${escapeHtml(item.label)}</a><span class="sep">/</span>`;
    }).join('');
}

export function modulePill(module) {
    return `<span class="module-chip" style="--module-color:${escapeHtml(module.color)}">${icon(module.icon)} ${escapeHtml(module.title)}</span>`;
}

export function lessonStatusBadge(lessonId) {
    if (Store.isComplete(lessonId)) return `<span class="status-badge done">${icon('checkCircle')} ${t("Ukończona", "Completed")}</span>`;
    const entry = Store.lessonState(lessonId);
    if (entry && (entry.code || entry.attempts)) return `<span class="status-badge progress">${icon('play')} ${t("W toku", "In progress")}</span>`;
    return `<span class="status-badge">${icon('circle')} ${t("Do zrobienia", "To do")}</span>`;
}

export function progressSummary() {
    const done = Store.completedCount();
    const total = 50;
    return { done, total, pct: pct(done, total) };
}
