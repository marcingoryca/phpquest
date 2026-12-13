/* PHPQuest — playground */

import { Store } from '../store.js';
import { icon } from '../icons.js';
import { runPlayground } from '../api.js';
import { createEditor } from '../editor.js';
import { outputPlaceholder, renderPlaygroundResult } from '../lesson-output.js';
import { copyText, debounce, escapeHtml, toast } from '../util.js';

const EXAMPLES = [
    {
        id: 'podstawy',
        label: 'Podstawy i typy',
        code: `<?php

declare(strict_types=1);

$name = 'PHPQuest';
$year = 2026;
$topics = ['typy', 'funkcje', 'tablice'];

echo "Witaj w {$name}!\\n";
echo 'Rok: ' . $year . PHP_EOL;
echo 'Tematy: ' . implode(', ', $topics) . PHP_EOL;

$price = 49.99;
$quantity = 3;

printf("Do zapłaty: %.2f PLN\\n", $price * $quantity);
var_dump($year, $price, $year + $price);
`,
    },
    {
        id: 'kolekcje',
        label: 'Kolekcje i funkcje',
        code: `<?php

declare(strict_types=1);

$people = [
    ['name' => 'Ala', 'score' => 82],
    ['name' => 'Tomek', 'score' => 47],
    ['name' => 'Marta', 'score' => 91],
    ['name' => 'Kuba', 'score' => 65],
];

$passed = array_values(array_filter($people, fn (array $person): bool => $person['score'] >= 60));
usort($passed, fn (array $a, array $b): int => $b['score'] <=> $a['score']);

$names = array_map(fn (array $person): string => $person['name'], $passed);
echo 'Zdali: ' . implode(', ', $names) . PHP_EOL;
echo 'Średnia: ' . round(array_sum(array_column($passed, 'score')) / count($passed), 1);
`,
    },
    {
        id: 'obiekty',
        label: 'OOP, enumy, match',
        code: `<?php

declare(strict_types=1);

enum Status: string
{
    case Draft = 'draft';
    case Published = 'published';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Szkic',
            self::Published => 'Opublikowany',
        };
    }
}

final readonly class Article
{
    public function __construct(
        public string $title,
        public Status $status,
    ) {}

    public function describe(): string
    {
        return "{$this->title} — {$this->status->label()}";
    }
}

$article = new Article('Nowoczesny PHP', Status::Published);
echo $article->describe();
`,
    },
    {
        id: 'tekst-czas',
        label: 'Tekst, daty, JSON',
        code: `<?php

declare(strict_types=1);

$date = new DateTimeImmutable('2026-12-06 14:30:00', new DateTimeZone('Europe/Warsaw'));
echo $date->format('d.m.Y H:i') . PHP_EOL;
echo $date->modify('+10 days')->format('Y-m-d') . PHP_EOL;

$text = 'Zażółć gęślą jaźń';
echo mb_strtoupper($text) . PHP_EOL;
echo mb_strlen($text) . ' znaków' . PHP_EOL;

$payload = [
    'user' => 'kursant',
    'topics' => ['pdo', 'testy'],
    'active' => true,
];

echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
`,
    },
    {
        id: 'pdo',
        label: 'PDO i SQLite',
        code: `<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('CREATE TABLE books (id INTEGER PRIMARY KEY, title TEXT, year INTEGER)');
$insert = $pdo->prepare('INSERT INTO books (title, year) VALUES (:title, :year)');

foreach ([['PHP w akcji', 2023], ['Clean Code', 2008], ['Refactoring', 2018]] as [$title, $year]) {
    $insert->execute(['title' => $title, 'year' => $year]);
}

$rows = $pdo->query('SELECT title, year FROM books ORDER BY year DESC')->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    echo "{$row['year']}: {$row['title']}" . PHP_EOL;
}
`,
    },
    {
        id: 'bledy',
        label: 'Wyjątki i błędy',
        code: `<?php

declare(strict_types=1);

function divide(float $a, float $b): float
{
    if ($b === 0.0) {
        throw new InvalidArgumentException('Nie dzielimy przez zero.');
    }

    return $a / $b;
}

foreach ([[10, 2], [7, 0], [9, 3]] as [$a, $b]) {
    try {
        echo "{$a} / {$b} = " . divide($a, $b) . PHP_EOL;
    } catch (InvalidArgumentException $exception) {
        echo 'Błąd: ' . $exception->getMessage() . PHP_EOL;
    }
}
`,
    },
];

