<?php

declare(strict_types=1);

return [
    'id' => 'fundamenty',
    'title' => 'Fundamenty PHP',
    'subtitle' => 'Pierwsze linijki, typy i logika',
    'description' => 'Zacznij od zera: uruchom pierwszy skrypt, zrozum typy, opanuj decyzje i pętle, a potem zamknij logikę w funkcjach.',
    'outcome' => 'Samodzielnie napiszesz prosty program w PHP i zrozumiesz, co dzieje się pod maską.',
    'level' => 'Początkujący',
    'color' => '#a78bfa',
    'icon' => 'rocket',
    'lessons' => [
        [
            'id' => 'hello-php',
            'title' => 'Pierwszy kontakt z PHP',
            'summary' => 'Czym jest PHP, jak działa żądanie HTTP i jak wypisać pierwszy tekst.',
            'minutes' => 10,
            'xp' => 20,
            'objectives' => [
                'Zrozumieć, jak PHP wykonuje się po stronie serwera',
                'Poprawnie otwierać i zamykać blok PHP',
                'Wypisywać tekst przez echo i dodawać komentarze',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP to język skryptowy wykonywany na serwerze. Kiedy przeglądarka prosi o stronę, serwer uruchamia plik <code>.php</code>, a wynik — zwykle HTML — odsyła do klienta. W przeciwieństwie do JavaScriptu kod PHP nie trafia do przeglądarki, więc użytkownik nie widzi Twoich zmiennych ani logiki.',
                ],
                [
                    'type' => 'p',
                    'html' => 'Plik PHP może zawierać HTML i bloki kodu. Blok rozpoczyna <code>&lt;?php</code>, a kończy <code>?&gt;</code>. W plikach zawierających wyłącznie PHP dobrą praktyką jest pomijanie tagu zamykającego — eliminuje to przypadkowe białe znaki wysyłane przed nagłówkami HTTP.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Pierwszy skrypt',
                    'code' => <<<'PHP'
<?php

declare(strict_types=1);

// Komentarz jednolinijkowy
# Inny zapis komentarza jednolinijkowego
/* Komentarz blokowy */

echo "Witaj w PHP!";
echo PHP_EOL; // PHP_EOL to znak końca linii

print "To też działa, ale echo jest szybszy i przyjmuje wiele argumentów.";
PHP,
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>echo</code> przyjmuje jeden lub wiele argumentów i nic nie zwraca.',
                        '<code>print</code> zwraca <code>1</code>, więc może być użyty w wyrażeniu — w praktyce prawie zawsze wystarczy <code>echo</code>.',
                        'Każda instrukcja kończy się średnikiem. Brak średnika to jeden z najczęstszych błędów początkujących.',
                        '<code>declare(strict_types=1);</code> musi być pierwszą instrukcją pliku i włącza rygorystyczne typowanie argumentów.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Jak uruchomić kod?',
                    'html' => 'W tym kursie kod uruchamia się w edytorze po prawej. Poza platformą możesz użyć wbudowanego serwera: <code>php -S localhost:8000</code> w katalogu projektu, a następnie otworzyć <code>http://localhost:8000</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'PHP nie jest HTML-em',
                    'html' => 'Poza blokiem <code>&lt;?php ... ?&gt;</code> wszystko jest traktowane jako zwykły tekst i wysyłane bez zmian. Dzięki temu możesz mieszać HTML z PHP, ale łatwo też przypadkowo wypisać spację przed nagłówkami.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wypisz dokładnie: Witaj w PHPQuest!',
                'instructions' => '<p>Uzupełnij skrypt tak, aby po uruchomieniu wypisał dokładnie jeden wiersz:</p><pre class="inline-output">Witaj w PHPQuest!</pre><p>Nie dodawaj dodatkowych znaków, pustych linii ani HTML-a.</p>',
                'filename' => 'index.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

// Wypisz tutaj powitanie

PHP,
                'hints' => [
                    'Użyj instrukcji <code>echo</code> i tekstu w cudzysłowie.',
                    'Pamiętaj o średniku na końcu instrukcji.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

echo "Witaj w PHPQuest!";
PHP,
                'tests' => [
                    [
                        'name' => 'Wypisuje dokładnie powitanie',
                        'mode' => 'output',
                        'expect' => 'Witaj w PHPQuest!',
                    ],
                    [
                        'name' => 'Używa echo',
                        'mode' => 'source',
                        'pattern' => '/\becho\b/',
                        'message' => 'W zadaniu chodzi o użycie instrukcji echo.',
                    ],
                    [
                        'name' => 'Plik zawiera poprawny tag PHP',
                        'mode' => 'source',
                        'pattern' => '/<\?php/',
                        'message' => 'Brakuje otwierającego tagu <?php.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'zmienne-typy',
            'title' => 'Zmienne i typy',
            'summary' => 'Skalary, tablice, null i bezpieczne sprawdzanie typów.',
            'minutes' => 12,
            'xp' => 20,
            'objectives' => [
                'Deklarować zmienne i rozumieć dynamikę typów',
                'Rozpoznawać typy przez is_* oraz gettype',
                'Świadomie używać strict_types i unikać przypadkowych konwersji',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Zmienna w PHP zaczyna się od znaku <code>$</code>. Nie deklarujesz jej typu — PHP wnioskuje go z wartości. To wygodne, ale wymaga dyscypliny: ta sama zmienna może w trakcie działania programu przechowywać różne typy.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Podstawowe typy',
                    'code' => <<<'PHP'
<?php

$liczba = 42;          // int
$cena = 19.99;         // float
$imie = "Ala";         // string
$aktywny = true;       // bool
$pusty = null;         // null
$zakupy = ["chleb"];   // array

var_dump($liczba);     // int(42)
var_dump($cena);       // float(19.99)
var_dump(is_string($imie)); // bool(true)
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Funkcje <code>is_int()</code>, <code>is_float()</code>, <code>is_string()</code>, <code>is_bool()</code>, <code>is_array()</code>, <code>is_null()</code> i <code>is_object()</code> pozwalają sprawdzić typ bez rzutowania. <code>gettype()</code> zwraca nazwę typu, ale używa historycznych nazw: <code>integer</code>, <code>double</code>, <code>boolean</code>. W nowoczesnym kodzie częściej stosuje się predykaty <code>is_*</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => '== vs ===',
                    'html' => 'Operator <code>==</code> porównuje po konwersji typów, więc <code>0 == "0"</code> i <code>"1" == 1</code> są prawdziwe. Operator <code>===</code> wymaga tej samej wartości i tego samego typu. W kodzie aplikacyjnym prawie zawsze używaj <code>===</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Rzutowanie bywa pułapką',
                    'code' => <<<'PHP'
<?php

var_dump(0 == "0");      // bool(true)
var_dump(0 === "0");     // bool(false)
var_dump("10" + 5);      // int(15) — niejawna konwersja
var_dump((int) "10abc"); // int(10)
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Typy można uszczelniać deklaracjami: <code>function suma(int $a, int $b): int</code>. Dodatkowo <code>declare(strict_types=1);</code> sprawia, że wywołanie <code>suma("2", 3)</code> rzuci <code>TypeError</code> zamiast po cichu konwertować tekst na liczbę.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz funkcję typDanych, która zwraca czytelną nazwę typu.',
                'instructions' => '<p>Zaimplementuj funkcję <code>typDanych(mixed $wartosc): string</code>, która zwraca jedną z nazw:</p><ul><li><code>int</code>, <code>float</code>, <code>string</code>, <code>bool</code>, <code>array</code>, <code>null</code>, <code>object</code>.</li></ul><p>Użyj predykatów <code>is_*</code> lub <code>match (true)</code>. Kolejność ma znaczenie: <code>null</code> nie jest tablicą, a <code>true</code> nie jest liczbą.</p>',
                'filename' => 'typy.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function typDanych(mixed $wartosc): string
{
    // Zwróć nazwę typu
}

PHP,
                'hints' => [
                    'Możesz użyć <code>match (true) { is_int($wartosc) => \'int\', ... }</code>.',
                    'Dla obiektów użyj <code>is_object()</code> jako ostatniego warunku.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function typDanych(mixed $wartosc): string
{
    return match (true) {
        is_int($wartosc) => 'int',
        is_float($wartosc) => 'float',
        is_string($wartosc) => 'string',
        is_bool($wartosc) => 'bool',
        is_array($wartosc) => 'array',
        is_null($wartosc) => 'null',
        default => 'object',
    };
}
PHP,
                'tests' => [
                    ['name' => 'Liczba całkowita', 'mode' => 'call', 'expr' => 'typDanych(42)', 'expect' => 'int'],
                    ['name' => 'Liczba zmiennoprzecinkowa', 'mode' => 'call', 'expr' => 'typDanych(3.14)', 'expect' => 'float'],
                    ['name' => 'Tekst', 'mode' => 'call', 'expr' => 'typDanych("PHP")', 'expect' => 'string'],
                    ['name' => 'Wartość logiczna', 'mode' => 'call', 'expr' => 'typDanych(true)', 'expect' => 'bool'],
                    ['name' => 'Tablica', 'mode' => 'call', 'expr' => 'typDanych([1, 2])', 'expect' => 'array'],
                    ['name' => 'Null', 'mode' => 'call', 'expr' => 'typDanych(null)', 'expect' => 'null'],
                ],
            ],
        ],
        [
            'id' => 'operatory-decyzje',
            'title' => 'Operatory i decyzje',
            'summary' => 'Arytmetyka, porównania, match i czytelne gałęzie decyzyjne.',
            'minutes' => 15,
            'xp' => 25,
            'objectives' => [
                'Używać operatorów arytmetycznych i logicznych',
                'Wyrażać decyzje przez if/else oraz match',
                'Walidować dane wejściowe i rzucać wyjątki',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP ma znane z innych języków operatory arytmetyczne (<code>+ - * / % **</code>), porównania (<code>== === != !== &lt; &gt; &lt;= &gt;= &lt;=&gt;</code>) oraz logiczne (<code>&amp;&amp; || ! and or xor</code>). Operator <code>??</code> zwraca lewą stronę, jeśli istnieje i nie jest <code>null</code> — świetnie nadaje się do wartości domyślnych.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'if, else i operator warunkowy',
                    'code' => <<<'PHP'
<?php

$wiek = 20;

if ($wiek >= 18) {
    echo "Dorosły";
} elseif ($wiek >= 13) {
    echo "Nastolatek";
} else {
    echo "Dziecko";
}

$status = $wiek >= 18 ? "pełnoletni" : "niepełnoletni";
$imie = $_GET['imie'] ?? 'Gość';
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Od PHP 8.0 mamy wyrażenie <code>match</code>. W przeciwieństwie do <code>switch</code> porównuje ściśle (<code>===</code>), zwraca wartość i nie wymaga <code>break</code>. Jeśli żaden wzorzec nie pasuje, rzuca <code>UnhandledMatchError</code> — chyba że dodasz gałąź <code>default</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'match z warunkami',
                    'code' => <<<'PHP'
<?php

$punkty = 87;

$ocena = match (true) {
    $punkty >= 90 => 'celujący',
    $punkty >= 75 => 'dobry',
    $punkty >= 50 => 'dostateczny',
    default       => 'poprawa',
};
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Waliduj na granicy systemu',
                    'html' => 'Funkcja, która przyjmuje punkty, powinna odrzucić wartości spoza zakresu. W PHP możesz rzucić <code>InvalidArgumentException</code> — wyjątek, który jasno mówi, że argument jest nieprawidłowy.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zamień punkty na ocenę i odrzuć nieprawidłowe dane.',
                'instructions' => '<p>Napisz funkcję <code>ocena(int $punkty): string</code>:</p><ul><li><code>90–100</code> → <code>celujący</code></li><li><code>75–89</code> → <code>dobry</code></li><li><code>50–74</code> → <code>dostateczny</code></li><li><code>0–49</code> → <code>poprawa</code></li><li>wartości spoza zakresu → wyjątek <code>InvalidArgumentException</code> z komunikatem <code>Punkty muszą być w zakresie 0-100.</code></li></ul><p>Wykorzystaj <code>match</code>.</p>',
                'filename' => 'oceny.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function ocena(int $punkty): string
{
    // Najpierw walidacja, potem match
}

PHP,
                'hints' => [
                    'Zakres sprawdzisz przez <code>$punkty &lt; 0 || $punkty &gt; 100</code>.',
                    'W <code>match (true)</code> warunki sprawdzane są od góry, więc nie musisz powtarzać górnych granic.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function ocena(int $punkty): string
{
    if ($punkty < 0 || $punkty > 100) {
        throw new InvalidArgumentException('Punkty muszą być w zakresie 0-100.');
    }

    return match (true) {
        $punkty >= 90 => 'celujący',
        $punkty >= 75 => 'dobry',
        $punkty >= 50 => 'dostateczny',
        default => 'poprawa',
    };
}
PHP,
                'tests' => [
                    ['name' => '100 punktów to celujący', 'mode' => 'call', 'expr' => 'ocena(100)', 'expect' => 'celujący'],
                    ['name' => '90 punktów to celujący', 'mode' => 'call', 'expr' => 'ocena(90)', 'expect' => 'celujący'],
                    ['name' => '89 punktów to dobry', 'mode' => 'call', 'expr' => 'ocena(89)', 'expect' => 'dobry'],
                    ['name' => '75 punktów to dobry', 'mode' => 'call', 'expr' => 'ocena(75)', 'expect' => 'dobry'],
                    ['name' => '50 punktów to dostateczny', 'mode' => 'call', 'expr' => 'ocena(50)', 'expect' => 'dostateczny'],
                    ['name' => '49 punktów to poprawa', 'mode' => 'call', 'expr' => 'ocena(49)', 'expect' => 'poprawa'],
                    ['name' => 'Odrzuca wartość ujemną', 'mode' => 'call', 'expr' => 'ocena(-1)', 'throws' => 'InvalidArgumentException'],
                    ['name' => 'Odrzuca wartość powyżej 100', 'mode' => 'call', 'expr' => 'ocena(101)', 'throws' => 'InvalidArgumentException'],
                    ['name' => 'Używa match', 'mode' => 'source', 'pattern' => '/\bmatch\s*\(/', 'message' => 'W rozwiązaniu użyj wyrażenia match.'],
                ],
            ],
        ],
        [
            'id' => 'petle',
            'title' => 'Pętle pod kontrolą',
            'summary' => 'for, while, foreach, break i continue bez nieskończonych iteracji.',
            'minutes' => 15,
            'xp' => 25,
            'objectives' => [
                'Dobierać pętlę do rodzaju danych',
                'Budować tablice wyników w pętli',
                'Unikać nieskończonych pętli i błędów granicznych',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Pętla <code>for</code> jest dobra, gdy znasz liczbę iteracji. <code>while</code> sprawdza warunek przed każdą iteracją, a <code>do...while</code> — po niej, więc wykona ciało co najmniej raz. <code>foreach</code> służy do przechodzenia po tablicach i obiektach iterowalnych.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Trzy oblicza pętli',
                    'code' => <<<'PHP'
<?php

for ($i = 0; $i < 3; $i++) {
    echo $i; // 012
}

$licznik = 3;
while ($licznik > 0) {
    echo $licznik; // 321
    $licznik--;
}

$owoce = ['jabłko', 'gruszka'];
foreach ($owoce as $indeks => $owoc) {
    echo "$indeks: $owoc" . PHP_EOL;
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'W <code>foreach</code> możesz iterować po wartościach (<code>as $wartosc</code>) lub po kluczach i wartościach (<code>as $klucz =&gt; $wartosc</code>). Iteracja przez referencję (<code>as &amp;$wartosc</code>) bywa pułapką — po pętli zmienna nadal wskazuje ostatni element. Jeśli jej używasz, wywołaj <code>unset($wartosc)</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Granice iteracji',
                    'html' => 'Warunek <code>$i &lt;= $n</code> przy <code>$i = 0</code> da <code>n + 1</code> iteracji. Zawsze sprawdź przypadki brzegowe: zero, jeden element, wartość ujemna. W tym zadaniu limit równy 0 ma zwrócić pustą tablicę.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'break i continue',
                    'code' => <<<'PHP'
<?php

foreach (range(1, 10) as $liczba) {
    if ($liczba % 2 !== 0) {
        continue; // pomiń nieparzyste
    }
    if ($liczba > 6) {
        break; // przerwij po 6
    }
    echo $liczba;
}
PHP,
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbierz liczby parzyste od 2 do podanego limitu.',
                'instructions' => '<p>Napisz funkcję <code>parzysteDo(int $limit): array</code>, która zwraca tablicę liczb parzystych z zakresu od <code>2</code> do <code>$limit</code> włącznie.</p><ul><li><code>parzysteDo(10)</code> → <code>[2, 4, 6, 8, 10]</code></li><li>Dla limitu mniejszego niż 2 zwróć pustą tablicę.</li><li>Wynik ma mieć kolejne klucze <code>0, 1, 2, ...</code>.</li></ul>',
                'filename' => 'petle.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function parzysteDo(int $limit): array
{
    $wynik = [];

    // Uzupełnij pętlę

    return $wynik;
}

PHP,
                'hints' => [
                    'Zacznij od <code>2</code> i zwiększaj licznik o <code>2</code>.',
                    'Nie musisz używać <code>% 2</code>, jeśli od razu przechodzisz po liczbach parzystych.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function parzysteDo(int $limit): array
{
    $wynik = [];

    for ($i = 2; $i <= $limit; $i += 2) {
        $wynik[] = $i;
    }

    return $wynik;
}
PHP,
                'tests' => [
                    ['name' => 'Liczby parzyste do 10', 'mode' => 'call', 'expr' => 'parzysteDo(10)', 'expect' => [2, 4, 6, 8, 10]],
                    ['name' => 'Liczby parzyste do 7', 'mode' => 'call', 'expr' => 'parzysteDo(7)', 'expect' => [2, 4, 6]],
                    ['name' => 'Limit 1 daje pustą tablicę', 'mode' => 'call', 'expr' => 'parzysteDo(1)', 'expect' => []],
                    ['name' => 'Limit 0 daje pustą tablicę', 'mode' => 'call', 'expr' => 'parzysteDo(0)', 'expect' => []],
                    ['name' => 'Limit ujemny daje pustą tablicę', 'mode' => 'call', 'expr' => 'parzysteDo(-5)', 'expect' => []],
                ],
            ],
        ],
        [
            'id' => 'funkcje',
            'title' => 'Funkcje i zakres',
            'summary' => 'Parametry, zwracanie wartości, typy i czarna skrzynka.',
            'minutes' => 18,
            'xp' => 30,
            'objectives' => [
                'Definiować funkcje z typami parametrów i wyniku',
                'Rozumieć zakres zmiennych i przekazywanie przez wartość',
                'Projektować funkcje, które robią jedną rzecz dobrze',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Funkcja to nazwany fragment kodu, który przyjmuje argumenty, wykonuje pracę i zwraca wynik. Dobra funkcja ma jasny kontrakt: nazwę, typy wejścia i wyjścia oraz przewidywalne zachowanie. Dzięki temu łatwo ją testować i używać ponownie.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Sygnatura i wartości domyślne',
                    'code' => <<<'PHP'
<?php

declare(strict_types=1);

function powitanie(string $imie, string $jezyk = 'pl'): string
{
    return $jezyk === 'pl'
        ? "Cześć, $imie!"
        : "Hello, $imie!";
}

echo powitanie('Ala');
echo powitanie(imie: 'Ala', jezyk: 'en'); // named arguments
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Zmienne zdefiniowane wewnątrz funkcji są lokalne. Funkcja nie widzi zmiennych z zewnątrz, chyba że przekażesz je jako argumenty albo użyjesz słowa <code>global</code> (czego w zdrowym kodzie unikamy). Parametry są domyślnie przekazywane przez wartość; <code>&amp;$x</code> przekazuje referencję, ale w większości przypadków lepszym rozwiązaniem jest zwrócenie nowej wartości.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Funkcja powinna mieć jedno zadanie',
                    'html' => 'Jeśli opis funkcji zawiera wiele „oraz”, prawdopodobnie robi za dużo. Rozbij ją na mniejsze funkcje: jedna pobiera dane, druga je waliduje, trzecia formatuje wynik. Łatwiej wtedy testować każdy element osobno.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Wczesny powrót zamiast zagnieżdżeń',
                    'code' => <<<'PHP'
<?php

function srednia(array $liczby): float
{
    if ($liczby === []) {
        return 0.0;
    }

    return array_sum($liczby) / count($liczby);
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Typy zwracane <code>: array</code>, <code>: string</code>, <code>: void</code> dokumentują intencje i pozwalają narzędziom statycznym wychwycić błędy. <code>void</code> oznacza, że funkcja nic nie zwraca; <code>never</code> — że nigdy nie kończy się normalnie (np. zawsze rzuca wyjątek).',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj funkcję podsumowującą zbiór liczb.',
                'instructions' => '<p>Napisz funkcję <code>podsumowanie(array $liczby): array</code>, która zwraca:</p><ul><li><code>suma</code> — suma liczb,</li><li><code>srednia</code> — średnia arytmetyczna (dla pustej tablicy <code>0</code>),</li><li><code>min</code> i <code>max</code> — odpowiednio najmniejsza i największa wartość (dla pustej tablicy <code>null</code>),</li><li><code>ile</code> — liczba elementów.</li></ul><p>Dla pustej tablicy: <code>["suma" =&gt; 0, "srednia" =&gt; 0, "min" =&gt; null, "max" =&gt; null, "ile" =&gt; 0]</code>.</p>',
                'filename' => 'funkcje.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function podsumowanie(array $liczby): array
{
    // Zadbaj o pustą tablicę

    return [
        'suma' => 0,
        'srednia' => 0,
        'min' => null,
        'max' => null,
        'ile' => 0,
    ];
}

PHP,
                'hints' => [
                    'Przydadzą się <code>array_sum()</code>, <code>count()</code>, <code>min()</code> i <code>max()</code>.',
                    'Dla pustej tablicy <code>min()</code> i <code>max()</code> nie mają sensu — zwróć <code>null</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function podsumowanie(array $liczby): array
{
    $ile = count($liczby);

    if ($ile === 0) {
        return [
            'suma' => 0,
            'srednia' => 0,
            'min' => null,
            'max' => null,
            'ile' => 0,
        ];
    }

    $suma = array_sum($liczby);

    return [
        'suma' => $suma,
        'srednia' => $suma / $ile,
        'min' => min($liczby),
        'max' => max($liczby),
        'ile' => $ile,
    ];
}
PHP,
                'tests' => [
                    [
                        'name' => 'Podsumowuje kilka liczb',
                        'mode' => 'call',
                        'expr' => 'podsumowanie([2, 4, 6])',
                        'expect' => ['suma' => 12, 'srednia' => 4, 'min' => 2, 'max' => 6, 'ile' => 3],
                    ],
                    [
                        'name' => 'Obsługuje jedną liczbę',
                        'mode' => 'call',
                        'expr' => 'podsumowanie([7])',
                        'expect' => ['suma' => 7, 'srednia' => 7, 'min' => 7, 'max' => 7, 'ile' => 1],
                    ],
                    [
                        'name' => 'Obsługuje pustą tablicę',
                        'mode' => 'call',
                        'expr' => 'podsumowanie([])',
                        'expect' => ['suma' => 0, 'srednia' => 0, 'min' => null, 'max' => null, 'ile' => 0],
                    ],
                    [
                        'name' => 'Liczy ułamki',
                        'mode' => 'call',
                        'expr' => 'podsumowanie([1, 2, 4])',
                        'expect' => ['suma' => 7, 'srednia' => 2.3333333333333335, 'min' => 1, 'max' => 4, 'ile' => 3],
                    ],
                ],
            ],
        ],
    ],
];
