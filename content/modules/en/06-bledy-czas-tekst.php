<?php

declare(strict_types=1);

return [
    'id' => 'bledy-czas-tekst',
    'title' => 'Errors, time and text',
    'subtitle' => 'Exceptions, regex, dates and clean code',
    'description' => 'Learn to react to errors, validate text with regular expressions, operate on dates and organize the code.',
    'outcome' => 'You will write code that does not crash silently and can work over time.',
    'level' => 'Intermediate',
    'color' => '#fb7185',
    'icon' => 'bug',
    'lessons' => [
        [
            'id' => 'wyjatki',
            'title' => 'Exceptions and own mistakes',
            'summary' => 'throw, catch, finally and exception hierarchy.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Throw and catch exceptions',
                'Create your own exception classes',
                'Distinguish programmer errors from data errors',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'An exception is an object that describes a situation in which a function cannot continue normally. You cast it with <code>throw </code> and catch it with <code>try / catch </code>. In PHP, all exceptions inherit from <code>Throwable </code>, which has two main branches: <code>Exception </code> and <code>Error </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'try / catch / finally',
                    'code' => '<?php

try {
    $dane = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $e) {
    error_log(\'Nieprawidłowy JSON: \' . $e->getMessage());
    $dane = [];
} finally {
    $zakonczono = true;
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'Custom exception inherits from an existing type, e.g. <code>InvalidArgumentException </code>. This allows the client to catch both the specific <code>NieprawidlowyWiekException </code> and the generic <code>InvalidArgumentException </code>. Don\'t create a separate exception for each line — only for situations that you really want to distinguish.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Own exception',
                    'code' => '<?php

class NieprawidlowyWiekException extends InvalidArgumentException
{
}

function sprawdzWiek(int $wiek): void
{
    if ($wiek < 0) {
        throw new NieprawidlowyWiekException(\'Wiek nie może być ujemny.\');
    }
}',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t grab everything for no reason',
                    'html' => 'Empty <code>catch (Throwable $e) {}</code> hides errors and makes debugging more difficult. Catch only the exceptions you can really handle, and let the rest explode or log and forward it. Exceptions are information, not obstacles.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build age validation with its own exception.',
                'instructions' => '<p>Implement:</p><ul><li><code>class NieprawidlowyWiekException extends InvalidArgumentException </code>;</li><li><code>sprawdzWiek(int $wiek): string </code> — for ages 0-17 it returns <code>niepełnoletni </code>, for ages 18-130 <code>pełnoletni </code>; outside the range 0-130 it throws <code>NieprawidlowyWiekException </code> with the message <code>Wiek musi być w zakresie 0-130. </code></li></ul>',
                'filename' => 'wiek.php',
                'starterCode' => '<?php

declare(strict_types=1);

class NieprawidlowyWiekException extends InvalidArgumentException
{
}

function sprawdzWiek(int $wiek): string
{
    // validation + result
}
',
                'hints' => [
                    'You check the range before returning the value.',
                    'Age 18 is legal age — use <code>&gt;= 18 </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

class NieprawidlowyWiekException extends InvalidArgumentException
{
}

function sprawdzWiek(int $wiek): string
{
    if ($wiek < 0 || $wiek > 130) {
        throw new NieprawidlowyWiekException(\'Wiek musi być w zakresie 0-130.\');
    }

    return $wiek >= 18 ? \'pełnoletni\' : \'niepełnoletni\';
}',
                'tests' => [
                    [
                        'name' => 'The newborn is a minor',
                        'mode' => 'call',
                        'expr' => 'sprawdzWiek(0)',
                        'expect' => 'niepełnoletni',
                    ],
                    [
                        'name' => '17 years old is a minor',
                        'mode' => 'call',
                        'expr' => 'sprawdzWiek(17)',
                        'expect' => 'niepełnoletni',
                    ],
                    [
                        'name' => '18 years old is an adult',
                        'mode' => 'call',
                        'expr' => 'sprawdzWiek(18)',
                        'expect' => 'pełnoletni',
                    ],
                    [
                        'name' => '130 years is correct',
                        'mode' => 'call',
                        'expr' => 'sprawdzWiek(130)',
                        'expect' => 'pełnoletni',
                    ],
                    [
                        'name' => 'Negative age throws its own exception',
                        'mode' => 'call',
                        'expr' => 'sprawdzWiek(-1)',
                        'throws' => 'NieprawidlowyWiekException',
                        'messageContains' => '0-130',
                    ],
                    [
                        'name' => 'Exception inherits from InvalidArgumentException',
                        'mode' => 'source',
                        'pattern' => '/class\\s+NieprawidlowyWiekException\\s+extends\\s+InvalidArgumentException/',
                        'message' => 'InvalidArgumentException is supposed to inherit from InvalidArgumentException.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'obsluga-bledow',
            'title' => 'Error handling and logging',
            'summary' => 'Fail fast, catch Throwable and clear messages.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Turn exceptions into controlled results',
                'Distinguish expected error from failure',
                'Design an API that does not leak the exception stack',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'At the HTTP layer, you don\'t want to show the stack trace to the user. Instead, you catch the exception, log the details, and return a safe message. At the domain layer, it\'s often better to let the exception fly — someone higher up will decide how to show it.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Controlled operation result',
                    'code' => '<?php

function wykonaj(callable $operacja): array
{
    try {
        return [\'ok\' => true, \'wynik\' => $operacja()];
    } catch (Throwable $e) {
        error_log($e::class . \': \' . $e->getMessage());

        return [\'ok\' => false, \'blad\' => \'Operacja nie powiodła się.\'];
    }
}',
                ],
                [
                    'type' => 'p',
                    'html' => '<code>Throwable </code> includes both <code>Exception </code> and <code>Error </code> (e.g. <code>TypeError </code>). Catching <code>Throwable </code> makes sense at the application boundary — at the controller, queue worker, CLI entry point. Catch specific types deep in the logic so as not to mask programming errors.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Log context, not secrets',
                    'html' => 'In the logs, record the request ID, user, operation and error type. Don\'t log passwords, tokens or full card details. A log is a document that can be read by a third party — design it consciously.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Convert the call into an ok/error structure.',
                'instructions' => '<p>Write the function <code>bezpiecznieWykonaj(callable $operacja, mixed $wartoscDomyslna = null): array </code>.</p><ul><li>Success: <code>["ok" =&gt; true, "wynik" =&gt; ...]</code>.</li><li>Exception or error: <code>["ok" =&gt; false, "blad" =&gt; "NazwaKlasy: komunikat", "wynik" =&gt; $wartoscDomyslna]</code>.</li><li>Catch <code>Throwable </code>, not only <code>Exception </code>.</li></ul>',
                'filename' => 'bezpiecznie.php',
                'starterCode' => '<?php

declare(strict_types=1);

function bezpiecznieWykonaj(callable $operacja, mixed $wartoscDomyslna = null): array
{
    // try/catch
}
',
                'hints' => [
                    'For the class name, use <code>$e::class </code> or <code>get_class($e)</code>.',
                    'In the catch, also return <code>wynik </code> equal to the default value.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function bezpiecznieWykonaj(callable $operacja, mixed $wartoscDomyslna = null): array
{
    try {
        return [
            \'ok\' => true,
            \'wynik\' => $operacja(),
        ];
    } catch (Throwable $e) {
        return [
            \'ok\' => false,
            \'blad\' => $e::class . \': \' . $e->getMessage(),
            \'wynik\' => $wartoscDomyslna,
        ];
    }
}',
                'tests' => [
                    [
                        'name' => 'Returns the success result',
                        'mode' => 'call',
                        'expr' => 'bezpiecznieWykonaj(fn (): int => 5 * 2)',
                        'expect' => [
                            'ok' => true,
                            'wynik' => 10,
                        ],
                    ],
                    [
                        'name' => 'Catches RuntimeException',
                        'mode' => 'call',
                        'expr' => 'bezpiecznieWykonaj(fn (): mixed => throw new RuntimeException("Boom"))',
                        'expect' => [
                            'ok' => false,
                            'blad' => 'RuntimeException: Boom',
                            'wynik' => null,
                        ],
                    ],
                    [
                        'name' => 'Uses the default value',
                        'mode' => 'call',
                        'expr' => 'bezpiecznieWykonaj(fn (): mixed => throw new LogicException("Błąd"), "zapas")',
                        'expect' => [
                            'ok' => false,
                            'blad' => 'LogicException: Błąd',
                            'wynik' => 'zapas',
                        ],
                    ],
                    [
                        'name' => 'Also catches Error',
                        'mode' => 'call',
                        'expr' => 'bezpiecznieWykonaj(fn (): mixed => throw new Error("Awaria"))["blad"]',
                        'expect' => 'Error: Awaria',
                    ],
                    [
                        'name' => 'Catches Throwable',
                        'mode' => 'source',
                        'pattern' => '/catch\\s*\\(\\s*Throwable\\b/',
                        'message' => 'In catch, use Throwable.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'regex',
            'title' => 'Regular expressions',
            'summary' => 'Searching and extracting data from text.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Build patterns with character classes and groups',
                'Use preg_match_all and preg_replace',
                'Avoid disastrous backtracking',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Regular expressions describe a pattern of text. In PHP you use PCRE through the functions <code>preg_match()</code>, <code>preg_match_all()</code>, <code>preg_replace()</code> and <code>preg_split()</code>. The pattern is surrounded by a delimiter, e.g. <code>/</code>, and modifiers are added after it: <code>i </code> (case-insensitive), <code>u </code> (UTF-8), <code>m </code> (multiline).',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Basic patterns',
                    'code' => '<?php

preg_match(\'/^\\d{3}-\\d{3}-\\d{3}$/\', \'123-456-789\'); // 1
preg_match_all(\'/[a-z0-9._%+-]+@[a-z0-9.-]+\\.[a-z]{2,}/iu\', $tekst, $wyniki);
preg_replace(\'/\\s+/u\', \' \', $tekst);',
                ],
                [
                    'type' => 'p',
                    'html' => 'Regex is powerful, but not readable by everyone. Simple checks (e-mail, URL, data) are often better performed with dedicated functions (<code>filter_var()</code>) or a parser. A complicated pattern nested in a loop can also cause disastrous backtracking and crash the application.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Regex is not an HTML parser',
                    'html' => 'Don\'t parse HTML with regular expressions. Use the DOM parser. Regex is great for validating simple formats and extracting tokens, but not for understanding document structure.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Extract unique email addresses from text.',
                'instructions' => '<p>Write the function <code>wyciagnijEmails(string $tekst): array </code>.</p><ul><li>Find all email addresses, including those in uppercase.</li><li>Return them in lowercase, without duplicates, in order of first occurrence.</li><li>The result should have keys starting from 0.</li><li>Use <code>preg_match_all()</code>.</li></ul>',
                'filename' => 'regex.php',
                'starterCode' => '<?php

declare(strict_types=1);

function wyciagnijEmails(string $tekst): array
{
    $wynik = [];

    // preg_match_all + lower + unique

    return $wynik;
}
',
                'hints' => [
                    'The pattern might look like this: <code>/[a-z0-9._%+-]+@[a-z0-9.-]+\\.[a-z]{2,}/iu </code>.',
                    'Once matched, use <code>array_map(\'mb_strtolower\', ...)</code> and <code>array_values(array_unique(...))</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function wyciagnijEmails(string $tekst): array
{
    preg_match_all(\'/[a-z0-9._%+-]+@[a-z0-9.-]+\\.[a-z]{2,}/iu\', $tekst, $dopasowania);

    $emails = array_map(
        static fn (string $email): string => mb_strtolower($email, \'UTF-8\'),
        $dopasowania[0] ?? []
    );

    return array_values(array_unique($emails));
}',
                'tests' => [
                    [
                        'name' => 'Finds two addresses',
                        'mode' => 'call',
                        'expr' => 'wyciagnijEmails("Kontakt: Ala@Example.com i biuro@php.pl")',
                        'expect' => [
                            'ala@example.com',
                            'biuro@php.pl',
                        ],
                    ],
                    [
                        'name' => 'Removes duplicates regardless of case',
                        'mode' => 'call',
                        'expr' => 'wyciagnijEmails("a@b.pl A@B.PL c@d.pl")',
                        'expect' => [
                            'a@b.pl',
                            'c@d.pl',
                        ],
                    ],
                    [
                        'name' => 'No addresses result in an empty array',
                        'mode' => 'call',
                        'expr' => 'wyciagnijEmails("To nie zawiera adresu.")',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Uses preg_match_all',
                        'mode' => 'source',
                        'pattern' => '/preg_match_all\\s*\\(/',
                        'message' => 'Use preg_match_all.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'daty',
            'title' => 'Dates, time zones and intervals',
            'summary' => 'DateTimeImmutable, diff, modify and formatting.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Create and modify dates without mutations',
                'Count differences and format terms',
                'Understand time zones and time changes',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Use <code>DateTimeImmutable </code> to work with dates. Unlike <code>DateTime </code>, each modification returns a new object, which eliminates the side effect. Store dates in UTC and present them in the user area. In databases, most often use the type <code>DATETIME </code> or <code>TIMESTAMP </code> with an explicit zone.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Dates and differences',
                    'code' => '<?php

$start = new DateTimeImmutable(\'2026-12-06 10:00:00\', new DateTimeZone(\'Europe/Warsaw\'));
$end = $start->modify(\'+10 days\');

echo $start->format(\'Y-m-d\');
echo $start->diff($end)->days; // 10

$weekend = (int) $end->format(\'N\') >= 6;',
                ],
                [
                    'type' => 'p',
                    'html' => '<code>format()</code> uses the following codes: <code>Y </code> (year), <code>m </code> (month), <code>d </code> (day), <code>H:i </code> (hour), <code>N </code> (day of the week 1–7). <code>modify()</code> accepts relative strings, e.g. <code>+1 week </code>, <code>last day of next month </code>. Beware of ambiguous dates when changing time — <code>DateTimeImmutable </code> will resolve them according to zone rules.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t count the days by 86400',
                    'html' => 'A day does not always have 86,400 seconds — when the time changes, it has 23 or 25 hours. Use <code>diff()</code> for differences and <code>modify()</code> for additions. Adding seconds manually leads to errors twice a year.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Plan your date and count the days and weekend.',
                'instructions' => '<p>Write the function <code>zaplanuj(string $start, int $dni): array </code>.</p><ul><li><code>start </code> and <code>koniec </code> in the format <code>Y-m-d </code>.</li><li><code>dni </code> — absolute number of days between dates.</li><li><code>weekend </code> — whether the end date is Saturday or Sunday.</li><li>Use <code>DateTimeImmutable </code>, <code>modify()</code> and <code>diff()</code>.</li><li><code>zaplanuj("2026-12-06", 10)</code> → end <code>2026-12-16 </code>, 10 days, no weekend.</li></ul>',
                'filename' => 'daty.php',
                'starterCode' => '<?php

declare(strict_types=1);

function zaplanuj(string $start, int $dni): array
{
    // DateTimeImmutable + modify + diff

    return [
        \'start\' => $start,
        \'koniec\' => $start,
        \'dni\' => 0,
        \'weekend\' => false,
    ];
}
',
                'hints' => [
                    'Construct <code>new DateTimeImmutable($start)</code> and end with <code>-&gt;modify($dni . " days")</code>.',
                    'You can check the weekend via <code>(int) $koniec-&gt;format("N") &gt;= 6 </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function zaplanuj(string $start, int $dni): array
{
    $dataStart = new DateTimeImmutable($start);
    $dataKonca = $dataStart->modify($dni . \' days\');

    return [
        \'start\' => $dataStart->format(\'Y-m-d\'),
        \'koniec\' => $dataKonca->format(\'Y-m-d\'),
        \'dni\' => $dataStart->diff($dataKonca)->days,
        \'weekend\' => (int) $dataKonca->format(\'N\') >= 6,
    ];
}',
                'tests' => [
                    [
                        'name' => 'Adds 10 days',
                        'mode' => 'call',
                        'expr' => 'zaplanuj("2026-12-06", 10)',
                        'expect' => [
                            'start' => '2026-12-06',
                            'koniec' => '2026-12-16',
                            'dni' => 10,
                            'weekend' => false,
                        ],
                    ],
                    [
                        'name' => 'Detects the weekend',
                        'mode' => 'call',
                        'expr' => 'zaplanuj("2026-12-04", 1)',
                        'expect' => [
                            'start' => '2026-12-04',
                            'koniec' => '2026-12-05',
                            'dni' => 1,
                            'weekend' => true,
                        ],
                    ],
                    [
                        'name' => 'Supports negative days',
                        'mode' => 'call',
                        'expr' => 'zaplanuj("2026-01-10", -10)',
                        'expect' => [
                            'start' => '2026-01-10',
                            'koniec' => '2025-12-31',
                            'dni' => 10,
                            'weekend' => false,
                        ],
                    ],
                    [
                        'name' => 'Uses DateTimeImmutable',
                        'mode' => 'source',
                        'pattern' => '/DateTimeImmutable/',
                        'message' => 'Use DateTimeImmutable.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'refaktoryzacja',
            'title' => 'Refactoring and clean code',
            'summary' => 'Turn nesting into guard clauses and names with intent.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Simplify nested conditions',
                'Normalize input data in one place',
                'Write code that is easy to test',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Refactoring is changing the structure of code without changing the behavior. Instead of five levels of <code>if </code>, use early returns. Instead of repeating the validation, isolate it. Instead of names like <code>$d </code>, <code>$x2 </code> — name the intent. We read code much more often than we write it.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Guard clauses',
                    'code' => '<?php

function normalizujImie(string $imie): string
{
    $imie = trim($imie);

    if ($imie === \'\') {
        throw new InvalidArgumentException(\'Imię jest wymagane.\');
    }

    $imie = preg_replace(\'/\\s+/u\', \' \', $imie);

    return mb_convert_case($imie, MB_CASE_TITLE, \'UTF-8\');
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'A good function has one responsibility and a predictable contract. If a function filters, normalizes, and sorts, its test must check three things at once. Sometimes this is acceptable, but smaller supporting functions may be worth considering. However, don\'t force code division — the boundaries should be based on responsibility, not the number of lines.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Rule of 3 reps',
                    'html' => 'If the same fragment appears a third time, it is probably worth extracting. Two occurrences may be a coincidence. Abstraction introduced too early can be worse than duplication.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Refactor people list normalization.',
                'instructions' => '<p>Write the function <code>normalizujOsoby(array $osoby): array </code>.</p><ul><li>Take only people with <code>aktywny === true </code>.</li><li>Name and surname: trim, single spaces, Title Case format (e.g. <code>jan </code> → <code>Jan </code>, <code>KOWALSKI </code> → <code>Kowalski </code>).</li><li>E-mail: trim and lowercase; skip invalid addresses.</li><li>Return a list of <code>["imie", "nazwisko", "email"]</code> sorted by last name, then first name.</li><li>For an empty list, return <code>[]</code>.</li></ul>',
                'filename' => 'refaktor.php',
                'starterCode' => '<?php

declare(strict_types=1);

function normalizujOsoby(array $osoby): array
{
    $wynik = [];

    foreach ($osoby as $osoba) {
        if ($osoba[\'aktywny\'] ?? false) {
            if (filter_var($osoba[\'email\'] ?? \'\', FILTER_VALIDATE_EMAIL)) {
                $wynik[] = [
                    \'imie\' => $osoba[\'imie\'] ?? \'\',
                    \'nazwisko\' => $osoba[\'nazwisko\'] ?? \'\',
                    \'email\' => $osoba[\'email\'] ?? \'\',
                ];
            }
        }
    }

    return $wynik;
}
',
                'hints' => [
                    'Use <code>preg_replace("/\\s+/u", " ", trim($tekst))</code> and then <code>mb_convert_case(..., MB_CASE_TITLE, "UTF-8")</code>.',
                    'For sorting: <code>usort($wynik, fn ($a, $b) =&gt; [$a["nazwisko"], $a["imie"]] &lt;=&gt; [$b["nazwisko"], $b["imie"]]); </code>',
                ],
                'solution' => '<?php

declare(strict_types=1);

function normalizujOsoby(array $osoby): array
{
    $wynik = [];

    foreach ($osoby as $osoba) {
        if (!is_array($osoba) || ($osoba[\'aktywny\'] ?? false) !== true) {
            continue;
        }

        $imie = mb_convert_case(
            preg_replace(\'/\\s+/u\', \' \', trim((string) ($osoba[\'imie\'] ?? \'\'))),
            MB_CASE_TITLE,
            \'UTF-8\'
        );
        $nazwisko = mb_convert_case(
            preg_replace(\'/\\s+/u\', \' \', trim((string) ($osoba[\'nazwisko\'] ?? \'\'))),
            MB_CASE_TITLE,
            \'UTF-8\'
        );
        $email = mb_strtolower(trim((string) ($osoba[\'email\'] ?? \'\')), \'UTF-8\');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            continue;
        }

        $wynik[] = [
            \'imie\' => $imie,
            \'nazwisko\' => $nazwisko,
            \'email\' => $email,
        ];
    }

    usort(
        $wynik,
        static fn (array $a, array $b): int => [$a[\'nazwisko\'], $a[\'imie\']] <=> [$b[\'nazwisko\'], $b[\'imie\']]
    );

    return $wynik;
}',
                'tests' => [
                    [
                        'name' => 'Normalizes and sorts people',
                        'mode' => 'call',
                        'expr' => 'normalizujOsoby([["imie" => "  jan ", "nazwisko" => "KOWALSKI", "email" => "JAN@Example.COM", "aktywny" => true], ["imie" => "Ewa", "nazwisko" => "Adamska", "email" => "ewa@example.com", "aktywny" => true]])',
                        'expect' => [
                            [
                                'imie' => 'Ewa',
                                'nazwisko' => 'Adamska',
                                'email' => 'ewa@example.com',
                            ],
                            [
                                'imie' => 'Jan',
                                'nazwisko' => 'Kowalski',
                                'email' => 'jan@example.com',
                            ],
                        ],
                    ],
                    [
                        'name' => 'Skips inactive people',
                        'mode' => 'call',
                        'expr' => 'normalizujOsoby([["imie" => "Ala", "nazwisko" => "Nowak", "email" => "ala@example.com", "aktywny" => false]])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Suppresses invalid email addresses',
                        'mode' => 'call',
                        'expr' => 'normalizujOsoby([["imie" => "Ala", "nazwisko" => "Nowak", "email" => "zly", "aktywny" => true]])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Empty list',
                        'mode' => 'call',
                        'expr' => 'normalizujOsoby([])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Uses strict_types and mb_convert_case',
                        'mode' => 'source',
                        'pattern' => '/declare\\(strict_types=1\\);[\\s\\S]*mb_convert_case\\s*\\(/',
                        'message' => 'Keep declare(strict_types=1) and use mb_convert_case.',
                    ],
                ],
            ],
        ],
    ],
];
