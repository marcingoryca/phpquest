<?php

declare(strict_types=1);

return [
    'id' => 'php-w-sieci',
    'title' => 'PHP w sieci',
    'subtitle' => 'Formularze, sesje, pliki i API',
    'description' => 'Połącz język z rzeczywistością HTTP: odbieraj dane, waliduj je, zarządzaj sesją, pracuj z plikami i buduj odpowiedzi JSON.',
    'outcome' => 'Zbudujesz bezpieczny endpoint formularza i proste API bez frameworka.',
    'level' => 'Średni',
    'color' => '#34d399',
    'icon' => 'globe',
    'lessons' => [
        [
            'id' => 'formularze',
            'title' => 'Formularze i walidacja',
            'summary' => 'Odbiór danych, reguły biznesowe i czytelne komunikaty błędów.',
            'minutes' => 20,
            'xp' => 35,
            'objectives' => [
                'Walidować dane niezależnie od źródła',
                'Zwracać błędy pogrupowane według pól',
                'Stosować filter_var i wyrażenia regularne',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Formularz HTML wysyła dane jako <code>application/x-www-form-urlencoded</code> (metoda POST) lub w query stringu (GET). Po stronie PHP trafiają one do <code>$_POST</code> lub <code>$_GET</code>. Nigdy nie zakładaj, że dane są poprawne — waliduj je ponownie na serwerze, nawet jeśli JavaScript już to zrobił.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Minimalny formularz',
                    'code' => <<<'HTML'
<form method="post" action="/register.php">
    <input name="imie" required>
    <input type="email" name="email" required>
    <input type="password" name="haslo" required>
    <button type="submit">Załóż konto</button>
</form>
HTML,
                ],
                [
                    'type' => 'p',
                    'html' => 'Walidacja to zestaw reguł: pole wymagane, długość, format, zgodność dwóch wartości. Dobrą praktyką jest zebranie wszystkich błędów naraz i zwrócenie ich w mapie <code>pole =&gt; komunikat</code>. Dzięki temu użytkownik nie poprawia formularza pięć razy.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Walidacja e-maila i hasła',
                    'code' => <<<'PHP'
<?php

$email = trim($_POST['email'] ?? '');
$haslo = (string) ($_POST['haslo'] ?? '');

$bledy = [];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $bledy['email'] = 'Podaj poprawny adres e-mail.';
}

if (mb_strlen($haslo) < 8 || !preg_match('/\p{L}/u', $haslo) || !preg_match('/\d/', $haslo)) {
    $bledy['haslo'] = 'Hasło musi mieć min. 8 znaków, literę i cyfrę.';
}
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Sanityzacja ≠ walidacja',
                    'html' => 'Nie „naprawiaj” danych po cichu. Jeśli e-mail jest błędny, zwróć błąd, zamiast usuwać znaki i zgadywać intencję. Sanityzacja może być dodatkową warstwą, ale nie zastępuje walidacji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj walidator rejestracji.',
                'instructions' => '<p>Napisz funkcję <code>walidujRejestracje(array $dane): array</code>, która zwraca mapę błędów. Puste pole ma być błędem, a poprawny formularz — pustą tablicą.</p><p>Reguły i komunikaty:</p><ul><li><code>imie</code> — po trimowaniu 3–50 znaków: <code>Imię musi mieć od 3 do 50 znaków.</code></li><li><code>email</code> — poprawny e-mail: <code>Podaj poprawny adres e-mail.</code></li><li><code>haslo</code> — min. 8 znaków, litera i cyfra: <code>Hasło musi mieć min. 8 znaków, literę i cyfrę.</code></li><li><code>haslo2</code> — musi być równe <code>haslo</code>: <code>Hasła nie są identyczne.</code></li><li><code>regulamin</code> — musi być dokładnie <code>true</code>: <code>Zaakceptuj regulamin.</code></li></ul>',
                'filename' => 'walidacja.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function walidujRejestracje(array $dane): array
{
    $bledy = [];

    // Zbierz wszystkie błędy naraz

    return $bledy;
}

PHP,
                'hints' => [
                    'Użyj <code>trim()</code>, <code>mb_strlen()</code>, <code>filter_var()</code> i <code>preg_match()</code>.',
                    'Warunek hasła: długość, przynajmniej jedna litera Unicode i przynajmniej jedna cyfra.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function walidujRejestracje(array $dane): array
{
    $bledy = [];

    $imie = trim((string) ($dane['imie'] ?? ''));
    if (mb_strlen($imie) < 3 || mb_strlen($imie) > 50) {
        $bledy['imie'] = 'Imię musi mieć od 3 do 50 znaków.';
    }

    $email = trim((string) ($dane['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $bledy['email'] = 'Podaj poprawny adres e-mail.';
    }

    $haslo = (string) ($dane['haslo'] ?? '');
    if (
        mb_strlen($haslo) < 8
        || !preg_match('/\p{L}/u', $haslo)
        || !preg_match('/\d/', $haslo)
    ) {
        $bledy['haslo'] = 'Hasło musi mieć min. 8 znaków, literę i cyfrę.';
    }

    if ($haslo !== (string) ($dane['haslo2'] ?? '')) {
        $bledy['haslo2'] = 'Hasła nie są identyczne.';
    }

    if (($dane['regulamin'] ?? false) !== true) {
        $bledy['regulamin'] = 'Zaakceptuj regulamin.';
    }

    return $bledy;
}
PHP,
                'tests' => [
                    [
                        'name' => 'Poprawne dane nie dają błędów',
                        'mode' => 'call',
                        'expr' => 'walidujRejestracje(["imie" => "Ala", "email" => "ala@example.com", "haslo" => "secret123", "haslo2" => "secret123", "regulamin" => true])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Za krótkie imię',
                        'mode' => 'call',
                        'expr' => 'walidujRejestracje(["imie" => "Al", "email" => "ala@example.com", "haslo" => "secret123", "haslo2" => "secret123", "regulamin" => true])',
                        'expect' => ['imie' => 'Imię musi mieć od 3 do 50 znaków.'],
                    ],
                    [
                        'name' => 'Zbiera wiele błędów naraz',
                        'mode' => 'call',
                        'expr' => 'walidujRejestracje(["imie" => "Ala", "email" => "zly", "haslo" => "abc", "haslo2" => "xyz", "regulamin" => false])',
                        'expect' => [
                            'email' => 'Podaj poprawny adres e-mail.',
                            'haslo' => 'Hasło musi mieć min. 8 znaków, literę i cyfrę.',
                            'haslo2' => 'Hasła nie są identyczne.',
                            'regulamin' => 'Zaakceptuj regulamin.',
                        ],
                    ],
                    [
                        'name' => 'Trimuje imię przed sprawdzeniem długości',
                        'mode' => 'call',
                        'expr' => 'walidujRejestracje(["imie" => "  Ala  ", "email" => "ala@example.com", "haslo" => "secret123", "haslo2" => "secret123", "regulamin" => true])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Używa filter_var',
                        'mode' => 'source',
                        'pattern' => '/filter_var\s*\(/',
                        'message' => 'Do walidacji e-maila użyj filter_var.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'get-post',
            'title' => 'GET, POST i superglobale',
            'summary' => 'Odczyt parametrów, typy, limity i bezpieczne wartości domyślne.',
            'minutes' => 18,
            'xp' => 35,
            'objectives' => [
                'Normalizować parametry zapytania',
                'Egzekwować dozwolone wartości i limity',
                'Odróżniać brak parametru od wartości niepoprawnej',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Dane z query stringa trafiają do <code>$_GET</code>, a z formularza POST — do <code>$_POST</code>. To nie są zwykłe tablice w sensie bezpieczeństwa: pochodzą od użytkownika. Każdy parametr trzeba potraktować jak tekst, sprawdzić typ, zakres i dozwolone wartości.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Typowy odczyt paginacji',
                    'code' => <<<'PHP'
<?php

$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
if ($page === false) {
    $page = 1;
}
$page = max(1, min(100, $page));

$q = trim((string) ($_GET['q'] ?? ''));
$q = mb_substr($q, 0, 100);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Parametry powinny mieć jawny kontrakt: domyślną wartość, zakres i listę dozwolonych opcji. Dzięki temu kontroler nie musi za każdym razem zgadywać, co zrobić z <code>page=-5</code> lub <code>sort=DROP TABLE</code>. Normalizacja na granicy systemu upraszcza resztę kodu.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie ufaj nawet typom',
                    'html' => 'PHP może otrzymać tablicę tam, gdzie spodziewasz się stringa: <code>?q[]=x</code> daje tablicę. Rzutowanie <code>(string)</code> na tablicę wygeneruje ostrzeżenie i da <code>"Array"</code>. W krytycznych miejscach sprawdzaj <code>is_string()</code> lub używaj <code>filter_input()</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Znormalizuj parametry listy wyników.',
                'instructions' => '<p>Napisz funkcję <code>parametryListy(array $query): array</code>, która zwraca <code>["page" =&gt; int, "q" =&gt; string, "per_page" =&gt; int, "sort" =&gt; string]</code>.</p><ul><li><code>page</code>: domyślnie 1, liczba całkowita, przycinana do zakresu 1–100.</li><li><code>q</code>: trimowany tekst, maksymalnie 100 znaków, domyślnie pusty.</li><li><code>per_page</code>: tylko 10, 25 lub 50; inaczej 10.</li><li><code>sort</code>: tylko <code>asc</code> lub <code>desc</code>; inaczej <code>asc</code>.</li></ul>',
                'filename' => 'parametry.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function parametryListy(array $query): array
{
    // Normalizuj każdy parametr osobno

    return [
        'page' => 1,
        'q' => '',
        'per_page' => 10,
        'sort' => 'asc',
    ];
}

PHP,
                'hints' => [
                    '<code>filter_var($wartosc, FILTER_VALIDATE_INT)</code> zwraca <code>false</code> dla śmieci.',
                    'Do przycięcia zakresu użyj <code>max(1, min(100, $page))</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function parametryListy(array $query): array
{
    $page = filter_var($query['page'] ?? 1, FILTER_VALIDATE_INT);
    if ($page === false) {
        $page = 1;
    }
    $page = max(1, min(100, $page));

    $q = trim((string) ($query['q'] ?? ''));
    $q = mb_substr($q, 0, 100);

    $perPage = (int) ($query['per_page'] ?? 10);
    if (!in_array($perPage, [10, 25, 50], true)) {
        $perPage = 10;
    }

    $sort = (string) ($query['sort'] ?? 'asc');
    if (!in_array($sort, ['asc', 'desc'], true)) {
        $sort = 'asc';
    }

    return [
        'page' => $page,
        'q' => $q,
        'per_page' => $perPage,
        'sort' => $sort,
    ];
}
PHP,
                'tests' => [
                    [
                        'name' => 'Poprawne parametry',
                        'mode' => 'call',
                        'expr' => 'parametryListy(["page" => "3", "q" => "  PHP  ", "per_page" => "25", "sort" => "desc"])',
                        'expect' => ['page' => 3, 'q' => 'PHP', 'per_page' => 25, 'sort' => 'desc'],
                    ],
                    [
                        'name' => 'Niepoprawne wartości wracają do domyślnych',
                        'mode' => 'call',
                        'expr' => 'parametryListy(["page" => "abc", "per_page" => "33", "sort" => "hack"])',
                        'expect' => ['page' => 1, 'q' => '', 'per_page' => 10, 'sort' => 'asc'],
                    ],
                    [
                        'name' => 'Przycina page do zakresu',
                        'mode' => 'call',
                        'expr' => 'parametryListy(["page" => "999"])["page"]',
                        'expect' => 100,
                    ],
                    [
                        'name' => 'Przycina ujemny page',
                        'mode' => 'call',
                        'expr' => 'parametryListy(["page" => "-5"])["page"]',
                        'expect' => 1,
                    ],
                    [
                        'name' => 'Używa filter_var',
                        'mode' => 'source',
                        'pattern' => '/filter_var\s*\(/',
                        'message' => 'Użyj filter_var do walidacji liczby.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'sesje',
            'title' => 'Sesje, cookies i CSRF',
            'summary' => 'Stan użytkownika między żądaniami i ochrona przed CSRF.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Rozumieć cykl życia sesji i cookie',
                'Przechowywać dane w $_SESSION',
                'Zabezpieczać operacje zmian stanu tokenem CSRF',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'HTTP jest bezstanowy — każde żądanie jest niezależne. Sesja rozwiązuje ten problem: serwer tworzy identyfikator, wysyła go w cookie, a dane użytkownika trzyma po swojej stronie. W PHP sesję uruchamiasz przez <code>session_start()</code>, a dane zapisujesz w <code>$_SESSION</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Sesja i bezpieczne cookie',
                    'code' => <<<'PHP'
<?php

session_start([
    'cookie_httponly' => true,
    'cookie_secure' => true,
    'cookie_samesite' => 'Lax',
]);

$_SESSION['user_id'] = 42;
$_SESSION['koszyk']['PHP'] = 2;

// Po zalogowaniu warto zmienić ID sesji
session_regenerate_id(true);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Cookie z identyfikatorem sesji powinno mieć flagi <code>HttpOnly</code> (brak dostępu z JavaScriptu), <code>Secure</code> (tylko HTTPS) i <code>SameSite</code> (ochrona przed częścią ataków CSRF). Samo <code>SameSite</code> nie wystarcza — operacje zmieniające stan powinny wymagać tokenu CSRF.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Token CSRF',
                    'code' => <<<'PHP'
<?php

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$tokenZFormularza = $_POST['csrf'] ?? '';
if (!hash_equals($_SESSION['csrf'], $tokenZFormularza)) {
    http_response_code(419);
    exit('Nieprawidłowy token CSRF.');
}
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Sesja to nie magazyn na wszystko',
                    'html' => 'W sesji trzymaj identyfikator użytkownika, koszyk, komunikaty flash i token CSRF. Nie zapisuj tam dużych danych ani obiektów, których nie da się bezpiecznie zserializować. W aplikacjach wieloserwerowych sesje przenosi się do Redisa lub bazy.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Dodaj produkty do koszyka w sesji.',
                'instructions' => '<p>Napisz funkcję <code>dodajDoKoszyka(string $produkt, int $ilosc = 1): int</code>.</p><ul><li>Przechowuj koszyk w <code>$_SESSION["koszyk"]</code> jako mapę produkt → liczba sztuk.</li><li>Dodawanie tego samego produktu zwiększa liczbę sztuk.</li><li>Funkcja zwraca łączną liczbę sztuk w koszyku.</li><li>Dla ilości mniejszej niż 1 rzuć <code>InvalidArgumentException</code>.</li></ul><p>W testach <code>$_SESSION</code> jest już zainicjalizowana. W prawdziwej aplikacji użyj <code>session_start()</code> przed dostępem.</p>',
                'filename' => 'koszyk.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function dodajDoKoszyka(string $produkt, int $ilosc = 1): int
{
    // Walidacja i aktualizacja $_SESSION['koszyk']

    return 0;
}

PHP,
                'hints' => [
                    'Użyj <code>$_SESSION[\'koszyk\'] ??= []</code>, aby utworzyć koszyk, jeśli nie istnieje.',
                    'Nowa liczba sztuk to <code>($_SESSION[\'koszyk\'][$produkt] ?? 0) + $ilosc</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function dodajDoKoszyka(string $produkt, int $ilosc = 1): int
{
    if ($ilosc < 1) {
        throw new InvalidArgumentException('Ilość musi być dodatnia.');
    }

    $_SESSION['koszyk'] ??= [];
    $_SESSION['koszyk'][$produkt] = ($_SESSION['koszyk'][$produkt] ?? 0) + $ilosc;

    return array_sum($_SESSION['koszyk']);
}
PHP,
                'tests' => [
                    [
                        'name' => 'Dodaje produkt do pustego koszyka',
                        'mode' => 'call',
                        'setup' => '$_SESSION = ["koszyk" => []];',
                        'expr' => 'dodajDoKoszyka("PHP", 2)',
                        'expect' => 2,
                    ],
                    [
                        'name' => 'Zwiększa liczbę tego samego produktu',
                        'mode' => 'call',
                        'setup' => '$_SESSION = ["koszyk" => []];',
                        'expr' => 'dodajDoKoszyka("PHP", 2) + dodajDoKoszyka("PHP", 3)',
                        'expect' => 7,
                    ],
                    [
                        'name' => 'Sumuje różne produkty',
                        'mode' => 'call',
                        'setup' => '$_SESSION = ["koszyk" => []];',
                        'expr' => '(function (): array { $a = dodajDoKoszyka("PHP"); $b = dodajDoKoszyka("SQL", 2); return [$a, $b, $_SESSION["koszyk"]]; })()',
                        'expect' => [1, 3, ['PHP' => 1, 'SQL' => 2]],
                    ],
                    [
                        'name' => 'Odrzuca niepoprawną ilość',
                        'mode' => 'call',
                        'setup' => '$_SESSION = ["koszyk" => []];',
                        'expr' => 'dodajDoKoszyka("PHP", 0)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Korzysta z $_SESSION',
                        'mode' => 'source',
                        'pattern' => '/\$_SESSION/',
                        'message' => 'Przechowuj koszyk w $_SESSION.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'pliki',
            'title' => 'Pliki, strumienie i upload',
            'summary' => 'Zapis, odczyt i bezpieczna obsługa systemu plików.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Czytać i zapisywać pliki tekstowe',
                'Używać flag FILE_* i blokad',
                'Chronić aplikację przed path traversal i niebezpiecznym uploadem',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP udostępnia proste funkcje plikowe: <code>file_get_contents()</code>, <code>file_put_contents()</code>, <code>file()</code>, <code>fopen()</code> i strumienie. Do małych plików wystarczą pierwsze trzy. Do dużych danych lepsze będą strumienie, które nie ładują całej zawartości do pamięci.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zapis i odczyt linii',
                    'code' => <<<'PHP'
<?php

$linie = ['Ala', 'Ola'];
$tresc = implode(PHP_EOL, $linie) . PHP_EOL;

file_put_contents('dane.txt', $tresc, LOCK_EX);

$odczyt = file('dane.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
// ['Ala', 'Ola']
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Przy uploadzie nigdy nie ufaj nazwie pliku od klienta. Sprawdź rozmiar, typ MIME po zawartości (np. <code>finfo</code>), wygeneruj własną nazwę i zapisz plik poza katalogiem publicznym. Ścieżkę docelową buduj przez <code>basename()</code>, aby uniknąć <code>../../index.php</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Path traversal',
                    'html' => 'Jeśli przyjmujesz nazwę pliku od użytkownika, może on podać <code>../../config.php</code>. Nigdy nie łącz surowej nazwy z katalogiem bazowym. Używaj <code>basename()</code>, listy dozwolonych plików lub identyfikatorów z bazy.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Bezpieczna nazwa',
                    'code' => <<<'PHP'
<?php

$nazwa = basename($_FILES['plik']['name'] ?? '');
$bezpieczna = preg_replace('/[^a-zA-Z0-9._-]/', '_', $nazwa);
$cel = __DIR__ . '/uploads/' . bin2hex(random_bytes(8)) . '_' . $bezpieczna;
PHP,
                ],
            ],
            'exercise' => [
                'prompt' => 'Zapisz i odczytaj listę linii z pliku.',
                'instructions' => '<p>Napisz dwie funkcje:</p><ul><li><code>zapiszLinie(string $plik, array $linie): int</code> — zapisuje każdą linię zakończoną <code>PHP_EOL</code>, używa <code>LOCK_EX</code> i zwraca liczbę zapisanych linii.</li><li><code>wczytajLinie(string $plik): array</code> — zwraca linie bez końców i pomija puste; dla brakującego pliku zwraca <code>[]</code>.</li></ul><p>Kolejne wywołanie zapisu ma nadpisywać plik, nie dopisywać do niego.</p>',
                'filename' => 'pliki.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function zapiszLinie(string $plik, array $linie): int
{
    // file_put_contents + LOCK_EX
    return 0;
}

function wczytajLinie(string $plik): array
{
    // file() z flagami
    return [];
}

PHP,
                'hints' => [
                    'Zbuduj treść przez <code>implode(PHP_EOL, $linie)</code>.',
                    'Do odczytu użyj <code>file($plik, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function zapiszLinie(string $plik, array $linie): int
{
    $tresc = $linie === [] ? '' : implode(PHP_EOL, $linie) . PHP_EOL;
    file_put_contents($plik, $tresc, LOCK_EX);

    return count($linie);
}

function wczytajLinie(string $plik): array
{
    if (!is_file($plik)) {
        return [];
    }

    $linie = file($plik, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    return $linie === false ? [] : $linie;
}
PHP,
                'tests' => [
                    [
                        'name' => 'Zapisuje i odczytuje dwie linie',
                        'mode' => 'call',
                        'expr' => '(function (): array { $f = "dane.txt"; $n = zapiszLinie($f, ["Ala", "Ola"]); return [$n, wczytajLinie($f), is_file($f)]; })()',
                        'expect' => [2, ['Ala', 'Ola'], true],
                    ],
                    [
                        'name' => 'Pusta lista tworzy pusty plik',
                        'mode' => 'call',
                        'expr' => '(function (): array { $f = "puste.txt"; $n = zapiszLinie($f, []); return [$n, wczytajLinie($f), is_file($f)]; })()',
                        'expect' => [0, [], true],
                    ],
                    [
                        'name' => 'Kolejny zapis nadpisuje plik',
                        'mode' => 'call',
                        'expr' => '(function (): array { $f = "nadpisz.txt"; zapiszLinie($f, ["A"]); zapiszLinie($f, ["B", "C"]); return wczytajLinie($f); })()',
                        'expect' => ['B', 'C'],
                    ],
                    [
                        'name' => 'Brak pliku daje pustą tablicę',
                        'mode' => 'call',
                        'expr' => 'wczytajLinie("nie-ma-takiego.txt")',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Używa file_put_contents i file',
                        'mode' => 'source',
                        'pattern' => '/file_put_contents\s*\([\s\S]*\bfile\s*\(/',
                        'message' => 'W rozwiązaniu użyj file_put_contents oraz file.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'http-json',
            'title' => 'HTTP i API JSON',
            'summary' => 'Statusy, nagłówki i spójny format odpowiedzi.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Budować odpowiedź HTTP z kodem statusu i nagłówkami',
                'Kodować JSON bez escapowania Unicode',
                'Walidować status i dane wejściowe',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Aplikacja HTTP odpowiada nie tylko treścią, ale też statusem i nagłówkami. <code>200</code> oznacza sukces, <code>201</code> utworzenie zasobu, <code>204</code> sukces bez treści, <code>400</code> błąd klienta, <code>401</code> brak autoryzacji, <code>404</code> brak zasobu, a <code>422</code> błąd walidacji. W API JSON ustawiaj <code>Content-Type: application/json</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Odpowiedź JSON w czystym PHP',
                    'code' => <<<'PHP'
<?php

http_response_code(201);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

echo json_encode(
    ['id' => 7, 'nazwa' => 'Nowe zadanie'],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);
exit;
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Spójny format odpowiedzi ułatwia życie klientom. Sukces może mieć postać <code>{"data": ...}</code>, a błąd <code>{"error": "..."}</code>. Nie zwracaj stosu wyjątku ani ścieżek serwera — to informacje dla atakującego. Loguj szczegóły po stronie serwera, a klientowi podawaj bezpieczny komunikat.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nagłówki przed treścią',
                    'html' => 'Po wypisaniu jakiegokolwiek znaku nie można już wysłać nagłówków. Dlatego logikę aplikacji oddziela się od emisji odpowiedzi, a buforowanie wyjścia bywa ratunkiem w starszym kodzie. W nowoczesnej architekturze kontroler zwraca obiekt odpowiedzi, a warstwa HTTP wysyła go na końcu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj strukturę odpowiedzi JSON.',
                'instructions' => '<p>Napisz funkcję <code>odpowiedzJson(array $dane, int $status = 200): array</code>, która zwraca:</p><ul><li><code>status</code> — kod HTTP,</li><li><code>headers</code> — <code>Content-Type: application/json; charset=utf-8</code> oraz <code>X-Content-Type-Options: nosniff</code>,</li><li><code>body</code> — JSON bez escapowania Unicode i ukośników.</li></ul><p>Dla statusu spoza zakresu 100–599 rzuć <code>InvalidArgumentException</code>.</p>',
                'filename' => 'http.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function odpowiedzJson(array $dane, int $status = 200): array
{
    // Walidacja statusu i json_encode

    return [
        'status' => $status,
        'headers' => [],
        'body' => '{}',
    ];
}

PHP,
                'hints' => [
                    'Użyj <code>json_encode($dane, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)</code>.',
                    'Status waliduj przed kodowaniem: <code>$status &lt; 100 || $status &gt; 599</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function odpowiedzJson(array $dane, int $status = 200): array
{
    if ($status < 100 || $status > 599) {
        throw new InvalidArgumentException('Nieprawidłowy status HTTP.');
    }

    return [
        'status' => $status,
        'headers' => [
            'Content-Type' => 'application/json; charset=utf-8',
            'X-Content-Type-Options' => 'nosniff',
        ],
        'body' => json_encode(
            $dane,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        ),
    ];
}
PHP,
                'tests' => [
                    [
                        'name' => 'Domyślny status 200',
                        'mode' => 'call',
                        'expr' => 'odpowiedzJson(["ok" => true, "id" => 7])',
                        'expect' => [
                            'status' => 200,
                            'headers' => [
                                'Content-Type' => 'application/json; charset=utf-8',
                                'X-Content-Type-Options' => 'nosniff',
                            ],
                            'body' => '{"ok":true,"id":7}',
                        ],
                    ],
                    [
                        'name' => 'Zachowuje polskie znaki',
                        'mode' => 'call',
                        'expr' => 'odpowiedzJson(["imie" => "Łucja"])["body"]',
                        'expect' => '{"imie":"Łucja"}',
                    ],
                    [
                        'name' => 'Ustawia status 404',
                        'mode' => 'call',
                        'expr' => 'odpowiedzJson(["error" => "Brak"], 404)["status"]',
                        'expect' => 404,
                    ],
                    [
                        'name' => 'Odrzuca nieprawidłowy status',
                        'mode' => 'call',
                        'expr' => 'odpowiedzJson([], 99)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Używa json_encode',
                        'mode' => 'source',
                        'pattern' => '/json_encode\s*\(/',
                        'message' => 'Zakoduj odpowiedź przez json_encode.',
                    ],
                ],
            ],
        ],
    ],
];
