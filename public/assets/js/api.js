/* PHPQuest — API client */

import { getLang, t } from './i18n.js';

const API = 'api.php';

async function parse(response) {
    let data = null;
    try {
        data = await response.json();
    } catch {
        throw new Error(t(`Serwer zwrócił nieprawidłową odpowiedź (HTTP ${response.status}).`, `The server returned an invalid response (HTTP ${response.status}).`));
    }
    if (!response.ok || !data?.ok) {
        throw new Error(data?.error || t(`Operacja nie powiodła się (HTTP ${response.status}).`, `The operation failed (HTTP ${response.status}).`));
    }
    return data;
}

export async function apiGet(action, params = {}) {
    const query = new URLSearchParams({ action, lang: getLang(), ...params });
    const response = await fetch(`${API}?${query.toString()}`, {
        headers: { Accept: 'application/json' },
        cache: 'no-store',
    });
    return parse(response);
}

export async function apiPost(action, payload = {}) {
    const response = await fetch(`${API}?action=${encodeURIComponent(action)}&lang=${encodeURIComponent(getLang())}`, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(payload),
    });
    return parse(response);
}

export async function bootstrap(lang = getLang()) {
    return apiGet('bootstrap', { lang });
}

export async function runExercise(exerciseId, code) {
    return apiPost('run', { exerciseId, code });
}

export async function runPlayground(code) {
    return apiPost('playground', { code });
}

export async function fetchSolution(id) {
    return apiGet('solution', { id });
}
