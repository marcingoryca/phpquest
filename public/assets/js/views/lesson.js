/* PHPQuest — strona lekcji z edytorem i testami */

import { t } from '../i18n.js';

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
                { label: t("Pulpit", "Dashboard"), href: '#/dashboard' },
                { label: module.title, href: `#/module/${module.id}` },
                { label: lesson.title },
            ])}</div>

            <header class="lesson-hero">
                <div class="lesson-kicker">
                    ${modulePill(module)}
                    <span>${t("Lekcja", "Lesson")} ${indexInModule} z ${module.lessons.length}</span>
                    <span>·</span>
                    <span>${escapeHtml(module.level)}</span>
                </div>
                <h1>${escapeHtml(lesson.title)}</h1>
                <p class="lesson-summary">${escapeHtml(lesson.summary)}</p>
                <div class="lesson-meta-row" data-lesson-status>
                    ${lessonStatusBadge(lesson.id)}
                    <span class="meta-chip">${icon('clock')} <strong>${lesson.minutes} min</strong></span>
                    <span class="meta-chip">${icon('bolt')} <strong>${lesson.xp} XP</strong></span>
                    ${exercise ? `<span class="meta-chip">${icon('code')} <strong>${exercise.testCount || 0}</strong> ${exercise.testCount === 1 ? 'test' : t("testów", "tests")}</span>` : ''}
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
                        <div class="exercise-brief-head">${icon('target')} ${t("Twoje zadanie", "Your task")}</div>
                        <div class="exercise-brief-body">
                            <div class="brief-prompt">${escapeHtml(exercise.prompt)}</div>
                            <div class="brief-box">${exercise.instructions || ''}</div>
                            <div class="brief-facts">
                                <span class="meta-chip">${icon('code')} ${escapeHtml(exercise.filename || 'index.php')}</span>
                                <span class="meta-chip">${icon('checkCircle')} ${exercise.testCount || 0} ${t("testów", "tests")}</span>
                                ${hints.length ? `<span class="meta-chip">${icon('lightbulb')} ${hints.length} ${hints.length === 1 ? t("podpowiedź", "hint") : t("podpowiedzi", "hints")}</span>` : ''}
                            </div>
                        </div>
                        <div class="brief-actions">
                            <button class="btn btn-primary" type="button" data-run>${icon('play')} ${t("Uruchom testy", "Run tests")}</button>
                            ${hints.length ? `<button class="btn btn-soft" type="button" data-hints>${icon('lightbulb')} ${t("Pokaż podpowiedź", "Show hint")}</button>` : ''}
                            <button class="btn btn-ghost" type="button" data-solution>${icon('eye')} ${t("Pokaż rozwiązanie", "Show solution")}</button>
                        </div>
                        ${hints.length ? `
                        <div class="hints-box" data-hints-box>
                            <div class="hint-list">
                                ${hints.map((hint, index) => `
                                    <div class="hint-item" data-hint-item="${index}" hidden>
                                        <strong>${t("Podpowiedź", "Hint")} ${index + 1}</strong>
                                        ${hint}
                                    </div>`).join('')}
                            </div>
                        </div>` : ''}
                    </div>` : ''}

                    <div class="activity-card" style="padding:16px">
                        <div class="activity-head">
                            <div>
                                <div class="activity-title">${t("Jak to działa?", "How does it work?")}</div>
                                <div class="activity-sub">${t("Bezpieczny sandbox PHP", "Secure PHP sandbox")} ${escapeHtml(window.PHPQUEST?.php || '8.4')}</div>
                            </div>
                            <span class="stat-icon" style="width:34px;height:34px">${icon('shield')}</span>
                        </div>
                        <p class="tiny muted" style="font-size:11.5px;line-height:1.6">${t("Kod wykonuje się po stronie serwera w izolowanym procesie z limitem czasu i pamięci. Testy sprawdzają wynik, output lub strukturę kodu — nie porównują tekstu edytora.", "The code executes on the server side in an isolated process with time and memory limits. Tests check the result, output or code structure — they do not compare editor text.")}</p>
                    </div>
                </aside>
            </div>

            ${exercise ? `
            <section class="workspace" data-workspace>
                <div class="workspace-head">
                    <span class="file-tab">${icon('code')} ${escapeHtml(exercise.filename || 'index.php')}</span>
                    <span class="workspace-title">${t("Edytor", "Editor")}</span>
                    <div class="workspace-actions">
                        <button class="btn btn-sm btn-ghost" type="button" data-reset>${icon('rotate')} Reset</button>
                        <button class="btn btn-sm btn-soft" type="button" data-solution>${icon('eye')} ${t("Rozwiązanie", "Solution")}</button>
                        <button class="btn btn-sm btn-primary" type="button" data-run>${icon('play')} ${t("Uruchom testy", "Run tests")}</button>
                    </div>
                </div>
                <div class="workspace-body">
                    <div class="editor-pane" id="lesson-editor"></div>
                    <div class="output-pane">
                        <div class="output-head">
                            ${icon('terminal')} ${t("Wynik testów", "Test result")}
                            <span class="run-state" data-run-state>${t("Gotowy", "Ready")}</span>
                        </div>
                        <div class="output-body" id="lesson-output">
                            ${outputPlaceholder(t("Gotowy na test?", "Ready for the test?"), t("Uruchom kod przyciskiem „Uruchom testy” lub skrótem Ctrl+Enter.", "Run the code using the \"Run tests\" button or the Ctrl+Enter shortcut."))}
                        </div>
                    </div>
                </div>
                <div class="workspace-foot">
                    <span>${icon('keyboard')} <kbd class="kbd">Ctrl</kbd> + <kbd class="kbd">Enter</kbd> ${t("uruchamia testy", "runs tests")}</span>
                    <span class="spacer"></span>
                    <span data-save-state>${t("Autozapis włączony", "Autosave enabled")}</span>
                </div>
            </section>` : ''}

            <nav class="lesson-nav">
                ${previous
                    ? `<a class="lesson-nav-link" href="#/lesson/${escapeHtml(previous.id)}"><span class="dir">${icon('arrowLeft')}</span><span class="lesson-nav-text"><span class="lesson-nav-label">${t("Poprzednia lekcja", "Previous lesson")}</span><span class="lesson-nav-title">${escapeHtml(previous.title)}</span></span></a>`
                    : `<span class="lesson-nav-link is-empty"></span>`}
                ${next
                    ? `<a class="lesson-nav-link next" href="#/lesson/${escapeHtml(next.id)}"><span class="lesson-nav-text"><span class="lesson-nav-label">${t("Następna lekcja", "Next lesson")}</span><span class="lesson-nav-title">${escapeHtml(next.title)}</span></span><span class="dir">${icon('arrowRight')}</span></a>`
                    : `<a class="lesson-nav-link next" href="#/modules"><span class="lesson-nav-text"><span class="lesson-nav-label">${t("Koniec ścieżki", "End of path")}</span><span class="lesson-nav-title">${t("Wróć do modułów", "Back to modules")}</span></span><span class="dir">${icon('check')}</span></a>`}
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
            if (saveState) saveState.textContent = t("Zapisano lokalnie", "Saved locally");
        }, 700);

        editor = createEditor(root.querySelector('#lesson-editor'), Store.codeFor(lesson), () => {
            if (saveState) saveState.textContent = t("Niezapisane zmiany…", "Unsaved changes…");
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
                    hintsButton.innerHTML = `${icon('check')} ${t("Wszystkie podpowiedzi widoczne", "All hints visible")}`;
                    return;
                }
                items[hintsShown].hidden = false;
                hintsShown++;
                hintsButton.innerHTML = `${icon('lightbulb')} ${hintsShown >= items.length ? t("Wszystkie podpowiedzi widoczne", "All hints visible") : `${t("Pokaż podpowiedź (", "Show hint (")}${hintsShown}/${items.length})`}`;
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
                    title: t("Rozwiązanie zadania", "Task solution"),
                    subtitle: exercise.prompt,
                    iconName: 'eye',
                    body: `
                        <div class="solution-note">${icon('alert')} <span>${t("Podgląd rozwiązania nie odbiera zdobytego XP, ale lepiej najpierw spróbować samodzielnie. Wklejony kod nadal musi przejść testy.", "Previewing the solution doesn't take away the XP you earn, but it's better to try it yourself first. The pasted code still needs to be tested.")}</span></div>
                        <div class="modal-code"><pre><code>${data.solution?.html || escapeHtml(solutionCode)}</code></pre></div>`,
                    foot: `
                        <button class="btn btn-ghost" type="button" data-modal-close>${t("Zamknij", "Close")}</button>
                        <button class="btn btn-primary" type="button" data-insert-solution>${icon('copy')} ${t("Wklej do edytora", "Paste into editor")}</button>`,
                    onMount(node) {
                        node.querySelector('[data-insert-solution]')?.addEventListener('click', () => {
                            if (editor && solutionCode) {
                                editor.replaceValue(solutionCode);
                                Store.saveCode(lesson.id, solutionCode);
                                toast(t("Rozwiązanie wklejone", "Solution pasted"), t("Uruchom testy, aby potwierdzić poprawność.", "Run tests to verify correctness."), 'info');
                            }
                            closeModal();
                        });
                    },
                });
                overlay?.querySelectorAll('[data-modal-close]').forEach((btn) => btn.addEventListener('click', closeModal));
            } catch (error) {
                toast(t("Nie udało się pobrać rozwiązania", "Failed to download solution"), error.message, 'error');
            }
        }

        root.querySelectorAll('[data-solution]').forEach((button) => button.addEventListener('click', showSolution));

        root.querySelectorAll('[data-reset]').forEach((button) => {
            button.addEventListener('click', () => {
                if (!editor) return;
                editor.setValue(exercise.starterCode || '<?php\n\n');
                Store.saveCode(lesson.id, editor.getValue());
                output.innerHTML = outputPlaceholder(t("Kod zresetowany", "Code reset"), t("Edytor wrócił do kodu startowego. Uruchom testy, gdy będziesz gotowy.", "The editor returned to the starting code. Run tests when you're ready."));
                if (runState) runState.textContent = t("Gotowy", "Ready");
                toast(t("Kod zresetowany", "Code reset"), '', 'info', 2200);
            });
        });

        async function run() {
            if (running || !editor) return;
            const code = editor.getValue();
            if (!code.trim()) {
                toast(t("Edytor jest pusty", "Editor is empty"), t("Napisz trochę kodu przed uruchomieniem testów.", "Write some code before running the tests."), 'warning');
                return;
            }

            running = true;
            Store.saveCode(lesson.id, code);
            output.innerHTML = outputLoading();
            if (runState) runState.textContent = t("Testowanie…", "Testing…");
            root.querySelectorAll('[data-run]').forEach((button) => {
                button.disabled = true;
                button.dataset.label = button.innerHTML;
                button.innerHTML = `<span class="spinner"></span> ${t("Testuję…", "Testing…")}`;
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
                        toast(t("Lekcja ukończona!", "Lesson complete!"), `+${completion.xp} XP · ${Store.levelInfo().title}`, 'success');
                        if (completion.leveledUp) {
                            setTimeout(() => toast(`${t("Nowy poziom", "New level")} ${completion.level}`, `${t("Awansujesz na:", "You are advancing to:")} ${Store.levelInfo(Store.totalXp()).title}`, 'info', 5200), 500);
                        }
                        completion.achievements.forEach((achievement, index) => {
                            setTimeout(() => toast(t("Nowe osiągnięcie!", "New achievement!"), achievement.title, 'success', 5200), 650 + index * 420);
                        });
                        document.dispatchEvent(new CustomEvent('pq:progress'));
                    } else {
                        toast(t("Testy zaliczone", "Tests passed"), t("To zadanie masz już ukończone — XP przyznajemy tylko raz.", "You have already completed this quest — we only award XP once."), 'info', 3200);
                    }
                    if (runState) runState.textContent = t("Zaliczone", "Passed");
                } else {
                    if (runState) runState.textContent = t("Są błędy", "There are errors");
                }
            } catch (error) {
                output.innerHTML = `
                    <div class="result-summary fail">
                        <span class="result-orb">${icon('xCircle')}</span>
                        <div class="result-copy">
                            <div class="result-title">${t("Błąd połączenia z serwerem", "Error connecting to the server")}</div>
                            <div class="result-sub">${escapeHtml(error.message)}</div>
                        </div>
                    </div>
                    <button class="btn btn-soft btn-sm" type="button" data-rerun>${icon('refresh')} ${t("Spróbuj ponownie", "Please try again")}</button>`;
                if (runState) runState.textContent = t("Błąd", "Error");
                toast(t("Nie udało się uruchomić testów", "Tests failed to run"), error.message, 'error');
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
