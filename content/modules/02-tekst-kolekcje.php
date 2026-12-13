<?php

declare(strict_types=1);

return [
    'id' => 'tekst-kolekcje',
    'title' => 'Tekst i kolekcje',
    'subtitle' => 'Stringi, tablice i dane',
    'description' => 'Naucz się operować na tekście i zbiorach danych: od interpolacji i Unicode po funkcje tablicowe oraz JSON.',
    'outcome' => 'Będziesz swobodnie przetwarzać listy, mapy i dane z API.',
    'level' => 'Początkujący',
    'color' => '#22d3ee',
    'icon' => 'layers',
    'lessons' => [
        [
            'id' => 'stringi',
            'title' => 'Stringi i Unicode',
            'summary' => 'Interpolacja, heredoc, funkcje mb_* i bezpieczne sklejanie tekstu.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Łączyć tekst i interpolować zmienne w stringach',
                'Używać heredoc i nowdoc do wielolinijkowych treści',
                'Pracować z polskimi znakami przez mb_*',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Tekst w PHP możesz zapisać w apostrofach lub cudzysłowach. Apostrofy nie interpolują zmiennych — traktują zawartość dosłownie (poza <code>\\\'</code> i <code>\\\\</code>). Cudzysłowy podstawiają zmienne i obsługują sekwencje takie jak <code>\\n</code> czy <code>\\t</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Interpolacja',
                    'code' => <<<'PHP'
<?php

$imie = 'Ala';
$wiek = 30;

echo "Cześć, $imie!";          // Cześć, Ala!
echo 'Cześć, $imie!';          // Cześć, $imie!
echo "Cześć, {$imie}ka!";      // Cześć, Alaka! — klamry oddzielają nazwę
echo "Wiek: {$wiek} lat.";
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Do dłuższych bloków używaj <code>heredoc</code> (interpoluje zmienne) lub <code>nowdoc</code> (nie interpoluje). Oba zachowują wcięcia i nowe linie, co bywa wygodniejsze niż sklejanie wielu stringów.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Heredoc i nowdoc',
                    'code' => <<<'PHP'
<?php

$imie = 'Ala';

$html = <<<HTML
    <h1>Witaj, $imie</h1>
HTML;

$szablon = <<<'TXT'
    Tutaj $imie pozostanie tekstem.
TXT;
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Polskie znaki to znaki wielobajtowe. <code>strlen()</code> liczy bajty (np. „ż” to dwa bajty w UTF-8), a <code>mb_strlen()</code> — znaki. Do wycinania używaj <code>mb_substr()</code>, do zmiany wielkości <code>mb_strtoupper()</code> i <code>mb_strtolower()</code>, a do konwersji — <code>mb_convert_case()</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Escapowanie to nie walidacja',
                    'html' => 'Funkcja <code>htmlspecialchars()</code> zamienia znaki specjalne na encje i chroni przed XSS przy wypisywaniu danych w HTML. Nie zastępuje walidacji danych wejściowych — to dwie różne warstwy.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj inicjały odporne na polskie znaki i spacje.',
                'instructions' => '<p>Napisz funkcję <code>inicjaly(string $imie, string $nazwisko): string</code>, która zwraca dwie wielkie litery — pierwszy znak imienia i pierwszy znak nazwiska.</p><ul><li>Przytnij spacje z początku i końca obu wartości.</li><li>Nie tnij po bajtach — użyj funkcji <code>mb_*</code>.</li><li><code>inicjaly("  jan ", " Kowalski ")</code> → <code>JK</code></li><li><code>inicjaly("Łukasz", "żółć")</code> → <code>ŁŻ</code></li></ul>',
                'filename' => 'stringi.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function inicjaly(string $imie, string $nazwisko): string
{
    // Pamiętaj o trim i mb_*
}

PHP,
                'hints' => [
                    'Użyj <code>trim()</code> przed wycięciem pierwszej litery.',
                    'Połącz <code>mb_substr($imie, 0, 1)</code> z odpowiednikiem dla nazwiska, a wynik przepuść przez <code>mb_strtoupper()</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function inicjaly(string $imie, string $nazwisko): string
{
    $imie = trim($imie);
    $nazwisko = trim($nazwisko);

    return mb_strtoupper(
        mb_substr($imie, 0, 1) . mb_substr($nazwisko, 0, 1)
    );
}
PHP,
                'tests' => [
                    ['name' => 'Zwykłe imię i nazwisko', 'mode' => 'call', 'expr' => 'inicjaly("jan", "kowalski")', 'expect' => 'JK'],
                    ['name' => 'Polskie znaki', 'mode' => 'call', 'expr' => 'inicjaly("Łukasz", "żółć")', 'expect' => 'ŁŻ'],
                    ['name' => 'Spacje wokół wartości', 'mode' => 'call', 'expr' => 'inicjaly("  anna ", " nowak  ")', 'expect' => 'AN'],
                    [
                        'name' => 'Używa funkcji mb_*',
                        'mode' => 'source',
                        'pattern' => '/mb_strtoupper\s*\(/',
                        'message' => 'Do zmiany wielkości użyj mb_strtoupper.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'tablice-indeksowane',
            'title' => 'Tablice indeksowane',
            'summary' => 'Dodawanie, usuwanie, porządkowanie i praca z listami.',
            'minutes' => 15,
            'xp' => 30,
            'objectives' => [
                'Tworzyć listy i odwoływać się do elementów',
                'Dodawać elementy przez [] i array_push',
                'Zachować kolejność i ponumerować wynik',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Tablica w PHP to uporządkowana mapa kluczy i wartości. W tablicy indeksowanej klucze są liczbami całkowitymi. Nie musisz ich podawać: <code>$lista[] = $wartosc</code> dodaje element na końcu z kolejnym wolnym indeksem.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Podstawowe operacje na liście',
                    'code' => <<<'PHP'
<?php

$owoce = ['jabłko', 'gruszka'];
$owoce[] = 'śliwka';                 // [0 => jabłko, 1 => gruszka, 2 => śliwka]
array_push($owoce, 'banan');         // to samo co []

echo count($owoce);                  // 4

unset($owoce[1]);                    // usuwa gruszkę, ale zostawia lukę w kluczach
$owoce = array_values($owoce);        // porządkuje klucze: 0, 1, 2

$pierwszy = $owoce[0] ?? null;
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Po <code>unset()</code> tablica nie jest ponownie indeksowana. <code>array_values()</code> tworzy nową listę z kluczami od zera. Uważaj też na <code>array_unique()</code> — zachowuje oryginalne klucze, więc zwykle łączy się je z <code>array_values()</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Klucze to nie to samo co pozycja',
                    'html' => 'Jeśli usuniesz element z tablicy, <code>$tablica[2]</code> może nie istnieć, mimo że tablica ma trzy elementy. Do iteracji używaj <code>foreach</code>, a do ponumerowania — <code>array_values()</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Usuń duplikaty, zachowując kolejność pierwszego wystąpienia.',
                'instructions' => '<p>Napisz funkcję <code>unikalne(array $wartosci): array</code>, która zwraca nową listę bez powtórzeń.</p><ul><li>Zachowaj kolejność pierwszego wystąpienia.</li><li>Wynik ma mieć klucze <code>0, 1, 2, ...</code>.</li><li>Porównuj ściśle, aby <code>1</code> i <code>"1"</code> pozostały różnymi wartościami.</li></ul><p>Przykład: <code>["a", "b", "a"]</code> → <code>["a", "b"]</code>.</p>',
                'filename' => 'tablice.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function unikalne(array $wartosci): array
{
    $wynik = [];

    // Dodawaj tylko wartości, których jeszcze nie ma

    return $wynik;
}

PHP,
                'hints' => [
                    'Do sprawdzenia obecności użyj <code>in_array($wartosc, $wynik, true)</code>.',
                    'Trzeci argument <code>true</code> włącza porównanie ścisłe.',
                ],
                'solution' => <<<'PHP'
<?php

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
}
PHP,
                'tests' => [
                    ['name' => 'Usuwa powtórzone liczby', 'mode' => 'call', 'expr' => 'unikalne([1, 2, 2, 3, 1])', 'expect' => [1, 2, 3]],
                    ['name' => 'Usuwa powtórzone teksty', 'mode' => 'call', 'expr' => 'unikalne(["a", "b", "a", "c", "b"])', 'expect' => ['a', 'b', 'c']],
                    ['name' => 'Pusta tablica', 'mode' => 'call', 'expr' => 'unikalne([])', 'expect' => []],
                    ['name' => 'Rozróżnia 1 i "1"', 'mode' => 'call', 'expr' => 'unikalne([1, "1", 1, "1"])', 'expect' => [1, '1']],
                ],
            ],
        ],
        [
            'id' => 'tablice-asocjacyjne',
            'title' => 'Tablice asocjacyjne',
            'summary' => 'Mapy, grupowanie i bezpieczny dostęp do kluczy.',
            'minutes' => 18,
            'xp' => 30,
            'objectives' => [
                'Budować i iterować mapy klucz → wartość',
                'Grupować dane według kategorii',
                'Bezpiecznie sprawdzać istnienie klucza',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Tablica asocjacyjna używa tekstowych (lub mieszanych) kluczy. To naturalna mapa: <code>["pl" =&gt; "Polska", "de" =&gt; "Niemcy"]</code>. W PHP nie ma osobnego typu „obiekt słownikowy” — tablice asocjacyjne są podstawowym narzędziem do przechowywania rekordów i konfiguracji.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Dostęp do kluczy',
                    'code' => <<<'PHP'
<?php

$uczen = [
    'imie' => 'Ala',
    'oceny' => [5, 4, 5],
];

echo $uczen['imie'];
echo $uczen['oceny'][1]; // 4

$kraj = $uczen['kraj'] ?? 'nieznany';
$czyJestTelefon = array_key_exists('telefon', $uczen); // false
$czyNiepusty = isset($uczen['email']); // false
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Różnica między <code>isset()</code> a <code>array_key_exists()</code>: <code>isset()</code> zwraca <code>false</code> także wtedy, gdy klucz istnieje, ale ma wartość <code>null</code>. <code>array_key_exists()</code> sprawdza samo istnienie klucza. Do wartości domyślnych najczęściej wystarczy <code>??</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Grupowanie w praktyce',
                    'code' => <<<'PHP'
<?php

$produkty = [
    ['nazwa' => 'PHP', 'kategoria' => 'ksiazka'],
    ['nazwa' => 'SQL', 'kategoria' => 'ksiazka'],
    ['nazwa' => 'Lampka', 'kategoria' => 'dom'],
];

$grupy = [];
foreach ($produkty as $produkt) {
    $grupy[$produkt['kategoria']][] = $produkt['nazwa'];
}

// ['ksiazka' => ['PHP', 'SQL'], 'dom' => ['Lampka']]
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Nie zakładaj istnienia klucza',
                    'html' => 'Dane z formularzy i API są nieprzewidywalne. Używaj <code>??</code> lub waliduj strukturę, zamiast odwoływać się do <code>$dane["email"]</code> bez sprawdzenia. W PHP 8 brakujący klucz to warning, nie cichy <code>null</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Pogrupuj produkty według kategorii.',
                'instructions' => '<p>Napisz funkcję <code>grupujPoKategorii(array $produkty): array</code>. Każdy produkt to tablica z kluczami <code>nazwa</code> i <code>kategoria</code>.</p><ul><li>Zwróć mapę: nazwa kategorii → lista nazw produktów.</li><li>Pomiń rekordy bez wymaganych kluczy.</li><li>Zachowaj kolejność produktów wewnątrz kategorii.</li><li>Dla pustej listy zwróć pustą tablicę.</li></ul>',
                'filename' => 'kategorie.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function grupujPoKategorii(array $produkty): array
{
    $grupy = [];

    // Iteruj i buduj mapę

    return $grupy;
}

PHP,
                'hints' => [
                    'Nową kategorię możesz utworzyć przez <code>$grupy[$kategoria] ??= [];</code>.',
                    'Do listy dodawaj przez <code>$grupy[$kategoria][] = $nazwa;</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function grupujPoKategorii(array $produkty): array
{
    $grupy = [];

    foreach ($produkty as $produkt) {
        if (!isset($produkt['nazwa'], $produkt['kategoria'])) {
            continue;
        }

        $kategoria = (string) $produkt['kategoria'];
        $grupy[$kategoria] ??= [];
        $grupy[$kategoria][] = (string) $produkt['nazwa'];
    }

    return $grupy;
}
PHP,
                'tests' => [
                    [
                        'name' => 'Grupuje dwie kategorie',
                        'mode' => 'call',
                        'expr' => 'grupujPoKategorii([["nazwa" => "PHP", "kategoria" => "ksiazka"], ["nazwa" => "Lampka", "kategoria" => "dom"], ["nazwa" => "SQL", "kategoria" => "ksiazka"]])',
                        'expect' => ['ksiazka' => ['PHP', 'SQL'], 'dom' => ['Lampka']],
                    ],
                    [
                        'name' => 'Pomija niepełne rekordy',
                        'mode' => 'call',
                        'expr' => 'grupujPoKategorii([["nazwa" => "PHP"], ["kategoria" => "dom"]])',
                        'expect' => [],
                    ],
                    ['name' => 'Pusta lista', 'mode' => 'call', 'expr' => 'grupujPoKategorii([])', 'expect' => []],
                    [
                        'name' => 'Jedna kategoria z wieloma produktami',
                        'mode' => 'call',
                        'expr' => 'grupujPoKategorii([["nazwa" => "A", "kategoria" => "x"], ["nazwa" => "B", "kategoria" => "x"]])',
                        'expect' => ['x' => ['A', 'B']],
                    ],
                ],
            ],
        ],
        [
            'id' => 'funkcje-tablic',
            'title' => 'Funkcje tablic',
            'summary' => 'map, filter, reduce i sortowanie danych.',
            'minutes' => 20,
            'xp' => 35,
            'objectives' => [
                'Przekształcać tablice bez ręcznych pętli',
                'Filtrować dane i agregować wartości',
                'Dobierać funkcję do operacji na kolekcji',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP ma bogaty zestaw funkcji operujących na tablicach. <code>array_map()</code> przekształca każdy element, <code>array_filter()</code> zostawia te spełniające predykat, a <code>array_reduce()</code> sprowadza całą kolekcję do jednej wartości. Te trzy funkcje pokrywają większość codziennych operacji.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'map / filter / reduce',
                    'code' => <<<'PHP'
<?php

$liczby = [1, 2, 3, 4, 5];

$podwojone = array_map(fn (int $n): int => $n * 2, $liczby);
$parzyste = array_filter($liczby, fn (int $n): bool => $n % 2 === 0);
$suma = array_reduce($liczby, fn (int $carry, int $n): int => $carry + $n, 0);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => '<code>array_filter()</code> zachowuje oryginalne klucze — jeśli potrzebujesz listy, użyj <code>array_values()</code>. <code>array_map()</code> zachowuje klucze, a przy wielu tablicach zwraca listę. Do sortowania służą <code>sort()</code>, <code>usort()</code>, <code>ksort()</code> i <code>uasort()</code>; te funkcje modyfikują tablicę, więc na wejściu często robi się kopię.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Agregacja zamówień',
                    'code' => <<<'PHP'
<?php

$pozycje = [
    ['cena' => 10.0, 'ilosc' => 2],
    ['cena' => 5.5, 'ilosc' => 3],
];

$wartosc = array_reduce(
    $pozycje,
    fn (float $suma, array $p): float => $suma + $p['cena'] * $p['ilosc'],
    0.0
);
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Funkcje strzałkowe są zwięzłe',
                    'html' => 'Od PHP 7.4 możesz używać <code>fn ($x) =&gt; $x * 2</code>. Funkcje strzałkowe automatycznie przechwytują zmienne z zewnątrz przez wartość, więc nie potrzebują <code>use</code>. Do złożonej logiki lepsza będzie pełna funkcja anonimowa.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Policz wartość zamówienia i znajdź najdroższą pozycję.',
                'instructions' => '<p>Napisz funkcję <code>podsumowanieZamowienia(array $pozycje): array</code>. Każda pozycja ma klucze <code>nazwa</code>, <code>cena</code> i <code>ilosc</code>.</p><p>Zwróć tablicę z kluczami:</p><ul><li><code>pozycje</code> — liczba pozycji,</li><li><code>sztuki</code> — łączna liczba sztuk,</li><li><code>wartosc</code> — suma <code>cena * ilosc</code> zaokrąglona do 2 miejsc,</li><li><code>najdrozsza</code> — nazwa pozycji o największej wartości (przy remisie pierwsza),</li><li><code>darmowa_dostawa</code> — <code>true</code>, gdy wartość wynosi co najmniej 200.</li></ul><p>Dla pustej listy: liczba 0, wartość 0, <code>najdrozsza</code> = <code>null</code>, dostawa = <code>false</code>. Wykorzystaj <code>array_reduce()</code>.</p>',
                'filename' => 'zamowienie.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function podsumowanieZamowienia(array $pozycje): array
{
    $wartosc = array_reduce(
        $pozycje,
        fn (float $suma, array $pozycja): float => $suma,
        0.0
    );

    return [
        'pozycje' => count($pozycje),
        'sztuki' => 0,
        'wartosc' => $wartosc,
        'najdrozsza' => null,
        'darmowa_dostawa' => false,
    ];
}

PHP,
                'hints' => [
                    'W reduce dodaj <code>$pozycja["cena"] * $pozycja["ilosc"]</code>.',
                    'Najdroższą pozycję możesz znaleźć w pętli, porównując wartości <code>cena * ilosc</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function podsumowanieZamowienia(array $pozycje): array
{
    $wartosc = array_reduce(
        $pozycje,
        fn (float $suma, array $pozycja): float => $suma + ((float) $pozycja['cena'] * (int) $pozycja['ilosc']),
        0.0
    );

    $sztuki = 0;
    $najdrozsza = null;
    $najwyzsza = -1.0;

    foreach ($pozycje as $pozycja) {
        $ilosc = (int) $pozycja['ilosc'];
        $pozycjaWartosc = (float) $pozycja['cena'] * $ilosc;
        $sztuki += $ilosc;

        if ($pozycjaWartosc > $najwyzsza) {
            $najwyzsza = $pozycjaWartosc;
            $najdrozsza = (string) $pozycja['nazwa'];
        }
    }

    return [
        'pozycje' => count($pozycje),
        'sztuki' => $sztuki,
        'wartosc' => round($wartosc, 2),
        'najdrozsza' => $najdrozsza,
        'darmowa_dostawa' => $wartosc >= 200,
    ];
}
PHP,
                'tests' => [
                    [
                        'name' => 'Liczy wartość i sztuki',
                        'mode' => 'call',
                        'expr' => 'podsumowanieZamowienia([["nazwa" => "Klawiatura", "cena" => 100, "ilosc" => 2], ["nazwa" => "Mysz", "cena" => 25.5, "ilosc" => 1]])',
                        'expect' => ['pozycje' => 2, 'sztuki' => 3, 'wartosc' => 225.5, 'najdrozsza' => 'Klawiatura', 'darmowa_dostawa' => true],
                    ],
                    [
                        'name' => 'Pusta lista',
                        'mode' => 'call',
                        'expr' => 'podsumowanieZamowienia([])',
                        'expect' => ['pozycje' => 0, 'sztuki' => 0, 'wartosc' => 0, 'najdrozsza' => null, 'darmowa_dostawa' => false],
                    ],
                    [
                        'name' => 'Próg darmowej dostawy',
                        'mode' => 'call',
                        'expr' => 'podsumowanieZamowienia([["nazwa" => "A", "cena" => 199.99, "ilosc" => 1]])',
                        'expect' => ['pozycje' => 1, 'sztuki' => 1, 'wartosc' => 199.99, 'najdrozsza' => 'A', 'darmowa_dostawa' => false],
                    ],
                    [
                        'name' => 'Wykorzystuje array_reduce',
                        'mode' => 'source',
                        'pattern' => '/array_reduce\s*\(/',
                        'message' => 'W rozwiązaniu użyj array_reduce.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'json',
            'title' => 'JSON i wymiana danych',
            'summary' => 'Kodowanie, dekodowanie i walidacja danych z API.',
            'minutes' => 20,
            'xp' => 35,
            'objectives' => [
                'Kodować i dekodować JSON z zachowaniem Unicode',
                'Obsługiwać błędy parsowania przez JsonException',
                'Filtrować i sortować dane z zewnętrznego źródła',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'JSON to najpopularniejszy format wymiany danych między aplikacjami. W PHP <code>json_encode()</code> zamienia tablice i obiekty na tekst, a <code>json_decode()</code> robi odwrotnie. Domyślnie dekodowanie zwraca obiekty; drugi argument <code>true</code> daje tablice asocjacyjne, wygodniejsze w większości aplikacji.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Bezpieczne kodowanie',
                    'code' => <<<'PHP'
<?php

$dane = ['imie' => 'Łucja', 'aktywny' => true];

$json = json_encode(
    $dane,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);

$odczyt = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Flaga <code>JSON_THROW_ON_ERROR</code> sprawia, że błąd parsowania rzuca <code>JsonException</code> zamiast zwracać <code>null</code>. To znacznie ułatwia diagnostykę. <code>JSON_UNESCAPED_UNICODE</code> zachowuje polskie znaki czytelne w odpowiedzi, a <code>JSON_UNESCAPED_SLASHES</code> nie zamienia ukośników na <code>\\/</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie ufaj kształtowi danych',
                    'html' => 'Poprawny JSON nie oznacza poprawnych danych. Po dekodowaniu sprawdź, czy wynik jest tablicą, czy każdy rekord ma wymagane klucze i właściwe typy. W przeciwnym razie błąd pojawi się głębiej, trudniejszy do zdiagnozowania.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Odczytaj JSON i zwróć posortowane imiona aktywnych użytkowników.',
                'instructions' => '<p>Napisz funkcję <code>aktywniUzytkownicy(string $json): array</code>.</p><ul><li>Dekoduj JSON do tablic asocjacyjnych z <code>JSON_THROW_ON_ERROR</code>.</li><li>Zbierz <code>name</code> użytkowników, dla których <code>active</code> jest dokładnie <code>true</code>.</li><li>Posortuj imiona alfabetycznie bez względu na wielkość liter.</li><li>Dla nieprawidłowego JSON rzuć <code>JsonException</code>.</li></ul><p>Przykładowe wejście: <code>[{"name":"Ola","active":true},{"name":"Ala","active":false},{"name":"Ewa","active":true}]</code> → <code>["Ewa","Ola"]</code>.</p>',
                'filename' => 'json.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function aktywniUzytkownicy(string $json): array
{
    $dane = [];

    // Dekoduj, filtruj i posortuj

    return [];
}

PHP,
                'hints' => [
                    'Użyj <code>json_decode($json, true, 512, JSON_THROW_ON_ERROR)</code>.',
                    'Do sortowania bez wielkości liter użyj <code>usort()</code> z <code>strcasecmp()</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function aktywniUzytkownicy(string $json): array
{
    $dane = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

    if (!is_array($dane)) {
        throw new JsonException('Oczekiwano tablicy użytkowników.');
    }

    $imiona = [];

    foreach ($dane as $uzytkownik) {
        if (is_array($uzytkownik) && ($uzytkownik['active'] ?? false) === true && isset($uzytkownik['name'])) {
            $imiona[] = (string) $uzytkownik['name'];
        }
    }

    usort($imiona, static fn (string $a, string $b): int => strcasecmp($a, $b));

    return $imiona;
}
PHP,
                'tests' => [
                    [
                        'name' => 'Filtruje i sortuje użytkowników',
                        'mode' => 'call',
                        'expr' => 'aktywniUzytkownicy(\'[{"name":"Ola","active":true},{"name":"Ala","active":false},{"name":"Ewa","active":true}]\')',
                        'expect' => ['Ewa', 'Ola'],
                    ],
                    [
                        'name' => 'Sortuje bez względu na wielkość liter',
                        'mode' => 'call',
                        'expr' => 'aktywniUzytkownicy(\'[{"name":"zofia","active":true},{"name":"Ala","active":true}]\')',
                        'expect' => ['Ala', 'zofia'],
                    ],
                    [
                        'name' => 'Pusta tablica',
                        'mode' => 'call',
                        'expr' => 'aktywniUzytkownicy(\'[]\')',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Rzuca JsonException dla błędnego JSON',
                        'mode' => 'call',
                        'expr' => 'aktywniUzytkownicy(\'{"zepsuty":\')',
                        'throws' => 'JsonException',
                    ],
                    [
                        'name' => 'Używa JSON_THROW_ON_ERROR',
                        'mode' => 'source',
                        'pattern' => '/JSON_THROW_ON_ERROR/',
                        'message' => 'Dekoduj JSON z flagą JSON_THROW_ON_ERROR.',
                    ],
                ],
            ],
        ],
    ],
];
