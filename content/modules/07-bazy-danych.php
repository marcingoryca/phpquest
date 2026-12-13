<?php

declare(strict_types=1);

return [
    'id' => 'bazy-danych',
    'title' => 'Bazy danych',
    'subtitle' => 'PDO od podstaw do repozytorium',
    'description' => 'Połącz PHP z bazą przez PDO: prepared statements, CRUD, transakcje, mapowanie i obrona przed SQL injection.',
    'outcome' => 'Zbudujesz bezpieczną warstwę dostępu do danych bez wyciekania SQL-a do kontrolerów.',
    'level' => 'Zaawansowany',
    'color' => '#60a5fa',
    'icon' => 'database',
    'lessons' => [
        [
            'id' => 'pdo',
            'title' => 'PDO i połączenie z bazą',
            'summary' => 'DSN, tryby błędów i bezpieczne połączenie.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Tworzyć połączenie PDO dla SQLite',
                'Ustawiać tryb wyjątków i domyślny fetch',
                'Rozumieć rolę DSN i sterowników',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PDO (PHP Data Objects) to wspólna warstwa dostępu do baz. Ten sam kod działa z MySQL, PostgreSQL i SQLite, choć SQL może się różnić. Połączenie tworzysz przez DSN — ciąg opisujący sterownik i bazę, np. <code>sqlite::memory:</code>, <code>mysql:host=localhost;dbname=app</code> lub <code>pgsql:host=localhost;dbname=app</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Połączenie PDO',
                    'code' => <<<'PHP'
<?php

$pdo = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Ustaw <code>ERRMODE_EXCEPTION</code>, aby błędy SQL były wyjątkami, a nie cichymi zwrotami <code>false</code>. <code>FETCH_ASSOC</code> zwraca wiersze jako tablice asocjacyjne. <code>ATTR_EMULATE_PREPARES = false</code> wymusza natywne prepared statements (dla sterowników, które to wspierają) — lepsza wydajność i bezpieczeństwo.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie hardkoduj haseł',
                    'html' => 'Dane dostępowe do bazy trzymaj w zmiennych środowiskowych lub pliku konfiguracyjnym poza repozytorium. W produkcji używaj dedykowanego użytkownika z minimalnymi uprawnieniami. Połączenie z bazą nie powinno być dostępne w katalogu publicznym.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Utwórz bazę SQLite z tabelą użytkowników.',
                'instructions' => '<p>Napisz funkcję <code>utworzBaze(): PDO</code>, która:</p><ul><li>tworzy połączenie <code>sqlite::memory:</code>,</li><li>ustawia <code>ATTR_ERRMODE</code> na <code>ERRMODE_EXCEPTION</code>,</li><li>ustawia domyślny fetch na <code>FETCH_ASSOC</code>,</li><li>tworzy tabelę <code>uzytkownicy</code> z kolumnami: <code>id INTEGER PRIMARY KEY AUTOINCREMENT</code>, <code>imie TEXT NOT NULL</code>, <code>email TEXT NOT NULL UNIQUE</code>,</li><li>zwraca połączenie.</li></ul>',
                'filename' => 'pdo.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function utworzBaze(): PDO
{
    $pdo = new PDO('sqlite::memory:');

    // Opcje i tabela

    return $pdo;
}

PHP,
                'hints' => [
                    'Opcje możesz przekazać w czwartym argumencie konstruktora PDO.',
                    'Tabelę utworzysz przez <code>$pdo-&gt;exec(\'CREATE TABLE ...\')</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function utworzBaze(): PDO
{
    $pdo = new PDO('sqlite::memory:', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec(
        'CREATE TABLE uzytkownicy (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            imie TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE
        )'
    );

    return $pdo;
}
PHP,
                'tests' => [
                    [
                        'name' => 'Tworzy tabelę użytkowników',
                        'mode' => 'call',
                        'expr' => 'utworzBaze()->query("SELECT name FROM sqlite_master WHERE type = \'table\' AND name = \'uzytkownicy\'")->fetchColumn()',
                        'expect' => 'uzytkownicy',
                    ],
                    [
                        'name' => 'Włącza tryb wyjątków',
                        'mode' => 'call',
                        'expr' => 'utworzBaze()->getAttribute(PDO::ATTR_ERRMODE)',
                        'expect' => PDO::ERRMODE_EXCEPTION,
                    ],
                    [
                        'name' => 'Pozwala dodać wiersz',
                        'mode' => 'call',
                        'expr' => '(function (): int { $pdo = utworzBaze(); $pdo->exec("INSERT INTO uzytkownicy (imie, email) VALUES (\'Ala\', \'ala@example.com\')"); return (int) $pdo->query("SELECT COUNT(*) FROM uzytkownicy")->fetchColumn(); })()',
                        'expect' => 1,
                    ],
                    [
                        'name' => 'Ustawia ERRMODE_EXCEPTION',
                        'mode' => 'source',
                        'pattern' => '/PDO::ATTR_ERRMODE\s*=>\s*PDO::ERRMODE_EXCEPTION/',
                        'message' => 'Ustaw PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'crud',
            'title' => 'CRUD i prepared statements',
            'summary' => 'Create, Read, Update, Delete bez konkatenacji SQL.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Używać prepared statements z parametrami nazwanymi',
                'Pobierać pojedyncze wiersze i listy',
                'Zwracać lastInsertId i rowCount',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'CRUD to cztery podstawowe operacje: create, read, update, delete. W PDO przygotowujesz zapytanie przez <code>prepare()</code>, a następnie wykonujesz je z parametrami przez <code>execute()</code>. Parametry nigdy nie są wklejane do SQL-a — sterownik wysyła je osobno, co eliminuje SQL injection.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Insert i select',
                    'code' => <<<'PHP'
<?php

$stmt = $pdo->prepare(
    'INSERT INTO uzytkownicy (imie, email) VALUES (:imie, :email)'
);
$stmt->execute([':imie' => 'Ala', ':email' => 'ala@example.com']);
$id = (int) $pdo->lastInsertId();

$stmt = $pdo->prepare('SELECT * FROM uzytkownicy WHERE id = :id');
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(); // tablica lub false
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => '<code>fetch()</code> zwraca jeden wiersz lub <code>false</code>. <code>fetchAll()</code> zwraca tablicę wierszy. <code>rowCount()</code> mówi, ile wierszy zmieniło się przy UPDATE/DELETE — ale nie używaj go do sprawdzania wyniku SELECT, bo zachowanie zależy od sterownika.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Jedna warstwa, jedna odpowiedzialność',
                    'html' => 'Funkcje CRUD powinny przyjmować <code>PDO</code> i zwracać dane, a nie wypisywać HTML. Kontroler nie powinien znać SQL-a. Dzięki temu możesz przetestować logikę na bazie SQLite w pamięci, a na produkcji użyć MySQL bez zmian w kodzie aplikacji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Napisz cztery funkcje CRUD dla użytkowników.',
                'instructions' => '<p>Załóż, że istnieje tabela <code>uzytkownicy(id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT UNIQUE)</code>. Zaimplementuj:</p><ul><li><code>dodajUzytkownika(PDO $pdo, string $imie, string $email): int</code> — zwraca ID,</li><li><code>znajdzUzytkownika(PDO $pdo, int $id): ?array</code> — wiersz lub null,</li><li><code>usunUzytkownika(PDO $pdo, int $id): bool</code> — czy usunięto,</li><li><code>wszyscyUzytkownicy(PDO $pdo): array</code> — lista posortowana po ID.</li></ul><p>Używaj prepared statements.</p>',
                'filename' => 'crud.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function dodajUzytkownika(PDO $pdo, string $imie, string $email): int
{
    return 0;
}

function znajdzUzytkownika(PDO $pdo, int $id): ?array
{
    return null;
}

function usunUzytkownika(PDO $pdo, int $id): bool
{
    return false;
}

function wszyscyUzytkownicy(PDO $pdo): array
{
    return [];
}

PHP,
                'hints' => [
                    'Do ID użyj <code>(int) $pdo-&gt;lastInsertId()</code>.',
                    'Przy <code>fetch()</code> sprawdź <code>false</code> i zwróć <code>null</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function dodajUzytkownika(PDO $pdo, string $imie, string $email): int
{
    $stmt = $pdo->prepare(
        'INSERT INTO uzytkownicy (imie, email) VALUES (:imie, :email)'
    );
    $stmt->execute([':imie' => $imie, ':email' => $email]);

    return (int) $pdo->lastInsertId();
}

function znajdzUzytkownika(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, imie, email FROM uzytkownicy WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $user = $stmt->fetch();

    return $user === false ? null : $user;
}

function usunUzytkownika(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM uzytkownicy WHERE id = :id');
    $stmt->execute([':id' => $id]);

    return $stmt->rowCount() > 0;
}

function wszyscyUzytkownicy(PDO $pdo): array
{
    return $pdo->query('SELECT id, imie, email FROM uzytkownicy ORDER BY id')->fetchAll();
}
PHP,
                'tests' => [
                    [
                        'name' => 'Dodaje i znajduje użytkownika',
                        'mode' => 'call',
                        'expr' => '(function (): array { $pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT)"); $id = dodajUzytkownika($pdo, "Ala", "ala@example.com"); return [$id, znajdzUzytkownika($pdo, $id)]; })()',
                        'expect' => [1, ['id' => 1, 'imie' => 'Ala', 'email' => 'ala@example.com']],
                    ],
                    [
                        'name' => 'Brak użytkownika daje null',
                        'mode' => 'call',
                        'expr' => '(function (): ?array { $pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT)"); return znajdzUzytkownika($pdo, 99); })()',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Usuwa użytkownika',
                        'mode' => 'call',
                        'expr' => '(function (): array { $pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT)"); $id = dodajUzytkownika($pdo, "Ala", "ala@example.com"); return [usunUzytkownika($pdo, $id), usunUzytkownika($pdo, $id)]; })()',
                        'expect' => [true, false],
                    ],
                    [
                        'name' => 'Zwraca wszystkich w kolejności ID',
                        'mode' => 'call',
                        'expr' => '(function (): array { $pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT)"); dodajUzytkownika($pdo, "Ala", "a@example.com"); dodajUzytkownika($pdo, "Ola", "o@example.com"); return array_column(wszyscyUzytkownicy($pdo), "imie"); })()',
                        'expect' => ['Ala', 'Ola'],
                    ],
                    [
                        'name' => 'Używa prepare',
                        'mode' => 'source',
                        'pattern' => '/prepare\s*\(/',
                        'message' => 'Używaj prepared statements przez prepare().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'transakcje',
            'title' => 'Transakcje i spójność',
            'summary' => 'Atomowe operacje, rollback i obsługa wyjątków.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Grupować operacje w transakcję',
                'Wycofywać zmiany po błędzie',
                'Rozumieć ACID i warunki współbieżności',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Transakcja to grupa operacji, która albo wykona się w całości, albo wcale. Klasyczny przykład to przelew: obciążenie jednego konta i uznanie drugiego muszą być atomowe. W PDO używasz <code>beginTransaction()</code>, <code>commit()</code> i <code>rollBack()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Transakcja z rollbackiem',
                    'code' => <<<'PHP'
<?php

$pdo->beginTransaction();

try {
    $pdo->prepare('UPDATE konta SET saldo = saldo - :kwota WHERE id = :id')
        ->execute([':kwota' => $kwota, ':id' => $odId]);

    $pdo->prepare('UPDATE konta SET saldo = saldo + :kwota WHERE id = :id')
        ->execute([':kwota' => $kwota, ':id' => $doId]);

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'ACID to atomowość, spójność, izolacja i trwałość. Transakcja nie rozwiązuje jednak wszystkich problemów współbieżności. Dwa równoległe przelewy mogą nadpisać saldo, jeśli nie użyjesz warunku <code>WHERE saldo &gt;= :kwota</code> lub blokady. W poważnych systemach finansowych stosuje się też idempotencję i dzienniki operacji.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Nie trzymaj transakcji otwartej za długo',
                    'html' => 'Długo otwarta transakcja blokuje wiersze i zwiększa ryzyko konfliktów. Nie wykonuj w jej trakcie żądań HTTP ani operacji na plikach. Zbierz dane wcześniej, a transakcję otwórz tylko na czas zapisu.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zaimplementuj bezpieczny przelew między kontami.',
                'instructions' => '<p>Napisz funkcję <code>przenies(PDO $pdo, int $odId, int $doId, float $kwota): void</code>.</p><ul><li>Kwota musi być &gt; 0, inaczej <code>InvalidArgumentException</code>.</li><li>Użyj transakcji.</li><li>Odejmij kwotę tylko wtedy, gdy saldo wystarcza; w przeciwnym razie <code>RuntimeException</code>.</li><li>Jeśli konto docelowe nie istnieje, również <code>RuntimeException</code>.</li><li>Każdy błąd ma wycofać zmiany.</li><li>Tabela: <code>konta(id INTEGER PRIMARY KEY, saldo REAL)</code>.</li></ul>',
                'filename' => 'przelew.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function przenies(PDO $pdo, int $odId, int $doId, float $kwota): void
{
    if ($kwota <= 0) {
        throw new InvalidArgumentException('Kwota musi być dodatnia.');
    }

    // beginTransaction + dwa update + commit/rollback
}

PHP,
                'hints' => [
                    'Przy obciążeniu użyj <code>WHERE id = :id AND saldo &gt;= :kwota</code> i sprawdź <code>rowCount()</code>.',
                    'W <code>catch (Throwable $e)</code> wywołaj <code>rollBack()</code>, jeśli transakcja jest otwarta, i ponownie rzuć wyjątek.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function przenies(PDO $pdo, int $odId, int $doId, float $kwota): void
{
    if ($kwota <= 0) {
        throw new InvalidArgumentException('Kwota musi być dodatnia.');
    }

    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare(
            'UPDATE konta SET saldo = saldo - :kwota WHERE id = :id AND saldo >= :kwota'
        );
        $stmt->execute([':kwota' => $kwota, ':id' => $odId]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Brak wystarczających środków.');
        }

        $stmt = $pdo->prepare(
            'UPDATE konta SET saldo = saldo + :kwota WHERE id = :id'
        );
        $stmt->execute([':kwota' => $kwota, ':id' => $doId]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Nie znaleziono konta docelowego.');
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Przelew zmienia salda',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->exec("CREATE TABLE konta (id INTEGER PRIMARY KEY, saldo REAL NOT NULL)"); $pdo->exec("INSERT INTO konta VALUES (1, 100.0), (2, 100.0)");',
                        'expr' => '(function () use ($pdo): array { przenies($pdo, 1, 2, 30.0); return [(float) $pdo->query("SELECT saldo FROM konta WHERE id = 1")->fetchColumn(), (float) $pdo->query("SELECT saldo FROM konta WHERE id = 2")->fetchColumn()]; })()',
                        'expect' => [70, 130],
                    ],
                    [
                        'name' => 'Brak środków nie zmienia sald',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->exec("CREATE TABLE konta (id INTEGER PRIMARY KEY, saldo REAL NOT NULL)"); $pdo->exec("INSERT INTO konta VALUES (1, 100.0), (2, 100.0)");',
                        'expr' => '(function () use ($pdo): array { try { przenies($pdo, 1, 2, 200.0); } catch (RuntimeException) {} return [(float) $pdo->query("SELECT saldo FROM konta WHERE id = 1")->fetchColumn(), (float) $pdo->query("SELECT saldo FROM konta WHERE id = 2")->fetchColumn()]; })()',
                        'expect' => [100, 100],
                    ],
                    [
                        'name' => 'Nieprawidłowe konto docelowe wycofuje zmiany',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->exec("CREATE TABLE konta (id INTEGER PRIMARY KEY, saldo REAL NOT NULL)"); $pdo->exec("INSERT INTO konta VALUES (1, 100.0)");',
                        'expr' => '(function () use ($pdo): array { try { przenies($pdo, 1, 99, 10.0); } catch (RuntimeException) {} return [(float) $pdo->query("SELECT saldo FROM konta WHERE id = 1")->fetchColumn()]; })()',
                        'expect' => [100],
                    ],
                    [
                        'name' => 'Odrzuca kwotę zero',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->exec("CREATE TABLE konta (id INTEGER PRIMARY KEY, saldo REAL NOT NULL)");',
                        'expr' => 'przenies($pdo, 1, 2, 0)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Używa transakcji i rollbacku',
                        'mode' => 'source',
                        'pattern' => '/beginTransaction\s*\([\s\S]*rollBack\s*\(/',
                        'message' => 'Otwórz transakcję i wycofaj ją w razie błędu.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'repozytorium',
            'title' => 'Repozytorium i mapowanie',
            'summary' => 'Oddziel dane od logiki i zwracaj obiekty domenowe.',
            'minutes' => 24,
            'xp' => 45,
            'objectives' => [
                'Oddzielać SQL od logiki aplikacji',
                'Mapować wiersze na obiekty',
                'Projektować repozytorium z czytelnym API',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Repozytorium to warstwa, która ukrywa szczegóły przechowywania danych. Kontroler pyta repozytorium o książki, a nie o SQL. Dzięki temu możesz zmienić bazę lub dodać cache bez zmian w logice. Repozytorium powinno zwracać obiekty domenowe lub DTO, a nie surowe tablice zależne od sterownika.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Mapowanie wiersza',
                    'code' => <<<'PHP'
<?php

final class Ksiazka
{
    public function __construct(
        public readonly int $id,
        public readonly string $tytul,
        public readonly string $autor,
        public readonly int $rok,
    ) {}
}

private function map(array $row): Ksiazka
{
    return new Ksiazka(
        (int) $row['id'],
        $row['tytul'],
        $row['autor'],
        (int) $row['rok'],
    );
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Repozytorium nie musi być „magiczne”. Ważne, żeby miało jasny kontrakt i nie przeciekało szczegółów SQL-a. Metody powinny być nazwane językiem domeny: <code>dodaj()</code>, <code>znajdz()</code>, <code>wszystkie()</code>, zamiast <code>executeQuery()</code>. Testy mogą używać SQLite w pamięci, a produkcja — innego sterownika.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Repozytorium a model',
                    'html' => 'Nie każ klasa musi mieć repozytorium. Proste odczyty można realizować przez query object. Repozytorium ma sens, gdy chronisz reguły domenowe i chcesz oddzielić infrastrukturę. Unikaj „repositories” które są tylko opakowaniem na <code>SELECT *</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj repozytorium książek zwracające obiekty.',
                'instructions' => '<p>Zaimplementuj:</p><ul><li><code>final class Ksiazka</code> z readonly <code>id</code> (int), <code>tytul</code>, <code>autor</code> (string) i <code>rok</code> (int);</li><li><code>class KsiazkaRepository</code> z konstruktorem przyjmującym <code>PDO</code>;</li><li><code>dodaj(string $tytul, string $autor, int $rok): int</code>;</li><li><code>wszystkie(): array</code> — lista <code>Ksiazka</code> posortowana po ID;</li><li><code>znajdz(int $id): ?Ksiazka</code>.</li></ul><p>Tabela: <code>ksiazki(id INTEGER PRIMARY KEY AUTOINCREMENT, tytul TEXT, autor TEXT, rok INTEGER)</code>. Używaj prepared statements.</p>',
                'filename' => 'repozytorium.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

final class Ksiazka
{
    // readonly properties
}

class KsiazkaRepository
{
    public function __construct(private PDO $pdo) {}

    // dodaj, wszystkie, znajdz
}

PHP,
                'hints' => [
                    'W <code>wszystkie()</code> użyj <code>array_map([$this, \'map\'], $rows)</code>.',
                    'Prywatna metoda <code>map(array $row): Ksiazka</code> uprości oba odczyty.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

final class Ksiazka
{
    public function __construct(
        public readonly int $id,
        public readonly string $tytul,
        public readonly string $autor,
        public readonly int $rok,
    ) {
    }
}

class KsiazkaRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function dodaj(string $tytul, string $autor, int $rok): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO ksiazki (tytul, autor, rok) VALUES (:tytul, :autor, :rok)'
        );
        $stmt->execute([':tytul' => $tytul, ':autor' => $autor, ':rok' => $rok]);

        return (int) $this->pdo->lastInsertId();
    }

    public function wszystkie(): array
    {
        $rows = $this->pdo->query('SELECT id, tytul, autor, rok FROM ksiazki ORDER BY id')->fetchAll();

        return array_map([$this, 'map'], $rows);
    }

    public function znajdz(int $id): ?Ksiazka
    {
        $stmt = $this->pdo->prepare('SELECT id, tytul, autor, rok FROM ksiazki WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $this->map($row);
    }

    private function map(array $row): Ksiazka
    {
        return new Ksiazka(
            (int) $row['id'],
            (string) $row['tytul'],
            (string) $row['autor'],
            (int) $row['rok'],
        );
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Dodaje i mapuje książkę',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE ksiazki (id INTEGER PRIMARY KEY AUTOINCREMENT, tytul TEXT, autor TEXT, rok INTEGER)");',
                        'expr' => '(function () use ($pdo): array { $r = new KsiazkaRepository($pdo); $id = $r->dodaj("PHP", "Ala", 2024); $k = $r->znajdz($id); return [$id, $k instanceof Ksiazka, $k->tytul, $k->rok]; })()',
                        'expect' => [1, true, 'PHP', 2024],
                    ],
                    [
                        'name' => 'Zwraca wszystkie książki',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE ksiazki (id INTEGER PRIMARY KEY AUTOINCREMENT, tytul TEXT, autor TEXT, rok INTEGER)");',
                        'expr' => '(function () use ($pdo): array { $r = new KsiazkaRepository($pdo); $r->dodaj("A", "X", 2020); $r->dodaj("B", "Y", 2021); return array_map(fn (Ksiazka $k): string => $k->tytul, $r->wszystkie()); })()',
                        'expect' => ['A', 'B'],
                    ],
                    [
                        'name' => 'Brak książki daje null',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE ksiazki (id INTEGER PRIMARY KEY AUTOINCREMENT, tytul TEXT, autor TEXT, rok INTEGER)");',
                        'expr' => '(new KsiazkaRepository($pdo))->znajdz(99)',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Definiuje KsiazkaRepository',
                        'mode' => 'source',
                        'pattern' => '/class\s+KsiazkaRepository\b/',
                        'message' => 'Zdefiniuj klasę KsiazkaRepository.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'sql-injection',
            'title' => 'Bezpieczeństwo SQL',
            'summary' => 'SQL injection, prepared statements i bezpieczne logowanie.',
            'minutes' => 20,
            'xp' => 45,
            'objectives' => [
                'Rozpoznawać wektory SQL injection',
                'Nigdy nie wklejać danych do zapytania',
                'Łączyć prepared statements z password_verify',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'SQL injection polega na tym, że dane użytkownika zmieniają strukturę zapytania. Jeśli zbudujesz <code>"SELECT * FROM users WHERE email = \'" . $email . "\'"</code>, wpisanie <code>\' OR 1=1 --</code> może zwrócić wszystkich użytkowników. Prepared statements rozwiązują problem, bo zapytanie i parametry są wysyłane osobno.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Zły i dobry wzorzec',
                    'code' => <<<'PHP'
<?php

// ŹLE — nigdy tak nie rób
$sql = "SELECT * FROM users WHERE email = '$email'";

// DOBRZE
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Przy logowaniu nie porównuj hasła w SQL-u. Pobierz użytkownika po e-mailu, a następnie użyj <code>password_verify()</code>. Hasła przechowuj wyłącznie jako hash z <code>password_hash()</code>. Nie zwracaj hasha w odpowiedzi API — nawet jeśli jest bezpieczny, nie ma powodu go ujawniać.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'LIKE też wymaga uwagi',
                    'html' => 'W <code>LIKE</code> znaki <code>%</code> i <code>_</code> są wieloznaczne. Jeśli użytkownik ma szukać literalnie, escape’uj je i używaj <code>ESCAPE</code>. To nie jest SQL injection, ale może ujawnić więcej danych, niż zamierzałeś.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zabezpiecz wyszukiwanie i logowanie.',
                'instructions' => '<p>Tabela: <code>uzytkownicy(id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT UNIQUE, haslo TEXT)</code>, gdzie <code>haslo</code> to hash.</p><p>Zaimplementuj:</p><ul><li><code>szukajUzytkownikow(PDO $pdo, string $fraza): array</code> — zwraca <code>id</code>, <code>imie</code>, <code>email</code> dla imion lub e-maili zawierających frazę, posortowane po ID.</li><li><code>zaloguj(PDO $pdo, string $email, string $haslo): ?array</code> — zwraca <code>id</code>, <code>imie</code>, <code>email</code> bez hasha lub <code>null</code>.</li></ul><p>Używaj wyłącznie prepared statements.</p>',
                'filename' => 'bezpieczenstwo.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

function szukajUzytkownikow(PDO $pdo, string $fraza): array
{
    return [];
}

function zaloguj(PDO $pdo, string $email, string $haslo): ?array
{
    return null;
}

PHP,
                'hints' => [
                    'W <code>LIKE</code> parametr to <code>"%" . $fraza . "%"</code>.',
                    'Po pobraniu wiersza sprawdź <code>password_verify($haslo, $row["haslo"])</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

function szukajUzytkownikow(PDO $pdo, string $fraza): array
{
    $stmt = $pdo->prepare(
        'SELECT id, imie, email
         FROM uzytkownicy
         WHERE imie LIKE :fraza OR email LIKE :fraza
         ORDER BY id'
    );
    $stmt->execute([':fraza' => '%' . $fraza . '%']);

    return $stmt->fetchAll();
}

function zaloguj(PDO $pdo, string $email, string $haslo): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id, imie, email, haslo FROM uzytkownicy WHERE email = :email'
    );
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user === false || !password_verify($haslo, (string) $user['haslo'])) {
        return null;
    }

    unset($user['haslo']);

    return $user;
}
PHP,
                'tests' => [
                    [
                        'name' => 'Wyszukuje użytkowników po fragmencie',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT, haslo TEXT)"); $s = $pdo->prepare("INSERT INTO uzytkownicy (imie, email, haslo) VALUES (?, ?, ?)"); $s->execute(["Ala", "ala@example.com", password_hash("secret123", PASSWORD_DEFAULT)]); $s->execute(["Ola", "ola@example.com", password_hash("secret123", PASSWORD_DEFAULT)]);',
                        'expr' => 'szukajUzytkownikow($pdo, "Al")',
                        'expect' => [['id' => 1, 'imie' => 'Ala', 'email' => 'ala@example.com']],
                    ],
                    [
                        'name' => 'Atak SQL injection nie zwraca wszystkich',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT, haslo TEXT)"); $s = $pdo->prepare("INSERT INTO uzytkownicy (imie, email, haslo) VALUES (?, ?, ?)"); $s->execute(["Ala", "ala@example.com", password_hash("secret123", PASSWORD_DEFAULT)]);',
                        'expr' => 'szukajUzytkownikow($pdo, "\' OR 1=1 --")',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Logowanie poprawnym hasłem',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT, haslo TEXT)"); $s = $pdo->prepare("INSERT INTO uzytkownicy (imie, email, haslo) VALUES (?, ?, ?)"); $s->execute(["Ala", "ala@example.com", password_hash("secret123", PASSWORD_DEFAULT)]);',
                        'expr' => 'zaloguj($pdo, "ala@example.com", "secret123")',
                        'expect' => ['id' => 1, 'imie' => 'Ala', 'email' => 'ala@example.com'],
                    ],
                    [
                        'name' => 'Logowanie błędnym hasłem',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT, haslo TEXT)"); $s = $pdo->prepare("INSERT INTO uzytkownicy (imie, email, haslo) VALUES (?, ?, ?)"); $s->execute(["Ala", "ala@example.com", password_hash("secret123", PASSWORD_DEFAULT)]);',
                        'expr' => 'zaloguj($pdo, "ala@example.com", "zle")',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Używa prepare i password_verify',
                        'mode' => 'source',
                        'pattern' => '/prepare\s*\([\s\S]*password_verify\s*\(/',
                        'message' => 'Użyj prepared statements i password_verify.',
                    ],
                ],
            ],
        ],
    ],
];
