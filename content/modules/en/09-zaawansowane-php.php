<?php

declare(strict_types=1);

return [
    'id' => 'zaawansowane-php',
    'title' => 'Advanced PHP',
    'subtitle' => 'Reflection, SPL, cryptography and fibers',
    'description' => 'Go deeper into the language: attributes and reflection, SPL structures, HMAC signatures, cache, and concurrency over Fiber.',
    'outcome' => 'You will use advanced PHP APIs consciously, not just know them by hearsay.',
    'level' => 'Expert',
    'color' => '#f97316',
    'icon' => 'sparkles',
    'lessons' => [
        [
            'id' => 'atrybuty',
            'title' => 'Attributes and reflection',
            'summary' => 'Metadata in code and reading via Reflection API.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Define your own attributes',
                'Read attributes via ReflectionProperty',
                'Use metadata for validation and mapping',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Attributes (PHP 8.0) are metadata attached to classes, methods, properties, or parameters. They don\'t do anything on their own — it\'s the code reading them through the Reflection API that gives them meaning. Frameworks use them for routing, validation, ORM mapping, and dependency injection.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Attribute definition and use',
                    'code' => '<?php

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

$refleksja = new ReflectionProperty(Produkt::class, \'nazwa\');
$atrybuty = $refleksja->getAttributes(MaxDlugosc::class);

$max = $atrybuty[0]->newInstance()->max; // 120',
                ],
                [
                    'type' => 'p',
                    'html' => '<code>getAttributes()</code> returns a list of <code>ReflectionAttribute </code> objects. Only <code>newInstance()</code> creates an instance of the attribute and checks its class. Therefore, an error in the attribute name may appear only during reading, and not during class declaration. Reflection is expensive — cache the result in hot path.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Attributes instead of configuration',
                    'html' => 'Attributes are great for metadata close to the code: <code>#[Route("/users")]</code>, <code>#[Column(type: "string")]</code>, <code>#[MaxDlugosc(120)]</code>. However, they do not replace business logic. If an attribute requires complex behavior, consider an explicit site or factory.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Read the length limit from the property attribute.',
                'instructions' => '<p>Implement:</p><ul><li>the <code>MaxDlugosc </code> attribute with the <code>public int $max </code> property, only allowed on properties;</li><li>the <code>odczytajOgraniczenie(string $klasa, string $wlasciwosc): ?int </code> function.</li></ul><p>The function returns the value <code>max </code> from the attribute or <code>null </code> if the attribute is not present. If the class or property does not exist, throw <code>InvalidArgumentException </code>.</p>',
                'filename' => 'atrybuty.php',
                'starterCode' => '<?php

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
',
                'hints' => [
                    'Check <code>class_exists($klasa)</code> and <code>(new ReflectionClass($klasa))-&gt;hasProperty($wlasciwosc)</code>.',
                    'Download <code>getAttributes(MaxDlugosc::class)</code> and call <code>newInstance()</code> on the first result.',
                ],
                'solution' => '<?php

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
        throw new InvalidArgumentException(\'Klasa nie istnieje.\');
    }

    $refleksja = new ReflectionClass($klasa);
    if (!$refleksja->hasProperty($wlasciwosc)) {
        throw new InvalidArgumentException(\'Właściwość nie istnieje.\');
    }

    $atrybuty = $refleksja->getProperty($wlasciwosc)->getAttributes(MaxDlugosc::class);
    if ($atrybuty === []) {
        return null;
    }

    return $atrybuty[0]->newInstance()->max;
}',
                'tests' => [
                    [
                        'name' => 'Reads the limit from the attribute',
                        'mode' => 'call',
                        'setup' => 'class ProduktTestowy { #[MaxDlugosc(10)] public string $nazwa; public string $opis; }',
                        'expr' => 'odczytajOgraniczenie(ProduktTestowy::class, "nazwa")',
                        'expect' => 10,
                    ],
                    [
                        'name' => 'Missing the attribute results in null',
                        'mode' => 'call',
                        'setup' => 'class ProduktTestowy { #[MaxDlugosc(10)] public string $nazwa; public string $opis; }',
                        'expr' => 'odczytajOgraniczenie(ProduktTestowy::class, "opis")',
                        'expect' => null,
                    ],
                    [
                        'name' => 'A non-existent property throws an exception',
                        'mode' => 'call',
                        'setup' => 'class ProduktTestowy { public string $nazwa; }',
                        'expr' => 'odczytajOgraniczenie(ProduktTestowy::class, "nie_ma")',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'A non-existent class throws an exception',
                        'mode' => 'call',
                        'expr' => 'odczytajOgraniczenie("NieMaTakiejKlasy", "x")',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Uses ReflectionProperty',
                        'mode' => 'source',
                        'pattern' => '/getAttributes\\s*\\([\\s\\S]*newInstance\\s*\\(/',
                        'message' => 'Read an attribute via getAttributes and newInstance.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'spl',
            'title' => 'SPL and collection interfaces',
            'summary' => 'Countable, IteratorAggregate and data structures.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Implement Countable and IteratorAggregate',
                'Iterate your own objects through foreach',
                'Use ArrayIterator and SPL structures',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'SPL (Standard PHP Library) is a set of interfaces and structures built into PHP. <code>Countable </code> lets you use <code>count()</code> on an object, <code>IteratorAggregate </code> lets you iterate through <code>foreach </code>, and <code>ArrayAccess </code> lets you access elements through parentheses. Thanks to them, your own collection behaves like a board.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'SPL compliant collection',
                    'code' => '<?php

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
$k->dodaj(\'PHP\');
echo count($k); // 1

foreach ($k as $element) {
    echo $element;
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'SPL also provides ready-made structures: <code>SplStack </code> (LIFO), <code>SplQueue </code> (FIFO), <code>SplPriorityQueue </code>, <code>SplFixedArray </code> and <code>SplObjectStorage </code>. They are not always faster than arrays, but they express intent and have a ready-made API. Choose them when the semantics of the structure are important.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Interfaces instead of specifics',
                    'html' => 'If a function accepts <code>iterable </code> or <code>Traversable </code>, it works with both an array and an SPL generator or collection. This is more flexible than requiring a specific class and makes testing easier.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a collection compatible with Countable and IteratorAggregate.',
                'instructions' => '<p>Implement class <code>Kolekcja </code>:</p><ul><li>implements <code>Countable </code> and <code>IteratorAggregate </code>;</li><li><code>dodaj(mixed $element): void </code> adds an element at the end;</li><li><code>count(): int </code> returns number of elements;</li><li><code>getIterator(): Traversable </code> returns <code>ArrayIterator </code> by elements;</li><li><code>map(callable $funkcja): array </code> returns an array of function results for each element.</li></ul>',
                'filename' => 'kolekcja.php',
                'starterCode' => '<?php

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
',
                'hints' => [
                    'In <code>count()</code> use <code>count($this-&gt;elementy)</code>.',
                    'In <code>getIterator()</code>, return <code>new ArrayIterator($this-&gt;elementy)</code>.',
                ],
                'solution' => '<?php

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
}',
                'tests' => [
                    [
                        'name' => 'Counts items',
                        'mode' => 'call',
                        'expr' => '(function (): int { $k = new Kolekcja(); $k->dodaj("A"); $k->dodaj("B"); return count($k); })()',
                        'expect' => 2,
                    ],
                    [
                        'name' => 'Iterates through foreach',
                        'mode' => 'call',
                        'expr' => '(function (): array { $k = new Kolekcja(); $k->dodaj(1); $k->dodaj(2); $out = []; foreach ($k as $v) { $out[] = $v; } return $out; })()',
                        'expect' => [
                            1,
                            2,
                        ],
                    ],
                    [
                        'name' => 'Maps elements',
                        'mode' => 'call',
                        'expr' => '(function (): array { $k = new Kolekcja(); $k->dodaj(1); $k->dodaj(2); return $k->map(fn (int $n): int => $n * 10); })()',
                        'expect' => [
                            10,
                            20,
                        ],
                    ],
                    [
                        'name' => 'Empty collection',
                        'mode' => 'call',
                        'expr' => '(function (): array { $k = new Kolekcja(); return [count($k), iterator_to_array($k->getIterator())]; })()',
                        'expect' => [
                            0,
                            [],
                        ],
                    ],
                    [
                        'name' => 'Implements Countable and IteratorAggregate',
                        'mode' => 'source',
                        'pattern' => '/implements\\s+Countable\\s*,\\s*IteratorAggregate/',
                        'message' => 'The class is to implement Countable and IteratorAggregate.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'kryptografia',
            'title' => 'Cryptography in applications',
            'summary' => 'Random HMAC tokens, passwords and signatures.',
            'minutes' => 24,
            'xp' => 50,
            'objectives' => [
                'Generate secure tokens via random_bytes',
                'Sign data with hash_hmac',
                'Compare secrets in constant time via hash_equals',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Cryptographic security starts with good randomness. <code>random_bytes()</code> uses CSPRNG and is suitable for session tokens, password reset links and API keys. <code>rand()</code> and <code>mt_rand()</code> are not cryptographically secure — do not use them for secrets.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Password token and hash',
                    'code' => '<?php

$token = bin2hex(random_bytes(32)); // 64 hex characters

$hash = password_hash(\'tajne-haslo\', PASSWORD_DEFAULT);
$czyPoprawne = password_verify(\'tajne-haslo\', $hash);',
                ],
                [
                    'type' => 'p',
                    'html' => 'To sign data (e.g. webhooks, stateless tokens) use HMAC: <code>hash_hmac("sha256", $dane, $sekret)</code>. The recipient counts the signature again and compares it with <code>hash_equals()</code>, which runs in constant time and does not reveal the length of the common prefix. Plain <code>===</code> may be vulnerable to timing attacks.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t invent your own cryptography',
                    'html' => 'Do not build your own ciphers or signature schemes. Use proven libraries and functions: <code>sodium_*</code>, <code>openssl_*</code>, <code>password_hash()</code>. Keep keys out of the code and rotate them after the incident. Unauthenticated encryption (AES-CBC alone) is not sufficient.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Sign the HMAC data and verify the signature.',
                'instructions' => '<p>Implement:</p><ul><li><code>podpisz(array $dane, string $sekret): string </code> — JSON without Unicode escaping and slashes, HMAC-SHA256 signature in hex;</li><li><code>zweryfikujPodpis(array $dane, string $podpis, string $sekret): bool </code> — constant-time comparison via <code>hash_equals()</code>.</li></ul><p>The signature must be deterministic for the same data and secret. Changing the data or secret is supposed to produce <code>false </code>.</p>',
                'filename' => 'podpis.php',
                'starterCode' => '<?php

declare(strict_types=1);

function podpisz(array $dane, string $sekret): string
{
    // json_encode + hash_hmac
}

function zweryfikujPodpis(array $dane, string $podpis, string $sekret): bool
{
    // hash_equals
}
',
                'hints' => [
                    'Use <code>json_encode($dane, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)</code>.',
                    'In verification, compare <code>podpisz($dane, $sekret)</code> with <code>$podpis </code> by <code>hash_equals()</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function podpisz(array $dane, string $sekret): string
{
    $json = json_encode(
        $dane,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    );

    return hash_hmac(\'sha256\', $json, $sekret);
}

function zweryfikujPodpis(array $dane, string $podpis, string $sekret): bool
{
    return hash_equals(podpisz($dane, $sekret), $podpis);
}',
                'tests' => [
                    [
                        'name' => 'The correct signature is verified',
                        'mode' => 'call',
                        'expr' => 'zweryfikujPodpis(["id" => 1, "kwota" => 100], podpisz(["id" => 1, "kwota" => 100], "tajne"), "tajne")',
                        'expect' => true,
                    ],
                    [
                        'name' => 'Changed data is not transferred',
                        'mode' => 'call',
                        'expr' => 'zweryfikujPodpis(["id" => 2, "kwota" => 100], podpisz(["id" => 1, "kwota" => 100], "tajne"), "tajne")',
                        'expect' => false,
                    ],
                    [
                        'name' => 'A bad secret never passes',
                        'mode' => 'call',
                        'expr' => 'zweryfikujPodpis(["id" => 1], podpisz(["id" => 1], "tajne"), "inne")',
                        'expect' => false,
                    ],
                    [
                        'name' => 'The signature is a 64-character hex',
                        'mode' => 'call',
                        'expr' => 'preg_match("/^[0-9a-f]{64}$/", podpisz(["a" => "ż"], "k"))',
                        'expect' => 1,
                    ],
                    [
                        'name' => 'Uses hash_equals',
                        'mode' => 'source',
                        'pattern' => '/hash_equals\\s*\\(/',
                        'message' => 'Compare signatures by hash_equals.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'wydajnosc',
            'title' => 'Performance and cache',
            'summary' => 'Memoization, computational cost and cache-aware.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Avoid repetitive calculations by memoization',
                'Understand memory cost and cache invalidation',
                'Design a simple cache with a hit counter',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Performance starts with measurement, not guesswork. Profiler will show you where you really spend your time. Common problems include N+1 queries, missing indexes, copying large arrays, and repeating the same calculations. Only then is it worth reaching for the cache.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Memoization',
                    'code' => '<?php

$cache = [];

$wynik = $cache[$klucz] ??= kosztownaFunkcja($klucz);',
                ],
                [
                    'type' => 'p',
                    'html' => 'Memoization stores the function result under the argument key. Works great for pure functions, but requires an invalidation strategy when data changes. <code>??=</code> will not store the result of <code>null </code> in a way that is distinguishable from the absence of a key — if <code>null </code> is a valid value, use <code>array_key_exists()</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Caches are complex',
                    'html' => 'Each cache introduces the question: when is data out of date? A bad cache is worse than no cache at all. Start with the simplest solutions, measure, and only then add layers. In distributed applications, you need a consistent invalidation strategy.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement memoizer with proper null handling.',
                'instructions' => '<p>Implement the class <code>Memoizer </code>:</p><ul><li><code>raz(string $klucz, callable $producent): mixed </code> — returns the stored value or calculates and saves a new one;</li><li><code>null </code> is also a valid stored value (use <code>array_key_exists </code>);</li><li><code>liczbaObliczen(): int </code> — how many times the manufacturer was actually called;</li><li><code>wyczysc(): void </code> — clears the cache and resets the counter.</li></ul>',
                'filename' => 'memoizer.php',
                'starterCode' => '<?php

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
',
                'hints' => [
                    'Check <code>array_key_exists($klucz, $this-&gt;pamiec)</code> before calculating.',
                    'Increment the counter only when the manufacturer is actually called.',
                ],
                'solution' => '<?php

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
}',
                'tests' => [
                    [
                        'name' => 'Calculates only once',
                        'mode' => 'call',
                        'expr' => '(function (): array { $m = new Memoizer(); $i = 0; $f = function () use (&$i): int { $i++; return 42; }; $a = $m->raz("x", $f); $b = $m->raz("x", $f); return [$a, $b, $i, $m->liczbaObliczen()]; })()',
                        'expect' => [
                            42,
                            42,
                            1,
                            1,
                        ],
                    ],
                    [
                        'name' => 'Different keys count separately',
                        'mode' => 'call',
                        'expr' => '(function (): int { $m = new Memoizer(); $m->raz("a", fn (): int => 1); $m->raz("b", fn (): int => 2); $m->raz("a", fn (): int => 1); return $m->liczbaObliczen(); })()',
                        'expect' => 2,
                    ],
                    [
                        'name' => 'Remembers null',
                        'mode' => 'call',
                        'expr' => '(function (): array { $m = new Memoizer(); $i = 0; $f = function () use (&$i): mixed { $i++; return null; }; $m->raz("n", $f); $m->raz("n", $f); return [$i, $m->raz("n", $f)]; })()',
                        'expect' => [
                            1,
                            null,
                        ],
                    ],
                    [
                        'name' => 'Clearing resets the cache and counter',
                        'mode' => 'call',
                        'expr' => '(function (): array { $m = new Memoizer(); $m->raz("x", fn (): int => 5); $m->wyczysc(); return [$m->liczbaObliczen(), $m->raz("x", fn (): int => 7)]; })()',
                        'expect' => [
                            0,
                            7,
                        ],
                    ],
                    [
                        'name' => 'Uses array_key_exists',
                        'mode' => 'source',
                        'pattern' => '/array_key_exists\\s*\\(/',
                        'message' => 'Validate key via array_key_exists to properly handle null.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'fibers',
            'title' => 'Fiber and cooperative concurrency',
            'summary' => 'Suspending and resuming code without threads.',
            'minutes' => 24,
            'xp' => 50,
            'objectives' => [
                'Create and run Fiber',
                'Pass values via suspend and resume',
                'Build a simple cooperative scheduler',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Fiber (PHP 8.1) is a lightweight thread for cooperative concurrency. The code runs in one process, but may voluntarily hang with <code>Fiber::suspend()</code> and resume with <code>resume()</code>. There is no preemption or true parallelism — the scheduler decides when to switch the task.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Basic Fiber',
                    'code' => '<?php

$fiber = new Fiber(function (): string {
    $wartosc = Fiber::suspend(\'pierwsze\');
    return \'otrzymano: \' . $wartosc;
});

$pierwsze = $fiber->start();       // \'first\'
$wynik = $fiber->resume(\'drugie\'); // starts the next part
$fiber->getReturn();               // \'received: second\'',
                ],
                [
                    'type' => 'p',
                    'html' => 'Fiber is useful for asynchronous libraries, job queues, and event-driven generators. In a typical HTTP application, you rarely write them by hand — HTTP frameworks and clients do. It is worth understanding the mechanism, because more and more tools are based on fibers or coroutines.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Fiber is not a thread',
                    'html' => 'Fiber does not provide parallelism. If the task is performing heavy CPU calculations, the rest of the application is still waiting. For parallelism you need processes, workers or extensions. Fiber helps with I/O and coordination, not math acceleration.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a scheduler that runs Fiber to completion.',
                'instructions' => '<p>Write a function <code>uruchomFiber(callable $zadanie): array </code>.</p><ul><li>Create <code>new Fiber($zadanie)</code> and run it with <code>start()</code>.</li><li>Until the fiber is finished, collect the value from <code>suspend </code> to the list <code>przerwania </code> and resume with <code>resume()</code> with the same value.</li><li>Return <code>["przerwania" =&gt; lista, "wynik" =&gt; getReturn()]</code>.</li><li>For a job without suspense, <code>przerwania </code> should be empty.</li></ul>',
                'filename' => 'fiber.php',
                'starterCode' => '<?php

declare(strict_types=1);

function uruchomFiber(callable $zadanie): array
{
    $przerwania = [];
    $fiber = new Fiber($zadanie);

    // start + resume loop

    return [
        \'przerwania\' => $przerwania,
        \'wynik\' => null,
    ];
}
',
                'hints' => [
                    'The first result is <code>$wartosc = $fiber-&gt;start()</code>.',
                    'In the <code>while (!$fiber-&gt;isTerminated())</code> loop, add a value and call <code>$fiber-&gt;resume($wartosc)</code>.',
                ],
                'solution' => '<?php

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
        \'przerwania\' => $przerwania,
        \'wynik\' => $fiber->getReturn(),
    ];
}',
                'tests' => [
                    [
                        'name' => 'Collects one interrupt and the result',
                        'mode' => 'call',
                        'expr' => 'uruchomFiber(function (): string { $x = Fiber::suspend("pierwsze"); return $x . "!"; })',
                        'expect' => [
                            'przerwania' => [
                                'pierwsze',
                            ],
                            'wynik' => 'pierwsze!',
                        ],
                    ],
                    [
                        'name' => 'Supports multiple interrupts',
                        'mode' => 'call',
                        'expr' => 'uruchomFiber(function (): array { $a = Fiber::suspend(1); $b = Fiber::suspend(2); return [$a, $b]; })',
                        'expect' => [
                            'przerwania' => [
                                1,
                                2,
                            ],
                            'wynik' => [
                                1,
                                2,
                            ],
                        ],
                    ],
                    [
                        'name' => 'A task without suspense',
                        'mode' => 'call',
                        'expr' => 'uruchomFiber(fn (): string => "gotowe")',
                        'expect' => [
                            'przerwania' => [],
                            'wynik' => 'gotowe',
                        ],
                    ],
                    [
                        'name' => 'Uses Fiber::suspend',
                        'mode' => 'source',
                        'pattern' => '/new\\s+Fiber\\s*\\([\\s\\S]*resume\\s*\\(/',
                        'message' => 'Create Fiber and resume it via resume.',
                    ],
                ],
            ],
        ],
    ],
];
