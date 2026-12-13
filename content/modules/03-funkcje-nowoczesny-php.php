<?php

declare(strict_types=1);

return [
    'id' => 'funkcje-nowoczesny-php',
    'title' => 'Funkcje i nowoczesny PHP',
    'subtitle' => 'Domknięcia, generatory, PHP 8.4',
    'description' => 'Wejdź na wyższy poziom: funkcje wyższego rzędu, referencje, named arguments, generatory i najnowsze API języka.',
    'outcome' => 'Będziesz pisać elastyczny, nowoczesny kod zamiast powielać pętle i tablice.',
    'level' => 'Średni',
    'color' => '#f472b6',
    'icon' => 'function',
    'lessons' => [
        [
            'id' => 'domkniecia',
            'title' => 'Domknięcia i funkcje strzałkowe',
            'summary' => 'Stan zamknięty w funkcji, use oraz pierwsza klasa funkcji.',
            'minutes' => 18,
            'xp' => 35,
            'objectives' => [
                'Tworzyć funkcje anonimowe i domknięcia',
                'Przechwytywać zmienne przez use oraz przez referencję',
                'Stosować funkcje strzałkowe i first-class callable',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Funkcja anonimowa (domknięcie) to funkcja bez nazwy, którą można przypisać do zmiennej, przekazać jako argument lub zwrócić z innej funkcji. Domknięcia są podstawą programowania funkcyjnego i elastycznych API.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Domknięcie ze stanem',
                    'code' => <<<'PHP'
<?php

function stworzLicznik(int $start = 0): Closure
{
    $wartosc = $start;

    return function () use (&$wartosc): int {
        return $wartosc++;
    };
}

$licznik = stworzLicznik(10);
echo $licznik(); // 10
echo $licznik(); // 11
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Słowo <code>use</code> przenosi zmienną z otaczającego zakresu do wnętrza domknięcia. Domyślnie jest to kopia. <code>&amp;$wartosc</code> przekazuje referencję, dzięki czemu domknięcie może modyfikować oryginał i pamiętać stan między wywołaniami.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Funkcje strzałkowe',
                    'code' => <<<'PHP'
<?php

$ceny = [100, 50, 20];
$podatki = array_map(fn (float $cena): float => $cena * 0.23, $ceny);

$dodaj = fn (int $a, int $b): int => $a + $b;

// first-class callable syntax (PHP 8.1)
$dlugosc = strlen(...);
echo $dlugosc('PHP');
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Kiedy domknięcie, a kiedy metoda?',
                    'html' => 'Domknięcie jest świetne do krótkiej logiki przekazywanej dalej. Jeśli logika ma nazwę, jest testowana osobno lub ma wielu klientów — zrób z niej metodę lub funkcję. Czytelność wygrywa z modą.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj fabrykę liczników z pamięcią stanu.',
                'instructions' => '<p>Napisz funkcję <code>stworzLicznik(int $start = 0, int $krok = 1): Closure</code>. Zwrócone domknięcie przy każdym wywołaniu zwraca bieżącą wartość, a następnie zwiększa ją o <code>$krok</code>.</p><ul><li><code>$c = stworzLicznik(10, 2);</code> → <code>$c()</code> daje 10, kolejne wywołania 12, 14.</li><li>Dwa liczniki muszą mieć niezależny stan.</li><li>Użyj <code>use (&amp;$wartosc)</code>.</li></ul>',
                'filename' => 'licznik.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function stworzLicznik(int $start = 0, int $krok = 1): Closure
{
    $wartosc = $start;

    return function () use ($wartosc, $krok): int {
        return $wartosc;
    };
}

PHP,
                'hints' => [
                    'Zwróć wartość, a dopiero potem ją zwiększ — chyba że chcesz zacząć od <code>$start + $krok</code>.',
                    'Przechwyć <code>$wartosc</code> przez referencję: <code>use (&amp;$wartosc, $krok)</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function stworzLicznik(int $start = 0, int $krok = 1): Closure
{
    $wartosc = $start;

    return function () use (&$wartosc, $krok): int {
        $wynik = $wartosc;
        $wartosc += $krok;
        return $wynik;
    };
}
PHP,
                'tests' => [
                    [
                        'name' => 'Liczy od 10 z krokiem 2',
                        'mode' => 'call',
                        'expr' => '(function (): array { $c = stworzLicznik(10, 2); return [$c(), $c(), $c()]; })()',
                        'expect' => [10, 12, 14],
                    ],
                    [
                        'name' => 'Domyślnie startuje od 0',
                        'mode' => 'call',
                        'expr' => '(function (): array { $c = stworzLicznik(); return [$c(), $c(), $c()]; })()',
                        'expect' => [0, 1, 2],
                    ],
                    [
                        'name' => 'Liczniki są niezależne',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = stworzLicznik(); $b = stworzLicznik(5); return [$a(), $b(), $a()]; })()',
                        'expect' => [0, 5, 1],
                    ],
                    [
                        'name' => 'Używa use przez referencję',
                        'mode' => 'source',
                        'pattern' => '/use\s*\(\s*&\$/',
                        'message' => 'Przechwyć stan przez referencję: use (&$wartosc).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'argumenty',
            'title' => 'Argumenty i named arguments',
            'summary' => 'Wartości domyślne, named arguments i czytelne API.',
            'minutes' => 18,
            'xp' => 35,
            'objectives' => [
                'Projektować funkcje z wartościami domyślnymi',
                'Wywoływać funkcje z named arguments',
                'Formatować wartości pieniężne w kontrolowany sposób',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP pozwala nadawać parametrom wartości domyślne. Od PHP 8.0 możesz też wywoływać funkcje z nazwami argumentów: <code>formatujCene(kwota: 10, waluta: "EUR")</code>. Dzięki temu wywołanie jest czytelniejsze, a kolejność argumentów mniej istotna.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Named arguments',
                    'code' => <<<'PHP'
<?php

function wyslij(string $do, string $temat = 'Bez tematu', bool $pilne = false): void
{
    // ...
}

wyslij('ala@example.com', pilne: true);
wyslij(do: 'ola@example.com', temat: 'Faktura');
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nazwy są częścią API',
                    'html' => 'Zmiana nazwy parametru może zepsuć wywołania z named arguments u klientów. Traktuj nazwy parametrów publicznych funkcji jak część kontraktu. W bibliotekach zmieniaj je ostrożnie, najlepiej przez deprecację.',
                ],
                [
                    'type' => 'p',
                    'html' => 'Do formatowania pieniędzy używaj <code>number_format()</code> z jawnymi separatorami. Domyślne ustawienia zależą od locale w niektórych funkcjach, więc w aplikacjach finansowych lepiej być explicit. Pamiętaj też, że kwoty pieniężne często przechowuje się w najmniejszych jednostkach (groszach) jako liczby całkowite — unika to błędów zaokrągleń.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'number_format',
                    'code' => <<<'PHP'
<?php

echo number_format(1234.5, 2, ',', ' '); // 1 234,50
echo number_format(12.5, 0, ',', '');    // 13
PHP,
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz formater cen z wartościami domyślnymi.',
                'instructions' => '<p>Zaimplementuj <code>formatujCene(float $kwota, string $waluta = "PLN", int $miejsca = 2, bool $separator = true): string</code>.</p><ul><li>Separatorem dziesiętnym jest przecinek.</li><li>Separator tysięcy to spacja, gdy <code>$separator</code> jest <code>true</code>; w przeciwnym razie brak separatora.</li><li>Na końcu dopisz spację i kod waluty.</li><li><code>formatujCene(1234.5)</code> → <code>1 234,50 PLN</code></li><li><code>formatujCene(kwota: 12.5, miejsca: 0)</code> → <code>13 PLN</code></li></ul>',
                'filename' => 'ceny.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function formatujCene(
    float $kwota,
    string $waluta = 'PLN',
    int $miejsca = 2,
    bool $separator = true
): string {
    // number_format + waluta
}

PHP,
                'hints' => [
                    'Sygnatura <code>number_format($kwota, $miejsca, \',\', $separator ? \' \' : \'\')</code> załatwia większość pracy.',
                    'Pamiętaj o spacji między kwotą a walutą.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function formatujCene(
    float $kwota,
    string $waluta = 'PLN',
    int $miejsca = 2,
    bool $separator = true
): string {
    $sformatowana = number_format($kwota, $miejsca, ',', $separator ? ' ' : '');

    return $sformatowana . ' ' . $waluta;
}
PHP,
                'tests' => [
                    ['name' => 'Domyślne PLN', 'mode' => 'call', 'expr' => 'formatujCene(1234.5)', 'expect' => '1 234,50 PLN'],
                    ['name' => 'Named arguments bez miejsc po przecinku', 'mode' => 'call', 'expr' => 'formatujCene(kwota: 12.5, miejsca: 0)', 'expect' => '13 PLN'],
                    ['name' => 'Inna waluta i brak separatora tysięcy', 'mode' => 'call', 'expr' => 'formatujCene(1234.5, waluta: "EUR", separator: false)', 'expect' => '1234,50 EUR'],
                    ['name' => 'Zero', 'mode' => 'call', 'expr' => 'formatujCene(0, "USD")', 'expect' => '0,00 USD'],
                ],
            ],
        ],
        [
            'id' => 'referencje',
            'title' => 'Zakres, referencje i kopiowanie',
            'summary' => 'Kiedy PHP kopiuje dane, a kiedy przekazuje referencję.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Rozumieć copy-on-write i przekazywanie przez wartość',
                'Świadomie używać parametrów przez referencję',
                'Unikać pułapek foreach z referencją',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP przekazuje argumenty przez wartość. Tablica nie jest kopiowana od razu — obowiązuje copy-on-write: dopóki nikt jej nie modyfikuje, obie zmienne mogą wskazywać te same dane. Dopiero przy zapisie powstaje kopia. Dlatego zmiana tablicy w funkcji nie wpływa na oryginał, chyba że parametr jest referencją.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Wartość vs referencja',
                    'code' => <<<'PHP'
<?php

function dodajDoKopii(array $dane): void
{
    $dane[] = 'nowy';
}

function dodajDoOryginalu(array &$dane): void
{
    $dane[] = 'nowy';
}

$lista = ['stary'];
dodajDoKopii($lista);        // bez efektu
dodajDoOryginalu($lista);    // ['stary', 'nowy']
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Obiekty zachowują się inaczej: zmienna przechowuje identyfikator obiektu, więc przekazanie obiektu przez wartość nadal pozwala modyfikować jego właściwości. Referencja na obiekcie jest potrzebna tylko wtedy, gdy chcesz podmienić cały obiekt w zmiennej wywołującego.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Pułapka foreach (&$x)',
                    'html' => 'Po pętli <code>foreach ($tablica as &amp;$element)</code> zmienna <code>$element</code> nadal wskazuje ostatni element. Kolejna pętla może go nadpisać. Zawsze wywołuj <code>unset($element)</code> po zakończeniu iteracji przez referencję.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Bezpieczna zmiana w miejscu',
                    'code' => <<<'PHP'
<?php

function podwoj(array &$liczby): void
{
    foreach ($liczby as &$liczba) {
        $liczba *= 2;
    }
    unset($liczba);
}
PHP,
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz funkcje, które naprawdę zmieniają argumenty.',
                'instructions' => '<p>Zaimplementuj dwie funkcje:</p><ul><li><code>zamien(mixed &amp;$a, mixed &amp;$b): void</code> — zamienia wartości miejscami,</li><li><code>inkrementujWszystkie(array &amp;$liczby): void</code> — zwiększa każdą liczbę o 1, modyfikując oryginalną tablicę.</li></ul><p>Funkcje nie zwracają wartości. Test sprawdzi stan zmiennych po wywołaniu.</p>',
                'filename' => 'referencje.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function zamien(mixed &$a, mixed &$b): void
{
    // ...
}

function inkrementujWszystkie(array &$liczby): void
{
    // ...
}

PHP,
                'hints' => [
                    'Do zamiany użyj zmiennej tymczasowej.',
                    'W drugiej funkcji możesz iterować przez referencję, ale pamiętaj o <code>unset()</code>.',
                ],
                'solution' => <<<'PHP'
<?php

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
}
PHP,
                'tests' => [
                    [
                        'name' => 'Zamienia teksty',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = "A"; $b = "B"; zamien($a, $b); return [$a, $b]; })()',
                        'expect' => ['B', 'A'],
                    ],
                    [
                        'name' => 'Zamienia liczby',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = 1; $b = 2; zamien($a, $b); return [$a, $b]; })()',
                        'expect' => [2, 1],
                    ],
                    [
                        'name' => 'Inkrementuje oryginalną tablicę',
                        'mode' => 'call',
                        'expr' => '(function (): array { $x = [1, 2, 3]; inkrementujWszystkie($x); return $x; })()',
                        'expect' => [2, 3, 4],
                    ],
                    [
                        'name' => 'Pusta tablica pozostaje pusta',
                        'mode' => 'call',
                        'expr' => '(function (): array { $x = []; inkrementujWszystkie($x); return $x; })()',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Parametry są przekazywane przez referencję',
                        'mode' => 'source',
                        'pattern' => '/function\s+\w+\s*\([^)]*&\$/s',
                        'message' => 'Użyj parametrów przez referencję (&$a, &$b).',
                    ],
                ],
            ],
        ],
        [
            'id' => 'generatory',
            'title' => 'Generatory i leniwe przetwarzanie',
            'summary' => 'yield, oszczędzanie pamięci i strumienie danych.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Tworzyć generatory z yield',
                'Przetwarzać dane bez ładowania całej kolekcji do pamięci',
                'Obsługiwać kierunek i krok iteracji',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Generator to funkcja, która zamiast zwracać całą tablicę, produkuje wartości po jednej. Używa <code>yield</code> i zachowuje swój stan między odczytami. Dzięki temu można przetwarzać ogromne pliki lub strumienie danych przy stałym zużyciu pamięci.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Generator liczb',
                    'code' => <<<'PHP'
<?php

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

$tablica = iterator_to_array(liczby(1, 3)); // [1, 2, 3]
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Generator nie wykonuje całego ciała od razu. Kod do pierwszego <code>yield</code> uruchamia się przy pierwszym odczycie, a kolejne fragmenty dopiero przy następnych. To idealne rozwiązanie dla strumieni, paginacji i pipeline’ów, gdzie nie chcemy materializować całej kolekcji.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie iteruj generatora dwa razy',
                    'html' => 'Generator jest jednorazowy. Po przejściu do końca nie można go przewinąć. Jeśli potrzebujesz wielokrotnego dostępu, zwróć tablicę albo utwórz nowy generator. <code>iterator_to_array()</code> materializuje wynik i zużywa pamięć proporcjonalnie do liczby elementów.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz generator zakresu z krokiem dodatnim lub ujemnym.',
                'instructions' => '<p>Zaimplementuj <code>zakres(int $start, int $koniec, int $krok = 1): Generator</code>.</p><ul><li>Dla kroku dodatniego zwracaj liczby od <code>$start</code> do <code>$koniec</code> włącznie.</li><li>Dla kroku ujemnego iteruj w dół.</li><li>Jeśli kierunek jest niezgodny z zakresem, nie zwracaj nic.</li><li>Dla <code>$krok === 0</code> rzuć <code>InvalidArgumentException</code>.</li><li>Użyj <code>yield</code>.</li></ul>',
                'filename' => 'zakres.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function zakres(int $start, int $koniec, int $krok = 1): Generator
{
    if ($krok === 0) {
        throw new InvalidArgumentException('Krok nie może być zerem.');
    }

    // yield ...
}

PHP,
                'hints' => [
                    'Rozdziel przypadek <code>$krok &gt; 0</code> i <code>$krok &lt; 0</code>.',
                    'Warunek pętli dla dodatniego kroku to <code>$i &lt;= $koniec</code>, a dla ujemnego <code>$i &gt;= $koniec</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function zakres(int $start, int $koniec, int $krok = 1): Generator
{
    if ($krok === 0) {
        throw new InvalidArgumentException('Krok nie może być zerem.');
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
}
PHP,
                'tests' => [
                    ['name' => 'Zakres rosnący', 'mode' => 'call', 'expr' => 'iterator_to_array(zakres(1, 5))', 'expect' => [1, 2, 3, 4, 5]],
                    ['name' => 'Krok 2', 'mode' => 'call', 'expr' => 'iterator_to_array(zakres(1, 5, 2))', 'expect' => [1, 3, 5]],
                    ['name' => 'Krok ujemny', 'mode' => 'call', 'expr' => 'iterator_to_array(zakres(5, 1, -2))', 'expect' => [5, 3, 1]],
                    ['name' => 'Niezgodny kierunek', 'mode' => 'call', 'expr' => 'iterator_to_array(zakres(5, 1))', 'expect' => []],
                    ['name' => 'Krok zero rzuca wyjątek', 'mode' => 'call', 'expr' => 'iterator_to_array(zakres(1, 5, 0))', 'throws' => 'InvalidArgumentException'],
                    ['name' => 'Używa yield', 'mode' => 'source', 'pattern' => '/\byield\b/', 'message' => 'Zbuduj generator z użyciem yield.'],
                ],
            ],
        ],
        [
            'id' => 'php84',
            'title' => 'PHP 8.4 w praktyce',
            'summary' => 'Nowe funkcje tablicowe, json_validate i nowoczesne API.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Wykorzystywać array_find, array_any i array_all',
                'Walidować JSON bez dekodowania przez json_validate',
                'Pisać kod zgodny z najnowszym PHP',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP 8.4 wnosi wygodne funkcje, które wcześniej wymagały własnych pętli. <code>array_find()</code> zwraca pierwszą wartość spełniającą predykat (albo <code>null</code>), <code>array_any()</code> sprawdza, czy choć jeden element pasuje, a <code>array_all()</code> — czy wszystkie. <code>json_validate()</code> pozwala sprawdzić poprawność JSON bez tworzenia tablicy.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Nowe funkcje PHP 8.4',
                    'code' => <<<'PHP'
<?php

$liczby = [1, 3, 4, 7];

$pierwszaParzysta = array_find($liczby, fn (int $n): bool => $n % 2 === 0); // 4
$czyJestDuza = array_any($liczby, fn (int $n): bool => $n > 6);             // true
$wszystkieDodatnie = array_all($liczby, fn (int $n): bool => $n > 0);       // true

if (json_validate('{"ok":true}')) {
    $dane = json_decode('{"ok":true}', true);
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'PHP 8.4 wprowadza też <em>property hooks</em> (logikę przy odczycie i zapisie właściwości), asymetryczną widoczność (<code>public private(set)</code>) oraz krótsze tworzenie obiektów bez nawiasów w łańcuchach. Te mechanizmy warto znać, ale nie musisz ich nadużywać — starsze, prostsze konstrukcje często są czytelniejsze.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Asymetryczna widoczność (PHP 8.4)',
                    'code' => <<<'PHP'
<?php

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
// $portfel->saldo = 999; // błąd: zapis tylko wewnątrz klasy
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Sprawdzaj wersję środowiska',
                    'html' => 'Nowe funkcje działają tylko na odpowiedniej wersji PHP. W bibliotekach deklaruj wymaganie w <code>composer.json</code> (<code>"php": ">=8.4"</code>), a w aplikacji upewnij się, że serwer i CI używają tej samej wersji. W przeciwnym razie kod działa lokalnie, a sypie się na produkcji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zweryfikuj uczestników przez json_validate i array_find.',
                'instructions' => '<p>Napisz funkcję <code>sprawdzUczestnikow(string $json): array</code>, która zwraca:</p><ul><li><code>["json" =&gt; false, "blad" =&gt; "Nieprawidłowy JSON"]</code> dla błędnego JSON-a,</li><li><code>["json" =&gt; true, "blad" =&gt; null]</code>, gdy wszystkie adresy e-mail są poprawne,</li><li><code>["json" =&gt; true, "blad" =&gt; "Ola"]</code>, gdy pierwszy błędny rekord ma <code>name</code> równe <code>Ola</code>.</li></ul><p>Wejście to tablica obiektów z polami <code>name</code> i <code>email</code>. Użyj <code>json_validate()</code> oraz <code>array_find()</code>.</p>',
                'filename' => 'php84.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function sprawdzUczestnikow(string $json): array
{
    // 1. json_validate
    // 2. json_decode
    // 3. array_find + filter_var
}

PHP,
                'hints' => [
                    '<code>json_validate($json)</code> zwraca bool i nie tworzy tablicy.',
                    'Predykat: <code>!filter_var($u["email"] ?? "", FILTER_VALIDATE_EMAIL)</code>.',
                    'Po znalezieniu rekordu zwróć <code>$rekord["name"] ?? "Nieznany"</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function sprawdzUczestnikow(string $json): array
{
    if (!json_validate($json)) {
        return ['json' => false, 'blad' => 'Nieprawidłowy JSON'];
    }

    $dane = json_decode($json, true);
    if (!is_array($dane)) {
        return ['json' => false, 'blad' => 'Nieprawidłowy JSON'];
    }

    $blad = array_find(
        $dane,
        static fn (mixed $uczestnik): bool => !is_array($uczestnik)
            || !filter_var($uczestnik['email'] ?? '', FILTER_VALIDATE_EMAIL)
    );

    return [
        'json' => true,
        'blad' => $blad === null ? null : (string) ($blad['name'] ?? 'Nieznany'),
    ];
}
PHP,
                'tests' => [
                    [
                        'name' => 'Wszystkie adresy są poprawne',
                        'mode' => 'call',
                        'expr' => 'sprawdzUczestnikow(\'[{"name":"Ala","email":"ala@example.com"},{"name":"Ola","email":"ola@example.com"}]\')',
                        'expect' => ['json' => true, 'blad' => null],
                    ],
                    [
                        'name' => 'Zwraca pierwszego błędnego uczestnika',
                        'mode' => 'call',
                        'expr' => 'sprawdzUczestnikow(\'[{"name":"Ala","email":"ala@example.com"},{"name":"Ola","email":"zly"}]\')',
                        'expect' => ['json' => true, 'blad' => 'Ola'],
                    ],
                    [
                        'name' => 'Wykrywa błędny JSON',
                        'mode' => 'call',
                        'expr' => 'sprawdzUczestnikow(\'{"name":\')',
                        'expect' => ['json' => false, 'blad' => 'Nieprawidłowy JSON'],
                    ],
                    [
                        'name' => 'Pusta tablica jest poprawna',
                        'mode' => 'call',
                        'expr' => 'sprawdzUczestnikow(\'[]\')',
                        'expect' => ['json' => true, 'blad' => null],
                    ],
                    [
                        'name' => 'Używa json_validate i array_find',
                        'mode' => 'source',
                        'pattern' => '/json_validate\s*\([\s\S]*array_find\s*\(/',
                        'message' => 'W rozwiązaniu użyj json_validate oraz array_find.',
                    ],
                ],
            ],
        ],
    ],
];
