<?php

declare(strict_types=1);

return [
    'id' => 'php-w-sieci',
    'title' => 'PHP on the web',
    'subtitle' => 'Forms, sessions, files and APIs',
    'description' => 'Connect language to HTTP reality: receive data, validate it, manage sessions, work with files and build JSON responses.',
    'outcome' => 'You will build a secure form endpoint and a simple API without a framework.',
    'level' => 'Intermediate',
    'color' => '#34d399',
    'icon' => 'globe',
    'lessons' => [
        [
            'id' => 'formularze',
            'title' => 'Forms and validation',
            'summary' => 'Data reception, business rules and clear error messages.',
            'minutes' => 20,
            'xp' => 35,
            'objectives' => [
                'Validate data regardless of source',
                'Return errors grouped by field',
                'Use filter_var and regular expressions',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The HTML form sends data as <code>application/x-www-form-urlencoded </code> (POST method) or in a query string (GET). On the PHP side, they go to <code>$_POST </code> or <code>$_GET </code>. Never assume data is correct — revalidate it on the server, even if JavaScript has already done so.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Minimal form',
                    'code' => '<form method="post" action="/register.php">
    <input name="imie" required>
    <input type="email" name="email" required>
    <input type="password" name="haslo" required>
    <button type="submit">Załóż konto</button>
</form>',
                ],
                [
                    'type' => 'p',
                    'html' => 'Validation is a set of rules: required field, length, format, compliance of two values. A good practice is to collect all errors at once and return them in the <code>pole =&gt; komunikat </code> map. This prevents the user from revising the form five times.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Email and password validation',
                    'code' => '<?php

$email = trim($_POST[\'email\'] ?? \'\');
$haslo = (string) ($_POST[\'haslo\'] ?? \'\');

$bledy = [];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $bledy[\'email\'] = \'Podaj poprawny adres e-mail.\';
}

if (mb_strlen($haslo) < 8 || !preg_match(\'/\\p{L}/u\', $haslo) || !preg_match(\'/\\d/\', $haslo)) {
    $bledy[\'haslo\'] = \'Hasło musi mieć min. 8 znaków, literę i cyfrę.\';
}',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Sanitization ≠ validation',
                    'html' => 'Don\'t "repair" data silently. If the email is invalid, return an error rather than removing characters and guessing the intent. Sanitization can be an additional layer, but it is not a substitute for validation.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement registration validator.',
                'instructions' => '<p>Write a function <code>walidujRejestracje(array $dane): array </code> that returns an error map. An empty field should be an error, and a valid form should be an empty array.</p><p>Rules and messages:</p><ul><li><code>imie </code> — after trimming 3-50 characters: <code>Imię musi mieć od 3 do 50 znaków. </code></li><li><code>email </code> — correct e-mail: <code>Podaj poprawny adres e-mail. </code></li><li><code>haslo </code> — min. 8 characters, letter and number: <code>Hasło musi mieć min. 8 znaków, literę i cyfrę. </code></li><li><code>haslo2 </code> — must be equal to <code>haslo </code>: <code>Hasła nie są identyczne. </code></li><li><code>regulamin </code> — must be exactly <code>true </code>: <code>Zaakceptuj regulamin. </code></li></ul>',
                'filename' => 'walidacja.php',
                'starterCode' => '<?php

declare(strict_types=1);

function walidujRejestracje(array $dane): array
{
    $bledy = [];

    // Collect all the bugs at once

    return $bledy;
}
',
                'hints' => [
                    'Use <code>trim()</code>, <code>mb_strlen()</code>, <code>filter_var()</code> and <code>preg_match()</code>.',
                    'Password condition: length, at least one Unicode letter and at least one digit.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function walidujRejestracje(array $dane): array
{
    $bledy = [];

    $imie = trim((string) ($dane[\'imie\'] ?? \'\'));
    if (mb_strlen($imie) < 3 || mb_strlen($imie) > 50) {
        $bledy[\'imie\'] = \'Imię musi mieć od 3 do 50 znaków.\';
    }

    $email = trim((string) ($dane[\'email\'] ?? \'\'));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $bledy[\'email\'] = \'Podaj poprawny adres e-mail.\';
    }

    $haslo = (string) ($dane[\'haslo\'] ?? \'\');
    if (
        mb_strlen($haslo) < 8
        || !preg_match(\'/\\p{L}/u\', $haslo)
        || !preg_match(\'/\\d/\', $haslo)
    ) {
        $bledy[\'haslo\'] = \'Hasło musi mieć min. 8 znaków, literę i cyfrę.\';
    }

    if ($haslo !== (string) ($dane[\'haslo2\'] ?? \'\')) {
        $bledy[\'haslo2\'] = \'Hasła nie są identyczne.\';
    }

    if (($dane[\'regulamin\'] ?? false) !== true) {
        $bledy[\'regulamin\'] = \'Zaakceptuj regulamin.\';
    }

    return $bledy;
}',
                'tests' => [
                    [
                        'name' => 'Valid data produces no errors',
                        'mode' => 'call',
                        'expr' => 'walidujRejestracje(["imie" => "Ala", "email" => "ala@example.com", "haslo" => "secret123", "haslo2" => "secret123", "regulamin" => true])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Too short a name',
                        'mode' => 'call',
                        'expr' => 'walidujRejestracje(["imie" => "Al", "email" => "ala@example.com", "haslo" => "secret123", "haslo2" => "secret123", "regulamin" => true])',
                        'expect' => [
                            'imie' => 'Imię musi mieć od 3 do 50 znaków.',
                        ],
                    ],
                    [
                        'name' => 'Collects many bugs at once',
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
                        'name' => 'Trims the name before checking the length',
                        'mode' => 'call',
                        'expr' => 'walidujRejestracje(["imie" => "  Ala  ", "email" => "ala@example.com", "haslo" => "secret123", "haslo2" => "secret123", "regulamin" => true])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Uses filter_var',
                        'mode' => 'source',
                        'pattern' => '/filter_var\\s*\\(/',
                        'message' => 'Use filter_var to validate email.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'get-post',
            'title' => 'GET, POST and superglobals',
            'summary' => 'Read parameters, types, limits and safe defaults.',
            'minutes' => 18,
            'xp' => 35,
            'objectives' => [
                'Normalize query parameters',
                'Enforce allowed values and limits',
                'Distinguish between a missing parameter and an invalid value',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Data from the query string goes to <code>$_GET </code>, and from the POST form — to <code>$_POST </code>. These are not ordinary boards in the security sense: they come from the user. Each parameter must be treated as text, checking the type, range and allowed values.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Typical pagination reading',
                    'code' => '<?php

$page = filter_var($_GET[\'page\'] ?? 1, FILTER_VALIDATE_INT);
if ($page === false) {
    $page = 1;
}
$page = max(1, min(100, $page));

$q = trim((string) ($_GET[\'q\'] ?? \'\'));
$q = mb_substr($q, 0, 100);',
                ],
                [
                    'type' => 'p',
                    'html' => 'Parameters should have an explicit contract: a default value, a scope, and a list of allowed options. This saves the controller from having to guess what to do with <code>page=-5 </code> or <code>sort=DROP TABLE </code> every time. Normalization at the system boundary simplifies the rest of the code.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t even trust the types',
                    'html' => 'PHP can get an array where you expect a string: <code>?q[]=x </code> gives an array. Casting <code>(string)</code> to an array will generate a warning and give <code>"Array"</code>. In critical places, check <code>is_string()</code> or use <code>filter_input()</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Normalize results list parameters.',
                'instructions' => '<p>Write a function <code>parametryListy(array $query): array </code> that returns <code>["page" =&gt; int, "q" =&gt; string, "per_page" =&gt; int, "sort" =&gt; string]</code>.</p><ul><li><code>page </code>: default 1, integer, trimmed to range 1-100.</li><li><code>q </code>: trimmed text, max 100 characters, empty by default.</li><li><code>per_page </code>: 10, 25 or 50 only; else 10.</li><li><code>sort </code>: only <code>asc </code> or <code>desc </code>; otherwise <code>asc </code>.</li></ul>',
                'filename' => 'parametry.php',
                'starterCode' => '<?php

declare(strict_types=1);

function parametryListy(array $query): array
{
    // Normalize each parameter separately

    return [
        \'page\' => 1,
        \'q\' => \'\',
        \'per_page\' => 10,
        \'sort\' => \'asc\',
    ];
}
',
                'hints' => [
                    '<code>filter_var($wartosc, FILTER_VALIDATE_INT)</code> returns <code>false </code> for garbage.',
                    'Use <code>max(1, min(100, $page))</code> to trim a range.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function parametryListy(array $query): array
{
    $page = filter_var($query[\'page\'] ?? 1, FILTER_VALIDATE_INT);
    if ($page === false) {
        $page = 1;
    }
    $page = max(1, min(100, $page));

    $q = trim((string) ($query[\'q\'] ?? \'\'));
    $q = mb_substr($q, 0, 100);

    $perPage = (int) ($query[\'per_page\'] ?? 10);
    if (!in_array($perPage, [10, 25, 50], true)) {
        $perPage = 10;
    }

    $sort = (string) ($query[\'sort\'] ?? \'asc\');
    if (!in_array($sort, [\'asc\', \'desc\'], true)) {
        $sort = \'asc\';
    }

    return [
        \'page\' => $page,
        \'q\' => $q,
        \'per_page\' => $perPage,
        \'sort\' => $sort,
    ];
}',
                'tests' => [
                    [
                        'name' => 'Valid parameters',
                        'mode' => 'call',
                        'expr' => 'parametryListy(["page" => "3", "q" => "  PHP  ", "per_page" => "25", "sort" => "desc"])',
                        'expect' => [
                            'page' => 3,
                            'q' => 'PHP',
                            'per_page' => 25,
                            'sort' => 'desc',
                        ],
                    ],
                    [
                        'name' => 'Incorrect values revert to default',
                        'mode' => 'call',
                        'expr' => 'parametryListy(["page" => "abc", "per_page" => "33", "sort" => "hack"])',
                        'expect' => [
                            'page' => 1,
                            'q' => '',
                            'per_page' => 10,
                            'sort' => 'asc',
                        ],
                    ],
                    [
                        'name' => 'Trims a page to a range',
                        'mode' => 'call',
                        'expr' => 'parametryListy(["page" => "999"])["page"]',
                        'expect' => 100,
                    ],
                    [
                        'name' => 'Trims the negative page',
                        'mode' => 'call',
                        'expr' => 'parametryListy(["page" => "-5"])["page"]',
                        'expect' => 1,
                    ],
                    [
                        'name' => 'Uses filter_var',
                        'mode' => 'source',
                        'pattern' => '/filter_var\\s*\\(/',
                        'message' => 'Use filter_var to validate the number.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'sesje',
            'title' => 'Sessions, cookies and CSRF',
            'summary' => 'User state between requests and CSRF protection.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Understand the session and cookie lifecycle',
                'Store data in $_SESSION',
                'Secure state change operations with a CSRF token',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'HTTP is stateless — each request is independent. A session solves this problem: the server creates an ID, sends it in a cookie, and keeps the user\'s data on its side. In PHP, you start a session with <code>session_start()</code> and save the data in <code>$_SESSION </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Session and secure cookies',
                    'code' => '<?php

session_start([
    \'cookie_httponly\' => true,
    \'cookie_secure\' => true,
    \'cookie_samesite\' => \'Lax\',
]);

$_SESSION[\'user_id\'] = 42;
$_SESSION[\'koszyk\'][\'PHP\'] = 2;

// After logging in, it is worth changing the session ID
session_regenerate_id(true);',
                ],
                [
                    'type' => 'p',
                    'html' => 'The session ID cookie should have the flags <code>HttpOnly </code> (no access from JavaScript), <code>Secure </code> (HTTPS only) and <code>SameSite </code> (protection against some CSRF attacks). <code>SameSite </code> alone is not sufficient — state-changing operations should require a CSRF token.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'CSRF token',
                    'code' => '<?php

if (empty($_SESSION[\'csrf\'])) {
    $_SESSION[\'csrf\'] = bin2hex(random_bytes(32));
}

$tokenZFormularza = $_POST[\'csrf\'] ?? \'\';
if (!hash_equals($_SESSION[\'csrf\'], $tokenZFormularza)) {
    http_response_code(419);
    exit(\'Nieprawidłowy token CSRF.\');
}',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'A session is not a warehouse for everything',
                    'html' => 'Keep user ID, cart, flash messages and CSRF token in the session. Don\'t store large data there or objects that cannot be safely serialized. In multi-server applications, sessions are moved to Redis or the database.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Add products to cart in session.',
                'instructions' => '<p>Write the function <code>dodajDoKoszyka(string $produkt, int $ilosc = 1): int </code>.</p><ul><li>Store the basket in <code>$_SESSION["koszyk"]</code> as a map product → number of pieces.</li><li>Adding the same product increases the number of pieces.</li><li>The function returns the total number of pieces in the basket.</li><li>For quantity less than 1 throw <code>InvalidArgumentException </code>.</li></ul><p>In tests, <code>$_SESSION </code> is already initialized. In a real application, use <code>session_start()</code> before accessing.</p>',
                'filename' => 'koszyk.php',
                'starterCode' => '<?php

declare(strict_types=1);

function dodajDoKoszyka(string $produkt, int $ilosc = 1): int
{
    // Validation and update $_SESSION[\'cart\']

    return 0;
}
',
                'hints' => [
                    'Use <code>$_SESSION[\'koszyk\'] ??= []</code> to create a shopping cart if it does not exist.',
                    'The new quantity is <code>($_SESSION[\'koszyk\'][$produkt] ?? 0) + $ilosc </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function dodajDoKoszyka(string $produkt, int $ilosc = 1): int
{
    if ($ilosc < 1) {
        throw new InvalidArgumentException(\'Ilość musi być dodatnia.\');
    }

    $_SESSION[\'koszyk\'] ??= [];
    $_SESSION[\'koszyk\'][$produkt] = ($_SESSION[\'koszyk\'][$produkt] ?? 0) + $ilosc;

    return array_sum($_SESSION[\'koszyk\']);
}',
                'tests' => [
                    [
                        'name' => 'Adds a product to an empty cart',
                        'mode' => 'call',
                        'setup' => '$_SESSION = ["koszyk" => []];',
                        'expr' => 'dodajDoKoszyka("PHP", 2)',
                        'expect' => 2,
                    ],
                    [
                        'name' => 'Increases the quantity of the same product',
                        'mode' => 'call',
                        'setup' => '$_SESSION = ["koszyk" => []];',
                        'expr' => 'dodajDoKoszyka("PHP", 2) + dodajDoKoszyka("PHP", 3)',
                        'expect' => 7,
                    ],
                    [
                        'name' => 'Sums different products',
                        'mode' => 'call',
                        'setup' => '$_SESSION = ["koszyk" => []];',
                        'expr' => '(function (): array { $a = dodajDoKoszyka("PHP"); $b = dodajDoKoszyka("SQL", 2); return [$a, $b, $_SESSION["koszyk"]]; })()',
                        'expect' => [
                            1,
                            3,
                            [
                                'PHP' => 1,
                                'SQL' => 2,
                            ],
                        ],
                    ],
                    [
                        'name' => 'Rejects invalid quantity',
                        'mode' => 'call',
                        'setup' => '$_SESSION = ["koszyk" => []];',
                        'expr' => 'dodajDoKoszyka("PHP", 0)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Uses $_SESSION',
                        'mode' => 'source',
                        'pattern' => '/\\$_SESSION/',
                        'message' => 'Store cart in $_SESSION.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'pliki',
            'title' => 'Files, streams and upload',
            'summary' => 'Writing, reading and secure file system operation.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Read and write text files',
                'Use FILE_* flags and locks',
                'Protect the application against path traversal and unsafe uploading',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP provides simple file functions: <code>file_get_contents()</code>, <code>file_put_contents()</code>, <code>file()</code>, <code>fopen()</code> and streams. For small files, the first three are enough. For large data, streams that do not load all the content into memory will be better.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Writing and reading lines',
                    'code' => '<?php

$linie = [\'Ala\', \'Ola\'];
$tresc = implode(PHP_EOL, $linie) . PHP_EOL;

file_put_contents(\'dane.txt\', $tresc, LOCK_EX);

$odczyt = file(\'dane.txt\', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
// [\'Ala\', \'Ola\']',
                ],
                [
                    'type' => 'p',
                    'html' => 'When uploading, never trust the filename from the client. Check the size, MIME type by content (e.g. <code>finfo </code>), generate your own name and save the file outside the public directory. Build the target path with <code>basename()</code> to avoid <code>../../index.php </code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Path traversal',
                    'html' => 'If you are accepting a filename from a user, they can specify <code>../../config.php </code>. Never associate a raw name with a base directory. Use <code>basename()</code>, a list of allowed files or identifiers from the database.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Safe name',
                    'code' => '<?php

$nazwa = basename($_FILES[\'plik\'][\'name\'] ?? \'\');
$bezpieczna = preg_replace(\'/[^a-zA-Z0-9._-]/\', \'_\', $nazwa);
$cel = __DIR__ . \'/uploads/\' . bin2hex(random_bytes(8)) . \'_\' . $bezpieczna;',
                ],
            ],
            'exercise' => [
                'prompt' => 'Save and read a list of lines from a file.',
                'instructions' => '<p>Write two functions:</p><ul><li><code>zapiszLinie(string $plik, array $linie): int </code> — writes every line ending with <code>PHP_EOL </code>, uses <code>LOCK_EX </code> and returns the number of lines written.</li><li><code>wczytajLinie(string $plik): array </code> — returns unending lines and skips blanks; for a missing file it returns <code>[]</code>.</li></ul><p>The next save call should overwrite the file, not append to it.</p>',
                'filename' => 'pliki.php',
                'starterCode' => '<?php

declare(strict_types=1);

function zapiszLinie(string $plik, array $linie): int
{
    // file_put_contents + LOCK_EX
    return 0;
}

function wczytajLinie(string $plik): array
{
    // file() with flags
    return [];
}
',
                'hints' => [
                    'Build content via <code>implode(PHP_EOL, $linie)</code>.',
                    'To read, use <code>file($plik, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function zapiszLinie(string $plik, array $linie): int
{
    $tresc = $linie === [] ? \'\' : implode(PHP_EOL, $linie) . PHP_EOL;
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
}',
                'tests' => [
                    [
                        'name' => 'Writes and reads two lines',
                        'mode' => 'call',
                        'expr' => '(function (): array { $f = "dane.txt"; $n = zapiszLinie($f, ["Ala", "Ola"]); return [$n, wczytajLinie($f), is_file($f)]; })()',
                        'expect' => [
                            2,
                            [
                                'Ala',
                                'Ola',
                            ],
                            true,
                        ],
                    ],
                    [
                        'name' => 'An empty list creates an empty file',
                        'mode' => 'call',
                        'expr' => '(function (): array { $f = "puste.txt"; $n = zapiszLinie($f, []); return [$n, wczytajLinie($f), is_file($f)]; })()',
                        'expect' => [
                            0,
                            [],
                            true,
                        ],
                    ],
                    [
                        'name' => 'The next save overwrites the file',
                        'mode' => 'call',
                        'expr' => '(function (): array { $f = "nadpisz.txt"; zapiszLinie($f, ["A"]); zapiszLinie($f, ["B", "C"]); return wczytajLinie($f); })()',
                        'expect' => [
                            'B',
                            'C',
                        ],
                    ],
                    [
                        'name' => 'Missing file produces an empty array',
                        'mode' => 'call',
                        'expr' => 'wczytajLinie("nie-ma-takiego.txt")',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Uses file_put_contents and file',
                        'mode' => 'source',
                        'pattern' => '/file_put_contents\\s*\\([\\s\\S]*\\bfile\\s*\\(/',
                        'message' => 'In the solution, use file_put_contents and file.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'http-json',
            'title' => 'HTTP and JSON API',
            'summary' => 'Statuses, headers and consistent response format.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Build an HTTP response with status code and headers',
                'Encode JSON without escaping Unicode',
                'Validate status and input',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The HTTP application responds not only with content, but also with status and headers. <code>200 </code> indicates success, <code>201 </code> resource creation, <code>204 </code> success without content, <code>400 </code> client error, <code>401 </code> lack of authorization, <code>404 </code> resource missing, and <code>422 </code> validation error. In the JSON API, set <code>Content-Type: application/json </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'JSON response in pure PHP',
                    'code' => '<?php

http_response_code(201);
header(\'Content-Type: application/json; charset=utf-8\');
header(\'X-Content-Type-Options: nosniff\');

echo json_encode(
    [\'id\' => 7, \'nazwa\' => \'Nowe zadanie\'],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);
exit;',
                ],
                [
                    'type' => 'p',
                    'html' => 'A consistent response format makes life easier for customers. Success may be <code>{"data": ...}</code> and error <code>{"error": "..."}</code>. Do not return the exception stack or server paths — this is information for the attacker. Log details on the server side and provide a secure message to the client.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Headers before content',
                    'html' => 'Once any character has been printed, no more headers can be sent. Therefore, application logic is separated from response emission, and output buffering can be a lifesaver in older code. In a modern architecture, the controller returns a response object and the HTTP layer sends it at the end.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build the JSON response structure.',
                'instructions' => '<p>Write a function <code>odpowiedzJson(array $dane, int $status = 200): array </code> that returns:</p><ul><li><code>status </code> — HTTP code,</li><li><code>headers </code> — <code>Content-Type: application/json; charset=utf-8 </code> and <code>X-Content-Type-Options: nosniff </code>,</li><li><code>body </code> — JSON without Unicode escaping and slashes.</li></ul><p>For status outside the range 100-599, throw <code>InvalidArgumentException </code>.</p>',
                'filename' => 'http.php',
                'starterCode' => '<?php

declare(strict_types=1);

function odpowiedzJson(array $dane, int $status = 200): array
{
    // Status and json_encode validation

    return [
        \'status\' => $status,
        \'headers\' => [],
        \'body\' => \'{}\',
    ];
}
',
                'hints' => [
                    'Use <code>json_encode($dane, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)</code>.',
                    'Validate status before coding: <code>$status &lt; 100 || $status &gt; 599 </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function odpowiedzJson(array $dane, int $status = 200): array
{
    if ($status < 100 || $status > 599) {
        throw new InvalidArgumentException(\'Nieprawidłowy status HTTP.\');
    }

    return [
        \'status\' => $status,
        \'headers\' => [
            \'Content-Type\' => \'application/json; charset=utf-8\',
            \'X-Content-Type-Options\' => \'nosniff\',
        ],
        \'body\' => json_encode(
            $dane,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        ),
    ];
}',
                'tests' => [
                    [
                        'name' => 'Default status 200',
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
                        'name' => 'Preserves Polish characters',
                        'mode' => 'call',
                        'expr' => 'odpowiedzJson(["imie" => "Łucja"])["body"]',
                        'expect' => '{"imie":"Łucja"}',
                    ],
                    [
                        'name' => 'Sets the status to 404',
                        'mode' => 'call',
                        'expr' => 'odpowiedzJson(["error" => "Brak"], 404)["status"]',
                        'expect' => 404,
                    ],
                    [
                        'name' => 'Discards invalid status',
                        'mode' => 'call',
                        'expr' => 'odpowiedzJson([], 99)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Uses json_encode',
                        'mode' => 'source',
                        'pattern' => '/json_encode\\s*\\(/',
                        'message' => 'Encode the response with json_encode.',
                    ],
                ],
            ],
        ],
    ],
];
