/* PHPQuest — klient API */

const API = 'api.php';

async function parse(response) {
    let data = null;
    try {
        data = await response.json();
    } catch {
        throw new Error(`Serwer zwrócił nieprawidłową odpowiedź (HTTP ${response.status}).`);
    }
    if (!response.ok || !data?.ok) {
        throw new Error(data?.error || `Operacja nie powiodła się (HTTP ${response.status}).`);
    }
    return data;
}

export async function apiGet(action, params = {}) {
    const query = new URLSearchParams({ action, ...params });
    const response = await fetch(`${API}?${query.toString()}`, {
        headers: { Accept: 'application/json' },
        cache: 'no-store',
    });
    return parse(response);
}

export async function apiPost(action, payload = {}) {
    const response = await fetch(`${API}?action=${encodeURIComponent(action)}`, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(payload),
    });
    return parse(response);
}

export async function bootstrap() {
    return apiGet('bootstrap');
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
