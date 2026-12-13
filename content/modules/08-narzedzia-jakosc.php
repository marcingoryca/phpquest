<?php

declare(strict_types=1);

return [
    'id' => 'narzedzia-jakosc',
    'title' => 'Narzędzia i jakość',
    'subtitle' => 'Composer, testy, PSR i debugowanie',
    'description' => 'Poznaj ekosystem PHP: autoloading, Composer, testy jednostkowe, standardy PSR oraz techniki diagnostyki błędów.',
    'outcome' => 'Będziesz pracować jak profesjonalista: z autoloaderem, testami i czytelnymi logami.',
    'level' => 'Zaawansowany',
    'color' => '#a78bfa',
    'icon' => 'wrench',
    'lessons' => [
        [
            'id' => 'composer',
            'title' => 'Composer i PSR-4',
            'summary' => 'Zależności, autoloading i mapowanie przestrzeni nazw.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Rozumieć rolę composer.json i vendor/autoload.php',
                'Czytać mapowanie PSR-4',
                'Wyliczać ścieżkę pliku na podstawie FQCN',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Composer to menedżer zależności PHP. Plik <code>composer.json</code> opisuje projekt i biblioteki, a <code>composer install</code> tworzy katalog <code>vendor/</code> z kodem zależności oraz autoloaderem. W aplikacji wystarczy <code>require __DIR__ . \'/vendor/autoload.php\';</code>, aby klasy były ładowane automatycznie.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'composer.json',
                    'code' => <<<'JSON'
{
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
            "App\\": "src/"
        }
    }
}
JSON,
                ],
                [
                    'type' => 'p',
                    'html' => 'PSR-4 wiąże prefiks przestrzeni nazw z katalogiem bazowym. Reguła <code>"App\\": "src/"</code> oznacza, że klasa <code>App\\Support\\Money</code> leży w pliku <code>src/Support/Money.php</code>. Prefiks jest usuwany, pozostała część zamieniana na ścieżkę, a do wyniku dodawane <code>.php</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Najdłuższy prefiks wygrywa',
                    'html' => 'Jeśli masz mapowania <code>App\\</code> → <code>src/</code> oraz <code>App\\Tests\\</code> → <code>tests/</code>, klasa <code>App\\Tests\\Unit\\FooTest</code> powinna trafić do <code>tests/Unit/FooTest.php</code>. Autoloader wybiera najdłuższy pasujący prefiks, nie pierwszy z listy.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Wylicz ścieżkę pliku klasy według PSR-4.',
                'instructions' => '<p>Napisz funkcję <code>sciezkaPsr4(string $fqcn, array $mapa): ?string</code>.</p><ul><li><code>$mapa</code> to prefiks przestrzeni nazw → katalog bazowy, np. <code>["App\\" =&gt; "src"]</code>.</li><li>Wybierz najdłuższy pasujący prefiks.</li><li>Zamień pozostałą część przestrzeni nazw na ścieżkę z ukośnikami <code>/</code> i dodaj <code>.php</code>.</li><li>Usuń podwójne i końcowe ukośniki w katalogu bazowym.</li><li>Dla braku dopasowania zwróć <code>null</code>.</li></ul><p>Przykład: <code>sciezkaPsr4("App\\Support\\Money", ["App\\" =&gt; "src"])</code> → <code>src/Support/Money.php</code>.</p>',
                'filename' => 'psr4.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function sciezkaPsr4(string $fqcn, array $mapa): ?string
{
    $fqcn = ltrim($fqcn, '\\');

    // Znajdź najdłuższy prefiks i zbuduj ścieżkę

    return null;
}

PHP,
                'hints' => [
                    'Przechowuj długość dopasowanego prefiksu i wybieraj większą.',
                    'Resztę nazwy zamień przez <code>str_replace(\'\\\\\', \'/\', $reszta)</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function sciezkaPsr4(string $fqcn, array $mapa): ?string
{
    $fqcn = ltrim($fqcn, '\\');
    $najdluzszy = '';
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
    $baza = rtrim(str_replace('\\', '/', $katalog), '/');

    return ($baza === '' ? '' : $baza . '/') . str_replace('\\', '/', $reszta) . '.php';
}
PHP,
                'tests' => [
                    [
                        'name' => 'Prosty prefiks',
                        'mode' => 'call',
                        'expr' => 'sciezkaPsr4("App\\\\Support\\\\Money", ["App\\\\" => "src"])',
                        'expect' => 'src/Support/Money.php',
                    ],
                    [
                        'name' => 'Najdłuższy prefiks wygrywa',
                        'mode' => 'call',
                        'expr' => 'sciezkaPsr4("App\\\\Tests\\\\Unit\\\\FooTest", ["App\\\\" => "src", "App\\\\Tests\\\\" => "tests"])',
                        'expect' => 'tests/Unit/FooTest.php',
                    ],
                    [
                        'name' => 'Brak dopasowania daje null',
                        'mode' => 'call',
                        'expr' => 'sciezkaPsr4("Inna\\\\Klasa", ["App\\\\" => "src"])',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Porządkuje ukośniki w katalogu',
                        'mode' => 'call',
                        'expr' => 'sciezkaPsr4("\\\\App\\\\Model\\\\User", ["App\\\\" => "src//"])',
                        'expect' => 'src/Model/User.php',
                    ],
                    [
                        'name' => 'Używa str_starts_with',
                        'mode' => 'source',
                        'pattern' => '/str_starts_with\\s*\\(/',
                        'message' => 'Do dopasowania prefiksu użyj str_starts_with.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'autoload',
            'title' => 'Własny autoloader',
            'summary' => 'spl_autoload_register i ładowanie klas na żądanie.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Rejestrować autoloader przez spl_autoload_register',
                'Ładować pliki tylko wtedy, gdy klasa istnieje',
                'Łączyć mapowanie PSR-4 z systemem plików',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Bez autoloadera każdą klasę trzeba by dołączać przez <code>require</code>. <code>spl_autoload_register()</code> pozwala zarejestrować funkcję, którą PHP wywoła, gdy natrafi na nieznaną klasę. Autoloader zamienia nazwę klasy na ścieżkę pliku i dołącza go, jeśli plik istnieje.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Minimalny autoloader',
                    'code' => <<<'PHP'
<?php

spl_autoload_register(static function (string $klasa): void {
    $plik = __DIR__ . '/src/' . str_replace('\\', '/', $klasa) . '.php';

    if (is_file($plik)) {
        require $plik;
    }
});
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Autoloader nie powinien rzucać wyjątku, gdy plik nie istnieje. PHP wywołuje kolejne zarejestrowane funkcje, a jeśli żadna nie znajdzie klasy, zgłasza błąd dopiero przy próbie użycia. Wiele autoloaderów (np. Composer) działa równolegle, dlatego każdy powinien sprawdzać tylko swój zakres.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Autoload a bezpieczeństwo',
                    'html' => 'Nazwa klasy może pochodzić z zewnątrz — np. z parametru żądania. Nie buduj z niej dowolnej ścieżki bez walidacji. Ogranicz autoloader do znanych prefiksów i katalogów, inaczej ktoś może spróbować wymusić dołączenie nieoczekiwanego pliku.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zarejestruj autoloader PSR-4 dla kilku prefiksów.',
                'instructions' => '<p>Napisz funkcję <code>zarejestrujAutoloader(array $mapa): void</code>.</p><ul><li><code>$mapa</code> to prefiks → katalog, np. <code>["App\\" =&gt; "/ścieżka/src"]</code>.</li><li>Zarejestruj funkcję przez <code>spl_autoload_register()</code>.</li><li>Dla klasy wybierz najdłuższy pasujący prefiks i zbuduj ścieżkę.</li><li>Dołącz plik przez <code>require_once</code> tylko wtedy, gdy istnieje.</li><li>Nie rzucaj wyjątku, gdy klasa nie zostanie znaleziona.</li></ul>',
                'filename' => 'autoload.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function zarejestrujAutoloader(array $mapa): void
{
    spl_autoload_register(static function (string $klasa) use ($mapa): void {
        // Znajdź prefiks i dołącz plik
    });
}

PHP,
                'hints' => [
                    'Ścieżka to katalog bazowy + reszta nazwy po prefiksie, ze zamienionymi <code>\\</code> na <code>/</code>.',
                    'Użyj <code>is_file($plik)</code> przed <code>require_once</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function zarejestrujAutoloader(array $mapa): void
{
    spl_autoload_register(static function (string $klasa) use ($mapa): void {
        $klasa = ltrim($klasa, '\\');
        $najdluzszy = '';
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
        $plik = rtrim($katalog, '/\\')
            . DIRECTORY_SEPARATOR
            . str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $reszta)
            . '.php';

        if (is_file($plik)) {
            require_once $plik;
        }
    });
}
PHP,
                'tests' => [
                    [
                        'name' => 'Ładuje klasę z katalogu src',
                        'mode' => 'call',
                        'setup' => '@mkdir(__DIR__ . "/src/Support", 0777, true); file_put_contents(__DIR__ . "/src/Support/Money.php", "<?php\\nnamespace App\\\\Support;\\nfinal class Money { public function __construct(public int \\$grosze) {} }\\n");',
                        'expr' => '(function (): int { zarejestrujAutoloader(["App\\\\" => __DIR__ . "/src"]); return (new \\App\\Support\\Money(500))->grosze; })()',
                        'expect' => 500,
                    ],
                    [
                        'name' => 'Ładuje klasę z dłuższego prefiksu',
                        'mode' => 'call',
                        'setup' => '@mkdir(__DIR__ . "/modules/Domain", 0777, true); file_put_contents(__DIR__ . "/modules/Domain/User.php", "<?php\\nnamespace App\\\\Domain;\\nfinal class User { public string \\$imie = \\"Ala\\"; }\\n");',
                        'expr' => '(function (): string { zarejestrujAutoloader(["App\\\\" => __DIR__ . "/src", "App\\\\Domain\\\\" => __DIR__ . "/modules/Domain"]); return (new \\App\\Domain\\User())->imie; })()',
                        'expect' => 'Ala',
                    ],
                    [
                        'name' => 'Nie wybucha przy brakującej klasie',
                        'mode' => 'call',
                        'expr' => '(function (): bool { zarejestrujAutoloader(["App\\\\" => __DIR__ . "/brak"]); return class_exists("App\\\\Brak\\\\Klasy"); })()',
                        'expect' => false,
                    ],
                    [
                        'name' => 'Używa spl_autoload_register',
                        'mode' => 'source',
                        'pattern' => '/spl_autoload_register\\s*\\(/',
                        'message' => 'Zarejestruj autoloader przez spl_autoload_register.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'testy',
            'title' => 'Testy jednostkowe',
            'summary' => 'Arrange, act, assert i własny mini-runner.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Pisać testy z jasnym układem i asercją',
                'Izolować testy i raportować błędy',
                'Budować prosty runner testów',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Test jednostkowy sprawdza mały fragment kodu w izolacji. Typowy układ to arrange (przygotuj dane), act (wykonaj operację) i assert (sprawdź wynik). Test powinien być szybki, niezależny od innych testów i mieć jedną przyczynę porażki. W PHP standardem jest PHPUnit, ale zasady są uniwersalne.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Test w PHPUnit',
                    'code' => <<<'PHP'
<?php

use PHPUnit\Framework\TestCase;

final class CenaTest extends TestCase
{
    public function testDodajeVat(): void
    {
        $cena = new Cena(100.0);

        $this->assertSame(123.0, $cena->brutto());
    }
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Dobra nazwa testu opisuje zachowanie, np. <code>testOdrzucaUjemnaIlosc</code>. Test nie powinien zależeć od kolejności ani od wspólnego stanu. Jeśli test wymaga bazy, użyj transakcji lub bazy w pamięci. Jeśli wymaga czasu — wstrzyknij zegar zamiast wołać <code>now()</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Testuj zachowanie, nie implementację',
                    'html' => 'Test, który sprawdza prywatne metody lub dokładny SQL, kruchy przy każdej refaktoryzacji. Testuj kontrakt: wejście, wyjście i efekty widoczne z zewnątrz. Dzięki temu możesz zmienić wnętrze bez przepisywania testów.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz mini-runner testów z raportem błędów.',
                'instructions' => '<p>Napisz funkcję <code>uruchomTesty(array $testy): array</code>. Każdy test to tablica z kluczami <code>name</code> (string) i <code>test</code> (callable zwracające <code>bool</code>).</p><ul><li>Zwróć <code>["total" =&gt; int, "passed" =&gt; int, "failed" =&gt; int, "bledy" =&gt; lista]</code>.</li><li>Test, który zwrócił <code>true</code>, jest zaliczony.</li><li><code>false</code> daje błąd <code>Test nie powiódł się.</code></li><li>Wyjątek daje błąd <code>NazwaKlasy: komunikat</code>.</li><li>Każdy wpis w <code>bledy</code> ma klucze <code>name</code> i <code>blad</code>.</li></ul>',
                'filename' => 'runner.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function uruchomTesty(array $testy): array
{
    $passed = 0;
    $bledy = [];

    foreach ($testy as $test) {
        // Wywołaj $test['test'] i obsłuż wynik
    }

    return [
        'total' => count($testy),
        'passed' => $passed,
        'failed' => count($bledy),
        'bledy' => $bledy,
    ];
}

PHP,
                'hints' => [
                    'Wywołaj <code>($test["test"])()</code> wewnątrz <code>try</code>.',
                    'W <code>catch (Throwable $e)</code> zbuduj komunikat przez <code>$e::class . ": " . $e->getMessage()</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function uruchomTesty(array $testy): array
{
    $passed = 0;
    $bledy = [];

    foreach ($testy as $test) {
        $nazwa = (string) ($test['name'] ?? 'Test');

        try {
            if (($test['test'])() === true) {
                $passed++;
            } else {
                $bledy[] = ['name' => $nazwa, 'blad' => 'Test nie powiódł się.'];
            }
        } catch (Throwable $e) {
            $bledy[] = [
                'name' => $nazwa,
                'blad' => $e::class . ': ' . $e->getMessage(),
            ];
        }
    }

    return [
        'total' => count($testy),
        'passed' => $passed,
        'failed' => count($bledy),
        'bledy' => $bledy,
    ];
}
PHP,
                'tests' => [
                    [
                        'name' => 'Wszystkie testy przechodzą',
                        'mode' => 'call',
                        'expr' => 'uruchomTesty([["name" => "A", "test" => fn (): bool => true], ["name" => "B", "test" => fn (): bool => 1 + 1 === 2]])',
                        'expect' => ['total' => 2, 'passed' => 2, 'failed' => 0, 'bledy' => []],
                    ],
                    [
                        'name' => 'Raportuje niepowodzenie',
                        'mode' => 'call',
                        'expr' => 'uruchomTesty([["name" => "A", "test" => fn (): bool => false]])',
                        'expect' => ['total' => 1, 'passed' => 0, 'failed' => 1, 'bledy' => [['name' => 'A', 'blad' => 'Test nie powiódł się.']]],
                    ],
                    [
                        'name' => 'Raportuje wyjątek',
                        'mode' => 'call',
                        'expr' => 'uruchomTesty([["name" => "B", "test" => fn (): bool => throw new RuntimeException("Boom")]])',
                        'expect' => ['total' => 1, 'passed' => 0, 'failed' => 1, 'bledy' => [['name' => 'B', 'blad' => 'RuntimeException: Boom']]],
                    ],
                    [
                        'name' => 'Kontynuuje po błędzie',
                        'mode' => 'call',
                        'expr' => '(function (): array { $r = uruchomTesty([["name" => "A", "test" => fn (): bool => false], ["name" => "B", "test" => fn (): bool => true]]); return [$r["passed"], $r["failed"]]; })()',
                        'expect' => [1, 1],
                    ],
                    [
                        'name' => 'Łapie Throwable',
                        'mode' => 'source',
                        'pattern' => '/catch\\s*\\(\\s*Throwable\\b/',
                        'message' => 'W runnerze łap Throwable.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'psr',
            'title' => 'PSR i logger',
            'summary' => 'Standardy kodu i logger inspirowany PSR-3.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Rozumieć rolę standardów PSR',
                'Budować logger z poziomami i kontekstem',
                'Formatować komunikaty w kontrolowany sposób',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PSR to rekomendacje PHP-FIG dotyczące wspólnych konwencji: PSR-1 i PSR-12 opisują styl kodu, PSR-4 autoloading, PSR-3 logging, PSR-7 HTTP messages, PSR-11 kontener DI. Dzięki nim biblioteki różnych autorów współpracują bez kleju. Nie musisz znać wszystkich na pamięć — warto wiedzieć, gdzie szukać.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Logger PSR-3 w praktyce',
                    'code' => <<<'PHP'
<?php

interface LoggerInterface
{
    public function log(string $level, string $message, array $context = []): void;
    public function error(string $message, array $context = []): void;
}

// Poziomy: debug, info, notice, warning, error, critical, alert, emergency
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Logger przyjmuje poziom, komunikat i kontekst. Kontekst bywa tablicą danych, które uzupełniają komunikat. Popularna konwencja to placeholdery w nawiasach klamrowych: <code>"Użytkownik {id} zalogowany"</code> z kontekstem <code>["id" =&gt; 42]</code>. Logger może filtrować wpisy poniżej minimalnego poziomu.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie loguj sekretów',
                    'html' => 'Kontekst często zawiera dane użytkownika. Zanim zapiszesz go do logu, usuń hasła, tokeny, numery kart i nagłówki autoryzacji. Log może trafić do systemu zewnętrznego i być czytany przez wiele osób.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj ProstyLogger z poziomami i interpolacją kontekstu.',
                'instructions' => '<p>Zaimplementuj klasę <code>ProstyLogger</code>:</p><ul><li>konstruktor <code>string $minPoziom = "debug"</code> (nazwy poziomów bez względu na wielkość liter);</li><li>metoda <code>log(string $poziom, string $komunikat, array $kontekst = []): void</code>;</li><li>metoda <code>linie(): array</code> zwraca zapisane wpisy w formacie <code>[POZIOM] komunikat</code>, gdzie poziom jest małymi literami;</li><li>wpisy poniżej minimalnego poziomu są pomijane;</li><li>placeholdery <code>{klucz}</code> są zastępowane wartościami skalarnymi z kontekstu; brakujący klucz zostawia placeholder;</li><li>nieznany poziom (przy wywołaniu <code>log</code>) rzuca <code>InvalidArgumentException</code>.</li></ul><p>Kolejność poziomów: debug &lt; info &lt; notice &lt; warning &lt; error &lt; critical &lt; alert &lt; emergency.</p>',
                'filename' => 'logger.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

class ProstyLogger
{
    private array $linie = [];

    public function __construct(private string $minPoziom = 'debug')
    {
    }

    public function log(string $poziom, string $komunikat, array $kontekst = []): void
    {
        // Walidacja, filtr i interpolacja
    }

    public function linie(): array
    {
        return $this->linie;
    }
}

PHP,
                'hints' => [
                    'Zdefiniuj mapę poziomów jako prywatną stałą lub tablicę w metodzie.',
                    'Interpolację zrób przez <code>preg_replace_callback("/\\{(\\w+)\\}/", ...)</code> albo pętlę po kontekście i <code>str_replace</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

class ProstyLogger
{
    private const POZIOMY = [
        'debug' => 100,
        'info' => 200,
        'notice' => 250,
        'warning' => 300,
        'error' => 400,
        'critical' => 500,
        'alert' => 550,
        'emergency' => 600,
    ];

    private array $linie = [];

    public function __construct(private string $minPoziom = 'debug')
    {
    }

    public function log(string $poziom, string $komunikat, array $kontekst = []): void
    {
        $poziom = strtolower($poziom);
        $minimum = strtolower($this->minPoziom);

        if (!isset(self::POZIOMY[$poziom]) || !isset(self::POZIOMY[$minimum])) {
            throw new InvalidArgumentException('Nieznany poziom logowania.');
        }

        if (self::POZIOMY[$poziom] < self::POZIOMY[$minimum]) {
            return;
        }

        foreach ($kontekst as $klucz => $wartosc) {
            if (is_scalar($wartosc)) {
                $komunikat = str_replace('{' . $klucz . '}', (string) $wartosc, $komunikat);
            }
        }

        $this->linie[] = '[' . $poziom . '] ' . $komunikat;
    }

    public function linie(): array
    {
        return $this->linie;
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Zapisuje wpisy i interpoluje kontekst',
                        'mode' => 'call',
                        'expr' => '(function (): array { $l = new ProstyLogger(); $l->log("info", "Witaj, {imie}!", ["imie" => "Ala"]); return $l->linie(); })()',
                        'expect' => ['[info] Witaj, Ala!'],
                    ],
                    [
                        'name' => 'Filtruje według minimalnego poziomu',
                        'mode' => 'call',
                        'expr' => '(function (): array { $l = new ProstyLogger("warning"); $l->log("info", "Ukryte"); $l->log("error", "Widoczne"); return $l->linie(); })()',
                        'expect' => ['[error] Widoczne'],
                    ],
                    [
                        'name' => 'Poziom nie zależy od wielkości liter',
                        'mode' => 'call',
                        'expr' => '(function (): array { $l = new ProstyLogger("INFO"); $l->log("ERROR", "Boom"); return $l->linie(); })()',
                        'expect' => ['[error] Boom'],
                    ],
                    [
                        'name' => 'Brakujący klucz zostawia placeholder',
                        'mode' => 'call',
                        'expr' => '(function (): array { $l = new ProstyLogger(); $l->log("debug", "{a} i {b}", ["a" => 1]); return $l->linie(); })()',
                        'expect' => ['[debug] 1 i {b}'],
                    ],
                    [
                        'name' => 'Nieznany poziom rzuca wyjątek',
                        'mode' => 'call',
                        'expr' => '(new ProstyLogger())->log("verbose", "X")',
                        'throws' => 'InvalidArgumentException',
                    ],
                ],
            ],
        ],
        [
            'id' => 'debugowanie',
            'title' => 'Debugowanie i diagnostyka',
            'summary' => 'Łańcuch wyjątków, kontekst i bezpieczne raporty.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Czytać łańcuch previous wyjątków',
                'Budować bezpieczny raport błędu',
                'Oddzielać szczegóły techniczne od komunikatu dla użytkownika',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Wyjątki mogą być łączone przez <code>previous</code>. Gdy warstwa repozytorium rzuca <code>PDOException</code>, serwis może opakować go we własny <code>NieUdaloSieZapisacException</code> z komunikatem dla użytkownika, zachowując oryginał do diagnozy. <code>getPrevious()</code> pozwala przejść cały łańcuch.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Opakowanie wyjątku',
                    'code' => <<<'PHP'
<?php

try {
    $pdo->prepare('INSERT ...')->execute($dane);
} catch (PDOException $e) {
    throw new NieUdaloSieZapisacException(
        'Nie udało się zapisać danych.',
        previous: $e,
    );
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Raport diagnostyczny powinien zawierać typ wyjątku, komunikat, plik i linię oraz cały łańcuch przyczyn. W odpowiedzi dla użytkownika pokazuj tylko bezpieczny komunikat. W logach możesz mieć więcej, ale nadal bez sekretów. Debugowanie bez kontekstu to zgadywanie.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'var_dump to nie strategia',
                    'html' => 'Szybki <code>var_dump()</code> bywa przydatny, ale w kodzie produkcyjnym używaj loggera i narzędzi takich jak Xdebug. Ustaw <code>display_errors=Off</code> na produkcji, a szczegóły kieruj do logów. Klient nie powinien widzieć ścieżek serwera.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj łańcuch diagnostyczny wyjątków.',
                'instructions' => '<p>Napisz funkcję <code>stosWyjatkow(Throwable $wyjatek): array</code>.</p><ul><li>Zwróć listę od wyjątku najbardziej zewnętrznego do najgłębszej przyczyny.</li><li>Każdy element to <code>["klasa" =&gt; ..., "komunikat" =&gt; ...]</code>.</li><li>Użyj <code>getPrevious()</code>.</li><li>Zabezpiecz się przed cyklem (maksymalnie 20 elementów).</li></ul>',
                'filename' => 'diagnostyka.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function stosWyjatkow(Throwable $wyjatek): array
{
    $stos = [];

    // Iteruj po previous

    return $stos;
}

PHP,
                'hints' => [
                    'Zapisuj <code>$wyjatek::class</code> i <code>$wyjatek-&gt;getMessage()</code>.',
                    'Po dodaniu wpisu przypisz <code>$wyjatek = $wyjatek-&gt;getPrevious()</code> i przerwij, gdy będzie <code>null</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function stosWyjatkow(Throwable $wyjatek): array
{
    $stos = [];
    $licznik = 0;

    while ($wyjatek !== null && $licznik < 20) {
        $stos[] = [
            'klasa' => $wyjatek::class,
            'komunikat' => $wyjatek->getMessage(),
        ];

        $wyjatek = $wyjatek->getPrevious();
        $licznik++;
    }

    return $stos;
}
PHP,
                'tests' => [
                    [
                        'name' => 'Pojedynczy wyjątek',
                        'mode' => 'call',
                        'expr' => 'stosWyjatkow(new RuntimeException("Boom"))',
                        'expect' => [['klasa' => 'RuntimeException', 'komunikat' => 'Boom']],
                    ],
                    [
                        'name' => 'Łańcuch dwóch wyjątków',
                        'mode' => 'call',
                        'expr' => 'stosWyjatkow(new RuntimeException("Zewnętrzny", 0, new LogicException("Wewnętrzny")))',
                        'expect' => [
                            ['klasa' => 'RuntimeException', 'komunikat' => 'Zewnętrzny'],
                            ['klasa' => 'LogicException', 'komunikat' => 'Wewnętrzny'],
                        ],
                    ],
                    [
                        'name' => 'Łańcuch trzech wyjątków',
                        'mode' => 'call',
                        'expr' => 'stosWyjatkow(new Exception("A", 0, new RuntimeException("B", 0, new InvalidArgumentException("C"))))[2]["komunikat"]',
                        'expect' => 'C',
                    ],
                    [
                        'name' => 'Używa getPrevious',
                        'mode' => 'source',
                        'pattern' => '/getPrevious\\s*\\(/',
                        'message' => 'Iteruj po łańcuchu przez getPrevious().',
                    ],
                ],
            ],
        ],
    ],
];
