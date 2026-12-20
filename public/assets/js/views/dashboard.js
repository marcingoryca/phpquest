/* PHPQuest — pulpit */

import { t } from '../i18n.js';

import { Data } from '../data.js';
import { Store } from '../store.js';
import { icon } from '../icons.js';
import { escapeHtml, formatMinutes, formatNumber, pct, renderProgress } from '../util.js';
import { activityCard, lessonRow, moduleCard, sectionHead, statCard } from '../components.js';

export function dashboardView() {
    const done = Store.completedCount();
    const total = Data.totals.lessons || Data.lessons.length;
    const progress = pct(done, total);
    const xp = Store.totalXp();
    const level = Store.levelInfo();
    const streak = Store.currentStreak();
    const minutes = Store.completedMinutes();
    const name = (Store.state.profile.name || 'Kursant').trim().split(/\s+/)[0] || 'Kursant';
    const next = Data.nextIncomplete((id) => Store.isComplete(id));
    const allDone = !next && total > 0;
    const nextModule = next ? Data.module(next.moduleId) : null;
    const moduleProgress = nextModule ? Store.moduleProgress(nextModule.id) : null;

    const continueCard = allDone ? `
        <div class="next-card">
            <div class="next-top">
                <span class="next-label">${icon('crown')} ${t("Komplet", "Completionist")}</span>
                <span class="next-module">${t("Wszystkie moduły", "All modules")}</span>
            </div>
            <h2 class="next-title">${t("Masz za sobą całą ścieżkę PHP! 🎉", "You've covered the entire PHP path! 🎉")}</h2>
            <p class="next-desc">${t("Ukończone 50 lekcji,", "50 lessons completed,")} ${formatNumber(xp)} ${t("XP i", "XP and")} ${formatMinutes(minutes)} ${t("nauki. Wróć do dowolnego tematu, uruchamiaj eksperymenty w playgroundzie albo odśwież wiedzę o architekturze.", "learning. Return to any topic, run experiments in the playground or refresh your architecture knowledge.")}</p>
            <div class="next-foot">
                <a class="btn btn-primary" href="#/playground">${icon('playground')} ${t("Otwórz playground", "Open the playground")}</a>
                <a class="btn btn-soft" href="#/achievements">${icon('trophy')} ${t("Zobacz osiągnięcia", "View achievements")}</a>
            </div>
        </div>` : `
        <div class="next-card">
            <div class="next-top">
                <span class="next-label">${icon('play')} ${done === 0 ? t("Zacznij tutaj", "Start here") : t("Kontynuuj naukę", "Continue learning")}</span>
                <span class="next-module">${escapeHtml(nextModule.title)} · ${next.moduleNumber}/10</span>
            </div>
            <h2 class="next-title">${escapeHtml(next.title)}</h2>
            <p class="next-desc">${escapeHtml(next.summary)}</p>
            <div class="next-meta">
                <span class="meta-chip">${icon('clock')} <strong>${next.minutes} min</strong></span>
                <span class="meta-chip">${icon('bolt')} <strong>${next.xp} XP</strong></span>
                <span class="meta-chip">${icon('code')} <strong>${next.exercise?.testCount || 0}</strong> ${next.exercise?.testCount === 1 ? 'test' : t("testów", "tests")}</span>
            </div>
            <div class="next-foot">
                <a class="btn btn-primary" href="#/lesson/${escapeHtml(next.id)}">${icon('play')} ${done === 0 ? t("Rozpocznij lekcję", "Start the lesson") : t("Wróć do lekcji", "Back to lesson")}</a>
                <div class="next-progress">
                    ${renderProgress(moduleProgress.pct)}
                    <div class="progress-meta"><span>${t("Moduł:", "Module:")} ${moduleProgress.done}/${moduleProgress.total} ${t("lekcji", "lessons")}</span><span>${moduleProgress.pct}%</span></div>
                </div>
            </div>
        </div>`;

    return `
        <div class="page">
            <section class="hero">
                <div class="hero-copy">
                    <span class="eyebrow">${icon('sparkles')} ${t("Interaktywna akademia PHP", "Interactive PHP academy")}</span>
                    <h1 class="hero-title">${t("Cześć,", "Hello,")} ${escapeHtml(name)}. <span class="grad">${t("Kodujesz dalej?", "Are you still coding?")}</span></h1>
                    <p class="hero-sub">${done === 0
                        ? `${t("Pięćdziesiąt lekcji, prawdziwy edytor i testy, które od razu sprawdzają Twój kod. Od pierwszego", "Fifty lessons, a real editor, and tests that immediately check your code. From the first one")} <code>echo</code> ${t("aż po architekturę aplikacji.", "down to the application architecture.")}`
                        : `${t("Masz za sobą", "You have completed")} <strong>${done} ${t("z", "of")} ${total}</strong> ${t("lekcji. Do kolejnego poziomu zostało Ci", "lessons. You've got the next level left")} ${Math.max(0, level.next - xp)} ${t("XP — bez presji, liczy się każdy uruchomiony test.", "XP — no pressure, every test you run counts.")}`}</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="${allDone ? '#/playground' : `#/lesson/${escapeHtml(next.id)}`}">${icon(allDone ? 'playground' : 'play')} ${allDone ? t("Eksperymentuj w playgroundzie", "Experiment in the playground") : (done === 0 ? t("Zacznij od podstaw", "Start with the basics") : t("Kontynuuj naukę", "Continue learning"))}</a>
                        <a class="btn btn-soft" href="#/modules">${icon('modules')} ${t("Przeglądaj moduły", "Browse modules")}</a>
                    </div>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <div class="orbit">
                        <div class="orbit-ring"></div>
                        <div class="orbit-ring ring-2"></div>
                        <div class="orbit-core">&lt;?&gt;</div>
                        <span class="orbit-chip c1">${icon('checkCircle')} ${done}/${total} ${t("lekcji", "lessons")}</span>
                        <span class="orbit-chip c2">${icon('bolt')} ${formatNumber(xp)} XP</span>
                        <span class="orbit-chip c3">${icon('flame')} ${streak} ${t("dni serii", "days of the series")}</span>
                    </div>
                </div>
            </section>

            <div class="stats-grid">
                ${statCard('book', `${done}<small>/ ${total}</small>`, t("Ukończone lekcje", "Completed lessons"), 'green')}
                ${statCard('bolt', formatNumber(xp), t("Punkty doświadczenia", "Experience points"))}
                ${statCard('flame', `${streak}<small>${streak === 1 ? ` ${t("dzień", "day")}` : ` ${t("dni", "days")}`}</small>`, t("Seria nauki", "Learning streak"), 'orange')}
                ${statCard('clock', formatMinutes(minutes), t("Czas z lekcjami", "Time with lessons"), 'cyan')}
            </div>

            <div class="dash-grid">
                ${continueCard}
                ${activityCard()}
            </div>

            <section class="section">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">${icon('modules')} ${t("Twoja ścieżka", "Your path")}</h2>
                        <p class="section-sub">${t("Dziesięć modułów — od fundamentów języka po architekturę aplikacji.", "Ten modules — from language foundations to application architecture.")}</p>
                    </div>
                    <a class="link-more" href="#/modules">${t("Wszystkie moduły", "All modules")} ${icon('arrowRight')}</a>
                </div>
                <div class="cards-grid">
                    ${Data.modules.slice(0, 6).map(moduleCard).join('')}
                </div>
            </section>

            <section class="section">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">${icon('glasses')} ${t("Twój poziom:", "Your level:")} ${level.level} — ${escapeHtml(level.title)}</h2>
                        <p class="section-sub">${level.into} / ${level.needed} XP ${t("do poziomu", "to level")} ${level.level + 1}${t(". XP zdobywasz tylko za pierwsze ukończenie lekcji.", ". You only earn XP for completing a lesson the first time.")}</p>
                    </div>
                    <a class="link-more" href="#/achievements">${t("Osiągnięcia", "Achievements")} ${icon('arrowRight')}</a>
                </div>
                <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px">
                    ${renderProgress(level.pct)}
                    <div class="progress-meta"><span>${formatNumber(xp)} ${t("XP łącznie", "Total XP")}</span><span>${t("Poziom", "Level")} ${level.level}</span></div>
                </div>
            </section>

            ${done > 0 ? `
            <section class="section">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">${icon('clock')} ${t("Ostatnio ukończone", "Recently completed")}</h2>
                        <p class="section-sub">${t("Powtórka nigdy nie boli — wróć do dowolnego tematu.", "Review never hurts — go back to any topic.")}</p>
                    </div>
                </div>
                <div class="module-lesson-list">
                    ${Data.lessons.filter((lesson) => Store.isComplete(lesson.id)).slice(-4).reverse().map((lesson) => lessonRow(lesson)).join('')}
                </div>
            </section>` : ''}
        </div>`;
}
