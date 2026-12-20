/* PHPQuest — ustawienia i dane */

import { t } from '../i18n.js';

import { Data } from '../data.js';
import { Store } from '../store.js';
import { icon } from '../icons.js';
import {
    confirmDialog,
    downloadFile,
    escapeHtml,
    formatNumber,
    initials,
    toast,
} from '../util.js';

const THEMES = [
    { id: 'dark', label: t("Ciemny", "Dark"), icon: 'moon' },
    { id: 'light', label: t("Jasny", "Light"), icon: 'sun' },
    { id: 'system', label: t("Systemowy", "System"), icon: 'monitor' },
];

function switchRow(id, title, desc, checked) {
    return `
        <div class="switch-row">
            <div class="switch-copy">
                <strong>${escapeHtml(title)}</strong>
                <span>${escapeHtml(desc)}</span>
            </div>
            <button class="switch ${checked ? 'is-on' : ''}" type="button" role="switch" aria-checked="${checked}" aria-label="${escapeHtml(title)}" data-switch="${id}"></button>
        </div>`;
}

export function settingsView() {
    const { profile, settings, stats } = Store.state;
    const meta = window.PHPQUEST || {};
    const totals = Data.totals;
    const done = Store.completedCount();
    const xp = Store.totalXp();

    return `
        <div class="page">
            <div class="playground-hero">
                <div>
                    <span class="eyebrow">${icon('settings')} ${t("Personalizacja", "Customization")}</span>
                    <h1>${t("Ustawienia", "Settings")}</h1>
                    <p>${t("Dostosuj wygląd, edytor i zachowanie platformy. Wszystkie dane — postęp, kod i ustawienia — trzymamy wyłącznie w", "Customize the appearance, editor and behavior of the platform. We keep all data — progress, code and settings — exclusively in")} <code>localStorage</code> ${t("tej przeglądarki.", "of this browser.")}</p>
                </div>
            </div>

            <div class="settings-grid">
                <div>
                    <section class="setting-card">
                        <h2>${icon('user')} ${t("Profil", "Profile")}</h2>
                        <p>${t("Imię pojawia się na pulpicie i w powitaniach.", "Name appears on desktop and in greetings.")}</p>
                        <div class="profile-summary">
                            <span class="avatar" data-avatar>${escapeHtml(initials(profile.name))}</span>
                            <div class="profile-summary-info">
                                <strong data-profile-name>${escapeHtml(profile.name)}</strong>
                                <span data-profile-meta>${t("Poziom", "Level")} ${Store.levelInfo().level} · ${formatNumber(xp)} XP · ${done} ${t("ukończonych lekcji", "completed lessons")}</span>
                            </div>
                        </div>
                        <div class="field">
                            <label for="profile-name">${t("Nazwa wyświetlana", "Display name")}</label>
                            <input class="input" id="profile-name" type="text" maxlength="40" value="${escapeHtml(profile.name)}" autocomplete="nickname" data-name-input>
                            <span class="hint">${t("Zmień i kliknij poza polem — zapisujemy automatycznie.", "Change and click outside the field — we save automatically.")}</span>
                        </div>
                    </section>

                    <section class="setting-card">
                        <h2>${icon('sun')} ${t("Wygląd", "Appearance")}</h2>
                        <p>${t("Motyw zapisuje się natychmiast i obowiązuje przy następnym otwarciu.", "The theme is saved immediately and applies the next time you open the app.")}</p>
                        <div class="segmented" style="margin-top:15px" role="group" aria-label="${t("Motyw", "Theme")}">
                            ${THEMES.map((theme) => `<button type="button" class="${profile.theme === theme.id ? 'is-active' : ''}" data-theme-choice="${theme.id}">${icon(theme.icon)} ${theme.label}</button>`).join('')}
                        </div>
                        ${switchRow('confetti', t("Konfetti", "Confetti"), t("Świętuj ukończone lekcje animacją.", "Celebrate completed lessons with an animation."), settings.confetti)}
                        ${switchRow('reduceMotion', t("Ogranicz animacje", "Reduce animation"), t("Wyłącza animacje interfejsu poza niezbędnymi.", "Turns off non-essential interface animations."), settings.reduceMotion)}
                    </section>

                    <section class="setting-card">
                        <h2>${icon('code')} ${t("Edytor kodu", "Code editor")}</h2>
                        <p>${t("Ustawienia dotyczą nowo otwieranych edytorów.", "The settings apply to newly opened editors.")}</p>
                        <div class="field">
                            <label for="font-size">${t("Rozmiar czcionki", "Font size")}</label>
                            <select class="select" id="font-size" data-font-size>
                                ${[12, 13, 14, 15, 16, 17, 18].map((size) => `<option value="${size}" ${profile.editorFontSize === size ? 'selected' : ''}>${size} px</option>`).join('')}
                            </select>
                        </div>
                        <div class="field">
                            <label for="tab-size">${t("Szerokość wcięcia", "Indentation width")}</label>
                            <select class="select" id="tab-size" data-tab-size>
                                ${[2, 4, 8].map((size) => `<option value="${size}" ${profile.tabSize === size ? 'selected' : ''}>${size} ${t("spacje", "spaces")}</option>`).join('')}
                            </select>
                        </div>
                        ${switchRow('wordWrap', t("Zawijanie linii", "Line wrapping"), t("Długie linie będą łamane w edytorze.", "Long lines will be broken in the editor."), profile.wordWrap)}
                        ${switchRow('lineNumbers', t("Numery linii", "Line numbers"), t("Pokaż numerację po lewej stronie edytora.", "Show numbering on the left side of the editor."), settings.lineNumbers)}
                        ${switchRow('autosave', t("Autozapis kodu", "Code autosave"), t("Zapisuj kod zadań w tej przeglądarce.", "Save task code in this browser."), settings.autosave)}
                    </section>
                </div>

                <div>
                    <section class="setting-card">
                        <h2>${icon('save')} ${t("Twoje dane", "Your details")}</h2>
                        <p>${t("Zrób kopię postępów albo przenieś je na inną przeglądarkę.", "Make a copy of your progress or transfer it to another browser.")}</p>
                        <div class="data-actions">
                            <button class="btn btn-soft" type="button" data-export>${icon('download')} ${t("Eksportuj JSON", "Export JSON")}</button>
                            <button class="btn btn-soft" type="button" data-import>${icon('upload')} ${t("Importuj", "Import")}</button>
                            <input type="file" accept="application/json,.json" hidden data-import-file>
                        </div>
                        <div class="about-list">
                            <div class="about-row"><span>${t("Ukończone lekcje", "Completed lessons")}</span><strong>${done} / ${Data.totals.lessons}</strong></div>
                            <div class="about-row"><span>${t("Punkty XP", "XP points")}</span><strong>${formatNumber(xp)}</strong></div>
                            <div class="about-row"><span>${t("Rozwiązania zadań", "Task solutions")}</span><strong>${formatNumber(stats.runs || 0)}</strong></div>
                            <div class="about-row"><span>${t("Uruchomienia playgrounda", "Playground runs")}</span><strong>${formatNumber(stats.playgroundRuns || 0)}</strong></div>
                        </div>
                    </section>

                    <section class="setting-card danger-zone">
                        <h2>${icon('alert')} ${t("Strefa ryzyka", "Danger zone")}</h2>
                        <p>${t("Operacje nieodwracalne — najpierw zrób eksport, jeśli chcesz zachować postęp.", "Irreversible operations — export first if you want to keep your progress.")}</p>
                        <div class="data-actions">
                            <button class="btn btn-soft" type="button" data-reset-progress>${icon('rotate')} ${t("Wyczyść postęp", "Clear progress")}</button>
                            <button class="btn btn-danger" type="button" data-reset-all>${icon('trash')} ${t("Usuń wszystko", "Delete everything")}</button>
                        </div>
                    </section>

                    <section class="setting-card">
                        <h2>${icon('info')} ${t("O platformie", "About")}</h2>
                        <p>${t("PHPQuest 1.0 — dependency-free aplikacja PHP z edytorem CodeMirror i sandboxem po stronie serwera.", "PHPQuest 1.0 — dependency-free PHP application with CodeMirror editor and server-side sandbox.")}</p>
                        <div class="about-list">
                            <div class="about-row"><span>${t("PHP na serwerze", "PHP on the server")}</span><strong>${escapeHtml(meta.php || '8.4')}</strong></div>
                            <div class="about-row"><span>${t("Zawartość", "Contents")}</span><strong>${totals.modules} ${t("modułów ·", "modules ·")} ${totals.lessons} ${t("lekcji", "lessons")}</strong></div>
                            <div class="about-row"><span>${t("Zadania", "Tasks")}</span><strong>${Data.lessons.filter((lesson) => lesson.exercise).length} ${t("z testami", "with tests")}</strong></div>
                            <div class="about-row"><span>${t("Zapis postępu", "Progress export")}</span><strong>localStorage</strong></div>
                            <div class="about-row"><span>${t("Wersja", "Version")}</span><strong>1.0.0</strong></div>
                        </div>
                    </section>
                </div>
            </div>
        </div>`;
}

