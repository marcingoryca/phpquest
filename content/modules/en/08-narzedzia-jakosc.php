<?php

declare(strict_types=1);

return [
    'id' => 'narzedzia-jakosc',
    'title' => 'Tools and quality',
    'subtitle' => 'Composer, tests, PSR and debugging',
    'description' => 'Explore the PHP ecosystem: autoloading, Composer, unit tests, PSR standards and error diagnostics techniques.',
    'outcome' => 'You will work like a professional: with an autoloader, tests and clear logs.',
    'level' => 'Advanced',
    'color' => '#a78bfa',
    'icon' => 'wrench',
    'lessons' => [
        [
            'id' => 'composer',
            'title' => 'Composer and PSR-4',
            'summary' => 'Dependencies, autoloading and namespace mapping.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Understand the role of composer.json and vendor/autoload.php',
                'Read PSR-4 mapping',
                'Calculate file path based on FQCN',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Composer is a PHP dependency manager. The <code>composer.json </code> file describes the project and libraries, and <code>composer install </code> creates the <code>vendor/</code> directory with the dependency code and autoloader. In the application, all you need is <code>require __DIR__ . \'/vendor/autoload.php\'; </code> for the classes to be loaded automatically.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'composer.json',
                    'code' => '{
    "name": "firma/phpquest",
    "require": {
        "php": ">=8.4",
        "monolog/monolog": "^3.0"
    },
    "require-dev": {
        "phpunit/phpunit": "^11.0"
    },
    "autoload": {
        "psr-4": {
            "App\\\\": "src/"
        }
    }
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'PSR-4 binds the namespace prefix to the base directory. The <code>"App\\": "src/"</code> rule means that the <code>App\\Support\\Money </code> class lies in the <code>src/Support/Money.php </code> file. The prefix is removed, the remainder is converted to a path, and <code>.php </code> is added to the result.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'The longest prefix wins',
                    'html' => 'If you have mappings <code>App\\</code> → <code>src/</code> and <code>App\\Tests\\</code> → <code>tests/</code>, the class <code>App\\Tests\\Unit\\FooTest </code> should go to <code>tests/Unit/FooTest.php </code>. Autoloader chooses the longest matching prefix, not the first one in the list.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Calculate the class file path according to PSR-4.',
                'instructions' => '<p>Write a function <code>sciezkaPsr4(string $fqcn, array $mapa): ?string </code>.</p><ul><li><code>$mapa </code> is the namespace prefix → base directory, e.g. <code>["App\\" =&gt; "src"]</code>.</li><li>Select the longest matching prefix.</li><li>Replace the rest of the namespace with a path with slashes <code>/</code> and add <code>.php </code>.</li><li>Remove double and trailing slashes in the base directory.</li><li>For no match, return <code>null </code>.</li></ul><p>Example: <code>sciezkaPsr4("App\\Support\\Money", ["App\\" =&gt; "src"])</code> → <code>src/Support/Money.php </code>.</p>',
                'filename' => 'psr4.php',
                'starterCode' => '<?php

declare(strict_types=1);

function sciezkaPsr4(string $fqcn, array $mapa): ?string
{
    $fqcn = ltrim($fqcn, \'\\\\\');

    // Find the longest prefix and build the path

    return null;
}
',
                'hints' => [
                    'Store the length of the matched prefix and choose a larger one.',
                    'Replace the rest of the name with <code>str_replace(\'\\\\\', \'/\', $reszta)</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function sciezkaPsr4(string $fqcn, array $mapa): ?string
{
    $fqcn = ltrim($fqcn, \'\\\\\');
    $najdluzszy = \'\';
    $katalog = null;

    foreach ($mapa as $prefiks => $baza) {
        $prefiks = (string) $prefiks;

        if (str_starts_with($fqcn, $prefiks) && strlen($prefiks) > strlen($najdluzszy)) {
            $najdluzszy = $prefiks;
            $katalog = (string) $baza;
        }
    }

    if ($katalog === null) {
        return null;
    }

    $reszta = substr($fqcn, strlen($najdluzszy));
    $baza = rtrim(str_replace(\'\\\\\', \'/\', $katalog), \'/\');

    return ($baza === \'\' ? \'\' : $baza . \'/\') . str_replace(\'\\\\\', \'/\', $reszta) . \'.php\';
}',
                'tests' => [
                    [
                        'name' => 'Simple prefix',
                        'mode' => 'call',
                        'expr' => 'sciezkaPsr4("App\\\\Support\\\\Money", ["App\\\\" => "src"])',
                        'expect' => 'src/Support/Money.php',
                    ],
                    [
                        'name' => 'The longest prefix wins',
                        'mode' => 'call',
                        'expr' => 'sciezkaPsr4("App\\\\Tests\\\\Unit\\\\FooTest", ["App\\\\" => "src", "App\\\\Tests\\\\" => "tests"])',
                        'expect' => 'tests/Unit/FooTest.php',
                    ],
                    [
                        'name' => 'No match results in null',
                        'mode' => 'call',
                        'expr' => 'sciezkaPsr4("Inna\\\\Klasa", ["App\\\\" => "src"])',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Orders slashes in a directory',
                        'mode' => 'call',
                        'expr' => 'sciezkaPsr4("\\\\App\\\\Model\\\\User", ["App\\\\" => "src//"])',
                        'expect' => 'src/Model/User.php',
                    ],
                    [
                        'name' => 'Uses str_starts_with',
                        'mode' => 'source',
                        'pattern' => '/str_starts_with\\s*\\(/',
                        'message' => 'Use str_starts_with to match the prefix.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'autoload',
            'title' => 'Own autoloader',
            'summary' => 'spl_autoload_register and on-demand class loading.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Register the autoloader via spl_autoload_register',
                'Load files only if the class exists',
                'Link PSR-4 mapping to the file system',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Without an autoloader, each class would have to be included via <code>require </code>. <code>spl_autoload_register()</code> allows you to register a function that PHP will call when it encounters an unknown class. Autoloader converts the class name to a file path and includes it if the file exists.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Minimal autoloader',
                    'code' => '<?php

spl_autoload_register(static function (string $klasa): void {
    $plik = __DIR__ . \'/src/\' . str_replace(\'\\\\\', \'/\', $klasa) . \'.php\';

    if (is_file($plik)) {
        require $plik;
    }
});',
                ],
                [
                    'type' => 'p',
                    'html' => 'The autoloader should not throw an exception when the file does not exist. PHP calls subsequent registered functions, and if none of them finds the class, it reports an error only when trying to use it. Many autoloaders (e.g. Composer) work in parallel, so each one should only check its own scope.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Autoload and security',
                    'html' => 'The class name can come from outside — for example, from a request parameter. Don\'t build any path from it without validation. Limit the autoloader to known prefixes and directories, otherwise someone may try to force an unexpected file to be included.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Register the PSR-4 autoloader for several prefixes.',
                'instructions' => '<p>Write a function <code>zarejestrujAutoloader(array $mapa): void </code>.</p><ul><li><code>$mapa </code> is a prefix → directory, e.g. <code>["App\\" =&gt; "/ścieżka/src"]</code>.</li><li>Register the function with <code>spl_autoload_register()</code>.</li><li>For the class, select the longest matching prefix and build the path.</li><li>Include the file with <code>require_once </code> only if it exists.</li><li>Do not throw an exception when the class is not found.</li></ul>',
                'filename' => 'autoload.php',
                'starterCode' => '<?php

declare(strict_types=1);

function zarejestrujAutoloader(array $mapa): void
{
    spl_autoload_register(static function (string $klasa) use ($mapa): void {
        // Find the prefix and attach the file
    });
}
',
                'hints' => [
                    'The path is the base directory + the rest of the name after the prefix, with <code>\\</code> replaced by <code>/</code>.',
                    'Use <code>is_file($plik)</code> before <code>require_once </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function zarejestrujAutoloader(array $mapa): void
{
    spl_autoload_register(static function (string $klasa) use ($mapa): void {
        $klasa = ltrim($klasa, \'\\\\\');
        $najdluzszy = \'\';
        $katalog = null;

        foreach ($mapa as $prefiks => $baza) {
            $prefiks = (string) $prefiks;

            if (str_starts_with($klasa, $prefiks) && strlen($prefiks) > strlen($najdluzszy)) {
                $najdluzszy = $prefiks;
                $katalog = (string) $baza;
            }
        }

        if ($katalog === null) {
            return;
        }

        $reszta = substr($klasa, strlen($najdluzszy));
        $plik = rtrim($katalog, \'/\\\\\')
            . DIRECTORY_SEPARATOR
            . str_replace([\'\\\\\', \'/\'], DIRECTORY_SEPARATOR, $reszta)
            . \'.php\';

        if (is_file($plik)) {
            require_once $plik;
        }
    });
}',
                'tests' => [
                    [
                        'name' => 'Loads a class from the src directory',
                        'mode' => 'call',
                        'setup' => '@mkdir(__DIR__ . "/src/Support", 0777, true); file_put_contents(__DIR__ . "/src/Support/Money.php", "<?php\\nnamespace App\\\\Support;\\nfinal class Money { public function __construct(public int \\$grosze) {} }\\n");',
                        'expr' => '(function (): int { zarejestrujAutoloader(["App\\\\" => __DIR__ . "/src"]); return (new \\App\\Support\\Money(500))->grosze; })()',
                        'expect' => 500,
                    ],
                    [
                        'name' => 'Loads a class from a longer prefix',
                        'mode' => 'call',
                        'setup' => '@mkdir(__DIR__ . "/modules/Domain", 0777, true); file_put_contents(__DIR__ . "/modules/Domain/User.php", "<?php\\nnamespace App\\\\Domain;\\nfinal class User { public string \\$imie = \\"Ala\\"; }\\n");',
                        'expr' => '(function (): string { zarejestrujAutoloader(["App\\\\" => __DIR__ . "/src", "App\\\\Domain\\\\" => __DIR__ . "/modules/Domain"]); return (new \\App\\Domain\\User())->imie; })()',
                        'expect' => 'Ala',
                    ],
                    [
                        'name' => 'Does not explode with a missing class',
                        'mode' => 'call',
                        'expr' => '(function (): bool { zarejestrujAutoloader(["App\\\\" => __DIR__ . "/brak"]); return class_exists("App\\\\Brak\\\\Klasy"); })()',
                        'expect' => false,
                    ],
                    [
                        'name' => 'Uses spl_autoload_register',
                        'mode' => 'source',
                        'pattern' => '/spl_autoload_register\\s*\\(/',
                        'message' => 'Register the autoloader via spl_autoload_register.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'testy',
            'title' => 'Unit tests',
            'summary' => 'Arrange, act, assert and your own mini-runner.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Write tests with clear layout and assertion',
                'Isolate tests and report errors',
                'Build a simple test runner',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A unit test checks a small piece of code in isolation. A typical layout is arrange (prepare data), act (perform operation), and assert (check result). The test should be quick, independent of other tests, and have a single cause of failure. In PHP, PHPUnit is the standard, but the principles are universal.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Test in PHPUnit',
                    'code' => '<?php

use PHPUnit\\Framework\\TestCase;

final class CenaTest extends TestCase
{
    public function testDodajeVat(): void
    {
        $cena = new Cena(100.0);

        $this->assertSame(123.0, $cena->brutto());
    }
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'A good test name describes the behavior, e.g. <code>testOdrzucaUjemnaIlosc </code>. The test should not depend on order or common condition. If the test requires a database, use a transaction or an in-memory database. If it needs time — inject a clock instead of calling <code>now()</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Test behavior, not implementation',
                    'html' => 'A test that checks private methods or exact SQL, brittle on every refactoring. Test the contract: entry, exit and effects visible from the outside. Thanks to this, you can change the interior without rewriting the tests.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a mini test runner with a bug report.',
                'instructions' => '<p>Write the function <code>uruchomTesty(array $testy): array </code>. Each test is an array with the keys <code>name </code> (string) and <code>test </code> (callable returning <code>bool </code>).</p><ul><li>Return <code>["total" =&gt; int, "passed" =&gt; int, "failed" =&gt; int, "bledy" =&gt; lista]</code>.</li><li>The test that returned <code>true </code> is passed.</li><li><code>false </code> gives an error <code>Test nie powiódł się. </code></li><li>The exception gives an error <code>NazwaKlasy: komunikat </code>.</li><li>Each entry in <code>bledy </code> has the keys <code>name </code> and <code>blad </code>.</li></ul>',
                'filename' => 'runner.php',
                'starterCode' => '<?php

declare(strict_types=1);

function uruchomTesty(array $testy): array
{
    $passed = 0;
    $bledy = [];

    foreach ($testy as $test) {
        // Call $test[\'test\'] and handle the result
    }

    return [
        \'total\' => count($testy),
        \'passed\' => $passed,
        \'failed\' => count($bledy),
        \'bledy\' => $bledy,
    ];
}
',
                'hints' => [
                    'Call <code>($test["test"])()</code> inside <code>try </code>.',
                    'In <code>catch (Throwable $e)</code>, build the message with <code>$e::class . ": " . $e->getMessage()</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function uruchomTesty(array $testy): array
{
    $passed = 0;
    $bledy = [];

    foreach ($testy as $test) {
        $nazwa = (string) ($test[\'name\'] ?? \'Test\');

        try {
            if (($test[\'test\'])() === true) {
                $passed++;
            } else {
                $bledy[] = [\'name\' => $nazwa, \'blad\' => \'Test nie powiódł się.\'];
            }
        } catch (Throwable $e) {
            $bledy[] = [
                \'name\' => $nazwa,
                \'blad\' => $e::class . \': \' . $e->getMessage(),
            ];
        }
    }

    return [
        \'total\' => count($testy),
        \'passed\' => $passed,
        \'failed\' => count($bledy),
        \'bledy\' => $bledy,
    ];
}',
                'tests' => [
                    [
                        'name' => 'All tests pass',
                        'mode' => 'call',
                        'expr' => 'uruchomTesty([["name" => "A", "test" => fn (): bool => true], ["name" => "B", "test" => fn (): bool => 1 + 1 === 2]])',
                        'expect' => [
                            'total' => 2,
                            'passed' => 2,
                            'failed' => 0,
                            'bledy' => [],
                        ],
                    ],
                    [
                        'name' => 'Reports failure',
                        'mode' => 'call',
                        'expr' => 'uruchomTesty([["name" => "A", "test" => fn (): bool => false]])',
                        'expect' => [
                            'total' => 1,
                            'passed' => 0,
                            'failed' => 1,
                            'bledy' => [
                                [
                                    'name' => 'A',
                                    'blad' => 'Test nie powiódł się.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Throws an exception',
                        'mode' => 'call',
                        'expr' => 'uruchomTesty([["name" => "B", "test" => fn (): bool => throw new RuntimeException("Boom")]])',
                        'expect' => [
                            'total' => 1,
                            'passed' => 0,
                            'failed' => 1,
                            'bledy' => [
                                [
                                    'name' => 'B',
                                    'blad' => 'RuntimeException: Boom',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Continues after an error',
                        'mode' => 'call',
                        'expr' => '(function (): array { $r = uruchomTesty([["name" => "A", "test" => fn (): bool => false], ["name" => "B", "test" => fn (): bool => true]]); return [$r["passed"], $r["failed"]]; })()',
                        'expect' => [
                            1,
                            1,
                        ],
                    ],
                    [
                        'name' => 'Catches Throwable',
                        'mode' => 'source',
                        'pattern' => '/catch\\s*\\(\\s*Throwable\\b/',
                        'message' => 'In the Runner, catch Throwable.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'psr',
            'title' => 'PSR and logger',
            'summary' => 'Code standards and a PSR-3 inspired logger.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Understand the role of PSR standards',
                'Build a logger with levels and context',
                'Format messages in a controlled manner',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PSR are PHP-FIG recommendations for common conventions: PSR-1 and PSR-12 describe code style, PSR-4 autoloading, PSR-3 logging, PSR-7 HTTP messages, PSR-11 DI container. Thanks to them, libraries from different authors cooperate without glue. You don\'t have to know them all by heart — it\'s worth knowing where to look.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'PSR-3 logger in practice',
                    'code' => '<?php

interface LoggerInterface
{
    public function log(string $level, string $message, array $context = []): void;
    public function error(string $message, array $context = []): void;
}

// Levels: debug, info, notice, warning, error, critical, alert, emergency',
                ],
                [
                    'type' => 'p',
                    'html' => 'The logger takes level, message and context. Context is an array of data that complements the message. A popular convention is placeholders in braces: <code>"Użytkownik {id} zalogowany"</code> with context <code>["id" =&gt; 42]</code>. The logger can filter entries below the minimum level.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t log secrets',
                    'html' => 'The context often contains user data. Before saving it to the log, remove passwords, tokens, card numbers and authorization headers. The log may be sent to an external system and read by many people.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement SimpleLogger with levels and context interpolation.',
                'instructions' => '<p>Implement class <code>ProstyLogger </code>:</p><ul><li>constructor <code>string $minPoziom = "debug"</code> (level names are case-insensitive);</li><li>method <code>log(string $poziom, string $komunikat, array $kontekst = []): void </code>;</li><li>method <code>linie(): array </code> returns saved entries in the format <code>[POZIOM] komunikat </code>, where the level is lowercase;</li><li>entries below the minimum level are skipped;</li><li>placeholders <code>{klucz}</code> are replaced with scalar values from the context; missing key leaves placeholder;</li><li>unknown level (when calling <code>log </code>) throws <code>InvalidArgumentException </code>.</li></ul><p>Level order: debug <info <notice <warning <error <critical <alert <emergency.</p>',
                'filename' => 'logger.php',
                'starterCode' => '<?php

declare(strict_types=1);

class ProstyLogger
{
    private array $linie = [];

    public function __construct(private string $minPoziom = \'debug\')
    {
    }

    public function log(string $poziom, string $komunikat, array $kontekst = []): void
    {
        // Validation, filter and interpolation
    }

    public function linie(): array
    {
        return $this->linie;
    }
}
',
                'hints' => [
                    'Define the level map as a private constant or array in a method.',
                    'Interpolate using <code>preg_replace_callback("/\\{(\\w+)\\}/", ...)</code> or loop through the context and <code>str_replace </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

class ProstyLogger
{
    private const POZIOMY = [
        \'debug\' => 100,
        \'info\' => 200,
        \'notice\' => 250,
        \'warning\' => 300,
        \'error\' => 400,
        \'critical\' => 500,
        \'alert\' => 550,
        \'emergency\' => 600,
    ];

    private array $linie = [];

    public function __construct(private string $minPoziom = \'debug\')
    {
    }

    public function log(string $poziom, string $komunikat, array $kontekst = []): void
    {
        $poziom = strtolower($poziom);
        $minimum = strtolower($this->minPoziom);

        if (!isset(self::POZIOMY[$poziom]) || !isset(self::POZIOMY[$minimum])) {
            throw new InvalidArgumentException(\'Nieznany poziom logowania.\');
        }

        if (self::POZIOMY[$poziom] < self::POZIOMY[$minimum]) {
            return;
        }

        foreach ($kontekst as $klucz => $wartosc) {
            if (is_scalar($wartosc)) {
                $komunikat = str_replace(\'{\' . $klucz . \'}\', (string) $wartosc, $komunikat);
            }
        }

        $this->linie[] = \'[\' . $poziom . \'] \' . $komunikat;
    }

    public function linie(): array
    {
        return $this->linie;
    }
}',
                'tests' => [
                    [
                        'name' => 'Saves entries and interpolates context',
                        'mode' => 'call',
                        'expr' => '(function (): array { $l = new ProstyLogger(); $l->log("info", "Witaj, {imie}!", ["imie" => "Ala"]); return $l->linie(); })()',
                        'expect' => [
                            '[info] Witaj, Ala!',
                        ],
                    ],
                    [
                        'name' => 'Filters by minimum level',
                        'mode' => 'call',
                        'expr' => '(function (): array { $l = new ProstyLogger("warning"); $l->log("info", "Ukryte"); $l->log("error", "Widoczne"); return $l->linie(); })()',
                        'expect' => [
                            '[error] Widoczne',
                        ],
                    ],
                    [
                        'name' => 'The level is case-insensitive',
                        'mode' => 'call',
                        'expr' => '(function (): array { $l = new ProstyLogger("INFO"); $l->log("ERROR", "Boom"); return $l->linie(); })()',
                        'expect' => [
                            '[error] Boom',
                        ],
                    ],
                    [
                        'name' => 'The missing key leaves a placeholder',
                        'mode' => 'call',
                        'expr' => '(function (): array { $l = new ProstyLogger(); $l->log("debug", "{a} i {b}", ["a" => 1]); return $l->linie(); })()',
                        'expect' => [
                            '[debug] 1 i {b}',
                        ],
                    ],
                    [
                        'name' => 'Unknown level throws exception',
                        'mode' => 'call',
                        'expr' => '(new ProstyLogger())->log("verbose", "X")',
                        'throws' => 'InvalidArgumentException',
                    ],
                ],
            ],
        ],
        [
            'id' => 'debugowanie',
            'title' => 'Debugging and diagnostics',
            'summary' => 'Exception chaining, context and secure reporting.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Read the previous exception chain',
                'Build a secure bug report',
                'Separate technical details from user messages',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Exceptions can be chained by <code>previous </code>. When the repository layer casts <code>PDOException </code>, the service can wrap it in its own <code>NieUdaloSieZapisacException </code> with a message to the user, keeping the original for diagnosis. <code>getPrevious()</code> allows you to traverse the entire chain.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Exception wrapper',
                    'code' => '<?php

try {
    $pdo->prepare(\'INSERT ...\')->execute($dane);
} catch (PDOException $e) {
    throw new NieUdaloSieZapisacException(
        \'Nie udało się zapisać danych.\',
        previous: $e,
    );
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'The diagnostic report should include the exception type, message, file and line, and the entire cause chain. Only show a safe message in response to the user. You can have more in the logs, but still no secrets. Debugging without context is guesswork.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'var_dump is not a strategy',
                    'html' => 'A quick <code>var_dump()</code> can be useful, but in production code use a logger and tools like Xdebug. Set <code>display_errors=Off </code> in production and send details to the logs. The client should not see the server paths.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build an exception diagnostic chain.',
                'instructions' => '<p>Write a function <code>stosWyjatkow(Throwable $wyjatek): array </code>.</p><ul><li>Return a list from the outermost exception to the deepest cause.</li><li>Each element is <code>["klasa" =&gt; ..., "komunikat" =&gt; ...]</code>.</li><li>Use <code>getPrevious()</code>.</li><li>Protect yourself against cycle (maximum 20 items).</li></ul>',
                'filename' => 'diagnostyka.php',
                'starterCode' => '<?php

declare(strict_types=1);

function stosWyjatkow(Throwable $wyjatek): array
{
    $stos = [];

    // Iterate over previous

    return $stos;
}
',
                'hints' => [
                    'Write <code>$wyjatek::class </code> and <code>$wyjatek-&gt;getMessage()</code>.',
                    'After adding the entry, assign <code>$wyjatek = $wyjatek-&gt;getPrevious()</code> and stop when it is <code>null </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function stosWyjatkow(Throwable $wyjatek): array
{
    $stos = [];
    $licznik = 0;

    while ($wyjatek !== null && $licznik < 20) {
        $stos[] = [
            \'klasa\' => $wyjatek::class,
            \'komunikat\' => $wyjatek->getMessage(),
        ];

        $wyjatek = $wyjatek->getPrevious();
        $licznik++;
    }

    return $stos;
}',
                'tests' => [
                    [
                        'name' => 'Single exception',
                        'mode' => 'call',
                        'expr' => 'stosWyjatkow(new RuntimeException("Boom"))',
                        'expect' => [
                            [
                                'klasa' => 'RuntimeException',
                                'komunikat' => 'Boom',
                            ],
                        ],
                    ],
                    [
                        'name' => 'A chain of two exceptions',
                        'mode' => 'call',
                        'expr' => 'stosWyjatkow(new RuntimeException("Zewnętrzny", 0, new LogicException("Wewnętrzny")))',
                        'expect' => [
                            [
                                'klasa' => 'RuntimeException',
                                'komunikat' => 'Zewnętrzny',
                            ],
                            [
                                'klasa' => 'LogicException',
                                'komunikat' => 'Wewnętrzny',
                            ],
                        ],
                    ],
                    [
                        'name' => 'A chain of three exceptions',
                        'mode' => 'call',
                        'expr' => 'stosWyjatkow(new Exception("A", 0, new RuntimeException("B", 0, new InvalidArgumentException("C"))))[2]["komunikat"]',
                        'expect' => 'C',
                    ],
                    [
                        'name' => 'Uses getPrevious',
                        'mode' => 'source',
                        'pattern' => '/getPrevious\\s*\\(/',
                        'message' => 'Iterate over the string with getPrevious().',
                    ],
                ],
            ],
        ],
    ],
];
