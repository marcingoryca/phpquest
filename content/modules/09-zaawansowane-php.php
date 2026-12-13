<?php

declare(strict_types=1);

return [
    'id' => 'zaawansowane-php',
    'title' => 'Zaawansowane PHP',
    'subtitle' => 'Refleksja, SPL, kryptografia i włókna',
    'description' => 'Wejdź w głąb języka: atrybuty i refleksja, struktury SPL, podpisy HMAC, pamięć podręczna oraz współbieżność przez Fiber.',
    'outcome' => 'Będziesz wykorzystywać zaawansowane API PHP świadomie, a nie tylko znać je ze słyszenia.',
    'level' => 'Ekspert',
    'color' => '#f97316',
    'icon' => 'sparkles',
    'lessons' => [
        [
            'id' => 'atrybuty',
            'title' => 'Atrybuty i refleksja',
            'summary' => 'Metadane w kodzie i odczyt przez Reflection API.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Definiować własne atrybuty',
                'Odczytywać atrybuty przez ReflectionProperty',
                'Wykorzystywać metadane do walidacji i mapowania',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Atrybuty (PHP 8.0) to metadane dołączone do klas, metod, właściwości lub parametrów. Same w sobie nic nie robią — dopiero kod czytający je przez Reflection API nadaje im znaczenie. Frameworki używają ich do routingu, walidacji, mapowania ORM i wstrzykiwania zależności.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Definicja i użycie atrybutu',
                    'code' => <<<'PHP'
<?php

#[Attribute(Attribute::TARGET_PROPERTY)]
final class MaxDlugosc
{
    public function __construct(public int $max)
    {
    }
}

final class Produkt
{
    #[MaxDlugosc(120)]
    public string $nazwa;
}

$refleksja = new ReflectionProperty(Produkt::class, 'nazwa');
$atrybuty = $refleksja->getAttributes(MaxDlugosc::class);

$max = $atrybuty[0]->newInstance()->max; // 120
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => '<code>getAttributes()</code> zwraca listę obiektów <code>ReflectionAttribute</code>. Dopiero <code>newInstance()</code> tworzy instancję atrybutu i sprawdza jego klasę. Dlatego błąd w nazwie atrybutu może pojawić się dopiero przy odczycie, a nie przy deklaracji klasy. Refleksja jest kosztowna — w hot path cachuj wynik.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Atrybuty zamiast konfiguracji',
                    'html' => 'Atrybuty świetnie nadają się do metadanych blisko kodu: <code>#[Route("/users")]</code>, <code>#[Column(type: "string")]</code>, <code>#[MaxDlugosc(120)]</code>. Nie zastępują jednak logiki biznesowej. Jeśli atrybut wymaga skomplikowanego zachowania, rozważ jawny serwis lub fabrykę.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Odczytaj limit długości z atrybutu właściwości.',
                'instructions' => '<p>Zaimplementuj:</p><ul><li>atrybut <code>MaxDlugosc</code> z właściwością <code>public int $max</code>, dozwolony tylko na właściwościach;</li><li>funkcję <code>odczytajOgraniczenie(string $klasa, string $wlasciwosc): ?int</code>.</li></ul><p>Funkcja zwraca wartość <code>max</code> z atrybutu lub <code>null</code>, gdy atrybutu nie ma. Jeśli klasa lub właściwość nie istnieje, rzuć <code>InvalidArgumentException</code>.</p>',
                'filename' => 'atrybuty.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

#[Attribute(Attribute::TARGET_PROPERTY)]
final class MaxDlugosc
{
    public function __construct(public int $max)
    {
    }
}

function odczytajOgraniczenie(string $klasa, string $wlasciwosc): ?int
{
    // ReflectionProperty + getAttributes
}

PHP,
                'hints' => [
                    'Sprawdź <code>class_exists($klasa)</code> i <code>(new ReflectionClass($klasa))-&gt;hasProperty($wlasciwosc)</code>.',
                    'Pobierz <code>getAttributes(MaxDlugosc::class)</code> i wywołaj <code>newInstance()</code> na pierwszym wyniku.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

#[Attribute(Attribute::TARGET_PROPERTY)]
final class MaxDlugosc
{
    public function __construct(public int $max)
    {
    }
}

function odczytajOgraniczenie(string $klasa, string $wlasciwosc): ?int
{
    if (!class_exists($klasa)) {
        throw new InvalidArgumentException('Klasa nie istnieje.');
    }

    $refleksja = new ReflectionClass($klasa);
    if (!$refleksja->hasProperty($wlasciwosc)) {
        throw new InvalidArgumentException('Właściwość nie istnieje.');
    }

    $atrybuty = $refleksja->getProperty($wlasciwosc)->getAttributes(MaxDlugosc::class);
    if ($atrybuty === []) {
        return null;
    }

    return $atrybuty[0]->newInstance()->max;
}
PHP,
                'tests' => [
                    [
                        'name' => 'Odczytuje limit z atrybutu',
                        'mode' => 'call',
                        'setup' => 'class ProduktTestowy { #[MaxDlugosc(10)] public string $nazwa; public string $opis; }',
                        'expr' => 'odczytajOgraniczenie(ProduktTestowy::class, "nazwa")',
                        'expect' => 10,
                    ],
                    [
                        'name' => 'Brak atrybutu daje null',
                        'mode' => 'call',
                        'setup' => 'class ProduktTestowy { #[MaxDlugosc(10)] public string $nazwa; public string $opis; }',
                        'expr' => 'odczytajOgraniczenie(ProduktTestowy::class, "opis")',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Nieistniejąca właściwość rzuca wyjątek',
                        'mode' => 'call',
                        'setup' => 'class ProduktTestowy { public string $nazwa; }',
                        'expr' => 'odczytajOgraniczenie(ProduktTestowy::class, "nie_ma")',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Nieistniejąca klasa rzuca wyjątek',
                        'mode' => 'call',
                        'expr' => 'odczytajOgraniczenie("NieMaTakiejKlasy", "x")',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Używa ReflectionProperty',
                        'mode' => 'source',
                        'pattern' => '/getAttributes\\s*\\([\\s\\S]*newInstance\\s*\\(/',
                        'message' => 'Odczytaj atrybut przez getAttributes i newInstance.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'spl',
            'title' => 'SPL i interfejsy kolekcji',
            'summary' => 'Countable, IteratorAggregate i struktury danych.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Implementować Countable i IteratorAggregate',
                'Iterować własne obiekty przez foreach',
                'Używać ArrayIterator i struktur SPL',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'SPL (Standard PHP Library) to zestaw interfejsów i struktur wbudowanych w PHP. <code>Countable</code> pozwala użyć <code>count()</code> na obiekcie, <code>IteratorAggregate</code> — iterować go przez <code>foreach</code>, a <code>ArrayAccess</code> — sięgać po elementy przez nawiasy. Dzięki nim własna kolekcja zachowuje się jak tablica.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Kolekcja zgodna z SPL',
                    'code' => <<<'PHP'
<?php

final class Kolekcja implements Countable, IteratorAggregate
{
    private array $elementy = [];

    public function dodaj(mixed $element): void
    {
        $this->elementy[] = $element;
    }

    public function count(): int
    {
        return count($this->elementy);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->elementy);
    }
}

$k = new Kolekcja();
$k->dodaj('PHP');
echo count($k); // 1

foreach ($k as $element) {
    echo $element;
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'SPL dostarcza też gotowe struktury: <code>SplStack</code> (LIFO), <code>SplQueue</code> (FIFO), <code>SplPriorityQueue</code>, <code>SplFixedArray</code> i <code>SplObjectStorage</code>. Nie zawsze są szybsze od tablic, ale wyrażają intencję i mają gotowe API. Wybieraj je, gdy semantyka struktury jest istotna.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Interfejsy zamiast konkretów',
                    'html' => 'Jeśli funkcja przyjmuje <code>iterable</code> lub <code>Traversable</code>, działa zarówno z tablicą, jak i generatorem czy kolekcją SPL. To elastyczniejsze niż wymaganie konkretnej klasy i ułatwia testowanie.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj kolekcję zgodną z Countable i IteratorAggregate.',
                'instructions' => '<p>Zaimplementuj klasę <code>Kolekcja</code>:</p><ul><li>implementuje <code>Countable</code> i <code>IteratorAggregate</code>;</li><li><code>dodaj(mixed $element): void</code> dodaje element na koniec;</li><li><code>count(): int</code> zwraca liczbę elementów;</li><li><code>getIterator(): Traversable</code> zwraca <code>ArrayIterator</code> po elementach;</li><li><code>map(callable $funkcja): array</code> zwraca tablicę wyników funkcji dla każdego elementu.</li></ul>',
                'filename' => 'kolekcja.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

final class Kolekcja implements Countable, IteratorAggregate
{
    private array $elementy = [];

    public function dodaj(mixed $element): void
    {
        // ...
    }

    // count, getIterator, map
}

PHP,
                'hints' => [
                    'W <code>count()</code> użyj <code>count($this-&gt;elementy)</code>.',
                    'W <code>getIterator()</code> zwróć <code>new ArrayIterator($this-&gt;elementy)</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

final class Kolekcja implements Countable, IteratorAggregate
{
    private array $elementy = [];

    public function dodaj(mixed $element): void
    {
        $this->elementy[] = $element;
    }

    public function count(): int
    {
        return count($this->elementy);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->elementy);
    }

    public function map(callable $funkcja): array
    {
        return array_map($funkcja, $this->elementy);
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Liczy elementy',
                        'mode' => 'call',
                        'expr' => '(function (): int { $k = new Kolekcja(); $k->dodaj("A"); $k->dodaj("B"); return count($k); })()',
                        'expect' => 2,
                    ],
                    [
                        'name' => 'Iteruje przez foreach',
                        'mode' => 'call',
                        'expr' => '(function (): array { $k = new Kolekcja(); $k->dodaj(1); $k->dodaj(2); $out = []; foreach ($k as $v) { $out[] = $v; } return $out; })()',
                        'expect' => [1, 2],
                    ],
                    [
                        'name' => 'Mapuje elementy',
                        'mode' => 'call',
                        'expr' => '(function (): array { $k = new Kolekcja(); $k->dodaj(1); $k->dodaj(2); return $k->map(fn (int $n): int => $n * 10); })()',
                        'expect' => [10, 20],
                    ],
                    [
                        'name' => 'Pusta kolekcja',
                        'mode' => 'call',
                        'expr' => '(function (): array { $k = new Kolekcja(); return [count($k), iterator_to_array($k->getIterator())]; })()',
                        'expect' => [0, []],
                    ],
                    [
                        'name' => 'Implementuje Countable i IteratorAggregate',
                        'mode' => 'source',
                        'pattern' => '/implements\\s+Countable\\s*,\\s*IteratorAggregate/',
                        'message' => 'Klasa ma implementować Countable i IteratorAggregate.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'kryptografia',
            'title' => 'Kryptografia w aplikacjach',
            'summary' => 'Losowe tokeny, hasła i podpisy HMAC.',
            'minutes' => 24,
            'xp' => 50,
            'objectives' => [
                'Generować bezpieczne tokeny przez random_bytes',
                'Podpisywać dane przez hash_hmac',
                'Porównywać sekrety w stałym czasie przez hash_equals',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Bezpieczeństwo kryptograficzne zaczyna się od porządnej losowości. <code>random_bytes()</code> korzysta z CSPRNG i nadaje się do tokenów sesji, linków resetowania hasła i kluczy API. <code>rand()</code> i <code>mt_rand()</code> nie są kryptograficznie bezpieczne — nie używaj ich do sekretów.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Token i hash hasła',
                    'code' => <<<'PHP'
<?php

$token = bin2hex(random_bytes(32)); // 64 znaki hex

$hash = password_hash('tajne-haslo', PASSWORD_DEFAULT);
$czyPoprawne = password_verify('tajne-haslo', $hash);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Do podpisywania danych (np. webhooków, tokenów bezstanowych) użyj HMAC: <code>hash_hmac("sha256", $dane, $sekret)</code>. Odbiorca liczy podpis ponownie i porównuje przez <code>hash_equals()</code>, które działa w stałym czasie i nie zdradza długości wspólnego prefiksu. Zwykłe <code>===</code> może być podatne na ataki czasowe.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie wymyślaj własnej kryptografii',
                    'html' => 'Nie buduj własnych szyfrów ani schematów podpisu. Używaj sprawdzonych bibliotek i funkcji: <code>sodium_*</code>, <code>openssl_*</code>, <code>password_hash()</code>. Klucze trzymaj poza kodem i rotuj je po incydencie. Szyfrowanie bez uwierzytelnienia (sam AES-CBC) nie wystarcza.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Podpisz dane HMAC i zweryfikuj podpis.',
                'instructions' => '<p>Zaimplementuj:</p><ul><li><code>podpisz(array $dane, string $sekret): string</code> — JSON bez escapowania Unicode i ukośników, podpis HMAC-SHA256 w hex;</li><li><code>zweryfikujPodpis(array $dane, string $podpis, string $sekret): bool</code> — porównanie w stałym czasie przez <code>hash_equals()</code>.</li></ul><p>Podpis musi być deterministyczny dla tych samych danych i sekretu. Zmiana danych lub sekretu ma dawać <code>false</code>.</p>',
                'filename' => 'podpis.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function podpisz(array $dane, string $sekret): string
{
    // json_encode + hash_hmac
}

function zweryfikujPodpis(array $dane, string $podpis, string $sekret): bool
{
    // hash_equals
}

PHP,
                'hints' => [
                    'Użyj <code>json_encode($dane, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)</code>.',
                    'W weryfikacji porównaj <code>podpisz($dane, $sekret)</code> z <code>$podpis</code> przez <code>hash_equals()</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function podpisz(array $dane, string $sekret): string
{
    $json = json_encode(
        $dane,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    );

    return hash_hmac('sha256', $json, $sekret);
}

function zweryfikujPodpis(array $dane, string $podpis, string $sekret): bool
{
    return hash_equals(podpisz($dane, $sekret), $podpis);
}
PHP,
                'tests' => [
                    [
                        'name' => 'Poprawny podpis przechodzi weryfikację',
                        'mode' => 'call',
                        'expr' => 'zweryfikujPodpis(["id" => 1, "kwota" => 100], podpisz(["id" => 1, "kwota" => 100], "tajne"), "tajne")',
                        'expect' => true,
                    ],
                    [
                        'name' => 'Zmienione dane nie przechodzą',
                        'mode' => 'call',
                        'expr' => 'zweryfikujPodpis(["id" => 2, "kwota" => 100], podpisz(["id" => 1, "kwota" => 100], "tajne"), "tajne")',
                        'expect' => false,
                    ],
                    [
                        'name' => 'Zły sekret nie przechodzi',
                        'mode' => 'call',
                        'expr' => 'zweryfikujPodpis(["id" => 1], podpisz(["id" => 1], "tajne"), "inne")',
                        'expect' => false,
                    ],
                    [
                        'name' => 'Podpis jest 64-znakowym hexem',
                        'mode' => 'call',
                        'expr' => 'preg_match("/^[0-9a-f]{64}$/", podpisz(["a" => "ż"], "k"))',
                        'expect' => 1,
                    ],
                    [
                        'name' => 'Używa hash_equals',
                        'mode' => 'source',
                        'pattern' => '/hash_equals\\s*\\(/',
                        'message' => 'Porównuj podpisy przez hash_equals.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'wydajnosc',
            'title' => 'Wydajność i pamięć podręczna',
            'summary' => 'Memoizacja, koszt obliczeń i świadome cache.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Unikać powtarzalnych obliczeń przez memoizację',
                'Rozumieć koszt pamięci i unieważniania cache',
                'Projektować prosty cache z licznikiem trafień',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wydajność zaczyna się od pomiaru, nie od zgadywania. Profiler pokaże, gdzie naprawdę spędzasz czas. Częste problemy to zapytania N+1, brak indeksów, kopiowanie dużych tablic i powtarzanie tych samych obliczeń. Dopiero potem warto sięgać po cache.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Memoizacja',
                    'code' => <<<'PHP'
<?php

$cache = [];

$wynik = $cache[$klucz] ??= kosztownaFunkcja($klucz);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Memoizacja zapisuje wynik funkcji pod kluczem argumentów. Działa świetnie dla czystych funkcji, ale wymaga strategii unieważniania, gdy dane się zmieniają. <code>??=</code> nie zapisze wyniku <code>null</code> w sposób odróżnialny od braku klucza — jeśli <code>null</code> jest poprawną wartością, użyj <code>array_key_exists()</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Cache to złożoność',
                    'html' => 'Każdy cache wprowadza pytanie: kiedy dane są nieaktualne? Zły cache jest gorszy niż jego brak. Zaczynaj od najprostszych rozwiązań, mierz, a dopiero potem dodawaj warstwy. W aplikacjach rozproszonych potrzebna jest spójna strategia unieważniania.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj memoizer z poprawną obsługą null.',
                'instructions' => '<p>Zaimplementuj klasę <code>Memoizer</code>:</p><ul><li><code>raz(string $klucz, callable $producent): mixed</code> — zwraca zapamiętaną wartość lub oblicza i zapisuje nową;</li><li><code>null</code> też jest poprawną zapamiętaną wartością (użyj <code>array_key_exists</code>);</li><li><code>liczbaObliczen(): int</code> — ile razy faktycznie wywołano producenta;</li><li><code>wyczysc(): void</code> — usuwa cache i zeruje licznik.</li></ul>',
                'filename' => 'memoizer.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

final class Memoizer
{
    private array $pamiec = [];
    private int $obliczenia = 0;

    public function raz(string $klucz, callable $producent): mixed
    {
        // ...
    }

    public function liczbaObliczen(): int
    {
        return $this->obliczenia;
    }

    public function wyczysc(): void
    {
        // ...
    }
}

PHP,
                'hints' => [
                    'Sprawdź <code>array_key_exists($klucz, $this-&gt;pamiec)</code> przed obliczeniem.',
                    'Zwiększ licznik tylko przy faktycznym wywołaniu producenta.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

final class Memoizer
{
    private array $pamiec = [];
    private int $obliczenia = 0;

    public function raz(string $klucz, callable $producent): mixed
    {
        if (array_key_exists($klucz, $this->pamiec)) {
            return $this->pamiec[$klucz];
        }

        $this->obliczenia++;

        return $this->pamiec[$klucz] = $producent();
    }

    public function liczbaObliczen(): int
    {
        return $this->obliczenia;
    }

    public function wyczysc(): void
    {
        $this->pamiec = [];
        $this->obliczenia = 0;
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Oblicza tylko raz',
                        'mode' => 'call',
                        'expr' => '(function (): array { $m = new Memoizer(); $i = 0; $f = function () use (&$i): int { $i++; return 42; }; $a = $m->raz("x", $f); $b = $m->raz("x", $f); return [$a, $b, $i, $m->liczbaObliczen()]; })()',
                        'expect' => [42, 42, 1, 1],
                    ],
                    [
                        'name' => 'Różne klucze liczą się osobno',
                        'mode' => 'call',
                        'expr' => '(function (): int { $m = new Memoizer(); $m->raz("a", fn (): int => 1); $m->raz("b", fn (): int => 2); $m->raz("a", fn (): int => 1); return $m->liczbaObliczen(); })()',
                        'expect' => 2,
                    ],
                    [
                        'name' => 'Zapamiętuje null',
                        'mode' => 'call',
                        'expr' => '(function (): array { $m = new Memoizer(); $i = 0; $f = function () use (&$i): mixed { $i++; return null; }; $m->raz("n", $f); $m->raz("n", $f); return [$i, $m->raz("n", $f)]; })()',
                        'expect' => [1, null],
                    ],
                    [
                        'name' => 'Wyczyszczenie resetuje cache i licznik',
                        'mode' => 'call',
                        'expr' => '(function (): array { $m = new Memoizer(); $m->raz("x", fn (): int => 5); $m->wyczysc(); return [$m->liczbaObliczen(), $m->raz("x", fn (): int => 7)]; })()',
                        'expect' => [0, 7],
                    ],
                    [
                        'name' => 'Używa array_key_exists',
                        'mode' => 'source',
                        'pattern' => '/array_key_exists\\s*\\(/',
                        'message' => 'Sprawdzaj klucz przez array_key_exists, aby poprawnie obsłużyć null.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'fibers',
            'title' => 'Fiber i współbieżność kooperatywna',
            'summary' => 'Zawieszanie i wznawianie kodu bez wątków.',
            'minutes' => 24,
            'xp' => 50,
            'objectives' => [
                'Tworzyć i uruchamiać Fiber',
                'Przekazywać wartości przez suspend i resume',
                'Budować prosty scheduler kooperatywny',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Fiber (PHP 8.1) to lekki wątek współbieżności kooperatywnej. Kod działa w jednym procesie, ale może dobrowolnie się zawiesić przez <code>Fiber::suspend()</code> i zostać wznowiony przez <code>resume()</code>. Nie ma wywłaszczania ani prawdziwego parallelizmu — scheduler decyduje, kiedy przełączyć zadanie.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Podstawowy Fiber',
                    'code' => <<<'PHP'
<?php

$fiber = new Fiber(function (): string {
    $wartosc = Fiber::suspend('pierwsze');
    return 'otrzymano: ' . $wartosc;
});

$pierwsze = $fiber->start();       // 'pierwsze'
$wynik = $fiber->resume('drugie'); // uruchamia dalszą część
$fiber->getReturn();               // 'otrzymano: drugie'
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Fiber przydaje się w bibliotekach asynchronicznych, kolejkach zadań i generatorach sterowanych zdarzeniami. W typowej aplikacji HTTP rzadko piszesz je ręcznie — robią to frameworki i klienty HTTP. Warto rozumieć mechanizm, bo coraz więcej narzędzi opiera się na fiberach lub korutynach.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Fiber nie jest wątkiem',
                    'html' => 'Fiber nie daje parallelizmu. Jeśli zadanie wykonuje ciężkie obliczenia CPU, reszta aplikacji nadal czeka. Do równoległości potrzebujesz procesów, workerów lub rozszerzeń. Fiber pomaga w I/O i koordynacji, nie w przyspieszaniu matematyki.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz scheduler, który uruchamia Fiber do końca.',
                'instructions' => '<p>Napisz funkcję <code>uruchomFiber(callable $zadanie): array</code>.</p><ul><li>Utwórz <code>new Fiber($zadanie)</code> i uruchom przez <code>start()</code>.</li><li>Dopóki fiber nie jest zakończony, zbieraj wartość z <code>suspend</code> do listy <code>przerwania</code> i wznawiaj przez <code>resume()</code> z tą samą wartością.</li><li>Zwróć <code>["przerwania" =&gt; lista, "wynik" =&gt; getReturn()]</code>.</li><li>Dla zadania bez suspensu <code>przerwania</code> ma być puste.</li></ul>',
                'filename' => 'fiber.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function uruchomFiber(callable $zadanie): array
{
    $przerwania = [];
    $fiber = new Fiber($zadanie);

    // start + pętla resume

    return [
        'przerwania' => $przerwania,
        'wynik' => null,
    ];
}

PHP,
                'hints' => [
                    'Pierwszy wynik to <code>$wartosc = $fiber-&gt;start()</code>.',
                    'W pętli <code>while (!$fiber-&gt;isTerminated())</code> dodawaj wartość i wywołuj <code>$fiber-&gt;resume($wartosc)</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function uruchomFiber(callable $zadanie): array
{
    $przerwania = [];
    $fiber = new Fiber($zadanie);
    $wartosc = $fiber->start();

    while (!$fiber->isTerminated()) {
        $przerwania[] = $wartosc;
        $wartosc = $fiber->resume($wartosc);
    }

    return [
        'przerwania' => $przerwania,
        'wynik' => $fiber->getReturn(),
    ];
}
PHP,
                'tests' => [
                    [
                        'name' => 'Zbiera jedno przerwanie i wynik',
                        'mode' => 'call',
                        'expr' => 'uruchomFiber(function (): string { $x = Fiber::suspend("pierwsze"); return $x . "!"; })',
                        'expect' => ['przerwania' => ['pierwsze'], 'wynik' => 'pierwsze!'],
                    ],
                    [
                        'name' => 'Obsługuje wiele przerwań',
                        'mode' => 'call',
                        'expr' => 'uruchomFiber(function (): array { $a = Fiber::suspend(1); $b = Fiber::suspend(2); return [$a, $b]; })',
                        'expect' => ['przerwania' => [1, 2], 'wynik' => [1, 2]],
                    ],
                    [
                        'name' => 'Zadanie bez suspensu',
                        'mode' => 'call',
                        'expr' => 'uruchomFiber(fn (): string => "gotowe")',
                        'expect' => ['przerwania' => [], 'wynik' => 'gotowe'],
                    ],
                    [
                        'name' => 'Używa Fiber::suspend',
                        'mode' => 'source',
                        'pattern' => '/new\\s+Fiber\\s*\\([\\s\\S]*resume\\s*\\(/',
                        'message' => 'Utwórz Fiber i wznawiaj go przez resume.',
                    ],
                ],
            ],
        ],
    ],
];
