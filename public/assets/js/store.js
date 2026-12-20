/* PHPQuest — postęp, XP, seria dni i osiągnięcia (localStorage) */

import { t } from './i18n.js';

import { Data } from './data.js';
import { dateKey, dayDiff, pct } from './util.js';

const STORAGE_KEY = 'phpquest:v1';
const LEVEL_STEP = 200;

export const LEVEL_TITLES = [
    t("Nowicjusz", "Beginner"),
    t("Odkrywca", "Explorer"),
    t("Adept", "Adept"),
    t("Kodujący", "Coder"),
    t("Konstruktor", "Builder"),
    t("Inżynier", "Engineer"),
    t("Architekt", "Architect"),
    t("Mistrz PHP", "PHP Master"),
    t("Ekspert", "Expert"),
    t("Mentor", "Mentor"),
    t("Legenda", "Legend"),
];

function defaults() {
    return {
        version: 1,
        profile: {
            name: 'Kursant',
            theme: 'dark',
            editorFontSize: 13,
            tabSize: 4,
            wordWrap: false,
        },
        settings: {
            confetti: true,
            autosave: true,
            reduceMotion: false,
            lineNumbers: true,
        },
        lessons: {},
        playground: {
            code: '',
            runs: 0,
        },
        activity: {},
        streak: {
            current: 0,
            best: 0,
            lastDay: '',
        },
        achievements: {},
        stats: {
            runs: 0,
            passes: 0,
            playgroundRuns: 0,
            solutionViews: 0,
        },
        createdAt: new Date().toISOString(),
        updatedAt: new Date().toISOString(),
    };
}

function merge(base, patch) {
    if (Array.isArray(base) || Array.isArray(patch)) return patch ?? base;
    if (base && typeof base === 'object' && patch && typeof patch === 'object') {
        const out = { ...base };
        for (const [key, value] of Object.entries(patch)) {
            out[key] = key in base ? merge(base[key], value) : value;
        }
        return out;
    }
    return patch === undefined ? base : patch;
}

