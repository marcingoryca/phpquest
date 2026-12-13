/* PHPQuest — pulpit */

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
                <span class="next-label">${icon('crown')} Komplet</span>
                <span class="next-module">Wszystkie moduły</span>
            </div>
            <h2 class="next-title">Masz za sobą całą ścieżkę PHP! 🎉</h2>
            <p class="next-desc">Ukończone 50 lekcji, ${formatNumber(xp)} XP i ${formatMinutes(minutes)} nauki. Wróć do dowolnego tematu, uruchamiaj eksperymenty w playgroundzie albo odśwież wiedzę o architekturze.</p>
            <div class="next-foot">
                <a class="btn btn-primary" href="#/playground">${icon('playground')} Otwórz playground</a>
                <a class="btn btn-soft" href="#/achievements">${icon('trophy')} Zobacz osiągnięcia</a>
            </div>
        </div>` : `
        <div class="next-card">
            <div class="next-top">
                <span class="next-label">${icon('play')} ${done === 0 ? 'Zacznij tutaj' : 'Kontynuuj naukę'}</span>
                <span class="next-module">${escapeHtml(nextModule.title)} · ${next.moduleNumber}/10</span>
            </div>
            <h2 class="next-title">${escapeHtml(next.title)}</h2>
            <p class="next-desc">${escapeHtml(next.summary)}</p>
            <div class="next-meta">
                <span class="meta-chip">${icon('clock')} <strong>${next.minutes} min</strong></span>
                <span class="meta-chip">${icon('bolt')} <strong>${next.xp} XP</strong></span>
                <span class="meta-chip">${icon('code')} <strong>${next.exercise?.testCount || 0}</strong> ${next.exercise?.testCount === 1 ? 'test' : 'testów'}</span>
            </div>
            <div class="next-foot">
                <a class="btn btn-primary" href="#/lesson/${escapeHtml(next.id)}">${icon('play')} ${done === 0 ? 'Rozpocznij lekcję' : 'Wróć do lekcji'}</a>
                <div class="next-progress">
                    ${renderProgress(moduleProgress.pct)}
                    <div class="progress-meta"><span>Moduł: ${moduleProgress.done}/${moduleProgress.total} lekcji</span><span>${moduleProgress.pct}%</span></div>
                </div>
            </div>
        </div>`;

    return `
        <div class="page">
            <section class="hero">
                <div class="hero-copy">
                    <span class="eyebrow">${icon('sparkles')} Interaktywna akademia PHP</span>
                    <h1 class="hero-title">Cześć, ${escapeHtml(name)}. <span class="grad">Kodujesz dalej?</span></h1>
                    <p class="hero-sub">${done === 0
                        ? 'Pięćdziesiąt lekcji, prawdziwy edytor i testy, które od razu sprawdzają Twój kod. Od pierwszego <code>echo</code> aż po architekturę aplikacji.'
                        : `Masz za sobą <strong>${done} z ${total}</strong> lekcji. Do kolejnego poziomu zostało Ci ${Math.max(0, level.next - xp)} XP — bez presji, liczy się każdy uruchomiony test.`}</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="${allDone ? '#/playground' : `#/lesson/${escapeHtml(next.id)}`}">${icon(allDone ? 'playground' : 'play')} ${allDone ? 'Eksperymentuj w playgroundzie' : (done === 0 ? 'Zacznij od podstaw' : 'Kontynuuj naukę')}</a>
                        <a class="btn btn-soft" href="#/modules">${icon('modules')} Przeglądaj moduły</a>
                    </div>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <div class="orbit">
                        <div class="orbit-ring"></div>
                        <div class="orbit-ring ring-2"></div>
                        <div class="orbit-core">&lt;?&gt;</div>
                        <span class="orbit-chip c1">${icon('checkCircle')} ${done}/${total} lekcji</span>
                        <span class="orbit-chip c2">${icon('bolt')} ${formatNumber(xp)} XP</span>
                        <span class="orbit-chip c3">${icon('flame')} ${streak} dni serii</span>
                    </div>
                </div>
            </section>

            <div class="stats-grid">
                ${statCard('book', `${done}<small>/ ${total}</small>`, 'Ukończone lekcje', 'green')}
                ${statCard('bolt', formatNumber(xp), 'Punkty doświadczenia')}
                ${statCard('flame', `${streak}<small>${streak === 1 ? ' dzień' : ' dni'}</small>`, 'Seria nauki', 'orange')}
                ${statCard('clock', formatMinutes(minutes), 'Czas z lekcjami', 'cyan')}
            </div>

            <div class="dash-grid">
                ${continueCard}
                ${activityCard()}
            </div>

            <section class="section">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">${icon('modules')} Twoja ścieżka</h2>
                        <p class="section-sub">Dziesięć modułów — od fundamentów języka po architekturę aplikacji.</p>
                    </div>
                    <a class="link-more" href="#/modules">Wszystkie moduły ${icon('arrowRight')}</a>
                </div>
                <div class="cards-grid">
                    ${Data.modules.slice(0, 6).map(moduleCard).join('')}
                </div>
            </section>

            <section class="section">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">${icon('glasses')} Twój poziom: ${level.level} — ${escapeHtml(level.title)}</h2>
                        <p class="section-sub">${level.into} / ${level.needed} XP do poziomu ${level.level + 1}. XP zdobywasz tylko za pierwsze ukończenie lekcji.</p>
                    </div>
                    <a class="link-more" href="#/achievements">Osiągnięcia ${icon('arrowRight')}</a>
                </div>
                <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px">
                    ${renderProgress(level.pct)}
                    <div class="progress-meta"><span>${formatNumber(xp)} XP łącznie</span><span>Poziom ${level.level}</span></div>
                </div>
            </section>

            ${done > 0 ? `
            <section class="section">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">${icon('clock')} Ostatnio ukończone</h2>
                        <p class="section-sub">Powtórka nigdy nie boli — wróć do dowolnego tematu.</p>
                    </div>
                </div>
                <div class="module-lesson-list">
                    ${Data.lessons.filter((lesson) => Store.isComplete(lesson.id)).slice(-4).reverse().map((lesson) => lessonRow(lesson)).join('')}
                </div>
            </section>` : ''}
        </div>`;
}
