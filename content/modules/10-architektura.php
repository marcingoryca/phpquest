<?php

declare(strict_types=1);

return [
    'id' => 'architektura',
    'title' => 'Architektura aplikacji',
    'subtitle' => 'Wzorce, DI, routing i API',
    'description' => 'Połącz wszystko w spójną architekturę: wzorce projektowe, kontener zależności, router, middleware i capstone w postaci REST API.',
    'outcome' => 'Będziesz projektować aplikacje, które da się rozwijać, testować i utrzymywać.',
    'level' => 'Ekspert',
    'color' => '#e879f9',
    'icon' => 'layers',
    'lessons' => [
        [
            'id' => 'wzorce',
            'title' => 'Wzorce projektowe',
            'summary' => 'Strategy, Factory i kompozycja zamiast if-ów.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Rozpoznawać powtarzalne problemy projektowe',
                'Stosować wzorzec Strategy dla wymiennych algorytmów',
                'Unikać rozrastających się instrukcji warunkowych',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wzorce projektowe to nazwane rozwiązania powtarzalnych problemów. Nie są celem samym w sobie — pomagają nazwać decyzje i ułatwiają komunikację. Wzorzec Strategy polega na wyodrębnieniu wymiennych algorytmów do osobnych klas o wspólnym interfejsie. Klient wybiera strategię, a nie zna szczegółów.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Strategy zamiast if-ów',
                    'code' => <<<'PHP'
<?php

interface StrategiaDostawy
{
    public function nazwa(): string;
    public function koszt(float $wartosc): float;
}

final class Paczkomat implements StrategiaDostawy
{
    public function nazwa(): string { return 'paczkomat'; }

    public function koszt(float $wartosc): float
    {
        return $wartosc >= 200 ? 0.0 : 10.0;
    }
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Bez wzorca kod często wygląda jak <code>if ($typ === "paczkomat") ... elseif ($typ === "kurier") ...</code>. Każda nowa metoda dostawy wymaga edycji wielu miejsc. Ze strategią dodajesz klasę i rejestrujesz ją w jednym miejscu. To realizacja zasady otwarte-zamknięte (OCP): otwarte na rozszerzenia, zamknięte na modyfikacje.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Wzorce to słownik, nie checklista',
                    'html' => 'Nie wciskaj wzorców tam, gdzie wystarczy funkcja. Jeśli masz dwa warianty i nie przewidujesz więcej, prosty <code>match</code> może być czytelniejszy. Wzorzec wprowadzaj, gdy realnie zmniejsza złożoność lub izoluje zmienność.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj kalkulator dostaw oparty na strategiach.',
                'instructions' => '<p>Zaimplementuj:</p><ul><li>interfejs <code>StrategiaDostawy</code> z metodami <code>nazwa(): string</code> i <code>koszt(float $wartosc): float</code>;</li><li><code>Kurier</code> — 15 zł, darmowy od 300 zł;</li><li><code>Paczkomat</code> — 10 zł, darmowy od 200 zł;</li><li><code>OdbiorOsobisty</code> — zawsze 0 zł, nazwa <code>odbior</code>;</li><li><code>KalkulatorDostaw</code> z <code>dodaj(StrategiaDostawy $strategia): void</code>, <code>koszt(string $nazwa, float $wartosc): float</code> (nieznana nazwa → <code>InvalidArgumentException</code>) i <code>najtansza(float $wartosc): ?StrategiaDostawy</code> (przy remisie pierwsza dodana, pusta lista → <code>null</code>).</li></ul>',
                'filename' => 'wzorce.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

interface StrategiaDostawy
{
    public function nazwa(): string;
    public function koszt(float $wartosc): float;
}

// Kurier, Paczkomat, OdbiorOsobisty, KalkulatorDostaw

PHP,
                'hints' => [
                    'W kalkulatorze trzymaj strategie w mapie <code>nazwa =&gt; obiekt</code>.',
                    'Najtańszą znajdź pętlą, porównując <code>koszt($wartosc)</code> i aktualne minimum.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

interface StrategiaDostawy
{
    public function nazwa(): string;
    public function koszt(float $wartosc): float;
}

final class Kurier implements StrategiaDostawy
{
    public function nazwa(): string
    {
        return 'kurier';
    }

    public function koszt(float $wartosc): float
    {
        return $wartosc >= 300 ? 0.0 : 15.0;
    }
}

final class Paczkomat implements StrategiaDostawy
{
    public function nazwa(): string
    {
        return 'paczkomat';
    }

    public function koszt(float $wartosc): float
    {
        return $wartosc >= 200 ? 0.0 : 10.0;
    }
}

final class OdbiorOsobisty implements StrategiaDostawy
{
    public function nazwa(): string
    {
        return 'odbior';
    }

    public function koszt(float $wartosc): float
    {
        return 0.0;
    }
}

final class KalkulatorDostaw
{
    private array $strategie = [];

    public function dodaj(StrategiaDostawy $strategia): void
    {
        $this->strategie[$strategia->nazwa()] = $strategia;
    }

    public function koszt(string $nazwa, float $wartosc): float
    {
        if (!isset($this->strategie[$nazwa])) {
            throw new InvalidArgumentException('Nieznana metoda dostawy.');
        }

        return $this->strategie[$nazwa]->koszt($wartosc);
    }

    public function najtansza(float $wartosc): ?StrategiaDostawy
    {
        $najtansza = null;
        $najnizszy = PHP_FLOAT_MAX;

        foreach ($this->strategie as $strategia) {
            $koszt = $strategia->koszt($wartosc);
            if ($koszt < $najnizszy) {
                $najnizszy = $koszt;
                $najtansza = $strategia;
            }
        }

        return $najtansza;
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Kurier darmowy od 300 zł',
                        'mode' => 'call',
                        'expr' => '(new Kurier())->koszt(300)',
                        'expect' => 0,
                    ],
                    [
                        'name' => 'Paczkomat płatny poniżej 200 zł',
                        'mode' => 'call',
                        'expr' => '(new Paczkomat())->koszt(199.99)',
                        'expect' => 10,
                    ],
                    [
                        'name' => 'Kalkulator zwraca koszt po nazwie',
                        'mode' => 'call',
                        'expr' => '(function (): float { $k = new KalkulatorDostaw(); $k->dodaj(new Kurier()); $k->dodaj(new OdbiorOsobisty()); return $k->koszt("kurier", 100); })()',
                        'expect' => 15,
                    ],
                    [
                        'name' => 'Wybiera najtańszą strategię',
                        'mode' => 'call',
                        'expr' => '(function (): string { $k = new KalkulatorDostaw(); $k->dodaj(new Kurier()); $k->dodaj(new Paczkomat()); return $k->najtansza(250)->nazwa(); })()',
                        'expect' => 'paczkomat',
                    ],
                    [
                        'name' => 'Pusty kalkulator daje null',
                        'mode' => 'call',
                        'expr' => '(new KalkulatorDostaw())->najtansza(100)',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Nieznana metoda rzuca wyjątek',
                        'mode' => 'call',
                        'expr' => '(new KalkulatorDostaw())->koszt("dron", 100)',
                        'throws' => 'InvalidArgumentException',
                    ],
                ],
            ],
        ],
        [
            'id' => 'kontener-di',
            'title' => 'Kontener zależności',
            'summary' => 'Fabryki, singletony i odwrócenie zależności.',
            'minutes' => 24,
            'xp' => 50,
            'objectives' => [
                'Rozumieć inwersję sterowania i wstrzykiwanie zależności',
                'Budować prosty kontener DI',
                'Rozróżniać usługi transient i singleton',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wstrzykiwanie zależności (DI) polega na tym, że obiekt dostaje swoje zależności z zewnątrz, zamiast tworzyć je sam przez <code>new</code>. Kontener DI centralizuje tworzenie obiektów: rejestrujesz fabryki, a potem prosisz o gotową usługę. Dzięki temu kod jest luźno powiązany i łatwiejszy w testach.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Kontener w praktyce',
                    'code' => <<<'PHP'
<?php

$kontener = new Kontener();
$kontener->singleton(PDO::class, fn (): PDO => new PDO('sqlite::memory:'));
$kontener->bind(Mailer::class, fn (Kontener $k): Mailer => new Mailer());

$pdo = $kontener->make(PDO::class);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Usługa transient tworzy nowy obiekt przy każdym <code>make()</code>. Singleton jest tworzona raz i współdzielona. Wybór zależy od semantyki: połączenie do bazy zwykle jest singletonem, a obiekt żądania — transient. Kontener nie powinien stawać się „magicznym workiem” na wszystko; trzymaj w nim współdzielone usługi, a nie dane biznesowe.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Ukryte zależności',
                    'html' => 'Jeśli klasa pobiera zależności z globalnego kontenera w środku metody, tracisz czytelność. Preferuj konstruktor: od razu widać, czego klasa potrzebuje. Kontener ma ułatwiać składanie obiektów, a nie ukrywać zależności przed czytelnikiem.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj prosty kontener DI.',
                'instructions' => '<p>Zaimplementuj klasę <code>Kontener</code>:</p><ul><li><code>bind(string $id, callable $fabryka): void</code> — nowa instancja przy każdym pobraniu;</li><li><code>singleton(string $id, callable $fabryka): void</code> — jedna instancja współdzielona;</li><li><code>instance(string $id, mixed $obiekt): void</code> — gotowa instancja;</li><li><code>make(string $id): mixed</code> — fabryka dostaje kontener jako argument; nieznany identyfikator rzuca <code>RuntimeException</code>;</li><li><code>has(string $id): bool</code>.</li></ul>',
                'filename' => 'kontener.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

final class Kontener
{
    public function bind(string $id, callable $fabryka): void
    {
    }

    public function singleton(string $id, callable $fabryka): void
    {
    }

    public function instance(string $id, mixed $obiekt): void
    {
    }

    public function make(string $id): mixed
    {
    }

    public function has(string $id): bool
    {
    }
}

PHP,
                'hints' => [
                    'Zapisuj definicje jako <code>["fabryka" =&gt; $fabryka, "singleton" =&gt; bool]</code>.',
                    'Przed utworzeniem obiektu sprawdź, czy nie ma już gotowej instancji.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

final class Kontener
{
    private array $definicje = [];
    private array $instancje = [];

    public function bind(string $id, callable $fabryka): void
    {
        $this->definicje[$id] = ['fabryka' => $fabryka, 'singleton' => false];
        unset($this->instancje[$id]);
    }

    public function singleton(string $id, callable $fabryka): void
    {
        $this->definicje[$id] = ['fabryka' => $fabryka, 'singleton' => true];
        unset($this->instancje[$id]);
    }

    public function instance(string $id, mixed $obiekt): void
    {
        $this->instancje[$id] = $obiekt;
    }

    public function make(string $id): mixed
    {
        if (array_key_exists($id, $this->instancje)) {
            return $this->instancje[$id];
        }

        if (!isset($this->definicje[$id])) {
            throw new RuntimeException('Nie zarejestrowano usługi: ' . $id);
        }

        $definicja = $this->definicje[$id];
        $obiekt = ($definicja['fabryka'])($this);

        if ($definicja['singleton']) {
            $this->instancje[$id] = $obiekt;
        }

        return $obiekt;
    }

    public function has(string $id): bool
    {
        return isset($this->definicje[$id]) || array_key_exists($id, $this->instancje);
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Bind tworzy nowe instancje',
                        'mode' => 'call',
                        'expr' => '(function (): bool { $k = new Kontener(); $k->bind("x", fn (): stdClass => new stdClass()); return $k->make("x") !== $k->make("x"); })()',
                        'expect' => true,
                    ],
                    [
                        'name' => 'Singleton jest współdzielony',
                        'mode' => 'call',
                        'expr' => '(function (): bool { $k = new Kontener(); $k->singleton("x", fn (): stdClass => new stdClass()); return $k->make("x") === $k->make("x"); })()',
                        'expect' => true,
                    ],
                    [
                        'name' => 'Instance zwraca gotowy obiekt',
                        'mode' => 'call',
                        'expr' => '(function (): bool { $k = new Kontener(); $o = new stdClass(); $k->instance("x", $o); return $k->make("x") === $o; })()',
                        'expect' => true,
                    ],
                    [
                        'name' => 'Fabryka dostaje kontener',
                        'mode' => 'call',
                        'expr' => '(function (): bool { $k = new Kontener(); $k->singleton("pdo", fn (): stdClass => new stdClass()); $k->bind("serwis", fn (Kontener $c): array => ["pdo" => $c->make("pdo")]); return $k->make("serwis")["pdo"] === $k->make("pdo"); })()',
                        'expect' => true,
                    ],
                    [
                        'name' => 'Nieznana usługa rzuca RuntimeException',
                        'mode' => 'call',
                        'expr' => '(new Kontener())->make("brak")',
                        'throws' => 'RuntimeException',
                    ],
                    [
                        'name' => 'has wykrywa rejestrację',
                        'mode' => 'call',
                        'expr' => '(function (): array { $k = new Kontener(); $k->bind("a", fn (): int => 1); $k->instance("b", 2); return [$k->has("a"), $k->has("b"), $k->has("c")]; })()',
                        'expect' => [true, true, false],
                    ],
                ],
            ],
        ],
        [
            'id' => 'router',
            'title' => 'Router i parametry ścieżki',
            'summary' => 'Dopasowywanie tras, metoda HTTP i odpowiedzi 404/405.',
            'minutes' => 24,
            'xp' => 50,
            'objectives' => [
                'Kompilować ścieżki z parametrami do wyrażeń regularnych',
                'Rozróżniać brak trasy od złej metody',
                'Budować spójną odpowiedź routera',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Router mapuje parę metoda + ścieżka na handler. Ścieżki dynamiczne, np. <code>/users/{id}</code>, zamienia się na wzorzec regularny z nazwanymi grupami. Jeśli ścieżka istnieje, ale metoda jest inna, poprawna odpowiedź to <code>405 Method Not Allowed</code>, a nie <code>404</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Kompilacja ścieżki',
                    'code' => <<<'PHP'
<?php

$sciezka = '/users/{id}/posts/{postId}';
$wzorzec = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $sciezka);
$regex = '#^' . $wzorzec . '$#';

preg_match($regex, '/users/7/posts/12', $m);
// $m['id'] === '7', $m['postId'] === '12'
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Router powinien być tani i przewidywalny. Kolejność tras ma znaczenie, gdy jedna jest prefiksem drugiej. W produkcji trasy często kompiluje się do jednego drzewa lub cache’uje. Pamiętaj też o metodzie <code>HEAD</code> i o normalizacji końcowego ukośnika — decyzje powinny być spójne w całej aplikacji.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Handler to nie cała aplikacja',
                    'html' => 'Handler routera powinien być cienki: odczytać wejście, wywołać serwis i zwrócić odpowiedź. Logika biznesowa należy do warstwy domenowej. Dzięki temu trasę można przetestować osobno, a serwis niezależnie od HTTP.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj router z parametrami i statusami.',
                'instructions' => '<p>Zaimplementuj klasę <code>Router</code>:</p><ul><li><code>get(string $sciezka, callable $handler): void</code> i <code>post(string $sciezka, callable $handler): void</code>;</li><li><code>dispatch(string $metoda, string $uri): array</code>;</li><li>ścieżka <code>/users/{id}</code> przekazuje handlerowi tablicę parametrów;</li><li>sukces: <code>["status" =&gt; 200, "body" =&gt; wynik handlera, "params" =&gt; [...]]</code>;</li><li>brak trasy: <code>["status" =&gt; 404, "body" =&gt; "Nie znaleziono."]</code>;</li><li>ścieżka istnieje, ale inna metoda: <code>["status" =&gt; 405, "body" =&gt; "Metoda niedozwolona."]</code>.</li></ul>',
                'filename' => 'router.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

final class Router
{
    private array $trasy = [];

    public function get(string $sciezka, callable $handler): void
    {
    }

    public function post(string $sciezka, callable $handler): void
    {
    }

    public function dispatch(string $metoda, string $uri): array
    {
    }
}

PHP,
                'hints' => [
                    'Zamień <code>{nazwa}</code> na <code>(?P&lt;nazwa&gt;[^/]+)</code> i zbuduj regex z <code>#^...$#</code>.',
                    'Najpierw sprawdź dopasowania dla metody; jeśli żadne, sprawdź, czy ścieżka pasuje dla innej metody.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

final class Router
{
    private array $trasy = [];

    public function get(string $sciezka, callable $handler): void
    {
        $this->dodaj('GET', $sciezka, $handler);
    }

    public function post(string $sciezka, callable $handler): void
    {
        $this->dodaj('POST', $sciezka, $handler);
    }

    private function dodaj(string $metoda, string $sciezka, callable $handler): void
    {
        $wzorzec = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $sciezka);
        $this->trasy[] = [
            'metoda' => strtoupper($metoda),
            'regex' => '#^' . $wzorzec . '$#',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $metoda, string $uri): array
    {
        $metoda = strtoupper($metoda);
        $sciezkaPasuje = false;

        foreach ($this->trasy as $trasa) {
            if (preg_match($trasa['regex'], $uri, $dopasowania) !== 1) {
                continue;
            }

            $sciezkaPasuje = true;
            if ($trasa['metoda'] !== $metoda) {
                continue;
            }

            $parametry = [];
            foreach ($dopasowania as $klucz => $wartosc) {
                if (is_string($klucz)) {
                    $parametry[$klucz] = $wartosc;
                }
            }

            return [
                'status' => 200,
                'body' => ($trasa['handler'])($parametry),
                'params' => $parametry,
            ];
        }

        if ($sciezkaPasuje) {
            return ['status' => 405, 'body' => 'Metoda niedozwolona.'];
        }

        return ['status' => 404, 'body' => 'Nie znaleziono.'];
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Dopasowuje trasę statyczną',
                        'mode' => 'call',
                        'expr' => '(function (): array { $r = new Router(); $r->get("/hello", fn (): string => "Cześć"); return $r->dispatch("GET", "/hello"); })()',
                        'expect' => ['status' => 200, 'body' => 'Cześć', 'params' => []],
                    ],
                    [
                        'name' => 'Przekazuje parametry ścieżki',
                        'mode' => 'call',
                        'expr' => '(function (): array { $r = new Router(); $r->get("/users/{id}", fn (array $p): string => "User " . $p["id"]); return $r->dispatch("GET", "/users/7"); })()',
                        'expect' => ['status' => 200, 'body' => 'User 7', 'params' => ['id' => '7']],
                    ],
                    [
                        'name' => 'Obsługuje wiele parametrów',
                        'mode' => 'call',
                        'expr' => '(function (): string { $r = new Router(); $r->get("/users/{id}/posts/{post}", fn (array $p): string => $p["id"] . "-" . $p["post"]); return $r->dispatch("GET", "/users/3/posts/9")["body"]; })()',
                        'expect' => '3-9',
                    ],
                    [
                        'name' => 'Brak trasy daje 404',
                        'mode' => 'call',
                        'expr' => '(new Router())->dispatch("GET", "/nie-ma")["status"]',
                        'expect' => 404,
                    ],
                    [
                        'name' => 'Zła metoda daje 405',
                        'mode' => 'call',
                        'expr' => '(function (): int { $r = new Router(); $r->get("/x", fn (): string => "ok"); return $r->dispatch("POST", "/x")["status"]; })()',
                        'expect' => 405,
                    ],
                    [
                        'name' => 'Używa preg_match',
                        'mode' => 'source',
                        'pattern' => '/preg_match\\s*\\(/',
                        'message' => 'Dopasowuj trasy przez preg_match.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'middleware',
            'title' => 'Middleware i pipeline',
            'summary' => 'Łańcuch odpowiedzialności w stylu HTTP.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Budować pipeline wywołań middleware',
                'Modyfikować dane przed i po handlerze',
                'Przerywać łańcuch bez wywoływania next',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Middleware to warstwy przetwarzające żądanie lub dane przed właściwym handlerem. Typowy łańcuch: logowanie, autoryzacja, walidacja, handler, modyfikacja odpowiedzi. Każda warstwa dostaje <code>$next</code> i sama decyduje, czy je wywołać. To wariant wzorca Chain of Responsibility.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Middleware w stylu Laravel',
                    'code' => <<<'PHP'
<?php

$pipeline = (new Pipeline())
    ->through([
        fn (array $dane, callable $next): array => $next(['auth' => true] + $dane),
        fn (array $dane, callable $next): array => ['log' => 'ok'] + $next($dane),
    ])
    ->send(['id' => 1]);

$wynik = $pipeline->then(fn (array $dane): array => $dane);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Kolejność ma znaczenie: pierwszy middleware jest najbardziej zewnętrzny. Może wykonać kod przed <code>$next</code> i po nim. Jeśli nie wywoła <code>$next</code>, łańcuch zostaje przerwany — tak działa autoryzacja zwracająca 401. Pipeline powinien być prosty; zbyt wiele warstw utrudnia zrozumienie przepływu.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Każdy middleware jedno zadanie',
                    'html' => 'Łączenie auth, logowania i walidacji w jednej klasie to przepis na chaos. Jeden middleware, jedna odpowiedzialność. Dzięki temu można ich używać w różnych zestawach i testować w izolacji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj pipeline middleware.',
                'instructions' => '<p>Zaimplementuj klasę <code>Pipeline</code>:</p><ul><li><code>through(array $middleware): self</code> — ustawia listę;</li><li><code>send(mixed $payload): self</code> — ustawia dane wejściowe;</li><li><code>then(callable $destination): mixed</code> — uruchamia łańcuch i zwraca wynik;</li><li>middleware ma sygnaturę <code>function ($payload, callable $next)</code>;</li><li>pierwszy middleware jest najbardziej zewnętrzny;</li><li>brak wywołania <code>$next</code> przerywa łańcuch.</li></ul>',
                'filename' => 'pipeline.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

final class Pipeline
{
    private array $middleware = [];
    private mixed $payload = null;

    public function through(array $middleware): self
    {
        return $this;
    }

    public function send(mixed $payload): self
    {
        return $this;
    }

    public function then(callable $destination): mixed
    {
    }
}

PHP,
                'hints' => [
                    'Zbuduj łańcuch od końca: <code>array_reverse($this-&gt;middleware)</code> i <code>array_reduce</code>.',
                    'Każda warstwa to <code>fn ($payload) =&gt; $middleware($payload, $next)</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

final class Pipeline
{
    private array $middleware = [];
    private mixed $payload = null;

    public function through(array $middleware): self
    {
        $this->middleware = $middleware;

        return $this;
    }

    public function send(mixed $payload): self
    {
        $this->payload = $payload;

        return $this;
    }

    public function then(callable $destination): mixed
    {
        $pipeline = array_reduce(
            array_reverse($this->middleware),
            static fn (callable $next, callable $middleware): callable =>
                static fn (mixed $payload): mixed => $middleware($payload, $next),
            $destination
        );

        return $pipeline($this->payload);
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Wykonuje middleware w kolejności',
                        'mode' => 'call',
                        'expr' => '(function (): string { $log = []; $p = (new Pipeline())->through([function ($d, $next) use (&$log) { $log[] = "A"; return $next($d); }, function ($d, $next) use (&$log) { $log[] = "B"; return $next($d); }])->send("x"); $wynik = $p->then(function ($d) use (&$log) { $log[] = "H"; return $d; }); return implode("", $log) . $wynik; })()',
                        'expect' => 'ABHx',
                    ],
                    [
                        'name' => 'Middleware może zmienić dane',
                        'mode' => 'call',
                        'expr' => '(new Pipeline())->through([fn ($d, $next) => $next($d + 5)])->send(10)->then(fn ($d) => $d * 2)',
                        'expect' => 30,
                    ],
                    [
                        'name' => 'Brak next przerywa łańcuch',
                        'mode' => 'call',
                        'expr' => '(new Pipeline())->through([fn ($d, $next) => "stop", fn ($d, $next) => $next($d)])->send(1)->then(fn ($d) => "handler")',
                        'expect' => 'stop',
                    ],
                    [
                        'name' => 'Pusty pipeline wywołuje destination',
                        'mode' => 'call',
                        'expr' => '(new Pipeline())->send(3)->then(fn (int $d): int => $d + 1)',
                        'expect' => 4,
                    ],
                    [
                        'name' => 'Używa array_reduce',
                        'mode' => 'source',
                        'pattern' => '/array_reduce\\s*\\(/',
                        'message' => 'Zbuduj łańcuch przez array_reduce.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'capstone-api',
            'title' => 'Capstone: REST API zadań',
            'summary' => 'Połącz walidację, statusy HTTP i logikę w spójne API.',
            'minutes' => 30,
            'xp' => 60,
            'objectives' => [
                'Projektować odpowiedzi API ze statusami',
                'Walidować dane wejściowe i zwracać błędy pogrupowane',
                'Zbudować spójny serwis CRUD bez frameworka',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Capstone łączy wszystko, czego nauczyłeś się wcześniej: tablice, walidację, klasy, statusy HTTP i czytelne kontrakty. Zbudujesz serwis zadań w pamięci, który zachowuje się jak warstwa logiki przyszłego API. Warstwa HTTP byłaby tylko cienkim adapterem na te metody.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Kontrakt odpowiedzi',
                    'code' => <<<'PHP'
<?php

// Sukces
['status' => 201, 'body' => ['id' => 1, 'tytul' => 'Zadanie', 'status' => 'nowe']]

// Błąd walidacji
['status' => 422, 'body' => ['errors' => ['tytul' => 'Tytuł musi mieć min. 3 znaki.']]]

// Brak zasobu
['status' => 404, 'body' => ['error' => 'Nie znaleziono zadania.']]
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Spójność jest ważniejsza niż idealny format. Jeśli sukces zwraca <code>body</code>, a błąd <code>errors</code>, trzymaj się tego wszędzie. Statusy dobieraj według znaczenia: <code>201</code> po utworzeniu, <code>204</code> po usunięciu, <code>422</code> przy błędach walidacji. Nie zwracaj <code>200</code> z polem <code>error</code> — klient i monitoring tego nie zrozumieją.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Trimming i normalizacja na wejściu',
                    'html' => 'Przytnij tekst od razu na granicy systemu. Dzięki temu nie musisz pamiętać o <code>trim()</code> w każdym miejscu. Normalizacja wejścia to nie to samo co walidacja: jedno porządkuje dane, drugie egzekwuje reguły.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj serwis API zadań z walidacją.',
                'instructions' => '<p>Zaimplementuj klasę <code>ApiZadan</code> z zadaniami w pamięci:</p><ul><li><code>utworz(array $dane): array</code> — <code>tytul</code> po trimowaniu musi mieć min. 3 znaki; opcjonalny <code>status</code> musi być jednym z <code>nowe</code>, <code>w_toku</code>, <code>zrobione</code> (domyślnie <code>nowe</code>); sukces: 201 i <code>id</code>, <code>tytul</code>, <code>status</code>; błąd: 422 i <code>errors</code>;</li><li><code>lista(?string $status = null): array</code> — 200 i lista; filtr statusu; nieprawidłowy filtr → 422 z <code>errors.status</code>;</li><li><code>pokaz(int $id): array</code> — 200 z zadaniem lub 404 z <code>error</code>;</li><li><code>zmienStatus(int $id, string $status): array</code> — 200 lub 404/422;</li><li><code>usun(int $id): array</code> — 204 z <code>body = null</code> lub 404.</li></ul><p>Komunikaty: <code>Tytuł musi mieć min. 3 znaki.</code>, <code>Status musi być jednym z: nowe, w_toku, zrobione.</code>, <code>Nie znaleziono zadania.</code></p>',
                'filename' => 'api.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

final class ApiZadan
{
    private array $zadania = [];
    private int $nextId = 1;

    public function utworz(array $dane): array
    {
    }

    public function lista(?string $status = null): array
    {
    }

    public function pokaz(int $id): array
    {
    }

    public function zmienStatus(int $id, string $status): array
    {
    }

    public function usun(int $id): array
    {
    }
}

PHP,
                'hints' => [
                    'Walidację statusu wydziel do prywatnej metody <code>poprawnyStatus()</code>.',
                    'Do wyszukania zadania użyj pętli po <code>$this-&gt;zadania</code> lub mapy po ID.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

final class ApiZadan
{
    private const STATUSY = ['nowe', 'w_toku', 'zrobione'];

    private array $zadania = [];
    private int $nextId = 1;

    public function utworz(array $dane): array
    {
        $tytul = trim((string) ($dane['tytul'] ?? ''));
        $status = (string) ($dane['status'] ?? 'nowe');

        $errors = [];
        if (mb_strlen($tytul) < 3) {
            $errors['tytul'] = 'Tytuł musi mieć min. 3 znaki.';
        }
        if (!in_array($status, self::STATUSY, true)) {
            $errors['status'] = 'Status musi być jednym z: nowe, w_toku, zrobione.';
        }

        if ($errors !== []) {
            return ['status' => 422, 'body' => ['errors' => $errors]];
        }

        $zadanie = [
            'id' => $this->nextId++,
            'tytul' => $tytul,
            'status' => $status,
        ];
        $this->zadania[] = $zadanie;

        return ['status' => 201, 'body' => $zadanie];
    }

    public function lista(?string $status = null): array
    {
        if ($status !== null && !in_array($status, self::STATUSY, true)) {
            return [
                'status' => 422,
                'body' => ['errors' => ['status' => 'Status musi być jednym z: nowe, w_toku, zrobione.']],
            ];
        }

        $wynik = $status === null
            ? $this->zadania
            : array_values(array_filter($this->zadania, static fn (array $z): bool => $z['status'] === $status));

        return ['status' => 200, 'body' => $wynik];
    }

    public function pokaz(int $id): array
    {
        $zadanie = $this->znajdz($id);
        if ($zadanie === null) {
            return ['status' => 404, 'body' => ['error' => 'Nie znaleziono zadania.']];
        }

        return ['status' => 200, 'body' => $zadanie];
    }

    public function zmienStatus(int $id, string $status): array
    {
        if (!in_array($status, self::STATUSY, true)) {
            return [
                'status' => 422,
                'body' => ['errors' => ['status' => 'Status musi być jednym z: nowe, w_toku, zrobione.']],
            ];
        }

        foreach ($this->zadania as $indeks => $zadanie) {
            if ($zadanie['id'] === $id) {
                $this->zadania[$indeks]['status'] = $status;

                return ['status' => 200, 'body' => $this->zadania[$indeks]];
            }
        }

        return ['status' => 404, 'body' => ['error' => 'Nie znaleziono zadania.']];
    }

    public function usun(int $id): array
    {
        foreach ($this->zadania as $indeks => $zadanie) {
            if ($zadanie['id'] === $id) {
                array_splice($this->zadania, $indeks, 1);

                return ['status' => 204, 'body' => null];
            }
        }

        return ['status' => 404, 'body' => ['error' => 'Nie znaleziono zadania.']];
    }

    private function znajdz(int $id): ?array
    {
        foreach ($this->zadania as $zadanie) {
            if ($zadanie['id'] === $id) {
                return $zadanie;
            }
        }

        return null;
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Tworzy zadanie ze statusem domyślnym',
                        'mode' => 'call',
                        'expr' => '(new ApiZadan())->utworz(["tytul" => "  Zakupy  "])',
                        'expect' => ['status' => 201, 'body' => ['id' => 1, 'tytul' => 'Zakupy', 'status' => 'nowe']],
                    ],
                    [
                        'name' => 'Odrzuca za krótki tytuł',
                        'mode' => 'call',
                        'expr' => '(new ApiZadan())->utworz(["tytul" => "ab"])',
                        'expect' => ['status' => 422, 'body' => ['errors' => ['tytul' => 'Tytuł musi mieć min. 3 znaki.']]],
                    ],
                    [
                        'name' => 'Odrzuca nieprawidłowy status',
                        'mode' => 'call',
                        'expr' => '(new ApiZadan())->utworz(["tytul" => "Zakupy", "status" => "archiwum"])',
                        'expect' => ['status' => 422, 'body' => ['errors' => ['status' => 'Status musi być jednym z: nowe, w_toku, zrobione.']]],
                    ],
                    [
                        'name' => 'Filtruje listę po statusie',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = new ApiZadan(); $a->utworz(["tytul" => "Zadanie A"]); $a->utworz(["tytul" => "Zadanie B", "status" => "zrobione"]); return array_column($a->lista("zrobione")["body"], "tytul"); })()',
                        'expect' => ['Zadanie B'],
                    ],
                    [
                        'name' => 'Zmienia status i pokazuje zadanie',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = new ApiZadan(); $id = $a->utworz(["tytul" => "Zadanie A"])["body"]["id"]; $r = $a->zmienStatus($id, "w_toku"); return [$r["status"], $a->pokaz($id)["body"]["status"]]; })()',
                        'expect' => [200, 'w_toku'],
                    ],
                    [
                        'name' => 'Usuwa zadanie',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = new ApiZadan(); $id = $a->utworz(["tytul" => "Zadanie A"])["body"]["id"]; return [$a->usun($id), $a->pokaz($id)]; })()',
                        'expect' => [
                            ['status' => 204, 'body' => null],
                            ['status' => 404, 'body' => ['error' => 'Nie znaleziono zadania.']],
                        ],
                    ],
                    [
                        'name' => 'Nieprawidłowy filtr daje 422',
                        'mode' => 'call',
                        'expr' => '(new ApiZadan())->lista("zly")["status"]',
                        'expect' => 422,
                    ],
                ],
            ],
        ],
    ],
];
