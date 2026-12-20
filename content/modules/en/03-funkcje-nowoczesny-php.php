<?php

declare(strict_types=1);

return [
    'id' => 'funkcje-nowoczesny-php',
    'title' => 'Features and modern PHP',
    'subtitle' => 'Closures, generators, PHP 8.4',
    'description' => 'Take it to the next level: higher order functions, references, named arguments, generators and the latest language APIs.',
    'outcome' => 'You\'ll write flexible, modern code instead of duplicating loops and arrays.',
    'level' => 'Intermediate',
    'color' => '#f472b6',
    'icon' => 'function',
    'lessons' => [
        [
            'id' => 'domkniecia',
            'title' => 'Closures and arrow functions',
            'summary' => 'The closed state in a function, use and the first class of the function.',
            'minutes' => 18,
            'xp' => 35,
            'objectives' => [
                'Create anonymous functions and closures',
                'Capture variables by use and by reference',
                'Use arrow functions and first-class callable',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'An anonymous function (closure) is an unnamed function that can be assigned to a variable, passed as an argument, or returned from another function. Closures are the basis of functional programming and flexible APIs.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Closure with state',
                    'code' => '<?php

function stworzLicznik(int $start = 0): Closure
{
    $wartosc = $start;

    return function () use (&$wartosc): int {
        return $wartosc++;
    };
}

$licznik = stworzLicznik(10);
echo $licznik(); // 10
echo $licznik(); // 11',
                ],
                [
                    'type' => 'p',
                    'html' => 'The word <code>use </code> moves a variable from the surrounding scope into the closure. The default is a copy. <code>&amp;$wartosc </code> passes a reference so that the closure can modify the original and remember the state between calls.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Arrow functions',
                    'code' => '<?php

$ceny = [100, 50, 20];
$podatki = array_map(fn (float $cena): float => $cena * 0.23, $ceny);

$dodaj = fn (int $a, int $b): int => $a + $b;

// first-class callable syntax (PHP 8.1)
$dlugosc = strlen(...);
echo $dlugosc(\'PHP\');',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'When is closure and when is it method?',
                    'html' => 'Closure is great for short pass-through logic. If the logic has a name, is tested separately, or has multiple clients, make it a method or function. Legibility wins over fashion.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a counter factory with state memory.',
                'instructions' => '<p>Write the function <code>stworzLicznik(int $start = 0, int $krok = 1): Closure </code>. The returned closure returns the current value on each call and then increments it by <code>$krok </code>.</p><ul><li><code>$c = stworzLicznik(10, 2); </code> → <code>$c()</code> gives 10, subsequent calls 12, 14.</li><li>The two counters must have an independent state.</li><li>Use <code>use (&amp;$wartosc)</code>.</li></ul>',
                'filename' => 'licznik.php',
                'starterCode' => '<?php

declare(strict_types=1);

function stworzLicznik(int $start = 0, int $krok = 1): Closure
{
    $wartosc = $start;

    return function () use ($wartosc, $krok): int {
        return $wartosc;
    };
}
',
                'hints' => [
                    'Return the value first and then increment it — unless you want to start with <code>$start + $krok </code>.',
                    'Capture <code>$wartosc </code> by reference: <code>use (&amp;$wartosc, $krok)</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function stworzLicznik(int $start = 0, int $krok = 1): Closure
{
    $wartosc = $start;

    return function () use (&$wartosc, $krok): int {
        $wynik = $wartosc;
        $wartosc += $krok;
        return $wynik;
    };
}',
                'tests' => [
                    [
                        'name' => 'Counts from 10 in steps of 2',
                        'mode' => 'call',
                        'expr' => '(function (): array { $c = stworzLicznik(10, 2); return [$c(), $c(), $c()]; })()',
                        'expect' => [
                            10,
                            12,
                            14,
                        ],
                    ],
                    [
                        'name' => 'By default it starts from 0',
                        'mode' => 'call',
                        'expr' => '(function (): array { $c = stworzLicznik(); return [$c(), $c(), $c()]; })()',
                        'expect' => [
                            0,
                            1,
                            2,
                        ],
                    ],
                    [
                        'name' => 'The counters are independent',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = stworzLicznik(); $b = stworzLicznik(5); return [$a(), $b(), $a()]; })()',
                        'expect' => [
                            0,
                            5,
                            1,
                        ],
                    ],
                    [
                        'name' => 'Uses use by reference',
                        'mode' => 'source',
                        'pattern' => '/use\\s*\\(\\s*&\\$/',
                        'message' => 'Capture state by reference: use (&$value).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'argumenty',
            'title' => 'Arguments and named arguments',
            'summary' => 'Default values, named arguments and a readable API.',
            'minutes' => 18,
            'xp' => 35,
            'objectives' => [
                'Design functions with default values',
                'Call functions with named arguments',
                'Format monetary values in a controlled manner',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP allows you to assign default values to parameters. Since PHP 8.0 you can also call functions with argument names: <code>formatujCene(kwota: 10, waluta: "EUR")</code>. This makes the call more readable and the order of the arguments less important.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Named arguments',
                    'code' => '<?php

function wyslij(string $do, string $temat = \'Bez tematu\', bool $pilne = false): void
{
    // ...
}

wyslij(\'ala@example.com\', pilne: true);
wyslij(do: \'ola@example.com\', temat: \'Faktura\');',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Names are part of the API',
                    'html' => 'Renaming a parameter may break calls to named arguments on clients. Treat public function parameter names as part of the contract. In libraries, change them carefully, preferably by deprecation.',
                ],
                [
                    'type' => 'p',
                    'html' => 'For money formatting, use <code>number_format()</code> with explicit separators. The default settings depend on the locale in some functions, so in financial applications it is better to be explicit. Also remember that monetary amounts are often stored in the smallest units (pennies) as whole numbers to avoid rounding errors.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'number_format',
                    'code' => '<?php

echo number_format(1234.5, 2, \',\', \' \'); // 1 234,50
echo number_format(12.5, 0, \',\', \'\');    // 13',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a price formatter with default values.',
                'instructions' => '<p>Implement <code>formatujCene(float $kwota, string $waluta = "PLN", int $miejsca = 2, bool $separator = true): string </code>.</p><ul><li>The decimal separator is a comma.</li><li>The thousands separator is a space when <code>$separator </code> is <code>true </code>; otherwise, no separator.</li><li>Add a space and currency code at the end.</li><li><code>formatujCene(1234.5)</code> → <code>1 234,50 PLN </code></li><li><code>formatujCene(kwota: 12.5, miejsca: 0)</code> → <code>13 PLN </code></li></ul>',
                'filename' => 'ceny.php',
                'starterCode' => '<?php

declare(strict_types=1);

function formatujCene(
    float $kwota,
    string $waluta = \'PLN\',
    int $miejsca = 2,
    bool $separator = true
): string {
    // number_format + currency
}
',
                'hints' => [
                    'The <code>number_format($kwota, $miejsca, \',\', $separator ? \' \' : \'\')</code> signature does most of the work.',
                    'Remember to leave a space between the amount and currency.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function formatujCene(
    float $kwota,
    string $waluta = \'PLN\',
    int $miejsca = 2,
    bool $separator = true
): string {
    $sformatowana = number_format($kwota, $miejsca, \',\', $separator ? \' \' : \'\');

    return $sformatowana . \' \' . $waluta;
}',
                'tests' => [
                    [
                        'name' => 'Default PLN',
                        'mode' => 'call',
                        'expr' => 'formatujCene(1234.5)',
                        'expect' => '1 234,50 PLN',
                    ],
                    [
                        'name' => 'Named arguments without decimal places',
                        'mode' => 'call',
                        'expr' => 'formatujCene(kwota: 12.5, miejsca: 0)',
                        'expect' => '13 PLN',
                    ],
                    [
                        'name' => 'Different currency and no thousands separator',
                        'mode' => 'call',
                        'expr' => 'formatujCene(1234.5, waluta: "EUR", separator: false)',
                        'expect' => '1234,50 EUR',
                    ],
                    [
                        'name' => 'Zero',
                        'mode' => 'call',
                        'expr' => 'formatujCene(0, "USD")',
                        'expect' => '0,00 USD',
                    ],
                ],
            ],
        ],
        [
            'id' => 'referencje',
            'title' => 'Scope, references and copying',
            'summary' => 'When does PHP copy data and when does it pass a reference?',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Understand copy-on-write and passing by value',
                'Consciously use parameters by reference',
                'Avoid the pitfalls of foreach with reference',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP passes arguments by value. The array is not copied immediately — copy-on-write applies: as long as no one modifies it, both variables can point to the same data. Only when saving is a copy created. Therefore, changing an array in a function does not affect the original unless the parameter is a reference.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Value vs reference',
                    'code' => '<?php

function dodajDoKopii(array $dane): void
{
    $dane[] = \'nowy\';
}

function dodajDoOryginalu(array &$dane): void
{
    $dane[] = \'nowy\';
}

$lista = [\'stary\'];
dodajDoKopii($lista);        // no effect
dodajDoOryginalu($lista);    // [\'old\', \'new\']',
                ],
                [
                    'type' => 'p',
                    'html' => 'Objects behave differently: a variable stores an object ID, so passing an object by value still allows you to modify its properties. A reference on an object is only needed when you want to replace the entire object in the caller\'s variable.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Foreach trap (&$x)',
                    'html' => 'After the <code>foreach ($tablica as &amp;$element)</code> loop, the <code>$element </code> variable still points to the last element. Another loop may overwrite it. Always call <code>unset($element)</code> after iterating through the reference.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Safe change in place',
                    'code' => '<?php

function podwoj(array &$liczby): void
{
    foreach ($liczby as &$liczba) {
        $liczba *= 2;
    }
    unset($liczba);
}',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write functions that actually change arguments.',
                'instructions' => '<p>Implement two functions:</p><ul><li><code>zamien(mixed &amp;$a, mixed &amp;$b): void </code> — swaps values,</li><li><code>inkrementujWszystkie(array &amp;$liczby): void </code> — increments each number by 1, modifying the original array.</li></ul><p>Functions do not return values. The test will check the state of the variables after calling.</p>',
                'filename' => 'referencje.php',
                'starterCode' => '<?php

declare(strict_types=1);

function zamien(mixed &$a, mixed &$b): void
{
    // ...
}

function inkrementujWszystkie(array &$liczby): void
{
    // ...
}
',
                'hints' => [
                    'Use a temporary variable for replacement.',
                    'In the second function you can iterate by reference, but remember <code>unset()</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function zamien(mixed &$a, mixed &$b): void
{
    $tymczasowa = $a;
    $a = $b;
    $b = $tymczasowa;
}

function inkrementujWszystkie(array &$liczby): void
{
    foreach ($liczby as &$liczba) {
        $liczba++;
    }
    unset($liczba);
}',
                'tests' => [
                    [
                        'name' => 'Swaps texts',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = "A"; $b = "B"; zamien($a, $b); return [$a, $b]; })()',
                        'expect' => [
                            'B',
                            'A',
                        ],
                    ],
                    [
                        'name' => 'Converts numbers',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = 1; $b = 2; zamien($a, $b); return [$a, $b]; })()',
                        'expect' => [
                            2,
                            1,
                        ],
                    ],
                    [
                        'name' => 'Increments the original array',
                        'mode' => 'call',
                        'expr' => '(function (): array { $x = [1, 2, 3]; inkrementujWszystkie($x); return $x; })()',
                        'expect' => [
                            2,
                            3,
                            4,
                        ],
                    ],
                    [
                        'name' => 'An empty array remains empty',
                        'mode' => 'call',
                        'expr' => '(function (): array { $x = []; inkrementujWszystkie($x); return $x; })()',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Parameters are passed by reference',
                        'mode' => 'source',
                        'pattern' => '/function\\s+\\w+\\s*\\([^)]*&\\$/s',
                        'message' => 'Use parameters by reference (&$a, &$b).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'generatory',
            'title' => 'Generators and lazy processing',
            'summary' => 'yield, memory saving and data streams.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Create generators with yield',
                'Process data without loading the entire collection into memory',
                'Handle iteration direction and step',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A generator is a function that, instead of returning an entire array, produces values one at a time. It uses <code>yield </code> and maintains its state between reads. This allows you to process huge files or data streams with constant memory consumption.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Number generator',
                    'code' => '<?php

function liczby(int $od, int $do): Generator
{
    for ($i = $od; $i <= $do; $i++) {
        yield $i;
    }
}

foreach (liczby(1, 1_000_000) as $liczba) {
    if ($liczba > 3) {
        break;
    }
    echo $liczba;
}

$tablica = iterator_to_array(liczby(1, 3)); // [1, 2, 3]',
                ],
                [
                    'type' => 'p',
                    'html' => 'The generator does not execute the entire body at once. The code for the first <code>yield </code> is run the first time it is read, and subsequent fragments only on the next reads. This is an ideal solution for streams, pagination and pipelines where we do not want to materialize the entire collection.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Do not iterate the generator twice',
                    'html' => 'The generator is disposable. Once you get to the end, you can\'t rewind it. If you need multiple access, return the array or create a new generator. <code>iterator_to_array()</code> materializes the result and consumes memory proportional to the number of elements.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a range generator with a positive or negative step.',
                'instructions' => '<p>Implement <code>zakres(int $start, int $koniec, int $krok = 1): Generator </code>.</p><ul><li>For a positive step, return numbers from <code>$start </code> up to and including <code>$koniec </code>.</li><li>For a negative step, iterate down.</li><li>If the direction is inconsistent with the range, do not return nothing.</li><li>For <code>$krok === 0 </code> throw <code>InvalidArgumentException </code>.</li><li>Use <code>yield </code>.</li></ul>',
                'filename' => 'zakres.php',
                'starterCode' => '<?php

declare(strict_types=1);

function zakres(int $start, int $koniec, int $krok = 1): Generator
{
    if ($krok === 0) {
        throw new InvalidArgumentException(\'Krok nie może być zerem.\');
    }

    // yield ...
}
',
                'hints' => [
                    'Separate the case of <code>$krok &gt; 0 </code> and <code>$krok &lt; 0 </code>.',
                    'The loop condition for a positive step is <code>$i &lt;= $koniec </code> and for a negative step is <code>$i &gt;= $koniec </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function zakres(int $start, int $koniec, int $krok = 1): Generator
{
    if ($krok === 0) {
        throw new InvalidArgumentException(\'Krok nie może być zerem.\');
    }

    if ($krok > 0) {
        for ($i = $start; $i <= $koniec; $i += $krok) {
            yield $i;
        }
        return;
    }

    for ($i = $start; $i >= $koniec; $i += $krok) {
        yield $i;
    }
}',
                'tests' => [
                    [
                        'name' => 'Increasing range',
                        'mode' => 'call',
                        'expr' => 'iterator_to_array(zakres(1, 5))',
                        'expect' => [
                            1,
                            2,
                            3,
                            4,
                            5,
                        ],
                    ],
                    [
                        'name' => 'Step 2',
                        'mode' => 'call',
                        'expr' => 'iterator_to_array(zakres(1, 5, 2))',
                        'expect' => [
                            1,
                            3,
                            5,
                        ],
                    ],
                    [
                        'name' => 'Negative step',
                        'mode' => 'call',
                        'expr' => 'iterator_to_array(zakres(5, 1, -2))',
                        'expect' => [
                            5,
                            3,
                            1,
                        ],
                    ],
                    [
                        'name' => 'Incompatible direction',
                        'mode' => 'call',
                        'expr' => 'iterator_to_array(zakres(5, 1))',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Step zero throws an exception',
                        'mode' => 'call',
                        'expr' => 'iterator_to_array(zakres(1, 5, 0))',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Uses yield',
                        'mode' => 'source',
                        'pattern' => '/\\byield\\b/',
                        'message' => 'Build a generator using yield.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'php84',
            'title' => 'PHP 8.4 in practice',
            'summary' => 'New array functions, json_validate and modern API.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Use array_find, array_any and array_all',
                'Validate JSON without decoding via json_validate',
                'Write code compatible with the latest PHP',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP 8.4 brings convenient features that previously required their own loops. <code>array_find()</code> returns the first value that matches the predicate (or <code>null </code>), <code>array_any()</code> checks if at least one element matches, and <code>array_all()</code> checks if all of them match. <code>json_validate()</code> allows you to validate JSON without creating an array.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'New features in PHP 8.4',
                    'code' => '<?php

$liczby = [1, 3, 4, 7];

$pierwszaParzysta = array_find($liczby, fn (int $n): bool => $n % 2 === 0); // 4
$czyJestDuza = array_any($liczby, fn (int $n): bool => $n > 6);             // true
$wszystkieDodatnie = array_all($liczby, fn (int $n): bool => $n > 0);       // true

if (json_validate(\'{"ok":true}\')) {
    $dane = json_decode(\'{"ok":true}\', true);
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'PHP 8.4 also introduces <em>property hooks </em> (logic for reading and writing properties), asymmetric visibility (<code>public private(set)</code>) and shorter creation of objects without brackets in strings. These mechanisms are worth knowing, but you don\'t have to abuse them — older, simpler designs are often more readable.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Asymmetric Visibility (PHP 8.4)',
                    'code' => '<?php

class Portfel
{
    public private(set) int $saldo = 0;

    public function wplac(int $kwota): void
    {
        $this->saldo += $kwota;
    }
}

$portfel = new Portfel();
$portfel->wplac(100);
echo $portfel->saldo; // 100
// $wallet->balance = 999; // error: writing only inside the class',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Check the environment version',
                    'html' => 'New features only work on the appropriate PHP version. In libraries, declare the requirement in <code>composer.json </code> (<code>"php": ">=8.4"</code>), and in the application, make sure that the server and CI are using the same version. Otherwise, the code works locally and breaks down in production.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Validate participants via json_validate and array_find.',
                'instructions' => '<p>Write a function <code>sprawdzUczestnikow(string $json): array </code> that returns:</p><ul><li><code>["json" =&gt; false, "blad" =&gt; "Nieprawidłowy JSON"]</code> for bad JSON,</li><li><code>["json" =&gt; true, "blad" =&gt; null]</code> when all email addresses are valid,</li><li><code>["json" =&gt; true, "blad" =&gt; "Ola"]</code> when the first bad record has <code>name </code> equals <code>Ola </code>.</li></ul><p>The input is an array of objects with the fields <code>name </code> and <code>email </code>. Use <code>json_validate()</code> and <code>array_find()</code>.</p>',
                'filename' => 'php84.php',
                'starterCode' => '<?php

declare(strict_types=1);

function sprawdzUczestnikow(string $json): array
{
    // 1. json_validate
    // 2. json_decode
    // 3. array_find + filter_var
}
',
                'hints' => [
                    '<code>json_validate($json)</code> returns bool and does not create an array.',
                    'Predicate: <code>!filter_var($u["email"] ?? "", FILTER_VALIDATE_EMAIL)</code>.',
                    'Once the record is found, return <code>$rekord["name"] ?? "Nieznany"</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function sprawdzUczestnikow(string $json): array
{
    if (!json_validate($json)) {
        return [\'json\' => false, \'blad\' => \'Nieprawidłowy JSON\'];
    }

    $dane = json_decode($json, true);
    if (!is_array($dane)) {
        return [\'json\' => false, \'blad\' => \'Nieprawidłowy JSON\'];
    }

    $blad = array_find(
        $dane,
        static fn (mixed $uczestnik): bool => !is_array($uczestnik)
            || !filter_var($uczestnik[\'email\'] ?? \'\', FILTER_VALIDATE_EMAIL)
    );

    return [
        \'json\' => true,
        \'blad\' => $blad === null ? null : (string) ($blad[\'name\'] ?? \'Nieznany\'),
    ];
}',
                'tests' => [
                    [
                        'name' => 'All addresses are correct',
                        'mode' => 'call',
                        'expr' => 'sprawdzUczestnikow(\'[{"name":"Ala","email":"ala@example.com"},{"name":"Ola","email":"ola@example.com"}]\')',
                        'expect' => [
                            'json' => true,
                            'blad' => null,
                        ],
                    ],
                    [
                        'name' => 'Returns the first invalid participant',
                        'mode' => 'call',
                        'expr' => 'sprawdzUczestnikow(\'[{"name":"Ala","email":"ala@example.com"},{"name":"Ola","email":"zly"}]\')',
                        'expect' => [
                            'json' => true,
                            'blad' => 'Ola',
                        ],
                    ],
                    [
                        'name' => 'Detects invalid JSON',
                        'mode' => 'call',
                        'expr' => 'sprawdzUczestnikow(\'{"name":\')',
                        'expect' => [
                            'json' => false,
                            'blad' => 'Nieprawidłowy JSON',
                        ],
                    ],
                    [
                        'name' => 'An empty array is valid',
                        'mode' => 'call',
                        'expr' => 'sprawdzUczestnikow(\'[]\')',
                        'expect' => [
                            'json' => true,
                            'blad' => null,
                        ],
                    ],
                    [
                        'name' => 'Uses json_validate and array_find',
                        'mode' => 'source',
                        'pattern' => '/json_validate\\s*\\([\\s\\S]*array_find\\s*\\(/',
                        'message' => 'Use json_validate and array_find in the solution.',
                    ],
                ],
            ],
        ],
    ],
];
