<?php

declare(strict_types=1);

return [
    'id' => 'bazy-danych',
    'title' => 'Databases',
    'subtitle' => 'PDO from scratch to repository',
    'description' => 'Connect PHP to the database via PDO: prepared statements, CRUD, transactions, mapping and defense against SQL injection.',
    'outcome' => 'You will build a secure data access layer without leaking SQL to controllers.',
    'level' => 'Advanced',
    'color' => '#60a5fa',
    'icon' => 'database',
    'lessons' => [
        [
            'id' => 'pdo',
            'title' => 'PDO and connection to the database',
            'summary' => 'DSN, error modes and secure connection.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Create a PDO connection for SQLite',
                'Set exception mode and default fetch',
                'Understand the role of DSNs and drivers',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PDO (PHP Data Objects) is a common database access layer. The same code works with MySQL, PostgreSQL and SQLite, although the SQL may differ. You create the connection via DSN — a string describing the driver and database, e.g. <code>sqlite::memory: </code>, <code>mysql:host=localhost;dbname=app </code> or <code>pgsql:host=localhost;dbname=app </code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'PDO connection',
                    'code' => '<?php

$pdo = new PDO(\'sqlite::memory:\', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);',
                ],
                [
                    'type' => 'p',
                    'html' => 'Set <code>ERRMODE_EXCEPTION </code> to make SQL errors exceptions rather than silent <code>false </code> returns. <code>FETCH_ASSOC </code> returns rows as associative arrays. <code>ATTR_EMULATE_PREPARES = false </code> forces native prepared statements (for drivers that support it) — better performance and security.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t hardcode passwords',
                    'html' => 'Store access data to the database in environment variables or a configuration file outside the repository. In production, use a dedicated user with minimal privileges. The database connection should not be available in the public directory.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Create a SQLite database with a user table.',
                'instructions' => '<p>Write a function <code>utworzBaze(): PDO </code> that:</p><ul><li>creates a connection <code>sqlite::memory: </code>,</li><li>sets <code>ATTR_ERRMODE </code> to <code>ERRMODE_EXCEPTION </code>,</li><li>sets the default fetch to <code>FETCH_ASSOC </code>,</li><li>creates a table <code>uzytkownicy </code> with columns: <code>id INTEGER PRIMARY KEY AUTOINCREMENT </code>, <code>imie TEXT NOT NULL </code>, <code>email TEXT NOT NULL UNIQUE </code>,</li><li>returns the connection.</li></ul>',
                'filename' => 'pdo.php',
                'starterCode' => '<?php

declare(strict_types=1);

function utworzBaze(): PDO
{
    $pdo = new PDO(\'sqlite::memory:\');

    // Options and table

    return $pdo;
}
',
                'hints' => [
                    'You can pass options in the fourth argument of the PDO constructor.',
                    'You can create the table using <code>$pdo-&gt;exec(\'CREATE TABLE ...\')</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function utworzBaze(): PDO
{
    $pdo = new PDO(\'sqlite::memory:\', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec(
        \'CREATE TABLE uzytkownicy (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            imie TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE
        )\'
    );

    return $pdo;
}',
                'tests' => [
                    [
                        'name' => 'Creates a user table',
                        'mode' => 'call',
                        'expr' => 'utworzBaze()->query("SELECT name FROM sqlite_master WHERE type = \'table\' AND name = \'uzytkownicy\'")->fetchColumn()',
                        'expect' => 'uzytkownicy',
                    ],
                    [
                        'name' => 'Enables exception mode',
                        'mode' => 'call',
                        'expr' => 'utworzBaze()->getAttribute(PDO::ATTR_ERRMODE)',
                        'expect' => 2,
                    ],
                    [
                        'name' => 'Allows you to add a line',
                        'mode' => 'call',
                        'expr' => '(function (): int { $pdo = utworzBaze(); $pdo->exec("INSERT INTO uzytkownicy (imie, email) VALUES (\'Ala\', \'ala@example.com\')"); return (int) $pdo->query("SELECT COUNT(*) FROM uzytkownicy")->fetchColumn(); })()',
                        'expect' => 1,
                    ],
                    [
                        'name' => 'Sets ERRMODE_EXCEPTION',
                        'mode' => 'source',
                        'pattern' => '/PDO::ATTR_ERRMODE\\s*=>\\s*PDO::ERRMODE_EXCEPTION/',
                        'message' => 'Set PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'crud',
            'title' => 'CRUD and prepared statements',
            'summary' => 'Create, Read, Update, Delete without SQL concatenation.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Use prepared statements with named parameters',
                'Retrieve single rows and lists',
                'Return lastInsertId and rowCount',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'CRUD consists of four basic operations: create, read, update, delete. In PDO you prepare a query via <code>prepare()</code> and then execute it with parameters via <code>execute()</code>. Parameters are never pasted into SQL — the driver sends them separately, which eliminates SQL injection.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Insert and select',
                    'code' => '<?php

$stmt = $pdo->prepare(
    \'INSERT INTO uzytkownicy (imie, email) VALUES (:imie, :email)\'
);
$stmt->execute([\':imie\' => \'Ala\', \':email\' => \'ala@example.com\']);
$id = (int) $pdo->lastInsertId();

$stmt = $pdo->prepare(\'SELECT * FROM uzytkownicy WHERE id = :id\');
$stmt->execute([\':id\' => $id]);
$user = $stmt->fetch(); // array or false',
                ],
                [
                    'type' => 'p',
                    'html' => '<code>fetch()</code> returns one line or <code>false </code>. <code>fetchAll()</code> returns an array of rows. <code>rowCount()</code> tells you how many lines changed on UPDATE/DELETE — but don\'t use it to check the SELECT result because the behavior is driver dependent.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'One layer, one responsibility',
                    'html' => 'CRUD functions should take <code>PDO </code> and return data, not output HTML. The controller should not know SQL. This allows you to test SQLite-based logic in memory and use MySQL in production without changing the application code.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write four CRUD functions for users.',
                'instructions' => '<p>Assume table <code>uzytkownicy(id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT UNIQUE)</code> exists. Implement:</p><ul><li><code>dodajUzytkownika(PDO $pdo, string $imie, string $email): int </code> — returns ID,</li><li><code>znajdzUzytkownika(PDO $pdo, int $id): ?array </code> — row or null,</li><li><code>usunUzytkownika(PDO $pdo, int $id): bool </code> — whether deleted,</li><li><code>wszyscyUzytkownicy(PDO $pdo): array </code> — list sorted by ID.</li></ul><p>Use prepared statements.</p>',
                'filename' => 'crud.php',
                'starterCode' => '<?php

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
',
                'hints' => [
                    'For ID use <code>(int) $pdo-&gt;lastInsertId()</code>.',
                    'For <code>fetch()</code>, check <code>false </code> and return <code>null </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function dodajUzytkownika(PDO $pdo, string $imie, string $email): int
{
    $stmt = $pdo->prepare(
        \'INSERT INTO uzytkownicy (imie, email) VALUES (:imie, :email)\'
    );
    $stmt->execute([\':imie\' => $imie, \':email\' => $email]);

    return (int) $pdo->lastInsertId();
}

function znajdzUzytkownika(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(\'SELECT id, imie, email FROM uzytkownicy WHERE id = :id\');
    $stmt->execute([\':id\' => $id]);
    $user = $stmt->fetch();

    return $user === false ? null : $user;
}

function usunUzytkownika(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare(\'DELETE FROM uzytkownicy WHERE id = :id\');
    $stmt->execute([\':id\' => $id]);

    return $stmt->rowCount() > 0;
}

function wszyscyUzytkownicy(PDO $pdo): array
{
    return $pdo->query(\'SELECT id, imie, email FROM uzytkownicy ORDER BY id\')->fetchAll();
}',
                'tests' => [
                    [
                        'name' => 'Adds and finds a user',
                        'mode' => 'call',
                        'expr' => '(function (): array { $pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT)"); $id = dodajUzytkownika($pdo, "Ala", "ala@example.com"); return [$id, znajdzUzytkownika($pdo, $id)]; })()',
                        'expect' => [
                            1,
                            [
                                'id' => 1,
                                'imie' => 'Ala',
                                'email' => 'ala@example.com',
                            ],
                        ],
                    ],
                    [
                        'name' => 'No user gives null',
                        'mode' => 'call',
                        'expr' => '(function (): ?array { $pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT)"); return znajdzUzytkownika($pdo, 99); })()',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Deletes a user',
                        'mode' => 'call',
                        'expr' => '(function (): array { $pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT)"); $id = dodajUzytkownika($pdo, "Ala", "ala@example.com"); return [usunUzytkownika($pdo, $id), usunUzytkownika($pdo, $id)]; })()',
                        'expect' => [
                            true,
                            false,
                        ],
                    ],
                    [
                        'name' => 'Returns everyone in ID order',
                        'mode' => 'call',
                        'expr' => '(function (): array { $pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT)"); dodajUzytkownika($pdo, "Ala", "a@example.com"); dodajUzytkownika($pdo, "Ola", "o@example.com"); return array_column(wszyscyUzytkownicy($pdo), "imie"); })()',
                        'expect' => [
                            'Ala',
                            'Ola',
                        ],
                    ],
                    [
                        'name' => 'Uses prepare',
                        'mode' => 'source',
                        'pattern' => '/prepare\\s*\\(/',
                        'message' => 'Use prepared statements via prepare().',
                    ],
                ],
            ],
        ],
        [
            'id' => 'transakcje',
            'title' => 'Transactions and consistency',
            'summary' => 'Atomic operations, rollback and exception handling.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Group operations into a transaction',
                'Roll back on error',
                'Understand ACID and concurrency conditions',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A transaction is a group of operations that will either be executed in full or not at all. A classic example is a transfer: debiting one account and crediting the other must be atomic. In PDO you use <code>beginTransaction()</code>, <code>commit()</code> and <code>rollBack()</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Rollback trade',
                    'code' => '<?php

$pdo->beginTransaction();

try {
    $pdo->prepare(\'UPDATE konta SET saldo = saldo - :kwota WHERE id = :id\')
        ->execute([\':kwota\' => $kwota, \':id\' => $odId]);

    $pdo->prepare(\'UPDATE konta SET saldo = saldo + :kwota WHERE id = :id\')
        ->execute([\':kwota\' => $kwota, \':id\' => $doId]);

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'ACID stands for atomicity, coherence, isolation and durability. However, the transaction does not solve all concurrency problems. Two parallel transfers may overwrite the balance if you do not use the <code>WHERE saldo &gt;= :kwota </code> condition or hold. Idempotence and transaction logs are also used in serious financial systems.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Don\'t keep a trade open for too long',
                    'html' => 'A long open transaction blocks rows and increases the risk of conflicts. Do not perform HTTP requests or file operations during this period. Collect the data in advance and open the transaction only for the duration of the recording.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Implement secure transfer between accounts.',
                'instructions' => '<p>Write the function <code>przenies(PDO $pdo, int $odId, int $doId, float $kwota): void </code>.</p><ul><li>The amount must be> 0, otherwise <code>InvalidArgumentException </code>.</li><li>Use transactions.</li><li>Subtract the amount only if the balance is sufficient; otherwise <code>RuntimeException </code>.</li><li>If the target account does not exist, also <code>RuntimeException </code>.</li><li>Any error is to rollback.</li><li>Table: <code>konta(id INTEGER PRIMARY KEY, saldo REAL)</code>.</li></ul>',
                'filename' => 'przelew.php',
                'starterCode' => '<?php

declare(strict_types=1);

function przenies(PDO $pdo, int $odId, int $doId, float $kwota): void
{
    if ($kwota <= 0) {
        throw new InvalidArgumentException(\'Kwota musi być dodatnia.\');
    }

    // beginTransaction + two update + commit/rollback
}
',
                'hints' => [
                    'On load, use <code>WHERE id = :id AND saldo &gt;= :kwota </code> and check <code>rowCount()</code>.',
                    'In <code>catch (Throwable $e)</code>, call <code>rollBack()</code> if the transaction is open and throw the exception again.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function przenies(PDO $pdo, int $odId, int $doId, float $kwota): void
{
    if ($kwota <= 0) {
        throw new InvalidArgumentException(\'Kwota musi być dodatnia.\');
    }

    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare(
            \'UPDATE konta SET saldo = saldo - :kwota WHERE id = :id AND saldo >= :kwota\'
        );
        $stmt->execute([\':kwota\' => $kwota, \':id\' => $odId]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(\'Brak wystarczających środków.\');
        }

        $stmt = $pdo->prepare(
            \'UPDATE konta SET saldo = saldo + :kwota WHERE id = :id\'
        );
        $stmt->execute([\':kwota\' => $kwota, \':id\' => $doId]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(\'Nie znaleziono konta docelowego.\');
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}',
                'tests' => [
                    [
                        'name' => 'Transfer changes balances',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->exec("CREATE TABLE konta (id INTEGER PRIMARY KEY, saldo REAL NOT NULL)"); $pdo->exec("INSERT INTO konta VALUES (1, 100.0), (2, 100.0)");',
                        'expr' => '(function () use ($pdo): array { przenies($pdo, 1, 2, 30.0); return [(float) $pdo->query("SELECT saldo FROM konta WHERE id = 1")->fetchColumn(), (float) $pdo->query("SELECT saldo FROM konta WHERE id = 2")->fetchColumn()]; })()',
                        'expect' => [
                            70,
                            130,
                        ],
                    ],
                    [
                        'name' => 'Lack of funds does not change balances',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->exec("CREATE TABLE konta (id INTEGER PRIMARY KEY, saldo REAL NOT NULL)"); $pdo->exec("INSERT INTO konta VALUES (1, 100.0), (2, 100.0)");',
                        'expr' => '(function () use ($pdo): array { try { przenies($pdo, 1, 2, 200.0); } catch (RuntimeException) {} return [(float) $pdo->query("SELECT saldo FROM konta WHERE id = 1")->fetchColumn(), (float) $pdo->query("SELECT saldo FROM konta WHERE id = 2")->fetchColumn()]; })()',
                        'expect' => [
                            100,
                            100,
                        ],
                    ],
                    [
                        'name' => 'Invalid target account rolls back',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->exec("CREATE TABLE konta (id INTEGER PRIMARY KEY, saldo REAL NOT NULL)"); $pdo->exec("INSERT INTO konta VALUES (1, 100.0)");',
                        'expr' => '(function () use ($pdo): array { try { przenies($pdo, 1, 99, 10.0); } catch (RuntimeException) {} return [(float) $pdo->query("SELECT saldo FROM konta WHERE id = 1")->fetchColumn()]; })()',
                        'expect' => [
                            100,
                        ],
                    ],
                    [
                        'name' => 'Rejects zero amount',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->exec("CREATE TABLE konta (id INTEGER PRIMARY KEY, saldo REAL NOT NULL)");',
                        'expr' => 'przenies($pdo, 1, 2, 0)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Uses transactions and rollback',
                        'mode' => 'source',
                        'pattern' => '/beginTransaction\\s*\\([\\s\\S]*rollBack\\s*\\(/',
                        'message' => 'Open a transaction and roll back in case of error.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'repozytorium',
            'title' => 'Repository and mapping',
            'summary' => 'Separate data from logic and return domain objects.',
            'minutes' => 24,
            'xp' => 45,
            'objectives' => [
                'Separate SQL from application logic',
                'Map rows to objects',
                'Design a repository with a readable API',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The repository is a layer that hides the details of data storage. The controller asks the repository for books, not SQL. Thanks to this, you can change the database or add a cache without changing the logic. The repository should return domain objects or DTOs, not raw driver-dependent arrays.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Row mapping',
                    'code' => '<?php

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
        (int) $row[\'id\'],
        $row[\'tytul\'],
        $row[\'autor\'],
        (int) $row[\'rok\'],
    );
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'A repository doesn\'t have to be "magical". It is important that it has a clear contract and does not leak SQL details. Methods should be named in the domain language: <code>dodaj()</code>, <code>znajdz()</code>, <code>wszystkie()</code>, instead of <code>executeQuery()</code>. Tests may use in-memory SQLite and production may use a different driver.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Repository and model',
                    'html' => 'Don\'t make a class have to have a repository. Simple readings can be performed via a query object. A repository makes sense when you protect domain rules and want to separate your infrastructure. Avoid "repositories" which are just wrappers for <code>SELECT *</code>.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a book repository that returns objects.',
                'instructions' => '<p>Implement:</p><ul><li><code>final class Ksiazka </code> with readonly <code>id </code> (int), <code>tytul </code>, <code>autor </code> (string) and <code>rok </code> (int);</li><li><code>class KsiazkaRepository </code> with a constructor taking <code>PDO </code>;</li><li><code>dodaj(string $tytul, string $autor, int $rok): int </code>;</li><li><code>wszystkie(): array </code> — list of <code>Ksiazka </code> sorted by ID;</li><li><code>znajdz(int $id): ?Ksiazka </code>.</li></ul><p>Table: <code>ksiazki(id INTEGER PRIMARY KEY AUTOINCREMENT, tytul TEXT, autor TEXT, rok INTEGER)</code>. Use prepared statements.</p>',
                'filename' => 'repozytorium.php',
                'starterCode' => '<?php

declare(strict_types=1);

final class Ksiazka
{
    // readonly properties
}

class KsiazkaRepository
{
    public function __construct(private PDO $pdo) {}

    // add, all, find
}
',
                'hints' => [
                    'In <code>wszystkie()</code> use <code>array_map([$this, \'map\'], $rows)</code>.',
                    'The private method <code>map(array $row): Ksiazka </code> will simplify both reads.',
                ],
                'solution' => '<?php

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
            \'INSERT INTO ksiazki (tytul, autor, rok) VALUES (:tytul, :autor, :rok)\'
        );
        $stmt->execute([\':tytul\' => $tytul, \':autor\' => $autor, \':rok\' => $rok]);

        return (int) $this->pdo->lastInsertId();
    }

    public function wszystkie(): array
    {
        $rows = $this->pdo->query(\'SELECT id, tytul, autor, rok FROM ksiazki ORDER BY id\')->fetchAll();

        return array_map([$this, \'map\'], $rows);
    }

    public function znajdz(int $id): ?Ksiazka
    {
        $stmt = $this->pdo->prepare(\'SELECT id, tytul, autor, rok FROM ksiazki WHERE id = :id\');
        $stmt->execute([\':id\' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $this->map($row);
    }

    private function map(array $row): Ksiazka
    {
        return new Ksiazka(
            (int) $row[\'id\'],
            (string) $row[\'tytul\'],
            (string) $row[\'autor\'],
            (int) $row[\'rok\'],
        );
    }
}',
                'tests' => [
                    [
                        'name' => 'Adds and maps a book',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE ksiazki (id INTEGER PRIMARY KEY AUTOINCREMENT, tytul TEXT, autor TEXT, rok INTEGER)");',
                        'expr' => '(function () use ($pdo): array { $r = new KsiazkaRepository($pdo); $id = $r->dodaj("PHP", "Ala", 2024); $k = $r->znajdz($id); return [$id, $k instanceof Ksiazka, $k->tytul, $k->rok]; })()',
                        'expect' => [
                            1,
                            true,
                            'PHP',
                            2024,
                        ],
                    ],
                    [
                        'name' => 'Returns all books',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE ksiazki (id INTEGER PRIMARY KEY AUTOINCREMENT, tytul TEXT, autor TEXT, rok INTEGER)");',
                        'expr' => '(function () use ($pdo): array { $r = new KsiazkaRepository($pdo); $r->dodaj("A", "X", 2020); $r->dodaj("B", "Y", 2021); return array_map(fn (Ksiazka $k): string => $k->tytul, $r->wszystkie()); })()',
                        'expect' => [
                            'A',
                            'B',
                        ],
                    ],
                    [
                        'name' => 'No book gives null',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE ksiazki (id INTEGER PRIMARY KEY AUTOINCREMENT, tytul TEXT, autor TEXT, rok INTEGER)");',
                        'expr' => '(new KsiazkaRepository($pdo))->znajdz(99)',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Defines KsiazkaRepository',
                        'mode' => 'source',
                        'pattern' => '/class\\s+KsiazkaRepository\\b/',
                        'message' => 'Define the KsiazkaRepository class.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'sql-injection',
            'title' => 'SQL security',
            'summary' => 'SQL injection, prepared statements and secure login.',
            'minutes' => 20,
            'xp' => 45,
            'objectives' => [
                'Recognize SQL injection vectors',
                'Never paste data into a query',
                'Combine prepared statements with password_verify',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'SQL injection is when user data changes the structure of the query. If you build <code>"SELECT * FROM users WHERE email = \'" . $email . "\'"</code>, typing <code>\' OR 1=1 --</code> may return all users. Prepared statements solve the problem because the query and parameters are sent separately.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Bad and good pattern',
                    'code' => '<?php

// WRONG — never do that
$sql = "SELECT * FROM users WHERE email = \'$email\'";

// GOOD
$stmt = $pdo->prepare(\'SELECT * FROM users WHERE email = :email\');
$stmt->execute([\':email\' => $email]);
$user = $stmt->fetch();',
                ],
                [
                    'type' => 'p',
                    'html' => 'When logging in, do not compare the password in SQL. Get the user by email and then use <code>password_verify()</code>. Store passwords only as a hash with <code>password_hash()</code>. Don\'t return the hash in the API response — even if it\'s secure, there\'s no reason to expose it.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'LIKE also requires attention',
                    'html' => 'In <code>LIKE </code>, the characters <code>%</code> and <code>_</code> are wildcards. If the user needs to search literally, escape them and use <code>ESCAPE </code>. This is not SQL injection, but it may reveal more data than you intended.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Secure search and login.',
                'instructions' => '<p>Table: <code>uzytkownicy(id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT UNIQUE, haslo TEXT)</code>, where <code>haslo </code> is the hash.</p><p>Implement:</p><ul><li><code>szukajUzytkownikow(PDO $pdo, string $fraza): array </code> — returns <code>id </code>, <code>imie </code>, <code>email </code> for names or emails containing a phrase, sorted by ID.</li><li><code>zaloguj(PDO $pdo, string $email, string $haslo): ?array </code> — returns <code>id </code>, <code>imie </code>, <code>email </code> without a hash or <code>null </code>.</li></ul><p>Use only prepared statements.</p>',
                'filename' => 'bezpieczenstwo.php',
                'starterCode' => '<?php

declare(strict_types=1);

function szukajUzytkownikow(PDO $pdo, string $fraza): array
{
    return [];
}

function zaloguj(PDO $pdo, string $email, string $haslo): ?array
{
    return null;
}
',
                'hints' => [
                    'In <code>LIKE </code> the parameter is <code>"%" . $fraza . "%"</code>.',
                    'After downloading the line, check <code>password_verify($haslo, $row["haslo"])</code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function szukajUzytkownikow(PDO $pdo, string $fraza): array
{
    $stmt = $pdo->prepare(
        \'SELECT id, imie, email
         FROM uzytkownicy
         WHERE imie LIKE :fraza OR email LIKE :fraza
         ORDER BY id\'
    );
    $stmt->execute([\':fraza\' => \'%\' . $fraza . \'%\']);

    return $stmt->fetchAll();
}

function zaloguj(PDO $pdo, string $email, string $haslo): ?array
{
    $stmt = $pdo->prepare(
        \'SELECT id, imie, email, haslo FROM uzytkownicy WHERE email = :email\'
    );
    $stmt->execute([\':email\' => $email]);
    $user = $stmt->fetch();

    if ($user === false || !password_verify($haslo, (string) $user[\'haslo\'])) {
        return null;
    }

    unset($user[\'haslo\']);

    return $user;
}',
                'tests' => [
                    [
                        'name' => 'Searches for users by fragment',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT, haslo TEXT)"); $s = $pdo->prepare("INSERT INTO uzytkownicy (imie, email, haslo) VALUES (?, ?, ?)"); $s->execute(["Ala", "ala@example.com", password_hash("secret123", PASSWORD_DEFAULT)]); $s->execute(["Ola", "ola@example.com", password_hash("secret123", PASSWORD_DEFAULT)]);',
                        'expr' => 'szukajUzytkownikow($pdo, "Al")',
                        'expect' => [
                            [
                                'id' => 1,
                                'imie' => 'Ala',
                                'email' => 'ala@example.com',
                            ],
                        ],
                    ],
                    [
                        'name' => 'SQL injection attack does not return all',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT, haslo TEXT)"); $s = $pdo->prepare("INSERT INTO uzytkownicy (imie, email, haslo) VALUES (?, ?, ?)"); $s->execute(["Ala", "ala@example.com", password_hash("secret123", PASSWORD_DEFAULT)]);',
                        'expr' => 'szukajUzytkownikow($pdo, "\' OR 1=1 --")',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Login with the correct password',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT, haslo TEXT)"); $s = $pdo->prepare("INSERT INTO uzytkownicy (imie, email, haslo) VALUES (?, ?, ?)"); $s->execute(["Ala", "ala@example.com", password_hash("secret123", PASSWORD_DEFAULT)]);',
                        'expr' => 'zaloguj($pdo, "ala@example.com", "secret123")',
                        'expect' => [
                            'id' => 1,
                            'imie' => 'Ala',
                            'email' => 'ala@example.com',
                        ],
                    ],
                    [
                        'name' => 'Login with incorrect password',
                        'mode' => 'call',
                        'setup' => '$pdo = new PDO("sqlite::memory:"); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); $pdo->exec("CREATE TABLE uzytkownicy (id INTEGER PRIMARY KEY AUTOINCREMENT, imie TEXT, email TEXT, haslo TEXT)"); $s = $pdo->prepare("INSERT INTO uzytkownicy (imie, email, haslo) VALUES (?, ?, ?)"); $s->execute(["Ala", "ala@example.com", password_hash("secret123", PASSWORD_DEFAULT)]);',
                        'expr' => 'zaloguj($pdo, "ala@example.com", "zle")',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Uses prepare and password_verify',
                        'mode' => 'source',
                        'pattern' => '/prepare\\s*\\([\\s\\S]*password_verify\\s*\\(/',
                        'message' => 'Use prepared statements and password_verify.',
                    ],
                ],
            ],
        ],
    ],
];
