<?php

declare(strict_types=1);

return [
    'id' => 'tekst-kolekcje',
    'title' => 'Text and collections',
    'subtitle' => 'Strings, arrays and data',
    'description' => 'Learn to manipulate text and data sets: from interpolation and Unicode to array functions and JSON.',
    'outcome' => 'You will freely process lists, maps and data from the API.',
    'level' => 'Beginner',
    'color' => '#22d3ee',
    'icon' => 'layers',
    'lessons' => [
        [
            'id' => 'stringi',
            'title' => 'Strings and Unicode',
            'summary' => 'Interpolation, heredoc, mb_* functions and safe text gluing.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Concatenate text and interpolate variables in strings',
                'Use heredoc and nowdoc for multi-line content',
                'Work with Polish characters via mb_*',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'You can write text in PHP in apostrophes or quotation marks. Apostrophes do not interpolate variables — they take the content literally (except <code>\\\'</code> and <code>\\\\</code>). Quotes substitute variables and support sequences such as <code>\\n </code> and <code>\\t </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Interpolation',
                    'code' => '<?php

$imie = \'Ala\';
$wiek = 30;

echo "Cześć, $imie!";          // Hello, Ala!
echo \'Cześć, $imie!\';          // Hello, $name!
echo "Cześć, {$imie}ka!";      // Hello, Alaka! — Braces separate the name
echo "Wiek: {$wiek} lat.";',
                ],
                [
                    'type' => 'p',
                    'html' => 'For longer blocks, use <code>heredoc </code> (interpolates variables) or <code>nowdoc </code> (does not interpolate). Both retain indentations and new lines, which is more convenient than gluing many strings together.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Heredoc and nowdoc',
                    'code' => '<?php

$imie = \'Ala\';

$html = <<<HTML
    <h1>Witaj, $imie</h1>
HTML;

$szablon = <<<\'TXT\'
    Tutaj $imie pozostanie tekstem.
TXT;',
                ],
                [
                    'type' => 'p',
                    'html' => 'Polish characters are multi-byte characters. <code>strlen()</code> counts bytes (e.g. "ż" is two bytes in UTF-8), and <code>mb_strlen()</code> counts characters. Use <code>mb_substr()</code> for cutting, <code>mb_strtoupper()</code> and <code>mb_strtolower()</code> for resizing, and <code>mb_convert_case()</code> for conversion.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Escaping is not validation',
                    'html' => 'The <code>htmlspecialchars()</code> function converts special characters to entities and protects against XSS when outputting data in HTML. It does not replace input validation — they are two different layers.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build initials that are resistant to Polish characters and spaces.',
                'instructions' => '<p>Write a function <code>inicjaly(string $imie, string $nazwisko): string </code> that returns two uppercase letters — the first character of the first name and the first character of the last name.</p><ul><li>Trim the spaces from the beginning and end of both values.</li><li>Don\'t trim by bytes — use the function <code>mb_*</code>.</li><li><code>inicjaly(" jan ", " Kowalski ")</code> → <code>JK </code></li><li><code>inicjaly("Łukasz", "żółć")</code> → <code>ŁŻ</code></li></ul>',
                'filename' => 'stringi.php',
                'starterCode' => '<?php

declare(strict_types=1);

function inicjaly(string $imie, string $nazwisko): string
{
    // Remember trim and mb_*
}
',
                'hints' => [
                    'Use <code>trim()</code> before cutting the first letter.',
                    'Combine <code>mb_substr($imie, 0, 1)</code> with the surname equivalent and pass the result through <code>mb_strtoupper()</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function inicjaly(string $imie, string $nazwisko): string
{
    $imie = trim($imie);
    $nazwisko = trim($nazwisko);

    return mb_strtoupper(
        mb_substr($imie, 0, 1) . mb_substr($nazwisko, 0, 1)
    );
}',
                'tests' => [
                    [
                        'name' => 'Regular name and surname',
                        'mode' => 'call',
                        'expr' => 'inicjaly("jan", "kowalski")',
                        'expect' => 'JK',
                    ],
                    [
                        'name' => 'Polish characters',
                        'mode' => 'call',
                        'expr' => 'inicjaly("Łukasz", "żółć")',
                        'expect' => 'ŁŻ',
                    ],
                    [
                        'name' => 'Spaces around the value',
                        'mode' => 'call',
                        'expr' => 'inicjaly("  anna ", " nowak  ")',
                        'expect' => 'AN',
                    ],
                    [
                        'name' => 'Uses the mb_* function',
                        'mode' => 'source',
                        'pattern' => '/mb_strtoupper\\s*\\(/',
                        'message' => 'Use mb_strtoupper to resize.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'tablice-indeksowane',
            'title' => 'Indexed arrays',
            'summary' => 'Adding, deleting, organizing and working with lists.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Create lists and refer to items',
                'Add elements via [] and array_push',
                'Maintain the order and number the result',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'An array in PHP is an ordered map of keys and values. In an indexed array, the keys are integers. You don\'t have to provide them: <code>$lista[] = $wartosc </code> adds an element at the end with another free index.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Basic list operations',
                    'code' => '<?php

$owoce = [\'jabłko\', \'gruszka\'];
$owoce[] = \'śliwka\';                 // [0 => apple, 1 => pear, 2 => plum]
array_push($owoce, \'banan\');         // same as []

echo count($owoce);                  // 4

unset($owoce[1]);                    // removes the pear, but leaves a gap in the keys
$owoce = array_values($owoce);        // sorts the keys: 0, 1, 2

$pierwszy = $owoce[0] ?? null;',
                ],
                [
                    'type' => 'p',
                    'html' => 'After <code>unset()</code> the array is not re-indexed. <code>array_values()</code> creates a new list with keys from scratch. Also be careful with <code>array_unique()</code> — it retains the original keys, so it is usually combined with <code>array_values()</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Keys are not the same as position',
                    'html' => 'If you remove an element from an array, <code>$tablica[2]</code> may not exist even though the array has three elements. Use <code>foreach </code> for iteration and <code>array_values()</code> for numbering.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Remove duplicates, keeping the order of the first occurrence.',
                'instructions' => '<p>Write a function <code>unikalne(array $wartosci): array </code> that returns a new list without repetitions.</p><ul><li>Keep the order of the first occurrence.</li><li>The result should have keys <code>0, 1, 2, ... </code>.</li><li>Compare strictly so that <code>1 </code> and <code>"1"</code> remained different values.</li></ul><p>Example: <code>["a", "b", "a"]</code> → <code>["a", "b"]</code>.</p>',
                'filename' => 'tablice.php',
                'starterCode' => '<?php

declare(strict_types=1);

function unikalne(array $wartosci): array
{
    $wynik = [];

    // Only add values that do not already exist

    return $wynik;
}
',
                'hints' => [
                    'To check attendance, use <code>in_array($wartosc, $wynik, true)</code>.',
                    'The third argument of <code>true </code> enables strict comparison.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function unikalne(array $wartosci): array
{
    $wynik = [];

    foreach ($wartosci as $wartosc) {
        if (!in_array($wartosc, $wynik, true)) {
            $wynik[] = $wartosc;
        }
    }

    return $wynik;
}',
                'tests' => [
                    [
                        'name' => 'Removes repeated numbers',
                        'mode' => 'call',
                        'expr' => 'unikalne([1, 2, 2, 3, 1])',
                        'expect' => [
                            1,
                            2,
                            3,
                        ],
                    ],
                    [
                        'name' => 'Removes repeated texts',
                        'mode' => 'call',
                        'expr' => 'unikalne(["a", "b", "a", "c", "b"])',
                        'expect' => [
                            'a',
                            'b',
                            'c',
                        ],
                    ],
                    [
                        'name' => 'Empty board',
                        'mode' => 'call',
                        'expr' => 'unikalne([])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Distinguishes between 1 and "1"',
                        'mode' => 'call',
                        'expr' => 'unikalne([1, "1", 1, "1"])',
                        'expect' => [
                            1,
                            '1',
                        ],
                    ],
                ],
            ],
        ],
        [
            'id' => 'tablice-asocjacyjne',
            'title' => 'Associative arrays',
            'summary' => 'Maps, grouping and secure key access.',
            'minutes' => 18,
            'xp' => 30,
            'objectives' => [
                'Build and iterate key → value maps',
                'Group data by category',
                'Securely check for the existence of a key',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'An associative array uses text (or mixed) keys. This is a natural map: <code>["pl" =&gt; "Polska", "de" =&gt; "Niemcy"]</code>. There is no separate "dictionary object" type in PHP — associative arrays are the primary tool for storing records and configurations.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Access to keys',
                    'code' => '<?php

$uczen = [
    \'imie\' => \'Ala\',
    \'oceny\' => [5, 4, 5],
];

echo $uczen[\'imie\'];
echo $uczen[\'oceny\'][1]; // 4

$kraj = $uczen[\'kraj\'] ?? \'nieznany\';
$czyJestTelefon = array_key_exists(\'telefon\', $uczen); // false
$czyNiepusty = isset($uczen[\'email\']); // false',
                ],
                [
                    'type' => 'p',
                    'html' => 'Difference between <code>isset()</code> and <code>array_key_exists()</code>: <code>isset()</code> returns <code>false </code> also when the key exists but has the value <code>null </code>. <code>array_key_exists()</code> checks the mere existence of the key. For default values, <code>?? </code> is usually sufficient.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Grouping in practice',
                    'code' => '<?php

$produkty = [
    [\'nazwa\' => \'PHP\', \'kategoria\' => \'ksiazka\'],
    [\'nazwa\' => \'SQL\', \'kategoria\' => \'ksiazka\'],
    [\'nazwa\' => \'Lampka\', \'kategoria\' => \'dom\'],
];

$grupy = [];
foreach ($produkty as $produkt) {
    $grupy[$produkt[\'kategoria\']][] = $produkt[\'nazwa\'];
}

// [\'book\' => [\'PHP\', \'SQL\'], \'house\' => [\'Lamp\']]',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Do not assume the existence of a key',
                    'html' => 'Data from forms and APIs is unpredictable. Use <code>?? </code> or validate the structure, rather than referencing <code>$dane["email"]</code> without checking. In PHP 8, the missing key is warning, not silent <code>null </code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Group products by category.',
                'instructions' => '<p>Write the function <code>grupujPoKategorii(array $produkty): array </code>. Each product is an array with the keys <code>nazwa </code> and <code>kategoria </code>.</p><ul><li>Return a map: category name → list of product names.</li><li>Skip records without required keys.</li><li>Keep the order of products within a category.</li><li>For an empty list, return an empty array.</li></ul>',
                'filename' => 'kategorie.php',
                'starterCode' => '<?php

declare(strict_types=1);

function grupujPoKategorii(array $produkty): array
{
    $grupy = [];

    // Iterate and build the map

    return $grupy;
}
',
                'hints' => [
                    'You can create a new category using <code>$grupy[$kategoria] ??= []; </code>.',
                    'Add to list via <code>$grupy[$kategoria][] = $nazwa; </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function grupujPoKategorii(array $produkty): array
{
    $grupy = [];

    foreach ($produkty as $produkt) {
        if (!isset($produkt[\'nazwa\'], $produkt[\'kategoria\'])) {
            continue;
        }

        $kategoria = (string) $produkt[\'kategoria\'];
        $grupy[$kategoria] ??= [];
        $grupy[$kategoria][] = (string) $produkt[\'nazwa\'];
    }

    return $grupy;
}',
                'tests' => [
                    [
                        'name' => 'Groups two categories',
                        'mode' => 'call',
                        'expr' => 'grupujPoKategorii([["nazwa" => "PHP", "kategoria" => "ksiazka"], ["nazwa" => "Lampka", "kategoria" => "dom"], ["nazwa" => "SQL", "kategoria" => "ksiazka"]])',
                        'expect' => [
                            'ksiazka' => [
                                'PHP',
                                'SQL',
                            ],
                            'dom' => [
                                'Lampka',
                            ],
                        ],
                    ],
                    [
                        'name' => 'Skips incomplete records',
                        'mode' => 'call',
                        'expr' => 'grupujPoKategorii([["nazwa" => "PHP"], ["kategoria" => "dom"]])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Empty list',
                        'mode' => 'call',
                        'expr' => 'grupujPoKategorii([])',
                        'expect' => [],
                    ],
                    [
                        'name' => 'One category with many products',
                        'mode' => 'call',
                        'expr' => 'grupujPoKategorii([["nazwa" => "A", "kategoria" => "x"], ["nazwa" => "B", "kategoria" => "x"]])',
                        'expect' => [
                            'x' => [
                                'A',
                                'B',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        [
            'id' => 'funkcje-tablic',
            'title' => 'Array functions',
            'summary' => 'map, filter, reduce and sort data.',
            'minutes' => 20,
            'xp' => 35,
            'objectives' => [
                'Transform arrays without manual loops',
                'Filter data and aggregate values',
                'Select a function for operations on the collection',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP has a rich set of functions that operate on arrays. <code>array_map()</code> transforms each element, <code>array_filter()</code> leaves those matching the predicate, and <code>array_reduce()</code> reduces the entire collection to a single value. These three functions cover most of your daily operations.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'map / filter / reduce',
                    'code' => '<?php

$liczby = [1, 2, 3, 4, 5];

$podwojone = array_map(fn (int $n): int => $n * 2, $liczby);
$parzyste = array_filter($liczby, fn (int $n): bool => $n % 2 === 0);
$suma = array_reduce($liczby, fn (int $carry, int $n): int => $carry + $n, 0);',
                ],
                [
                    'type' => 'p',
                    'html' => '<code>array_filter()</code> preserves the original keys — if you need a list, use <code>array_values()</code>. <code>array_map()</code> stores keys and, in the case of multiple arrays, returns a list. Sorting is done using <code>sort()</code>, <code>usort()</code>, <code>ksort()</code> and <code>uasort()</code>; these functions modify the array, so a copy is often made on the input.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Order aggregation',
                    'code' => '<?php

$pozycje = [
    [\'cena\' => 10.0, \'ilosc\' => 2],
    [\'cena\' => 5.5, \'ilosc\' => 3],
];

$wartosc = array_reduce(
    $pozycje,
    fn (float $suma, array $p): float => $suma + $p[\'cena\'] * $p[\'ilosc\'],
    0.0
);',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Arrow functions are concise',
                    'html' => 'Since PHP 7.4 you can use <code>fn ($x) =&gt; $x * 2 </code>. Arrow functions automatically capture external variables by value, so they don\'t need <code>use </code>. For complex logic, a full anonymous function will be better.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate the order value and find the most expensive item.',
                'instructions' => '<p>Write the function <code>podsumowanieZamowienia(array $pozycje): array </code>. Each item has the keys <code>nazwa </code>, <code>cena </code> and <code>ilosc </code>.</p><p>Return an array with keys:</p><ul><li><code>pozycje </code> — number of items,</li><li><code>sztuki </code> — total number pieces,</li><li><code>wartosc </code> — sum of <code>cena * ilosc </code> rounded to 2 places,</li><li><code>najdrozsza </code> — name of the position with the highest value (first in case of a tie),</li><li><code>darmowa_dostawa </code> — <code>true </code> when the value is at least 200.</li></ul><p>For an empty list: number 0, value 0, <code>najdrozsza </code> = <code>null </code>, delivery = <code>false </code>. Use <code>array_reduce()</code>.</p>',
                'filename' => 'zamowienie.php',
                'starterCode' => '<?php

declare(strict_types=1);

function podsumowanieZamowienia(array $pozycje): array
{
    $wartosc = array_reduce(
        $pozycje,
        fn (float $suma, array $pozycja): float => $suma,
        0.0
    );

    return [
        \'pozycje\' => count($pozycje),
        \'sztuki\' => 0,
        \'wartosc\' => $wartosc,
        \'najdrozsza\' => null,
        \'darmowa_dostawa\' => false,
    ];
}
',
                'hints' => [
                    'In reduce add <code>$pozycja["cena"] * $pozycja["ilosc"]</code>.',
                    'You can find the most expensive item in the loop by comparing the values of <code>cena * ilosc </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function podsumowanieZamowienia(array $pozycje): array
{
    $wartosc = array_reduce(
        $pozycje,
        fn (float $suma, array $pozycja): float => $suma + ((float) $pozycja[\'cena\'] * (int) $pozycja[\'ilosc\']),
        0.0
    );

    $sztuki = 0;
    $najdrozsza = null;
    $najwyzsza = -1.0;

    foreach ($pozycje as $pozycja) {
        $ilosc = (int) $pozycja[\'ilosc\'];
        $pozycjaWartosc = (float) $pozycja[\'cena\'] * $ilosc;
        $sztuki += $ilosc;

        if ($pozycjaWartosc > $najwyzsza) {
            $najwyzsza = $pozycjaWartosc;
            $najdrozsza = (string) $pozycja[\'nazwa\'];
        }
    }

    return [
        \'pozycje\' => count($pozycje),
        \'sztuki\' => $sztuki,
        \'wartosc\' => round($wartosc, 2),
        \'najdrozsza\' => $najdrozsza,
        \'darmowa_dostawa\' => $wartosc >= 200,
    ];
}',
                'tests' => [
                    [
                        'name' => 'Counts value and pieces',
                        'mode' => 'call',
                        'expr' => 'podsumowanieZamowienia([["nazwa" => "Klawiatura", "cena" => 100, "ilosc" => 2], ["nazwa" => "Mysz", "cena" => 25.5, "ilosc" => 1]])',
                        'expect' => [
                            'pozycje' => 2,
                            'sztuki' => 3,
                            'wartosc' => 225.5,
                            'najdrozsza' => 'Klawiatura',
                            'darmowa_dostawa' => true,
                        ],
                    ],
                    [
                        'name' => 'Empty list',
                        'mode' => 'call',
                        'expr' => 'podsumowanieZamowienia([])',
                        'expect' => [
                            'pozycje' => 0,
                            'sztuki' => 0,
                            'wartosc' => 0,
                            'najdrozsza' => null,
                            'darmowa_dostawa' => false,
                        ],
                    ],
                    [
                        'name' => 'Free shipping threshold',
                        'mode' => 'call',
                        'expr' => 'podsumowanieZamowienia([["nazwa" => "A", "cena" => 199.99, "ilosc" => 1]])',
                        'expect' => [
                            'pozycje' => 1,
                            'sztuki' => 1,
                            'wartosc' => 199.99,
                            'najdrozsza' => 'A',
                            'darmowa_dostawa' => false,
                        ],
                    ],
                    [
                        'name' => 'Uses array_reduce',
                        'mode' => 'source',
                        'pattern' => '/array_reduce\\s*\\(/',
                        'message' => 'Use array_reduce in the solution.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'json',
            'title' => 'JSON and data exchange',
            'summary' => 'Encoding, decoding and validating data from API.',
            'minutes' => 20,
            'xp' => 35,
            'objectives' => [
                'Encode and decode JSON with Unicode preservation',
                'Handle parse errors via JsonException',
                'Filter and sort data from an external source',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JSON is the most popular format for exchanging data between applications. In PHP, <code>json_encode()</code> converts arrays and objects to text, and <code>json_decode()</code> does the opposite. By default, decoding returns objects; the second argument <code>true </code> gives associative arrays, which are more convenient in most applications.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Secure coding',
                    'code' => '<?php

$dane = [\'imie\' => \'Łucja\', \'aktywny\' => true];

$json = json_encode(
    $dane,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);

$odczyt = json_decode($json, true, 512, JSON_THROW_ON_ERROR);',
                ],
                [
                    'type' => 'p',
                    'html' => 'The <code>JSON_THROW_ON_ERROR </code> flag causes a parse error to throw <code>JsonException </code> instead of returning <code>null </code>. This makes diagnosis much easier. <code>JSON_UNESCAPED_UNICODE </code> keeps Polish characters readable in the response, and <code>JSON_UNESCAPED_SLASHES </code> does not replace slashes with <code>\\/</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t trust the shape of the data',
                    'html' => 'Valid JSON does not mean valid data. After decoding, check that the result is an array, that each record has the required keys and the correct types. Otherwise, the error will appear deeper and more difficult to diagnose.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Read JSON and return sorted names of active users.',
                'instructions' => '<p>Write a function <code>aktywniUzytkownicy(string $json): array </code>.</p><ul><li>Decode JSON into associative arrays from <code>JSON_THROW_ON_ERROR </code>.</li><li>Collect <code>name </code> of users for whom <code>active </code> is exactly <code>true </code>.</li><li>Sort names alphabetically regardless of case.</li><li>For invalid JSON, throw <code>JsonException </code>.</li></ul><p>Example input: <code>[{"name":"Ola","active":true},{"name":"Ala","active":false},{"name":"Ewa","active":true}]</code> → <code>["Ewa","Ola"]</code>.</p>',
                'filename' => 'json.php',
                'starterCode' => '<?php

declare(strict_types=1);

function aktywniUzytkownicy(string $json): array
{
    $dane = [];

    // Decode, filter and sort

    return [];
}
',
                'hints' => [
                    'Use <code>json_decode($json, true, 512, JSON_THROW_ON_ERROR)</code>.',
                    'For case-insensitive sorting, use <code>usort()</code> with <code>strcasecmp()</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function aktywniUzytkownicy(string $json): array
{
    $dane = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

    if (!is_array($dane)) {
        throw new JsonException(\'Oczekiwano tablicy użytkowników.\');
    }

    $imiona = [];

    foreach ($dane as $uzytkownik) {
        if (is_array($uzytkownik) && ($uzytkownik[\'active\'] ?? false) === true && isset($uzytkownik[\'name\'])) {
            $imiona[] = (string) $uzytkownik[\'name\'];
        }
    }

    usort($imiona, static fn (string $a, string $b): int => strcasecmp($a, $b));

    return $imiona;
}',
                'tests' => [
                    [
                        'name' => 'Filters and sorts users',
                        'mode' => 'call',
                        'expr' => 'aktywniUzytkownicy(\'[{"name":"Ola","active":true},{"name":"Ala","active":false},{"name":"Ewa","active":true}]\')',
                        'expect' => [
                            'Ewa',
                            'Ola',
                        ],
                    ],
                    [
                        'name' => 'Sorts case-insensitively',
                        'mode' => 'call',
                        'expr' => 'aktywniUzytkownicy(\'[{"name":"zofia","active":true},{"name":"Ala","active":true}]\')',
                        'expect' => [
                            'Ala',
                            'zofia',
                        ],
                    ],
                    [
                        'name' => 'Empty board',
                        'mode' => 'call',
                        'expr' => 'aktywniUzytkownicy(\'[]\')',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Throws JsonException for invalid JSON',
                        'mode' => 'call',
                        'expr' => 'aktywniUzytkownicy(\'{"zepsuty":\')',
                        'throws' => 'JsonException',
                    ],
                    [
                        'name' => 'Uses JSON_THROW_ON_ERROR',
                        'mode' => 'source',
                        'pattern' => '/JSON_THROW_ON_ERROR/',
                        'message' => 'Decode JSON with the JSON_THROW_ON_ERROR flag.',
                    ],
                ],
            ],
        ],
    ],
];