export function playgroundView() {
    const saved = Store.state.playground.code;
    const initial = saved || EXAMPLES[0].code;

    return {
        html: `
        <div class="page page-wide">
            <div class="playground-hero">
                <div>
                    <span class="eyebrow">${icon('playground')} Piaskownica</span>
                    <h1>Playground PHP</h1>
                    <p>Uruchamiaj dowolny kod w izolowanym środowisku PHP 8.4. Bez testów, bez ocen — tylko Ty, interpreter i eksperymenty. Kod zapisuje się lokalnie w przeglądarce.</p>
                </div>
                <div class="hero-actions">
                    <span class="pill">${icon('shield')} Sandbox: open_basedir + timeout</span>
                </div>
            </div>

            <div class="playground-bar">
                <label class="example-select">
                    <span class="sr-only">Wybierz przykład</span>
                    <select data-example>
                        ${EXAMPLES.map((example) => `<option value="${example.id}">${escapeHtml(example.label)}</option>`).join('')}
                    </select>
                </label>
                <button class="btn btn-primary" type="button" data-run>${icon('play')} Uruchom</button>
                <button class="btn btn-soft" type="button" data-reset>${icon('rotate')} Wyczyść</button>
                <button class="btn btn-ghost" type="button" data-copy>${icon('copy')} Kopiuj kod</button>
                <span class="spacer" style="flex:1"></span>
                <span class="tiny muted">Skrót: <kbd class="kbd">Ctrl</kbd> + <kbd class="kbd">Enter</kbd></span>
            </div>

            <div class="playground-grid">
                <div class="playground-editor" id="playground-editor"></div>
                <div class="playground-output">
                    <div class="output-head">
                        ${icon('terminal')} Konsola
                        <span class="run-state" data-run-state>Gotowy</span>
                    </div>
                    <div class="output-body" id="playground-output-body">
                        ${outputPlaceholder('Piaskownica czeka', 'Wpisz kod i uruchom go. Wynik, błędy i czas wykonania pojawią się tutaj.')}
                    </div>
                </div>
            </div>

            <div class="playground-hints">
                <span>${icon('info')} Dostępne: <code>PDO sqlite</code>, <code>mbstring</code>, <code>json</code>, <code>DateTime</code>, <code>enum</code>, <code>readonly</code>.</span>
                <span>Niedostępne celowo: sieć, procesy, <code>exec</code>, <code>curl</code>, <code>error_log</code>.</span>
            </div>
        </div>`,
        mount(root) {
            const output = root.querySelector('#playground-output-body');
            const state = root.querySelector('[data-run-state]');
            let running = false;
            let saveDebounced = () => {};

            const editor = createEditor(root.querySelector('#playground-editor'), initial, () => {
                saveDebounced();
            });

            saveDebounced = debounce(() => {
                Store.savePlayground(editor.getValue());
            }, 500);

            const resetButton = root.querySelector('[data-reset]');
            resetButton?.addEventListener('click', () => {
                editor.setValue('<?php\n\ndeclare(strict_types=1);\n\n// Twój kod\n');
                Store.savePlayground(editor.getValue());
                output.innerHTML = outputPlaceholder('Nowy szkic', 'Zacznij pisać — kod zapisze się automatycznie.');
                if (state) state.textContent = 'Gotowy';
                editor.focus();
            });

            root.querySelector('[data-copy]')?.addEventListener('click', async () => {
                const ok = await copyText(editor.getValue());
                toast(ok ? 'Skopiowano kod' : 'Nie udało się skopiować', '', ok ? 'success' : 'error', 2200);
            });

            root.querySelector('[data-example]')?.addEventListener('change', (event) => {
                const example = EXAMPLES.find((item) => item.id === event.target.value);
                if (!example) return;
                editor.setValue(example.code);
                editor.focus();
                Store.savePlayground(example.code);
                toast('Wczytano przykład', example.label, 'info', 2200);
            });

            async function run() {
                if (running) return;
                const code = editor.getValue();
                if (!code.trim()) {
                    toast('Edytor jest pusty', 'Wpisz kod, zanim uruchomisz playground.', 'warning');
                    return;
                }

                running = true;
                output.innerHTML = '<div class="run-loading"><span class="loader"></span><span>Uruchamiam kod…</span></div>';
                if (state) state.textContent = 'Wykonywanie…';
                const runButtons = root.querySelectorAll('[data-run]');
                runButtons.forEach((button) => {
                    button.disabled = true;
                    button.dataset.label = button.innerHTML;
                    button.innerHTML = '<span class="spinner"></span> Uruchamiam…';
                });

                Store.savePlayground(code);

                try {
                    const data = await runPlayground(code);
                    output.innerHTML = renderPlaygroundResult(data.result);
                    if (state) state.textContent = data.result.timedOut ? 'Timeout' : data.result.exitCode === 0 ? 'OK' : 'Błąd';
                    const achievements = Store.recordPlaygroundRun();
                    document.dispatchEvent(new CustomEvent('pq:progress'));
                    achievements.forEach((achievement) => {
                        setTimeout(() => toast('Nowe osiągnięcie!', achievement.title, 'success', 5000), 250);
                    });
                } catch (error) {
                    output.innerHTML = `
                        <div class="result-summary fail">
                            <span class="result-orb">${icon('xCircle')}</span>
                            <div class="result-copy">
                                <div class="result-title">Nie udało się uruchomić kodu</div>
                                <div class="result-sub">${escapeHtml(error.message)}</div>
                            </div>
                        </div>`;
                    if (state) state.textContent = 'Błąd';
                    toast('Błąd playgrounda', error.message, 'error');
                } finally {
                    running = false;
                    runButtons.forEach((button) => {
                        button.disabled = false;
                        if (button.dataset.label) button.innerHTML = button.dataset.label;
                    });
                }
            }

            root.querySelector('[data-run]')?.addEventListener('click', run);
            editor.getWrapper().addEventListener('keydown', (event) => {
                if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
                    event.preventDefault();
                    run();
                }
            });
        },
    };
}
