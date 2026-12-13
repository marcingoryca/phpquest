<?php

declare(strict_types=1);

return [
    'id' => 'bledy-czas-tekst',
    'title' => 'Błędy, czas i tekst',
    'subtitle' => 'Wyjątki, regex, daty i czysty kod',
    'description' => 'Naucz się reagować na błędy, walidować tekst wyrażeniami regularnymi, operować na datach i porządkować kod.',
    'outcome' => 'Będziesz pisać kod, który nie wywala się po cichu i potrafi pracować z czasem.',
    'level' => 'Średni',
    'color' => '#fb7185',
    'icon' => 'bug',
    'lessons' => [
        [
            'id' => 'wyjatki',
            'title' => 'Wyjątki i własne błędy',
            'summary' => 'throw, catch, finally i hierarchia wyjątków.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Rzucać i przechwytywać wyjątki',
                'Tworzyć własne klasy wyjątków',
                'Odróżniać błędy programisty od błędów danych',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wyjątek to obiekt opisujący sytuację, w której funkcja nie może kontynuować normalnie. Rzucasz go przez <code>throw</code>, a przechwytujesz przez <code>try / catch</code>. W PHP wszystkie wyjątki dziedziczą po <code>Throwable</code>, który ma dwa główne odgałęzienia: <code>Exception</code> i <code>Error</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'try / catch / finally',
                    'code' => <<<'PHP'
<?php

try {
    $dane = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $e) {
    error_log('Nieprawidłowy JSON: ' . $e->getMessage());
    $dane = [];
} finally {
    $zakonczono = true;
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Własny wyjątek dziedziczy po istniejącym typie, np. <code>InvalidArgumentException</code>. Dzięki temu klient może łapać zarówno konkretny <code>NieprawidlowyWiekException</code>, jak i ogólny <code>InvalidArgumentException</code>. Nie twórz osobnego wyjątku dla każdej linijki — tylko dla sytuacji, które naprawdę chcemy rozróżniać.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Własny wyjątek',
                    'code' => <<<'PHP'
<?php

class NieprawidlowyWiekException extends InvalidArgumentException
{
}

function sprawdzWiek(int $wiek): void
{
    if ($wiek < 0) {
        throw new NieprawidlowyWiekException('Wiek nie może być ujemny.');
    }
}
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie łap wszystkiego bez powodu',
                    'html' => 'Puste <code>catch (Throwable $e) {}</code> ukrywa błędy i utrudnia debugowanie. Łap tylko te wyjątki, które naprawdę potrafisz obsłużyć, a resztę pozwól wybuchnąć lub zaloguj i przekaż dalej. Wyjątki są informacją, nie przeszkodą.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj walidację wieku z własnym wyjątkiem.',
                'instructions' => '<p>Zaimplementuj:</p><ul><li><code>class NieprawidlowyWiekException extends InvalidArgumentException</code>;</li><li><code>sprawdzWiek(int $wiek): string</code> — dla wieku 0–17 zwraca <code>niepełnoletni</code>, dla 18–130 <code>pełnoletni</code>; poza zakresem 0–130 rzuca <code>NieprawidlowyWiekException</code> z komunikatem <code>Wiek musi być w zakresie 0-130.</code></li></ul>',
                'filename' => 'wiek.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

class NieprawidlowyWiekException extends InvalidArgumentException
{
}

function sprawdzWiek(int $wiek): string
{
    // walidacja + wynik
}

PHP,
                'hints' => [
                    'Zakres sprawdzisz przed zwróceniem wartości.',
                    'Wiek 18 jest już pełnoletni — użyj <code>&gt;= 18</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

class NieprawidlowyWiekException extends InvalidArgumentException
{
}

function sprawdzWiek(int $wiek): string
{
    if ($wiek < 0 || $wiek > 130) {
        throw new NieprawidlowyWiekException('Wiek musi być w zakresie 0-130.');
    }

    return $wiek >= 18 ? 'pełnoletni' : 'niepełnoletni';
}
PHP,
                'tests' => [
                    ['name' => 'Noworodek jest niepełnoletni', 'mode' => 'call', 'expr' => 'sprawdzWiek(0)', 'expect' => 'niepełnoletni'],
                    ['name' => '17 lat to niepełnoletni', 'mode' => 'call', 'expr' => 'sprawdzWiek(17)', 'expect' => 'niepełnoletni'],
                    ['name' => '18 lat to pełnoletni', 'mode' => 'call', 'expr' => 'sprawdzWiek(18)', 'expect' => 'pełnoletni'],
                    ['name' => '130 lat jest poprawne', 'mode' => 'call', 'expr' => 'sprawdzWiek(130)', 'expect' => 'pełnoletni'],
                    [
                        'name' => 'Wiek ujemny rzuca własny wyjątek',
                        'mode' => 'call',
                        'expr' => 'sprawdzWiek(-1)',
                        'throws' => 'NieprawidlowyWiekException',
                        'messageContains' => '0-130',
                    ],
                    [
                        'name' => 'Wyjątek dziedziczy po InvalidArgumentException',
                        'mode' => 'source',
                        'pattern' => '/class\s+NieprawidlowyWiekException\s+extends\s+InvalidArgumentException/',
                        'message' => 'NieprawidlowyWiekException ma dziedziczyć po InvalidArgumentException.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'obsluga-bledow',
            'title' => 'Obsługa błędów i logowanie',
            'summary' => 'Fail fast, catch Throwable i czytelne komunikaty.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Zamieniać wyjątki w kontrolowane wyniki',
                'Odróżniać błąd oczekiwany od awarii',
                'Projektować API, które nie wycieka stosu wyjątków',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'W warstwie HTTP nie chcesz pokazywać użytkownikowi stack trace. Zamiast tego przechwytujesz wyjątek, logujesz szczegóły i zwracasz bezpieczny komunikat. W warstwie domenowej często lepiej pozwolić wyjątkowi polecieć — ktoś wyżej zdecyduje, jak go pokazać.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Kontrolowany wynik operacji',
                    'code' => <<<'PHP'
<?php

function wykonaj(callable $operacja): array
{
    try {
        return ['ok' => true, 'wynik' => $operacja()];
    } catch (Throwable $e) {
        error_log($e::class . ': ' . $e->getMessage());

        return ['ok' => false, 'blad' => 'Operacja nie powiodła się.'];
    }
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => '<code>Throwable</code> obejmuje zarówno <code>Exception</code>, jak i <code>Error</code> (np. <code>TypeError</code>). Łapanie <code>Throwable</code> ma sens na granicy aplikacji — w kontrolerze, workerze kolejki, punkcie wejścia CLI. W głębi logiki łap konkretne typy, żeby nie maskować błędów programistycznych.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Loguj kontekst, nie sekrety',
                    'html' => 'W logach zapisuj identyfikator żądania, użytkownika, operację i typ błędu. Nie loguj haseł, tokenów ani pełnych danych kart. Log to dokument, który może przeczytać osoba trzecia — projektuj go świadomie.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zamień wywołanie w strukturę ok/błąd.',
                'instructions' => '<p>Napisz funkcję <code>bezpiecznieWykonaj(callable $operacja, mixed $wartoscDomyslna = null): array</code>.</p><ul><li>Sukces: <code>["ok" =&gt; true, "wynik" =&gt; ...]</code>.</li><li>Wyjątek lub błąd: <code>["ok" =&gt; false, "blad" =&gt; "NazwaKlasy: komunikat", "wynik" =&gt; $wartoscDomyslna]</code>.</li><li>Łap <code>Throwable</code>, nie tylko <code>Exception</code>.</li></ul>',
                'filename' => 'bezpiecznie.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function bezpiecznieWykonaj(callable $operacja, mixed $wartoscDomyslna = null): array
{
    // try / catch
}

PHP,
                'hints' => [
                    'Do nazwy klasy użyj <code>$e::class</code> lub <code>get_class($e)</code>.',
                    'W catch zwróć również <code>wynik</code> równy wartości domyślnej.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function bezpiecznieWykonaj(callable $operacja, mixed $wartoscDomyslna = null): array
{
    try {
        return [
            'ok' => true,
            'wynik' => $operacja(),
        ];
    } catch (Throwable $e) {
        return [
            'ok' => false,
            'blad' => $e::class . ': ' . $e->getMessage(),
            'wynik' => $wartoscDomyslna,
        ];
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Zwraca wynik sukcesu',
                        'mode' => 'call',
                        'expr' => 'bezpiecznieWykonaj(fn (): int => 5 * 2)',
                        'expect' => ['ok' => true, 'wynik' => 10],
                    ],
                    [
                        'name' => 'Przechwytuje RuntimeException',
                        'mode' => 'call',
                        'expr' => 'bezpiecznieWykonaj(fn (): mixed => throw new RuntimeException("Boom"))',
                        'expect' => ['ok' => false, 'blad' => 'RuntimeException: Boom', 'wynik' => null],
                    ],
                    [
                        'name' => 'Używa wartości domyślnej',
                        'mode' => 'call',
                        'expr' => 'bezpiecznieWykonaj(fn (): mixed => throw new LogicException("Błąd"), "zapas")',
                        'expect' => ['ok' => false, 'blad' => 'LogicException: Błąd', 'wynik' => 'zapas'],
                    ],
                    [
                        'name' => 'Łapie również Error',
                        'mode' => 'call',
                        'expr' => 'bezpiecznieWykonaj(fn (): mixed => throw new Error("Awaria"))["blad"]',
                        'expect' => 'Error: Awaria',
                    ],
                    [
                        'name' => 'Łapie Throwable',
                        'mode' => 'source',
                        'pattern' => '/catch\s*\(\s*Throwable\b/',
                        'message' => 'W catch użyj Throwable.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'regex',
            'title' => 'Wyrażenia regularne',
            'summary' => 'Wyszukiwanie i wyciąganie danych z tekstu.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Budować wzorce z klasami znaków i grupami',
                'Używać preg_match_all i preg_replace',
                'Unikać katastrofalnego backtrackingu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wyrażenia regularne opisują wzorzec tekstu. W PHP korzystasz z PCRE przez funkcje <code>preg_match()</code>, <code>preg_match_all()</code>, <code>preg_replace()</code> i <code>preg_split()</code>. Wzorzec otacza się delimiterem, np. <code>/</code>, a modyfikatory dodaje po nim: <code>i</code> (bez wielkości liter), <code>u</code> (UTF-8), <code>m</code> (multiline).',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Podstawowe wzorce',
                    'code' => <<<'PHP'
<?php

preg_match('/^\d{3}-\d{3}-\d{3}$/', '123-456-789'); // 1
preg_match_all('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/iu', $tekst, $wyniki);
preg_replace('/\s+/u', ' ', $tekst);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Regex jest potężny, ale nie czytelny dla wszystkich. Proste sprawdzenia (e-mail, URL, data) często lepiej realizować dedykowanymi funkcjami (<code>filter_var()</code>) lub parserem. Skomplikowany wzorzec zagnieżdżony w pętli może też powodować katastrofalny backtracking i zawiesić aplikację.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Regex to nie parser HTML',
                    'html' => 'Nie parsuj HTML-a wyrażeniami regularnymi. Użyj parsera DOM. Regex świetnie nadaje się do walidacji prostych formatów i wyciągania tokenów, ale nie do rozumienia struktury dokumentu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wyciągnij unikalne adresy e-mail z tekstu.',
                'instructions' => '<p>Napisz funkcję <code>wyciagnijEmails(string $tekst): array</code>.</p><ul><li>Znajdź wszystkie adresy e-mail, także pisane wielkimi literami.</li><li>Zwróć je małymi literami, bez duplikatów, w kolejności pierwszego wystąpienia.</li><li>Wynik ma mieć klucze od 0.</li><li>Użyj <code>preg_match_all()</code>.</li></ul>',
                'filename' => 'regex.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function wyciagnijEmails(string $tekst): array
{
    $wynik = [];

    // preg_match_all + lower + unique

    return $wynik;
}

PHP,
                'hints' => [
                    'Wzorzec może wyglądać tak: <code>/[a-z0-9._%+-]+@[a-z0-9.-]+\\.[a-z]{2,}/iu</code>.',
                    'Po dopasowaniu użyj <code>array_map(\'mb_strtolower\', ...)</code> i <code>array_values(array_unique(...))</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function wyciagnijEmails(string $tekst): array
{
    preg_match_all('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/iu', $tekst, $dopasowania);

    $emails = array_map(
        static fn (string $email): string => mb_strtolower($email, 'UTF-8'),
        $dopasowania[0] ?? []
    );

    return array_values(array_unique($emails));
}
PHP,
                'tests' => [
                    [
                        'name' => 'Znajduje dwa adresy',
                        'mode' => 'call',
                        'expr' => 'wyciagnijEmails("Kontakt: Ala@Example.com i biuro@php.pl")',
                        'expect' => ['ala@example.com', 'biuro@php.pl'],
                    ],
                    [
                        'name' => 'Usuwa duplikaty bez względu na wielkość liter',
                        'mode' => 'call',
                        'expr' => 'wyciagnijEmails("a@b.pl A@B.PL c@d.pl")',
                        'expect' => ['a@b.pl', 'c@d.pl'],
                    ],
                    [
                        'name' => 'Brak adresów daje pustą tablicę',
                        'mode' => 'call',
                        'expr' => 'wyciagnijEmails("To nie zawiera adresu.")',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Używa preg_match_all',
                        'mode' => 'source',
                        'pattern' => '/preg_match_all\s*\(/',
                        'message' => 'Użyj preg_match_all.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'daty',
            'title' => 'Daty, strefy czasowe i interwały',
            'summary' => 'DateTimeImmutable, diff, modify i formatowanie.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Tworzyć i modyfikować daty bez mutacji',
                'Liczyć różnice i formatować terminy',
                'Rozumieć strefy czasowe i zmianę czasu',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Do pracy z datami używaj <code>DateTimeImmutable</code>. W przeciwieństwie do <code>DateTime</code> każda modyfikacja zwraca nowy obiekt, co eliminuje efekt uboczny. Daty przechowuj w UTC, a prezentuj w strefie użytkownika. W bazach najczęściej używaj typu <code>DATETIME</code> lub <code>TIMESTAMP</code> z jawną strefą.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Daty i różnice',
                    'code' => <<<'PHP'
<?php

$start = new DateTimeImmutable('2026-12-06 10:00:00', new DateTimeZone('Europe/Warsaw'));
$end = $start->modify('+10 days');

echo $start->format('Y-m-d');
echo $start->diff($end)->days; // 10

$weekend = (int) $end->format('N') >= 6;
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => '<code>format()</code> używa kodów: <code>Y</code> (rok), <code>m</code> (miesiąc), <code>d</code> (dzień), <code>H:i</code> (godzina), <code>N</code> (dzień tygodnia 1–7). <code>modify()</code> przyjmuje względne ciągi, np. <code>+1 week</code>, <code>last day of next month</code>. Uważaj na niejednoznaczne daty przy zmianie czasu — <code>DateTimeImmutable</code> rozwiąże je według reguł strefy.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie licz dni przez 86400',
                    'html' => 'Doba nie zawsze ma 86 400 sekund — przy zmianie czasu ma 23 lub 25 godzin. Do różnic używaj <code>diff()</code>, a do dodawania <code>modify()</code>. Ręczne dodawanie sekund prowadzi do błędów dwa razy w roku.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaplanuj termin i policz dni oraz weekend.',
                'instructions' => '<p>Napisz funkcję <code>zaplanuj(string $start, int $dni): array</code>.</p><ul><li><code>start</code> i <code>koniec</code> w formacie <code>Y-m-d</code>.</li><li><code>dni</code> — bezwzględna liczba dni między datami.</li><li><code>weekend</code> — czy data końcowa wypada w sobotę lub niedzielę.</li><li>Użyj <code>DateTimeImmutable</code>, <code>modify()</code> i <code>diff()</code>.</li><li><code>zaplanuj("2026-12-06", 10)</code> → koniec <code>2026-12-16</code>, 10 dni, brak weekendu.</li></ul>',
                'filename' => 'daty.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function zaplanuj(string $start, int $dni): array
{
    // DateTimeImmutable + modify + diff

    return [
        'start' => $start,
        'koniec' => $start,
        'dni' => 0,
        'weekend' => false,
    ];
}

PHP,
                'hints' => [
                    'Skonstruuj <code>new DateTimeImmutable($start)</code>, a koniec uzyskaj przez <code>-&gt;modify($dni . " days")</code>.',
                    'Weekend sprawdzisz przez <code>(int) $koniec-&gt;format("N") &gt;= 6</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function zaplanuj(string $start, int $dni): array
{
    $dataStart = new DateTimeImmutable($start);
    $dataKonca = $dataStart->modify($dni . ' days');

    return [
        'start' => $dataStart->format('Y-m-d'),
        'koniec' => $dataKonca->format('Y-m-d'),
        'dni' => $dataStart->diff($dataKonca)->days,
        'weekend' => (int) $dataKonca->format('N') >= 6,
    ];
}
PHP,
                'tests' => [
                    [
                        'name' => 'Dodaje 10 dni',
                        'mode' => 'call',
                        'expr' => 'zaplanuj("2026-12-06", 10)',
                        'expect' => ['start' => '2026-12-06', 'koniec' => '2026-12-16', 'dni' => 10, 'weekend' => false],
                    ],
                    [
                        'name' => 'Wykrywa weekend',
                        'mode' => 'call',
                        'expr' => 'zaplanuj("2026-12-04", 1)',
                        'expect' => ['start' => '2026-12-04', 'koniec' => '2026-12-05', 'dni' => 1, 'weekend' => true],
                    ],
                    [
                        'name' => 'Obsługuje dni ujemne',
                        'mode' => 'call',
                        'expr' => 'zaplanuj("2026-01-10", -10)',
                        'expect' => ['start' => '2026-01-10', 'koniec' => '2025-12-31', 'dni' => 10, 'weekend' => false],
                    ],
                    [
                        'name' => 'Używa DateTimeImmutable',
                        'mode' => 'source',
                        'pattern' => '/DateTimeImmutable/',
                        'message' => 'Użyj DateTimeImmutable.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'refaktoryzacja',
            'title' => 'Refaktoryzacja i czysty kod',
            'summary' => 'Zamień zagnieżdżenia w guard clauses i nazwy z intencją.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Upraszczać zagnieżdżone warunki',
                'Normalizować dane wejściowe w jednym miejscu',
                'Pisać kod, który łatwo testować',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Refaktoryzacja to zmiana struktury kodu bez zmiany zachowania. Zamiast pięciu poziomów <code>if</code> użyj wczesnych powrotów. Zamiast powtarzać walidację — wyodrębnij ją. Zamiast nazw typu <code>$d</code>, <code>$x2</code> — nazwij intencję. Kod czytamy znacznie częściej, niż piszemy.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Guard clauses',
                    'code' => <<<'PHP'
<?php

function normalizujImie(string $imie): string
{
    $imie = trim($imie);

    if ($imie === '') {
        throw new InvalidArgumentException('Imię jest wymagane.');
    }

    $imie = preg_replace('/\s+/u', ' ', $imie);

    return mb_convert_case($imie, MB_CASE_TITLE, 'UTF-8');
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Dobra funkcja ma jedną odpowiedzialność i przewidywalny kontrakt. Jeśli funkcja filtruje, normalizuje i sortuje, jej test musi sprawdzać trzy rzeczy naraz. Czasem to akceptowalne, ale warto rozważyć mniejsze funkcje pomocnicze. Nie dziel jednak kodu na siłę — granice powinny wynikać z odpowiedzialności, nie z liczby linii.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Zasada 3 powtórzeń',
                    'html' => 'Jeśli ten sam fragment pojawia się trzeci raz, prawdopodobnie warto go wyodrębnić. Dwa wystąpienia mogą być przypadkiem. Abstrakcja wprowadzona za wcześnie bywa gorsza niż duplikacja.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zrefaktoryzuj normalizację listy osób.',
                'instructions' => '<p>Napisz funkcję <code>normalizujOsoby(array $osoby): array</code>.</p><ul><li>Bierz tylko osoby z <code>aktywny === true</code>.</li><li>Imię i nazwisko: trim, pojedyncze spacje, format Title Case (np. <code>jan</code> → <code>Jan</code>, <code>KOWALSKI</code> → <code>Kowalski</code>).</li><li>E-mail: trim i lowercase; pomiń niepoprawne adresy.</li><li>Zwróć listę <code>["imie", "nazwisko", "email"]</code> posortowaną po nazwisku, potem imieniu.</li><li>Dla pustej listy zwróć <code>[]</code>.</li></ul>',
                'filename' => 'refaktor.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function normalizujOsoby(array $osoby): array
{
    $wynik = [];

    foreach ($osoby as $osoba) {
        if ($osoba['aktywny'] ?? false) {
            if (filter_var($osoba['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
                $wynik[] = [
                    'imie' => $osoba['imie'] ?? '',
                    'nazwisko' => $osoba['nazwisko'] ?? '',
                    'email' => $osoba['email'] ?? '',
                ];
            }
        }
    }

    return $wynik;
}

PHP,
                'hints' => [
                    'Użyj <code>preg_replace("/\\s+/u", " ", trim($tekst))</code>, a potem <code>mb_convert_case(..., MB_CASE_TITLE, "UTF-8")</code>.',
                    'Do sortowania: <code>usort($wynik, fn ($a, $b) =&gt; [$a["nazwisko"], $a["imie"]] &lt;=&gt; [$b["nazwisko"], $b["imie"]]);</code>',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function normalizujOsoby(array $osoby): array
{
    $wynik = [];

    foreach ($osoby as $osoba) {
        if (!is_array($osoba) || ($osoba['aktywny'] ?? false) !== true) {
            continue;
        }

        $imie = mb_convert_case(
            preg_replace('/\s+/u', ' ', trim((string) ($osoba['imie'] ?? ''))),
            MB_CASE_TITLE,
            'UTF-8'
        );
        $nazwisko = mb_convert_case(
            preg_replace('/\s+/u', ' ', trim((string) ($osoba['nazwisko'] ?? ''))),
            MB_CASE_TITLE,
            'UTF-8'
        );
        $email = mb_strtolower(trim((string) ($osoba['email'] ?? '')), 'UTF-8');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            continue;
        }

        $wynik[] = [
            'imie' => $imie,
            'nazwisko' => $nazwisko,
            'email' => $email,
        ];
    }

    usort(
        $wynik,
        static fn (array $a, array $b): int => [$a['nazwisko'], $a['imie']] <=> [$b['nazwisko'], $b['imie']]
    );

    return $wynik;
}
PHP,
                'tests' => [
                    [
                        'name' => 'Normalizuje i sortuje osoby',
                        'mode' => 'call',
                        'expr' => 'normalizujOsoby([["imie" => "  jan ", "nazwisko" => "KOWALSKI", "email" => "JAN@Example.COM", "aktywny" => true], ["imie" => "Ewa", "nazwisko" => "Adamska", "email" => "ewa@example.com", "aktywny" => true]])',
                        'expect' => [
                            ['imie' => 'Ewa', 'nazwisko' => 'Adamska', 'email' => 'ewa@example.com'],
                            ['imie' => 'Jan', 'nazwisko' => 'Kowalski', 'email' => 'jan@example.com'],
                        ],
                    ],
                    [
                        'name' => 'Pomija nieaktywne osoby',
                        'mode' => 'call',
                        'expr' => 'normalizujOsoby([["imie" => "Ala", "nazwisko" => "Nowak", "email" => "ala@example.com", "aktywny" => false]])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Pomija błędne adresy e-mail',
                        'mode' => 'call',
                        'expr' => 'normalizujOsoby([["imie" => "Ala", "nazwisko" => "Nowak", "email" => "zly", "aktywny" => true]])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Pusta lista',
                        'mode' => 'call',
                        'expr' => 'normalizujOsoby([])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Używa strict_types i mb_convert_case',
                        'mode' => 'source',
                        'pattern' => '/declare\(strict_types=1\);[\s\S]*mb_convert_case\s*\(/',
                        'message' => 'Zachowaj declare(strict_types=1) i użyj mb_convert_case.',
                    ],
                ],
            ],
        ],
    ],
];