export const Store = {
    state: defaults(),
    listeners: new Set(),

    load() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                this.state = merge(defaults(), JSON.parse(raw));
            }
        } catch {
            this.state = defaults();
        }
        this.pruneStreak(false);
        this.applyPreferences();
        return this.state;
    },

    save() {
        this.state.updatedAt = new Date().toISOString();
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(this.state));
        } catch {
            /* brak miejsca — ignorujemy */
        }
        this.emit();
    },

    emit() {
        for (const listener of this.listeners) {
            try {
                listener(this.state);
            } catch {
                /* ignore */
            }
        }
    },

    subscribe(fn) {
        this.listeners.add(fn);
        return () => this.listeners.delete(fn);
    },

    applyPreferences() {
        const { theme, editorFontSize } = this.state.profile;
        const resolved = theme === 'system'
            ? (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark')
            : theme;
        document.documentElement.dataset.theme = resolved;
        document.documentElement.dataset.confetti = this.state.settings.confetti ? 'on' : 'off';
        document.documentElement.dataset.motion = this.state.settings.reduceMotion ? 'reduced' : 'full';
        document.documentElement.style.setProperty('--editor-font-size', `${editorFontSize}px`);
        const meta = document.querySelector('meta[name="theme-color"]');
        if (meta) meta.setAttribute('content', resolved === 'light' ? '#f4f6fb' : '#070a12');
    },

    setTheme(theme) {
        this.state.profile.theme = ['dark', 'light', 'system'].includes(theme) ? theme : 'dark';
        this.applyPreferences();
        this.save();
    },

    setProfile(patch) {
        this.state.profile = { ...this.state.profile, ...patch };
        this.applyPreferences();
        this.save();
    },

    setSettings(patch) {
        this.state.settings = { ...this.state.settings, ...patch };
        this.applyPreferences();
        this.save();
    },

    /* ----------------------------- lekcje ----------------------------- */

    lessonState(id) {
        return this.state.lessons[id] || null;
    },

    isComplete(id) {
        return Boolean(this.state.lessons[id]?.completed);
    },

    completedCount() {
        return Object.values(this.state.lessons).filter((entry) => entry?.completed).length;
    },

    completedIds() {
        return Object.keys(this.state.lessons).filter((id) => this.state.lessons[id]?.completed);
    },

    totalXp() {
        let xp = 0;
        for (const lesson of Data.lessons) {
            if (this.isComplete(lesson.id)) xp += Number(lesson.xp) || 0;
        }
        return xp;
    },

    completedMinutes() {
        let minutes = 0;
        for (const lesson of Data.lessons) {
            if (this.isComplete(lesson.id)) minutes += Number(lesson.minutes) || 0;
        }
        return minutes;
    },

    codeFor(lesson) {
        const entry = this.lessonState(lesson.id);
        if (entry && typeof entry.code === 'string') return entry.code;
        return lesson.exercise?.starterCode || '<?php\n\n';
    },

    saveCode(id, code) {
        if (!this.state.settings.autosave) return;
        const entry = this.state.lessons[id] || { completed: false, attempts: 0 };
        entry.code = code;
        entry.updatedAt = new Date().toISOString();
        this.state.lessons[id] = entry;
        this.save();
    },

    markSolutionUsed(id) {
        const entry = this.state.lessons[id] || { completed: false, attempts: 0 };
        entry.solutionUsed = true;
        this.state.lessons[id] = entry;
        this.state.stats.solutionViews = (this.state.stats.solutionViews || 0) + 1;
        this.save();
    },

    recordAttempt(passed = false) {
        this.state.stats.runs = (this.state.stats.runs || 0) + 1;
        if (passed) this.state.stats.passes = (this.state.stats.passes || 0) + 1;
        this.save();
    },

    completeLesson(lesson, code = '') {
        const already = this.isComplete(lesson.id);
        const levelBefore = this.levelInfo().level;
        const entry = this.state.lessons[lesson.id] || { attempts: 0 };
        entry.completed = true;
        entry.completedAt = entry.completedAt || new Date().toISOString();
        entry.xp = Number(lesson.xp) || 0;
        entry.attempts = (entry.attempts || 0) + 1;
        if (code) entry.code = code;
        this.state.lessons[lesson.id] = entry;

        let streakChanged = false;
        if (!already) {
            this.bumpStreak();
            streakChanged = true;
        } else {
            // powtórka nie zwiększa serii ani XP, ale odnotowuje dzień
            this.touchActivity();
        }
        this.save();

        const newAchievements = this.evaluateAchievements();
        const levelAfter = this.levelInfo().level;
        return {
            firstTime: !already,
            xp: already ? 0 : Number(lesson.xp) || 0,
            streakChanged,
            leveledUp: levelAfter > levelBefore,
            level: levelAfter,
            achievements: newAchievements,
        };
    },

    touchActivity() {
        const today = dateKey();
        this.state.activity[today] = (this.state.activity[today] || 0) + 1;
    },

    bumpStreak() {
        const today = dateKey();
        const streak = this.state.streak;
        if (streak.lastDay !== today) {
            if (streak.lastDay && dayDiff(streak.lastDay, today) === 1) {
                streak.current = (streak.current || 0) + 1;
            } else {
                streak.current = 1;
            }
            streak.lastDay = today;
            streak.best = Math.max(streak.best || 0, streak.current);
        }
        this.touchActivity();
    },

    pruneStreak(save = true) {
        const streak = this.state.streak;
        if (!streak?.lastDay) return;
        const diff = dayDiff(streak.lastDay, dateKey());
        if (diff > 1 && streak.current > 0) {
            streak.current = 0;
            if (save) this.save();
        }
    },

    currentStreak() {
        this.pruneStreak(false);
        return this.state.streak.current || 0;
    },

    activityLastDays(days = 7) {
        const out = [];
        const today = new Date();
        const max = Math.max(1, ...Object.values(this.state.activity));
        for (let i = days - 1; i >= 0; i--) {
            const date = new Date(today);
            date.setDate(today.getDate() - i);
            const key = dateKey(date);
            const count = this.state.activity[key] || 0;
            out.push({
                key,
                count,
                height: count > 0 ? Math.max(14, Math.round((count / max) * 100)) : 4,
                label: [t("nd", "Sun"), t("pn", "Mon"), t("wt", "Tue"), t("śr", "Wed"), t("cz", "Thu"), t("pt", "Fri"), t("sb", "Sat")][date.getDay()],
                isToday: i === 0,
            });
        }
        return out;
    },

    /* --------------------------- poziom / moduły --------------------------- */

    levelInfo(xp = null) {
        const total = xp === null ? this.totalXp() : xp;
        const level = Math.floor(total / LEVEL_STEP) + 1;
        const title = LEVEL_TITLES[Math.min(level - 1, LEVEL_TITLES.length - 1)];
        const into = total % LEVEL_STEP;
        return {
            level,
            title,
            xp: total,
            into,
            needed: LEVEL_STEP,
            pct: pct(into, LEVEL_STEP),
            next: level * LEVEL_STEP,
        };
    },

    moduleProgress(moduleId) {
        const module = Data.module(moduleId);
        if (!module) return { total: 0, done: 0, pct: 0, xp: 0, totalXp: 0 };
        const total = module.lessons.length;
        const done = module.lessons.filter((lesson) => this.isComplete(lesson.id)).length;
        let xp = 0;
        let totalXp = 0;
        for (const lesson of module.lessons) {
            totalXp += Number(lesson.xp) || 0;
            if (this.isComplete(lesson.id)) xp += Number(lesson.xp) || 0;
        }
        return { total, done, pct: pct(done, total), xp, totalXp, complete: total > 0 && done === total };
    },

    completedModules() {
        return Data.modules.filter((module) => {
            const progress = this.moduleProgress(module.id);
            return progress.total > 0 && progress.done === progress.total;
        });
    },

    /* ----------------------------- osiągnięcia ----------------------------- */

    achievements() {
        const completed = this.completedCount();
        const modules = this.completedModules().length;
        const xp = this.totalXp();
        const streak = this.currentStreak();
        const playground = this.state.stats.playgroundRuns || 0;
        const night = Object.values(this.state.lessons).filter((entry) => {
            if (!entry?.completedAt) return false;
            const hour = new Date(entry.completedAt).getHours();
            return hour >= 22 || hour < 5;
        }).length;
        const clean = Object.values(this.state.lessons).filter((entry) => entry?.completed && !entry.solutionUsed).length;

        return [
            { id: 'pierwszy-krok', title: t("Pierwszy krok", "The first step"), desc: t("Ukończ swoją pierwszą lekcję.", "Complete your first lesson."), icon: 'flag', target: 1, value: completed },
            { id: 'rozped', title: t("Rozpęd", "Momentum"), desc: t("Ukończ 5 lekcji.", "Complete 5 lessons."), icon: 'rocket', target: 5, value: completed },
            { id: 'cwierc', title: t("Ćwierć drogi", "Quarter of the way"), desc: t("Ukończ 10 lekcji.", "Complete 10 lessons."), icon: 'target', target: 10, value: completed },
            { id: 'polmetek', title: t("Półmetek", "Halfway there"), desc: t("Ukończ 25 lekcji.", "Complete 25 lessons."), icon: 'award', target: 25, value: completed },
            { id: 'komplet', title: t("Komplet", "Completionist"), desc: t("Ukończ wszystkie 50 lekcji.", "Complete all 50 lessons."), icon: 'crown', target: 50, value: completed },
            { id: 'zamkniety-rozdzial', title: t("Zamknięty rozdział", "Closed chapter"), desc: t("Ukończ cały jeden moduł.", "Complete one entire module."), icon: 'layers', target: 1, value: modules },
            { id: 'architekt-wiedzy', title: t("Architekt wiedzy", "Knowledge architect"), desc: t("Ukończ wszystkie moduły ścieżki.", "Complete all modules on the path."), icon: 'compass', target: 10, value: modules },
            { id: 'xp-500', title: '500 XP', desc: t("Zbierz 500 punktów doświadczenia.", "Earn 500 experience points."), icon: 'bolt', target: 500, value: xp },
            { id: 'xp-1500', title: '1500 XP', desc: t("Zbierz 1500 punktów doświadczenia.", "Earn 1500 experience points."), icon: 'sparkles', target: 1500, value: xp },
            { id: 'seria-3', title: t("Rozgrzewka", "Warm-up"), desc: t("Ucz się 3 dni z rzędu.", "Study 3 days in a row."), icon: 'flame', target: 3, value: streak },
            { id: 'seria-7', title: t("Tydzień mocy", "Power Week"), desc: t("Ucz się 7 dni z rzędu.", "Study 7 days in a row."), icon: 'flame', target: 7, value: streak },
            { id: 'nocny-marek', title: t("Nocny marek", "Night owl"), desc: t("Ukończ lekcję po 22:00 lub przed 5:00.", "Complete a lesson after 10:00 PM or before 5:00 AM."), icon: 'moon', target: 1, value: night },
            { id: 'czysty-kod', title: t("Czysty kod", "Clean code"), desc: t("Ukończ 5 lekcji bez podglądania rozwiązania.", "Complete 5 lessons without viewing the solution."), icon: 'shield', target: 5, value: clean },
            { id: 'piaskownica', title: t("Piaskownica", "Sandbox"), desc: t("Uruchom 10 programów w playgroundzie.", "Run 10 programs in the playground."), icon: 'terminal', target: 10, value: playground },
        ].map((achievement) => {
            const earnedAt = this.state.achievements[achievement.id] || null;
            return {
                ...achievement,
                earnedAt,
                earned: Boolean(earnedAt),
                pct: pct(Math.min(achievement.value, achievement.target), achievement.target),
                displayValue: Math.min(achievement.value, achievement.target),
            };
        });
    },

    evaluateAchievements() {
        const earned = [];
        for (const achievement of this.achievements()) {
            if (!achievement.earned && achievement.value >= achievement.target) {
                this.state.achievements[achievement.id] = new Date().toISOString();
                earned.push(achievement);
            }
        }
        if (earned.length) this.save();
        return earned;
    },

    recordPlaygroundRun() {
        this.state.stats.playgroundRuns = (this.state.stats.playgroundRuns || 0) + 1;
        this.state.playground.runs = (this.state.playground.runs || 0) + 1;
        this.save();
        return this.evaluateAchievements();
    },

    savePlayground(code) {
        this.state.playground.code = code;
        this.save();
    },

    /* ------------------------------- dane ------------------------------- */

    resetProgress() {
        const fresh = defaults();
        fresh.profile = { ...fresh.profile, ...this.state.profile };
        fresh.settings = { ...fresh.settings, ...this.state.settings };
        fresh.createdAt = this.state.createdAt;
        this.state = fresh;
        this.save();
        this.applyPreferences();
    },

    resetAll() {
        this.state = defaults();
        localStorage.removeItem(STORAGE_KEY);
        this.save();
        this.applyPreferences();
    },

    exportData() {
        return JSON.stringify(this.state, null, 2);
    },

    importData(raw) {
        const parsed = typeof raw === 'string' ? JSON.parse(raw) : raw;
        if (!parsed || typeof parsed !== 'object' || !parsed.profile || !parsed.lessons) {
            throw new Error(t("To nie wygląda na plik postępu PHPQuest.", "This does not look like a PHPQuest progress file."));
        }
        this.state = merge(defaults(), parsed);
        this.pruneStreak(false);
        this.applyPreferences();
        this.save();
    },
};
