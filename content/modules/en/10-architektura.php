<?php

declare(strict_types=1);

return [
    'id' => 'architektura',
    'title' => 'Application architecture',
    'subtitle' => 'Patterns, DI, routing and API',
    'description' => 'Connect everything into a coherent architecture: design patterns, dependency container, router, middleware and capstone in the form of REST API.',
    'outcome' => 'You will design applications that can be developed, tested and maintained.',
    'level' => 'Expert',
    'color' => '#e879f9',
    'icon' => 'layers',
    'lessons' => [
        [
            'id' => 'wzorce',
            'title' => 'Design patterns',
            'summary' => 'Strategy, Factory and composition instead of ifs.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Recognize repetitive design problems',
                'Use the Strategy pattern for interchangeable algorithms',
                'Avoid bloating conditional statements',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Design patterns are named solutions to repeatable problems. They are not an end in themselves — they help name decisions and facilitate communication. The Strategy pattern involves separating interchangeable algorithms into separate classes with a common interface. The client chooses the strategy and does not know the details.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Strategy instead of ifs',
                    'code' => '<?php

interface StrategiaDostawy
{
    public function nazwa(): string;
    public function koszt(float $wartosc): float;
}

final class Paczkomat implements StrategiaDostawy
{
    public function nazwa(): string { return \'paczkomat\'; }

    public function koszt(float $wartosc): float
    {
        return $wartosc >= 200 ? 0.0 : 10.0;
    }
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'Without a pattern, code often looks like <code>if ($typ === "paczkomat") ... elseif ($typ === "kurier") ... </code>. Each new delivery method requires editing multiple places. With strategy, you add a class and register it in one place. This is an implementation of the open-closed principle (OCP): open to extensions, closed to modifications.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Patterns are a dictionary, not a checklist',
                    'html' => 'Don\'t stuff patterns where a function will do. If you have two variants and don\'t anticipate more, a simple <code>match </code> may be more readable. Introduce a pattern when it actually reduces complexity or isolates variability.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a strategy-based delivery calculator.',
                'instructions' => '<p>Implement:</p><ul><li>interface <code>StrategiaDostawy </code> with methods <code>nazwa(): string </code> and <code>koszt(float $wartosc): float </code>;</li><li><code>Kurier </code> — PLN 15, free from PLN 300 PLN;</li><li><code>Paczkomat </code> — PLN 10, free from PLN 200;</li><li><code>OdbiorOsobisty </code> — always PLN 0, name <code>odbior </code>;</li><li><code>KalkulatorDostaw </code> with <code>dodaj(StrategiaDostawy $strategia): void </code>, <code>koszt(string $nazwa, float $wartosc): float </code> (unknown name → <code>InvalidArgumentException </code>) and <code>najtansza(float $wartosc): ?StrategiaDostawy </code> (in case of a tie, first added, empty list → <code>null </code>).</li></ul>',
                'filename' => 'wzorce.php',
                'starterCode' => '<?php

declare(strict_types=1);

interface StrategiaDostawy
{
    public function nazwa(): string;
    public function koszt(float $wartosc): float;
}

// Courier, Parcel Locker, Personal Collection, Delivery Calculator
',
                'hints' => [
                    'In your calculator, keep your strategies in the <code>nazwa =&gt; obiekt </code> map.',
                    'Find the cheapest loop by comparing <code>koszt($wartosc)</code> and the current minimum.',
                ],
                'solution' => '<?php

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
        return \'kurier\';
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
        return \'paczkomat\';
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
        return \'odbior\';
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
            throw new InvalidArgumentException(\'Nieznana metoda dostawy.\');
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
}',
                'tests' => [
                    [
                        'name' => 'Free courier from PLN 300',
                        'mode' => 'call',
                        'expr' => '(new Kurier())->koszt(300)',
                        'expect' => 0,
                    ],
                    [
                        'name' => 'Parcel locker payable below PLN 200',
                        'mode' => 'call',
                        'expr' => '(new Paczkomat())->koszt(199.99)',
                        'expect' => 10,
                    ],
                    [
                        'name' => 'The calculator returns the cost by name',
                        'mode' => 'call',
                        'expr' => '(function (): float { $k = new KalkulatorDostaw(); $k->dodaj(new Kurier()); $k->dodaj(new OdbiorOsobisty()); return $k->koszt("kurier", 100); })()',
                        'expect' => 15,
                    ],
                    [
                        'name' => 'Selects the cheapest strategy',
                        'mode' => 'call',
                        'expr' => '(function (): string { $k = new KalkulatorDostaw(); $k->dodaj(new Kurier()); $k->dodaj(new Paczkomat()); return $k->najtansza(250)->nazwa(); })()',
                        'expect' => 'paczkomat',
                    ],
                    [
                        'name' => 'An empty calculator returns null',
                        'mode' => 'call',
                        'expr' => '(new KalkulatorDostaw())->najtansza(100)',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Unknown method throws an exception',
                        'mode' => 'call',
                        'expr' => '(new KalkulatorDostaw())->koszt("dron", 100)',
                        'throws' => 'InvalidArgumentException',
                    ],
                ],
            ],
        ],
        [
            'id' => 'kontener-di',
            'title' => 'Dependency container',
            'summary' => 'Factories, singletons and dependency inversion.',
            'minutes' => 24,
            'xp' => 50,
            'objectives' => [
                'Understand control inversion and dependency injection',
                'Build a simple DI container',
                'Distinguish between transient and singleton services',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Dependency injection (DI) is when an object gets its dependencies from outside, instead of creating them itself via <code>new </code>. The DI container centralizes the creation of objects: you register factories and then request a ready-made service. This makes the code loosely coupled and easier to test.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Container in practice',
                    'code' => '<?php

$kontener = new Kontener();
$kontener->singleton(PDO::class, fn (): PDO => new PDO(\'sqlite::memory:\'));
$kontener->bind(Mailer::class, fn (Kontener $k): Mailer => new Mailer());

$pdo = $kontener->make(PDO::class);',
                ],
                [
                    'type' => 'p',
                    'html' => 'The transient service creates a new object every time <code>make()</code>. A singleton is created once and shared. The choice depends on semantics: the database connection is usually a singleton, and the request object is usually a transient. The container should not become a "magic bag" for everything; keep shared services there, not business data.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Hidden dependencies',
                    'html' => 'If a class pulls dependencies from a global container inside a method, you lose readability. Prefer the constructor: you can immediately see what the class needs. The purpose of a container is to make it easier to assemble objects, not to hide dependencies from the reader.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement a simple DI container.',
                'instructions' => '<p>Implement class <code>Kontener </code>:</p><ul><li><code>bind(string $id, callable $fabryka): void </code> — new instance on each download;</li><li><code>singleton(string $id, callable $fabryka): void </code> — one shared instance;</li><li><code>instance(string $id, mixed $obiekt): void </code> — ready instance;</li><li><code>make(string $id): mixed </code> — the factory gets the container as an argument; unknown id throws <code>RuntimeException </code>;</li><li><code>has(string $id): bool </code>.</li></ul>',
                'filename' => 'kontener.php',
                'starterCode' => '<?php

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
',
                'hints' => [
                    'Save definitions as <code>["fabryka" =&gt; $fabryka, "singleton" =&gt; bool]</code>.',
                    'Before creating an object, check if there is already a ready instance.',
                ],
                'solution' => '<?php

declare(strict_types=1);

final class Kontener
{
    private array $definicje = [];
    private array $instancje = [];

    public function bind(string $id, callable $fabryka): void
    {
        $this->definicje[$id] = [\'fabryka\' => $fabryka, \'singleton\' => false];
        unset($this->instancje[$id]);
    }

    public function singleton(string $id, callable $fabryka): void
    {
        $this->definicje[$id] = [\'fabryka\' => $fabryka, \'singleton\' => true];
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
            throw new RuntimeException(\'Nie zarejestrowano usługi: \' . $id);
        }

        $definicja = $this->definicje[$id];
        $obiekt = ($definicja[\'fabryka\'])($this);

        if ($definicja[\'singleton\']) {
            $this->instancje[$id] = $obiekt;
        }

        return $obiekt;
    }

    public function has(string $id): bool
    {
        return isset($this->definicje[$id]) || array_key_exists($id, $this->instancje);
    }
}',
                'tests' => [
                    [
                        'name' => 'Bind creates new instances',
                        'mode' => 'call',
                        'expr' => '(function (): bool { $k = new Kontener(); $k->bind("x", fn (): stdClass => new stdClass()); return $k->make("x") !== $k->make("x"); })()',
                        'expect' => true,
                    ],
                    [
                        'name' => 'Singleton is shared',
                        'mode' => 'call',
                        'expr' => '(function (): bool { $k = new Kontener(); $k->singleton("x", fn (): stdClass => new stdClass()); return $k->make("x") === $k->make("x"); })()',
                        'expect' => true,
                    ],
                    [
                        'name' => 'Instance returns a ready object',
                        'mode' => 'call',
                        'expr' => '(function (): bool { $k = new Kontener(); $o = new stdClass(); $k->instance("x", $o); return $k->make("x") === $o; })()',
                        'expect' => true,
                    ],
                    [
                        'name' => 'The factory gets a container',
                        'mode' => 'call',
                        'expr' => '(function (): bool { $k = new Kontener(); $k->singleton("pdo", fn (): stdClass => new stdClass()); $k->bind("serwis", fn (Kontener $c): array => ["pdo" => $c->make("pdo")]); return $k->make("serwis")["pdo"] === $k->make("pdo"); })()',
                        'expect' => true,
                    ],
                    [
                        'name' => 'Unknown service throws RuntimeException',
                        'mode' => 'call',
                        'expr' => '(new Kontener())->make("brak")',
                        'throws' => 'RuntimeException',
                    ],
                    [
                        'name' => 'hass detects registration',
                        'mode' => 'call',
                        'expr' => '(function (): array { $k = new Kontener(); $k->bind("a", fn (): int => 1); $k->instance("b", 2); return [$k->has("a"), $k->has("b"), $k->has("c")]; })()',
                        'expect' => [
                            true,
                            true,
                            false,
                        ],
                    ],
                ],
            ],
        ],
        [
            'id' => 'router',
            'title' => 'Router and path parameters',
            'summary' => 'Route matching, HTTP method and 404/405 responses.',
            'minutes' => 24,
            'xp' => 50,
            'objectives' => [
                'Compile paths with parameters into regular expressions',
                'Distinguish between missing route and wrong method',
                'Build a consistent router response',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The router maps the method + path pair to the handler. Dynamic paths, e.g. <code>/users/{id}</code>, are converted to a regular pattern with named groups. If the path exists but the method is different, the correct answer is <code>405 Method Not Allowed </code>, not <code>404 </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Track compilation',
                    'code' => '<?php

$sciezka = \'/users/{id}/posts/{postId}\';
$wzorzec = preg_replace(\'#\\{(\\w+)\\}#\', \'(?P<$1>[^/]+)\', $sciezka);
$regex = \'#^\' . $wzorzec . \'$#\';

preg_match($regex, \'/users/7/posts/12\', $m);
// $m[\'id\'] === \'7\', $m[\'postId\'] === \'12\'',
                ],
                [
                    'type' => 'p',
                    'html' => 'The router should be cheap and predictable. The order of routes matters when one is a prefix of the other. In production, routes are often compiled into one tree or cached. Also remember the <code>HEAD </code> method and trailing slash normalization — decisions should be consistent throughout the application.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'The handler is not the entire application',
                    'html' => 'The router handler should be thin: read the input, call the service and return the response. Business logic belongs to the domain layer. Thanks to this, the route can be tested separately and the service independently of HTTP.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement a router with parameters and statuses.',
                'instructions' => '<p>Implement class <code>Router </code>:</p><ul><li><code>get(string $sciezka, callable $handler): void </code> and <code>post(string $sciezka, callable $handler): void </code>;</li><li><code>dispatch(string $metoda, string $uri): array </code>;</li><li>path <code>/users/{id}</code> passes to the handler parameter array;</li><li>success: <code>["status" =&gt; 200, "body" =&gt; wynik handlera, "params" =&gt; [...]]</code>;</li><li>no route: <code>["status" =&gt; 404, "body" =&gt; "Nie znaleziono."]</code>;</li><li>path exists, but different method: <code>["status" =&gt; 405, "body" =&gt; "Metoda niedozwolona."]</code>.</li></ul>',
                'filename' => 'router.php',
                'starterCode' => '<?php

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
',
                'hints' => [
                    'Replace <code>{nazwa}</code> with <code>(?P&lt;nazwa&gt;[^/]+)</code> and build the regex with <code>#^...$#</code>.',
                    'First check the matches for the method; if none, check if the path matches another method.',
                ],
                'solution' => '<?php

declare(strict_types=1);

final class Router
{
    private array $trasy = [];

    public function get(string $sciezka, callable $handler): void
    {
        $this->dodaj(\'GET\', $sciezka, $handler);
    }

    public function post(string $sciezka, callable $handler): void
    {
        $this->dodaj(\'POST\', $sciezka, $handler);
    }

    private function dodaj(string $metoda, string $sciezka, callable $handler): void
    {
        $wzorzec = preg_replace(\'#\\{(\\w+)\\}#\', \'(?P<$1>[^/]+)\', $sciezka);
        $this->trasy[] = [
            \'metoda\' => strtoupper($metoda),
            \'regex\' => \'#^\' . $wzorzec . \'$#\',
            \'handler\' => $handler,
        ];
    }

    public function dispatch(string $metoda, string $uri): array
    {
        $metoda = strtoupper($metoda);
        $sciezkaPasuje = false;

        foreach ($this->trasy as $trasa) {
            if (preg_match($trasa[\'regex\'], $uri, $dopasowania) !== 1) {
                continue;
            }

            $sciezkaPasuje = true;
            if ($trasa[\'metoda\'] !== $metoda) {
                continue;
            }

            $parametry = [];
            foreach ($dopasowania as $klucz => $wartosc) {
                if (is_string($klucz)) {
                    $parametry[$klucz] = $wartosc;
                }
            }

            return [
                \'status\' => 200,
                \'body\' => ($trasa[\'handler\'])($parametry),
                \'params\' => $parametry,
            ];
        }

        if ($sciezkaPasuje) {
            return [\'status\' => 405, \'body\' => \'Metoda niedozwolona.\'];
        }

        return [\'status\' => 404, \'body\' => \'Nie znaleziono.\'];
    }
}',
                'tests' => [
                    [
                        'name' => 'Matches a static route',
                        'mode' => 'call',
                        'expr' => '(function (): array { $r = new Router(); $r->get("/hello", fn (): string => "Cześć"); return $r->dispatch("GET", "/hello"); })()',
                        'expect' => [
                            'status' => 200,
                            'body' => 'Cześć',
                            'params' => [],
                        ],
                    ],
                    [
                        'name' => 'Passes path parameters',
                        'mode' => 'call',
                        'expr' => '(function (): array { $r = new Router(); $r->get("/users/{id}", fn (array $p): string => "User " . $p["id"]); return $r->dispatch("GET", "/users/7"); })()',
                        'expect' => [
                            'status' => 200,
                            'body' => 'User 7',
                            'params' => [
                                'id' => '7',
                            ],
                        ],
                    ],
                    [
                        'name' => 'Supports multiple parameters',
                        'mode' => 'call',
                        'expr' => '(function (): string { $r = new Router(); $r->get("/users/{id}/posts/{post}", fn (array $p): string => $p["id"] . "-" . $p["post"]); return $r->dispatch("GET", "/users/3/posts/9")["body"]; })()',
                        'expect' => '3-9',
                    ],
                    [
                        'name' => 'No route gives 404',
                        'mode' => 'call',
                        'expr' => '(new Router())->dispatch("GET", "/nie-ma")["status"]',
                        'expect' => 404,
                    ],
                    [
                        'name' => 'Wrong method gives 405',
                        'mode' => 'call',
                        'expr' => '(function (): int { $r = new Router(); $r->get("/x", fn (): string => "ok"); return $r->dispatch("POST", "/x")["status"]; })()',
                        'expect' => 405,
                    ],
                    [
                        'name' => 'Uses preg_match',
                        'mode' => 'source',
                        'pattern' => '/preg_match\\s*\\(/',
                        'message' => 'Match routes with preg_match.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'middleware',
            'title' => 'Middleware and pipeline',
            'summary' => 'HTTP-style chain of responsibility.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Build a middleware call pipeline',
                'Modify data before and after the handler',
                'Break a chain without calling next',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Middleware is the layers that process the request or data before the actual handler. Typical chain: login, authorization, validation, handler, response modification. Each layer gets <code>$next </code> and decides whether to call it. This is a variant of the Chain of Responsibility pattern.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Laravel-style middleware',
                    'code' => '<?php

$pipeline = (new Pipeline())
    ->through([
        fn (array $dane, callable $next): array => $next([\'auth\' => true] + $dane),
        fn (array $dane, callable $next): array => [\'log\' => \'ok\'] + $next($dane),
    ])
    ->send([\'id\' => 1]);

$wynik = $pipeline->then(fn (array $dane): array => $dane);',
                ],
                [
                    'type' => 'p',
                    'html' => 'The order matters: the first middleware is the most external. Can execute code before and after <code>$next </code>. If it doesn\'t call <code>$next </code>, the chain is broken — that\'s how authorization works, returning a 401. The pipeline should be simple; too many layers make it difficult to understand the flow.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Each middleware one task',
                    'html' => 'Combining auth, logging and validation in one class is a recipe for chaos. One middleware, one responsibility. This allows them to be used in different sets and tested in isolation.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement pipeline middleware.',
                'instructions' => '<p>Implement class <code>Pipeline </code>:</p><ul><li><code>through(array $middleware): self </code> — sets the list;</li><li><code>send(mixed $payload): self </code> — sets the input;</li><li><code>then(callable $destination): mixed </code> — runs a string and returns the result;</li><li>middleware has signature <code>function ($payload, callable $next)</code>;</li><li>the first middleware is the most external;</li><li>no call to <code>$next </code> breaks the chain.</li></ul>',
                'filename' => 'pipeline.php',
                'starterCode' => '<?php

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
',
                'hints' => [
                    'Build the string backwards: <code>array_reverse($this-&gt;middleware)</code> and <code>array_reduce </code>.',
                    'Each layer is <code>fn ($payload) =&gt; $middleware($payload, $next)</code>.',
                ],
                'solution' => '<?php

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
}',
                'tests' => [
                    [
                        'name' => 'Executes middleware in order',
                        'mode' => 'call',
                        'expr' => '(function (): string { $log = []; $p = (new Pipeline())->through([function ($d, $next) use (&$log) { $log[] = "A"; return $next($d); }, function ($d, $next) use (&$log) { $log[] = "B"; return $next($d); }])->send("x"); $wynik = $p->then(function ($d) use (&$log) { $log[] = "H"; return $d; }); return implode("", $log) . $wynik; })()',
                        'expect' => 'ABHx',
                    ],
                    [
                        'name' => 'Middleware can change data',
                        'mode' => 'call',
                        'expr' => '(new Pipeline())->through([fn ($d, $next) => $next($d + 5)])->send(10)->then(fn ($d) => $d * 2)',
                        'expect' => 30,
                    ],
                    [
                        'name' => 'Missing next breaks the chain',
                        'mode' => 'call',
                        'expr' => '(new Pipeline())->through([fn ($d, $next) => "stop", fn ($d, $next) => $next($d)])->send(1)->then(fn ($d) => "handler")',
                        'expect' => 'stop',
                    ],
                    [
                        'name' => 'An empty pipeline calls destination',
                        'mode' => 'call',
                        'expr' => '(new Pipeline())->send(3)->then(fn (int $d): int => $d + 1)',
                        'expect' => 4,
                    ],
                    [
                        'name' => 'Uses array_reduce',
                        'mode' => 'source',
                        'pattern' => '/array_reduce\\s*\\(/',
                        'message' => 'Build chain via array_reduce.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'capstone-api',
            'title' => 'Capstone: REST Task API',
            'summary' => 'Combine validation, HTTP statuses, and logic into a consistent API.',
            'minutes' => 30,
            'xp' => 60,
            'objectives' => [
                'Design API responses with statuses',
                'Validate input and return grouped errors',
                'Build a consistent CRUD website without a framework',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Capstone combines everything you\'ve learned before: arrays, validation, classes, HTTP statuses, and readable contracts. You will build an in-memory task service that behaves as a logic layer for the future API. The HTTP layer would be just a thin adapter for these methods.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Reply contract',
                    'code' => '<?php

// Success
[\'status\' => 201, \'body\' => [\'id\' => 1, \'tytul\' => \'Zadanie\', \'status\' => \'nowe\']]

// Validation error
[\'status\' => 422, \'body\' => [\'errors\' => [\'tytul\' => \'Tytuł musi mieć min. 3 znaki.\']]]

// No resource
[\'status\' => 404, \'body\' => [\'error\' => \'Nie znaleziono zadania.\']]',
                ],
                [
                    'type' => 'p',
                    'html' => 'Consistency is more important than perfect format. If success returns <code>body </code> and error returns <code>errors </code>, stick with this everywhere. Select statuses according to their meaning: <code>201 </code> after creation, <code>204 </code> after deletion, <code>422 </code> for validation errors. Do not return <code>200 </code> with the field <code>error </code> — the client and monitoring will not understand it.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Trimming and normalization on the input',
                    'html' => 'Trim text immediately at the system boundary. This way you don\'t have to remember <code>trim()</code> everywhere. Input normalization is not the same as validation: one organizes data, the other enforces rules.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a task API service with validation.',
                'instructions' => '<p>Implement the <code>ApiZadan </code> class with in-memory tasks:</p><ul><li><code>utworz(array $dane): array </code> — <code>tytul </code> after trimming must have min. 3 characters; optional <code>status </code> must be one of <code>nowe </code>, <code>w_toku </code>, <code>zrobione </code> (default <code>nowe </code>); success: 201 and <code>id </code>, <code>tytul </code>, <code>status </code>; error: 422 and <code>errors </code>;</li><li><code>lista(?string $status = null): array </code> — 200 and list; status filter; invalid filter → 422 with <code>errors.status </code>;</li><li><code>pokaz(int $id): array </code> — 200 with task or 404 with <code>error </code>;</li><li><code>zmienStatus(int $id, string $status): array </code> — 200 or 404/422;</li><li><code>usun(int $id): array </code> — 204 from <code>body = null </code> or 404.</li></ul><p>Messages: <code>Tytuł musi mieć min. 3 znaki. </code>, <code>Status musi być jednym z: nowe, w_toku, zrobione. </code>, <code>Nie znaleziono zadania. </code></p>',
                'filename' => 'api.php',
                'starterCode' => '<?php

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
',
                'hints' => [
                    'Separate status validation to a private method <code>poprawnyStatus()</code>.',
                    'To search for a task, use a loop by <code>$this-&gt;zadania </code> or a map by ID.',
                ],
                'solution' => '<?php

declare(strict_types=1);

final class ApiZadan
{
    private const STATUSY = [\'nowe\', \'w_toku\', \'zrobione\'];

    private array $zadania = [];
    private int $nextId = 1;

    public function utworz(array $dane): array
    {
        $tytul = trim((string) ($dane[\'tytul\'] ?? \'\'));
        $status = (string) ($dane[\'status\'] ?? \'nowe\');

        $errors = [];
        if (mb_strlen($tytul) < 3) {
            $errors[\'tytul\'] = \'Tytuł musi mieć min. 3 znaki.\';
        }
        if (!in_array($status, self::STATUSY, true)) {
            $errors[\'status\'] = \'Status musi być jednym z: nowe, w_toku, zrobione.\';
        }

        if ($errors !== []) {
            return [\'status\' => 422, \'body\' => [\'errors\' => $errors]];
        }

        $zadanie = [
            \'id\' => $this->nextId++,
            \'tytul\' => $tytul,
            \'status\' => $status,
        ];
        $this->zadania[] = $zadanie;

        return [\'status\' => 201, \'body\' => $zadanie];
    }

    public function lista(?string $status = null): array
    {
        if ($status !== null && !in_array($status, self::STATUSY, true)) {
            return [
                \'status\' => 422,
                \'body\' => [\'errors\' => [\'status\' => \'Status musi być jednym z: nowe, w_toku, zrobione.\']],
            ];
        }

        $wynik = $status === null
            ? $this->zadania
            : array_values(array_filter($this->zadania, static fn (array $z): bool => $z[\'status\'] === $status));

        return [\'status\' => 200, \'body\' => $wynik];
    }

    public function pokaz(int $id): array
    {
        $zadanie = $this->znajdz($id);
        if ($zadanie === null) {
            return [\'status\' => 404, \'body\' => [\'error\' => \'Nie znaleziono zadania.\']];
        }

        return [\'status\' => 200, \'body\' => $zadanie];
    }

    public function zmienStatus(int $id, string $status): array
    {
        if (!in_array($status, self::STATUSY, true)) {
            return [
                \'status\' => 422,
                \'body\' => [\'errors\' => [\'status\' => \'Status musi być jednym z: nowe, w_toku, zrobione.\']],
            ];
        }

        foreach ($this->zadania as $indeks => $zadanie) {
            if ($zadanie[\'id\'] === $id) {
                $this->zadania[$indeks][\'status\'] = $status;

                return [\'status\' => 200, \'body\' => $this->zadania[$indeks]];
            }
        }

        return [\'status\' => 404, \'body\' => [\'error\' => \'Nie znaleziono zadania.\']];
    }

    public function usun(int $id): array
    {
        foreach ($this->zadania as $indeks => $zadanie) {
            if ($zadanie[\'id\'] === $id) {
                array_splice($this->zadania, $indeks, 1);

                return [\'status\' => 204, \'body\' => null];
            }
        }

        return [\'status\' => 404, \'body\' => [\'error\' => \'Nie znaleziono zadania.\']];
    }

    private function znajdz(int $id): ?array
    {
        foreach ($this->zadania as $zadanie) {
            if ($zadanie[\'id\'] === $id) {
                return $zadanie;
            }
        }

        return null;
    }
}',
                'tests' => [
                    [
                        'name' => 'Creates a task with a default status',
                        'mode' => 'call',
                        'expr' => '(new ApiZadan())->utworz(["tytul" => "  Zakupy  "])',
                        'expect' => [
                            'status' => 201,
                            'body' => [
                                'id' => 1,
                                'tytul' => 'Zakupy',
                                'status' => 'nowe',
                            ],
                        ],
                    ],
                    [
                        'name' => 'Rejects because the title is too short',
                        'mode' => 'call',
                        'expr' => '(new ApiZadan())->utworz(["tytul" => "ab"])',
                        'expect' => [
                            'status' => 422,
                            'body' => [
                                'errors' => [
                                    'tytul' => 'Tytuł musi mieć min. 3 znaki.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Discards invalid status',
                        'mode' => 'call',
                        'expr' => '(new ApiZadan())->utworz(["tytul" => "Zakupy", "status" => "archiwum"])',
                        'expect' => [
                            'status' => 422,
                            'body' => [
                                'errors' => [
                                    'status' => 'Status musi być jednym z: nowe, w_toku, zrobione.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Filters the list by status',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = new ApiZadan(); $a->utworz(["tytul" => "Zadanie A"]); $a->utworz(["tytul" => "Zadanie B", "status" => "zrobione"]); return array_column($a->lista("zrobione")["body"], "tytul"); })()',
                        'expect' => [
                            'Zadanie B',
                        ],
                    ],
                    [
                        'name' => 'Changes the status and shows the task',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = new ApiZadan(); $id = $a->utworz(["tytul" => "Zadanie A"])["body"]["id"]; $r = $a->zmienStatus($id, "w_toku"); return [$r["status"], $a->pokaz($id)["body"]["status"]]; })()',
                        'expect' => [
                            200,
                            'w_toku',
                        ],
                    ],
                    [
                        'name' => 'Deletes a task',
                        'mode' => 'call',
                        'expr' => '(function (): array { $a = new ApiZadan(); $id = $a->utworz(["tytul" => "Zadanie A"])["body"]["id"]; return [$a->usun($id), $a->pokaz($id)]; })()',
                        'expect' => [
                            [
                                'status' => 204,
                                'body' => null,
                            ],
                            [
                                'status' => 404,
                                'body' => [
                                    'error' => 'Nie znaleziono zadania.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Invalid filter gives 422',
                        'mode' => 'call',
                        'expr' => '(new ApiZadan())->lista("zly")["status"]',
                        'expect' => 422,
                    ],
                ],
            ],
        ],
    ],
];
