/* PHPQuest — strona lekcji z edytorem i testami */

import { Data } from '../data.js';
import { Store } from '../store.js';
import { icon } from '../icons.js';
import { runExercise, fetchSolution } from '../api.js';
import { createEditor } from '../editor.js';
import { renderContent, renderObjectives } from '../lesson-content.js';
import { outputLoading, outputPlaceholder, renderResult } from '../lesson-output.js';
import {
    confetti,
    debounce,
    escapeHtml,
    openModal,
    closeModal,
    toast,
} from '../util.js';
import { breadcrumbs, lessonStatusBadge, modulePill } from '../components.js';

function buildHtml(lesson, module) {
    const exercise = lesson.exercise;
    const { previous, next } = Data.neighbors(lesson.id);
    const indexInModule = module.lessons.findIndex((item) => item.id === lesson.id) + 1;
    const hints = Array.isArray(exercise?.hints) ? exercise.hints : [];

    return `
        <div class="page page-wide">
            <div class="crumbs" style="margin-bottom:16px">${breadcrumbs([
                { label: 'Pulpit', href: '#/dashboard' },
                { label: module.title, href: `#/module/${module.id}` },
                { label: lesson.title },
            ])}</div>

            <header class="lesson-hero">
                <div class="lesson-kicker">
                    ${modulePill(module)}
                    <span>Lekcja ${indexInModule} z ${module.lessons.length}</span>
                    <span>·</span>
                    <span>${escapeHtml(module.level)}</span>
                </div>
                <h1>${escapeHtml(lesson.title)}</h1>
                <p class="lesson-summary">${escapeHtml(lesson.summary)}</p>
                <div class="lesson-meta-row" data-lesson-status>
                    ${lessonStatusBadge(lesson.id)}
                    <span class="meta-chip">${icon('clock')} <strong>${lesson.minutes} min</strong></span>
                    <span class="meta-chip">${icon('bolt')} <strong>${lesson.xp} XP</strong></span>
                    ${exercise ? `<span class="meta-chip">${icon('code')} <strong>${exercise.testCount || 0}</strong> ${exercise.testCount === 1 ? 'test' : 'testów'}</span>` : ''}
                </div>
            </header>

            ${renderObjectives(lesson.objectives, lesson)}

            <div class="lesson-layout">
                <article class="theory">
                    ${renderContent(lesson.content)}
                </article>

                <aside class="lesson-aside">
                    ${exercise ? `
                    <div class="exercise-brief">
                        <div class="exercise-brief-head">${icon('target')} Twoje zadanie</div>
                        <div class="exercise-brief-body">
                            <div class="brief-prompt">${escapeHtml(exercise.prompt)}</div>
                            <div class="brief-box">${exercise.instructions || ''}</div>
                            <div class="brief-facts">
                                <span class="meta-chip">${icon('code')} ${escapeHtml(exercise.filename || 'index.php')}</span>
                                <span class="meta-chip">${icon('checkCircle')} ${exercise.testCount || 0} testów</span>
                                ${hints.length ? `<span class="meta-chip">${icon('lightbulb')} ${hints.length} ${hints.length === 1 ? 'podpowiedź' : 'podpowiedzi'}</span>` : ''}
                            </div>
                        </div>
                        <div class="brief-actions">
                            <button class="btn btn-primary" type="button" data-run>${icon('play')} Uruchom testy</button>
                            ${hints.length ? `<button class="btn btn-soft" type="button" data-hints>${icon('lightbulb')} Pokaż podpowiedź</button>` : ''}
                            <button class="btn btn-ghost" type="button" data-solution>${icon('eye')} Pokaż rozwiązanie</button>
                        </div>
                        ${hints.length ? `
                        <div class="hints-box" data-hints-box>
                            <div class="hint-list">
                                ${hints.map((hint, index) => `
                                    <div class="hint-item" data-hint-item="${index}" hidden>
                                        <strong>Podpowiedź ${index + 1}</strong>
                                        ${hint}
                                    </div>`).join('')}
                            </div>
                        </div>` : ''}
                    </div>` : ''}

                    <div class="activity-card" style="padding:16px">
                        <div class="activity-head">
                            <div>
                                <div class="activity-title">Jak to działa?</div>
                                <div class="activity-sub">Bezpieczny sandbox PHP ${escapeHtml(window.PHPQUEST?.php || '8.4')}</div>
                            </div>
                            <span class="stat-icon" style="width:34px;height:34px">${icon('shield')}</span>
                        </div>
                        <p class="tiny muted" style="font-size:11.5px;line-height:1.6">Kod wykonuje się po stronie serwera w izolowanym procesie z limitem czasu i pamięci. Testy sprawdzają wynik, output lub strukturę kodu — nie porównują tekstu edytora.</p>
                    </div>
                </aside>
            </div>

            ${exercise ? `
            <section class="workspace" data-workspace>
                <div class="workspace-head">
                    <span class="file-tab">${icon('code')} ${escapeHtml(exercise.filename || 'index.php')}</span>
                    <span class="workspace-title">Edytor</span>
                    <div class="workspace-actions">
                        <button class="btn btn-sm btn-ghost" type="button" data-reset>${icon('rotate')} Reset</button>
                        <button class="btn btn-sm btn-soft" type="button" data-solution>${icon('eye')} Rozwiązanie</button>
                        <button class="btn btn-sm btn-primary" type="button" data-run>${icon('play')} Uruchom testy</button>
                    </div>
                </div>
                <div class="workspace-body">
                    <div class="editor-pane" id="lesson-editor"></div>
                    <div class="output-pane">
                        <div class="output-head">
                            ${icon('terminal')} Wynik testów
                            <span class="run-state" data-run-state>Gotowy</span>
                        </div>
                        <div class="output-body" id="lesson-output">
                            ${outputPlaceholder('Gotowy na test?', 'Uruchom kod przyciskiem „Uruchom testy” lub skrótem Ctrl+Enter.')}
                        </div>
                    </div>
                </div>
                <div class="workspace-foot">
                    <span>${icon('keyboard')} <kbd class="kbd">Ctrl</kbd> + <kbd class="kbd">Enter</kbd> uruchamia testy</span>
                    <span class="spacer"></span>
                    <span data-save-state>Autozapis włączony</span>
                </div>
            </section>` : ''}

            <nav class="lesson-nav">
                ${previous
                    ? `<a class="lesson-nav-link" href="#/lesson/${escapeHtml(previous.id)}"><span class="dir">${icon('arrowLeft')}</span><span class="lesson-nav-text"><span class="lesson-nav-label">Poprzednia lekcja</span><span class="lesson-nav-title">${escapeHtml(previous.title)}</span></span></a>`
                    : `<span class="lesson-nav-link is-empty"></span>`}
                ${next
                    ? `<a class="lesson-nav-link next" href="#/lesson/${escapeHtml(next.id)}"><span class="lesson-nav-text"><span class="lesson-nav-label">Następna lekcja</span><span class="lesson-nav-title">${escapeHtml(next.title)}</span></span><span class="dir">${icon('arrowRight')}</span></a>`
                    : `<a class="lesson-nav-link next" href="#/modules"><span class="lesson-nav-text"><span class="lesson-nav-label">Koniec ścieżki</span><span class="lesson-nav-title">Wróć do modułów</span></span><span class="dir">${icon('check')}</span></a>`}
            </nav>
        </div>`;
}

export function lessonView(lessonId) {
    const lesson = Data.lesson(lessonId);
    if (!lesson) return null;
    const module = Data.module(lesson.moduleId);
    const exercise = lesson.exercise || null;
    const { next } = Data.neighbors(lesson.id);
    let editor = null;
    let running = false;
    let hintsShown = 0;
    let solutionCode = null;

    const html = buildHtml(lesson, module);

    function mount(root) {
        if (!exercise) return;
        const output = root.querySelector('#lesson-output');
        const runState = root.querySelector('[data-run-state]');
        const saveState = root.querySelector('[data-save-state]');
        const saveCode = debounce(() => {
            if (!editor) return;
            Store.saveCode(lesson.id, editor.getValue());
            if (saveState) saveState.textContent = 'Zapisano lokalnie';
        }, 700);

        editor = createEditor(root.querySelector('#lesson-editor'), Store.codeFor(lesson), () => {
            if (saveState) saveState.textContent = 'Niezapisane zmiany…';
            saveCode();
        });

        const hintsBox = root.querySelector('[data-hints-box]');
        const hintsButton = root.querySelector('[data-hints]');
        if (hintsButton) {
            hintsButton.addEventListener('click', () => {
                const items = hintsBox ? Array.from(hintsBox.querySelectorAll('[data-hint-item]')) : [];
                if (hintsShown >= items.length) {
                    items.forEach((item) => { item.hidden = false; });
                    hintsButton.disabled = true;
                    hintsButton.innerHTML = `${icon('check')} Wszystkie podpowiedzi widoczne`;
                    return;
                }
                items[hintsShown].hidden = false;
                hintsShown++;
                hintsButton.innerHTML = `${icon('lightbulb')} ${hintsShown >= items.length ? 'Wszystkie podpowiedzi widoczne' : `Pokaż podpowiedź (${hintsShown}/${items.length})`}`;
                if (hintsShown >= items.length) hintsButton.disabled = true;
            });
        }

        async function showSolution() {
            if (!exercise) return;
            try {
                const data = await fetchSolution(exercise.id);
                solutionCode = data.solution?.solution || '';
                Store.markSolutionUsed(lesson.id);
                const overlay = openModal({
                    title: 'Rozwiązanie zadania',
                    subtitle: exercise.prompt,
                    iconName: 'eye',
                    body: `
                        <div class="solution-note">${icon('alert')} <span>Podgląd rozwiązania nie odbiera zdobytego XP, ale lepiej najpierw spróbować samodzielnie. Wklejony kod nadal musi przejść testy.</span></div>
                        <div class="modal-code"><pre><code>${data.solution?.html || escapeHtml(solutionCode)}</code></pre></div>`,
                    foot: `
                        <button class="btn btn-ghost" type="button" data-modal-close>Zamknij</button>
                        <button class="btn btn-primary" type="button" data-insert-solution>${icon('copy')} Wklej do edytora</button>`,
                    onMount(node) {
                        node.querySelector('[data-insert-solution]')?.addEventListener('click', () => {
                            if (editor && solutionCode) {
                                editor.replaceValue(solutionCode);
                                Store.saveCode(lesson.id, solutionCode);
                                toast('Rozwiązanie wklejone', 'Uruchom testy, aby potwierdzić poprawność.', 'info');
                            }
                            closeModal();
                        });
                    },
                });
                overlay?.querySelectorAll('[data-modal-close]').forEach((btn) => btn.addEventListener('click', closeModal));
            } catch (error) {
                toast('Nie udało się pobrać rozwiązania', error.message, 'error');
            }
        }

        root.querySelectorAll('[data-solution]').forEach((button) => button.addEventListener('click', showSolution));

        root.querySelectorAll('[data-reset]').forEach((button) => {
            button.addEventListener('click', () => {
                if (!editor) return;
                editor.setValue(exercise.starterCode || '<?php\n\n');
                Store.saveCode(lesson.id, editor.getValue());
                output.innerHTML = outputPlaceholder('Kod zresetowany', 'Edytor wrócił do kodu startowego. Uruchom testy, gdy będziesz gotowy.');
                if (runState) runState.textContent = 'Gotowy';
                toast('Kod zresetowany', '', 'info', 2200);
            });
        });

        async function run() {
            if (running || !editor) return;
            const code = editor.getValue();
            if (!code.trim()) {
                toast('Edytor jest pusty', 'Napisz trochę kodu przed uruchomieniem testów.', 'warning');
                return;
            }

            running = true;
            Store.saveCode(lesson.id, code);
            output.innerHTML = outputLoading();
            if (runState) runState.textContent = 'Testowanie…';
            root.querySelectorAll('[data-run]').forEach((button) => {
                button.disabled = true;
                button.dataset.label = button.innerHTML;
                button.innerHTML = `<span class="spinner"></span> Testuję…`;
            });

            try {
                const data = await runExercise(exercise.id, code);
                const result = data.result;
                Store.recordAttempt(Boolean(result.passed));

                let completion = null;
                if (result.passed) {
                    completion = Store.completeLesson(lesson, code);
                    const status = root.querySelector('[data-lesson-status]');
                    if (status) status.innerHTML = lessonStatusBadge(lesson.id);
                }

                output.innerHTML = renderResult(result, {
                    next,
                    firstTime: completion ? completion.firstTime : false,
                });

                if (result.passed) {
                    if (completion?.firstTime) {
                        confetti({ amount: 160, y: 0.32 });
                        toast('Lekcja ukończona!', `+${completion.xp} XP · ${Store.levelInfo().title}`, 'success');
                        if (completion.leveledUp) {
                            setTimeout(() => toast(`Nowy poziom ${completion.level}`, `Awansujesz na: ${Store.levelInfo(Store.totalXp()).title}`, 'info', 5200), 500);
                        }
                        completion.achievements.forEach((achievement, index) => {
                            setTimeout(() => toast('Nowe osiągnięcie!', achievement.title, 'success', 5200), 650 + index * 420);
                        });
                        document.dispatchEvent(new CustomEvent('pq:progress'));
                    } else {
                        toast('Testy zaliczone', 'To zadanie masz już ukończone — XP przyznajemy tylko raz.', 'info', 3200);
                    }
                    if (runState) runState.textContent = 'Zaliczone';
                } else {
                    if (runState) runState.textContent = 'Są błędy';
                }
            } catch (error) {
                output.innerHTML = `
                    <div class="result-summary fail">
                        <span class="result-orb">${icon('xCircle')}</span>
                        <div class="result-copy">
                            <div class="result-title">Błąd połączenia z serwerem</div>
                            <div class="result-sub">${escapeHtml(error.message)}</div>
                        </div>
                    </div>
                    <button class="btn btn-soft btn-sm" type="button" data-rerun>${icon('refresh')} Spróbuj ponownie</button>`;
                if (runState) runState.textContent = 'Błąd';
                toast('Nie udało się uruchomić testów', error.message, 'error');
            } finally {
                running = false;
                root.querySelectorAll('[data-run]').forEach((button) => {
                    button.disabled = false;
                    if (button.dataset.label) button.innerHTML = button.dataset.label;
                });
            }
        }

        root.querySelectorAll('[data-run]').forEach((button) => button.addEventListener('click', run));

        output.addEventListener('click', (event) => {
            const target = event.target.closest('button');
            if (!target) return;
            if (target.matches('[data-rerun]')) run();
            if (target.matches('[data-reveal-hints]')) hintsButton?.click();
            if (target.matches('[data-open-solution]')) showSolution();
        });

        editor.getWrapper().addEventListener('keydown', (event) => {
            if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
                event.preventDefault();
                run();
            }
        });

        // autozapis kodu startowego przy pierwszym wejściu
        if (!Store.lessonState(lesson.id)?.code) {
            Store.saveCode(lesson.id, editor.getValue());
        }
    }

    return { html, mount };
}