export function mountSettings(root) {
    const nameInput = root.querySelector('[data-name-input]');
    const saveName = () => {
        const value = (nameInput?.value || '').trim() || 'Kursant';
        if (nameInput) nameInput.value = value;
        Store.setProfile({ name: value });
        const name = root.querySelector('[data-profile-name]');
        const avatar = root.querySelector('[data-avatar]');
        if (name) name.textContent = value;
        if (avatar) avatar.textContent = initials(value);
        document.dispatchEvent(new CustomEvent('pq:progress'));
        toast(t("Profil zapisany", "Profile saved"), '', 'success', 1800);
    };
    nameInput?.addEventListener('blur', saveName);
    nameInput?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            nameInput.blur();
        }
    });

    root.querySelectorAll('[data-theme-choice]').forEach((button) => {
        button.addEventListener('click', () => {
            const theme = button.dataset.themeChoice;
            Store.setTheme(theme);
            root.querySelectorAll('[data-theme-choice]').forEach((item) => item.classList.toggle('is-active', item === button));
            document.dispatchEvent(new CustomEvent('pq:progress'));
        });
    });

    root.querySelector('[data-font-size]')?.addEventListener('change', (event) => {
        Store.setProfile({ editorFontSize: Number(event.target.value) || 13 });
        toast(t("Rozmiar czcionki zapisany", "Font size saved"), t("Zadziała przy następnym otwarciu edytora.", "Will take effect the next time the editor is opened."), 'info', 2400);
    });

    root.querySelector('[data-tab-size]')?.addEventListener('change', (event) => {
        Store.setProfile({ tabSize: Number(event.target.value) || 4 });
        toast(t("Wcięcie zapisane", "Indentation saved"), '', 'success', 1800);
    });

    const switchMap = {
        confetti: { group: 'settings', key: 'confetti', label: t("Konfetti", "Confetti") },
        reduceMotion: { group: 'settings', key: 'reduceMotion', label: t("Ograniczenie animacji", "Reduce animation") },
        wordWrap: { group: 'profile', key: 'wordWrap', label: t("Zawijanie linii", "Line wrapping") },
        lineNumbers: { group: 'settings', key: 'lineNumbers', label: t("Numery linii", "Line numbers") },
        autosave: { group: 'settings', key: 'autosave', label: t("Autozapis", "Autosave") },
    };

    root.querySelectorAll('[data-switch]').forEach((button) => {
        button.addEventListener('click', () => {
            const id = button.dataset.switch;
            const config = switchMap[id];
            if (!config) return;
            const next = !button.classList.contains('is-on');
            button.classList.toggle('is-on', next);
            button.setAttribute('aria-checked', String(next));
            if (config.group === 'settings') {
                Store.setSettings({ [config.key]: next });
            } else {
                Store.setProfile({ [config.key]: next });
            }
            document.dispatchEvent(new CustomEvent('pq:progress'));
            toast(`${config.label}: ${next ? t("włączone", "enabled") : t("wyłączone", "disabled")}`, '', 'info', 1700);
        });
    });

    root.querySelector('[data-export]')?.addEventListener('click', () => {
        const stamp = new Date().toISOString().slice(0, 10);
        downloadFile(`phpquest-postep-${stamp}.json`, Store.exportData());
        toast(t("Eksport gotowy", "Export ready"), t("Plik JSON został pobrany.", "The JSON file has been downloaded."), 'success');
    });

    const fileInput = root.querySelector('[data-import-file]');
    root.querySelector('[data-import]')?.addEventListener('click', () => fileInput?.click());
    fileInput?.addEventListener('change', async () => {
        const file = fileInput.files?.[0];
        if (!file) return;
        try {
            const text = await file.text();
            const ok = await confirmDialog({
                title: t("Importować postęp?", "Import progress?"),
                message: t("Obecne postępy w tej przeglądarce zostaną zastąpione danymi z pliku. Zrób eksport, jeśli chcesz je zachować.", "The current progress in this browser will be replaced with the data from the file. Do an export if you want to keep them."),
                confirmLabel: t("Importuj", "Import"),
                iconName: 'upload',
            });
            if (!ok) return;
            Store.importData(text);
            toast(t("Import zakończony", "Import complete"), t("Odświeżamy aplikację…", "Refreshing the application…"), 'success');
            setTimeout(() => location.reload(), 700);
        } catch (error) {
            toast(t("Nie udało się zaimportować", "Failed to import"), error.message, 'error');
        } finally {
            fileInput.value = '';
        }
    });

    root.querySelector('[data-reset-progress]')?.addEventListener('click', async () => {
        const ok = await confirmDialog({
            title: t("Wyczyścić postęp?", "Clear progress?"),
            message: t("Usuniemy ukończone lekcje, XP, serię dni, osiągnięcia i zapisany kod. Profil i ustawienia zostaną zachowane.", "We will remove completed lessons, XP, day streaks, achievements and saved code. The profile and settings will be saved."),
            confirmLabel: t("Wyczyść postęp", "Clear progress"),
            danger: true,
            iconName: 'rotate',
        });
        if (!ok) return;
        Store.resetProgress();
        toast(t("Postęp wyczyszczony", "Progress cleared"), t("Zaczynasz od nowa.", "Starting over."), 'success');
        setTimeout(() => location.reload(), 600);
    });

    root.querySelector('[data-reset-all]')?.addEventListener('click', async () => {
        const ok = await confirmDialog({
            title: t("Usunąć wszystkie dane?", "Delete all data?"),
            message: t("To usunie postęp, kod, profil i ustawienia z tej przeglądarki. Operacja jest nieodwracalna.", "This will remove progress, code, profile and settings from this browser. The operation is irreversible."),
            confirmLabel: t("Usuń wszystko", "Delete everything"),
            danger: true,
            iconName: 'trash',
        });
        if (!ok) return;
        Store.resetAll();
        toast(t("Dane usunięte", "Data deleted"), t("Przywracamy ustawienia domyślne.", "Restoring default settings."), 'success');
        setTimeout(() => location.reload(), 600);
    });
}
