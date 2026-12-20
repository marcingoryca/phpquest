/* PHPQuest — osiągnięcia */

import { t } from '../i18n.js';

import { Store } from '../store.js';
import { icon } from '../icons.js';
import { escapeHtml, formatNumber, formatDate, pct, renderProgress } from '../util.js';

export function achievementsView() {
    const achievements = Store.achievements();
    const earned = achievements.filter((achievement) => achievement.earned);
    const percent = pct(earned.length, achievements.length);
    const level = Store.levelInfo();
    const streak = Store.currentStreak();

    return `
        <div class="page">
            <div class="playground-hero">
                <div>
                    <span class="eyebrow">${icon('trophy')} ${t("Twoje trofea", "Your trophies")}</span>
                    <h1>${t("Osiągnięcia", "Achievements")}</h1>
                    <p>${t("Kamienie milowe nauki, serie dni i dowody na to, że nie poddajesz się przy pierwszym błędzie. Odznaki przyznajemy automatycznie na podstawie postępów zapisanych w tej przeglądarce.", "Learning milestones, streaks of days, and proof that you don't give up at the first mistake. We award badges automatically based on your progress saved in this browser.")}</p>
                </div>
                <a class="btn btn-soft" href="#/dashboard">${icon('dashboard')} ${t("Wróć na pulpit", "Back to dashboard")}</a>
            </div>

            <section class="achievements-hero" style="margin-top:22px">
                <div class="achievement-ring" style="--pct:${percent}"><span>${percent}%</span></div>
                <div class="achievements-hero-copy">
                    <h2>${earned.length} ${t("z", "of")} ${achievements.length} ${t("odznak", "badges")}</h2>
                    <p>${t("Poziom", "Level")} ${level.level} — ${escapeHtml(level.title)} · ${formatNumber(level.xp)} ${t("XP · seria", "XP · series")} ${streak} ${streak === 1 ? t("dnia", "day") : t("dni", "days")}</p>
                </div>
                <div style="margin-left:auto;display:flex;gap:8px;flex-wrap:wrap">
                    <span class="pill pill-xp">${icon('bolt')} ${formatNumber(level.xp)} XP</span>
                    <span class="pill pill-streak">${icon('flame')} ${streak}</span>
                </div>
            </section>

            <div class="achievement-grid">
                ${achievements.map((achievement) => `
                    <article class="achievement ${achievement.earned ? 'is-earned' : 'is-locked'}">
                        <span class="ach-icon">${icon(achievement.earned ? achievement.icon : 'lock')}</span>
                        <div class="ach-copy">
                            <div class="ach-title">
                                ${escapeHtml(achievement.title)}
                                ${achievement.earned ? `<span title="${t("Zdobyte", "Earned")}">${icon('checkCircle')}</span>` : ''}
                            </div>
                            <p class="ach-desc">${escapeHtml(achievement.desc)}</p>
                            ${achievement.earned
                                ? `<div class="ach-date">${icon('check')} ${formatDate(achievement.earnedAt)}</div>`
                                : `<div class="ach-progress">${renderProgress(achievement.pct)}<span>${achievement.displayValue}/${achievement.target}</span></div>`}
                        </div>
                    </article>`).join('')}
            </div>

            <section class="section">
                <div class="achievements-hero">
                    <span class="stat-icon amber" style="width:52px;height:52px">${icon('bolt')}</span>
                    <div class="achievements-hero-copy">
                        <h2>${t("Jak zdobywać XP?", "How to get XP?")}</h2>
                        <p>${t("XP przyznajemy wyłącznie za pierwsze ukończenie lekcji. Powtórki są bezpłatne i nie zabierają punktów. Osiągnięcia sprawdzają się przy każdym zaliczonym zadaniu i uruchomieniu playgrounda.", "XP is only awarded for the first time you complete a lesson. Replays are free and do not cost points. Achievements are used for each completed task and launch of the playground.")}</p>
                    </div>
                </div>
            </section>
        </div>`;
}
