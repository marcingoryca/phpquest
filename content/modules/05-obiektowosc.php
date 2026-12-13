<?php

declare(strict_types=1);

return [
    'id' => 'obiektowosc',
    'title' => 'Obiektowość',
    'subtitle' => 'Klasy, kontrakty i nowoczesne konstrukcje',
    'description' => 'Modeluj rzeczywistość obiektami: konstruktory, hermetyzacja, dziedziczenie, interfejsy, traity, enumy i readonly.',
    'outcome' => 'Zaprojektujesz mały, testowalny model domenowy bez chaosu w tablicach.',
    'level' => 'Średni',
    'color' => '#fbbf24',
    'icon' => 'box',
    'lessons' => [
        [
            'id' => 'klasy',
            'title' => 'Klasy, obiekty i konstruktory',
            'summary' => 'Stan, zachowanie i konstruktor promowany.',
            'minutes' => 18,
            'xp' => 35,
            'objectives' => [
                'Definiować klasę z właściwościami i metodami',
                'Używać konstruktora promowanego',
                'Modelować proste zachowanie zamiast gołych tablic',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Klasa to przepis na obiekt: łączy dane (właściwości) z zachowaniem (metodami). Obiekt powstaje przez <code>new</code>. Wewnątrz metod bieżący obiekt dostępny jest przez <code>$this</code>. Dobra klasa ukrywa szczegóły implementacji i udostępnia intencje, a nie surowe pola.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Klasa i konstruktor promowany',
                    'code' => <<<'PHP'
<?php

class Produkt
{
    public function __construct(
        public string $nazwa,
        public float $cena,
        public int $stan = 0,
    ) {
    }

    public function cenaBrutto(float $vat = 0.23): float
    {
        return round($this->cena * (1 + $vat), 2);
    }
}

$produkt = new Produkt('Klawiatura', 100.0, 3);
echo $produkt->cenaBrutto(); // 123.0
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Konstruktor promowany (PHP 8.0) pozwala zadeklarować właściwości bezpośrednio w sygnaturze konstruktora. To skrót, nie rewolucja: nadal możesz mieć zwykły konstruktor i osobne właściwości, jeśli potrzebujesz walidacji lub logiki. Właściwości publiczne są wygodne w prostych DTO, ale w modelu domenowym zwykle lepiej je chronić.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Obiekt zamiast tablicy',
                    'html' => 'Tablica <code>["nazwa" =&gt; ..., "cena" =&gt; ...]</code> nie ma typu ani zachowania. Klasa <code>Produkt</code> może walidować cenę, liczyć brutto i być autouzupełniana w IDE. Nie zamieniaj jednak wszystkiego w klasy — proste DTO i wartości mogą pozostać tablicami, jeśli nie niosą logiki.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj klasę Produkt z ceną brutto i sprzedażą.',
                'instructions' => '<p>Zaimplementuj klasę <code>Produkt</code>:</p><ul><li>konstruktor promowany: <code>string $nazwa</code>, <code>float $cena</code>, <code>int $stan = 0</code>;</li><li><code>cenaBrutto(float $vat = 0.23): float</code> — cena z VAT zaokrąglona do 2 miejsc;</li><li><code>etykieta(): string</code> — np. <code>Klawiatura — 123,00 zł</code>;</li><li><code>sprzedaj(int $ile = 1): void</code> — zmniejsza stan; dla ilości &lt; 1 lub większej niż stan rzuca <code>InvalidArgumentException</code>.</li></ul>',
                'filename' => 'produkt.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

class Produkt
{
    // Konstruktor, cenaBrutto, etykieta, sprzedaj
}

PHP,
                'hints' => [
                    'Format ceny: <code>number_format($this->cenaBrutto(), 2, \',\', \' \') . \' zł\'</code>.',
                    'W <code>sprzedaj</code> sprawdź oba warunki przed zmianą stanu.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

class Produkt
{
    public function __construct(
        public string $nazwa,
        public float $cena,
        public int $stan = 0,
    ) {
    }

    public function cenaBrutto(float $vat = 0.23): float
    {
        return round($this->cena * (1 + $vat), 2);
    }

    public function etykieta(): string
    {
        return $this->nazwa . ' — ' . number_format($this->cenaBrutto(), 2, ',', ' ') . ' zł';
    }

    public function sprzedaj(int $ile = 1): void
    {
        if ($ile < 1 || $ile > $this->stan) {
            throw new InvalidArgumentException('Nieprawidłowa ilość do sprzedaży.');
        }

        $this->stan -= $ile;
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Liczy cenę brutto',
                        'mode' => 'call',
                        'expr' => '(new Produkt("Klawiatura", 100.0))->cenaBrutto()',
                        'expect' => 123,
                    ],
                    [
                        'name' => 'Formatuje etykietę',
                        'mode' => 'call',
                        'expr' => '(new Produkt("Klawiatura", 100.0))->etykieta()',
                        'expect' => 'Klawiatura — 123,00 zł',
                    ],
                    [
                        'name' => 'Sprzedaż zmniejsza stan',
                        'mode' => 'call',
                        'expr' => '(function (): int { $p = new Produkt("A", 10.0, 5); $p->sprzedaj(2); return $p->stan; })()',
                        'expect' => 3,
                    ],
                    [
                        'name' => 'Nie można sprzedać więcej niż stan',
                        'mode' => 'call',
                        'expr' => '(function (): void { $p = new Produkt("A", 10.0, 1); $p->sprzedaj(2); })()',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Klasa Produkt istnieje',
                        'mode' => 'source',
                        'pattern' => '/class\s+Produkt\b/',
                        'message' => 'Zdefiniuj klasę Produkt.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'hermetyzacja',
            'title' => 'Hermetyzacja i niezmienność',
            'summary' => 'Prywatny stan, walidacja i kontrola dostępu.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Ukrywać stan za prywatnymi właściwościami',
                'Egzekwować reguły biznesowe w metodach',
                'Projektować klasy, których nie da się zepsuć z zewnątrz',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Hermetyzacja polega na tym, że klasa kontroluje dostęp do swojego stanu. Jeśli każdy może ustawić <code>$konto-&gt;saldo = -1000</code>, reguły biznesowe nie istnieją. Prywatne właściwości plus publiczne metody z walidacją dają gwarancję, że obiekt zawsze pozostaje w poprawnym stanie.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Prywatny stan z getterem',
                    'code' => <<<'PHP'
<?php

class Konto
{
    private float $saldo;

    public function __construct(float $saldoPoczatkowe = 0.0)
    {
        if ($saldoPoczatkowe < 0) {
            throw new InvalidArgumentException('Saldo nie może być ujemne.');
        }
        $this->saldo = $saldoPoczatkowe;
    }

    public function wplac(float $kwota): void
    {
        if ($kwota <= 0) {
            throw new InvalidArgumentException('Wpłata musi być dodatnia.');
        }
        $this->saldo += $kwota;
    }

    public function saldo(): float
    {
        return $this->saldo;
    }
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Metody zamiast publicznych setterów to nie moda. Setter <code>setSaldo()</code> przenosi odpowiedzialność na klienta klasy. Metoda <code>wplac()</code> mówi, co się dzieje, i sama pilnuje reguł. Wyjątki są tu częścią kontraktu: nieprawidłowa operacja powinna być głośnym błędem, a nie cichym zignorowaniem.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'readonly i value objects',
                    'html' => 'Jeśli wartość nie powinna się zmieniać po utworzeniu, użyj <code>readonly</code> (PHP 8.1) lub klasy <code>readonly</code> (PHP 8.2). Value object, np. <code>Email</code> czy <code>Pieniadze</code>, waliduje się w konstruktorze i potem jest bezpieczny w całej aplikacji.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zabezpiecz saldo konta przed nieprawidłowymi operacjami.',
                'instructions' => '<p>Zaimplementuj klasę <code>Konto</code>:</p><ul><li>prywatne <code>float $saldo</code>;</li><li>konstruktor przyjmuje saldo początkowe (domyślnie 0); wartość ujemna → <code>InvalidArgumentException</code>;</li><li><code>wplac(float $kwota): void</code> — kwota musi być &gt; 0, inaczej <code>InvalidArgumentException</code>;</li><li><code>wyplac(float $kwota): void</code> — kwota musi być &gt; 0; przy braku środków rzuć <code>RuntimeException</code> i nie zmieniaj salda;</li><li><code>saldo(): float</code> — zwraca aktualne saldo.</li></ul>',
                'filename' => 'konto.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

class Konto
{
    private float $saldo;

    public function __construct(float $saldoPoczatkowe = 0.0)
    {
        $this->saldo = $saldoPoczatkowe;
    }

    // wplac, wyplac, saldo
}

PHP,
                'hints' => [
                    'W konstruktorze sprawdź <code>$saldoPoczatkowe &lt; 0</code>.',
                    'Przy wypłacie najpierw zweryfikuj kwotę i dostępne środki, a dopiero potem odejmij.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

class Konto
{
    private float $saldo;

    public function __construct(float $saldoPoczatkowe = 0.0)
    {
        if ($saldoPoczatkowe < 0) {
            throw new InvalidArgumentException('Saldo nie może być ujemne.');
        }

        $this->saldo = $saldoPoczatkowe;
    }

    public function wplac(float $kwota): void
    {
        if ($kwota <= 0) {
            throw new InvalidArgumentException('Wpłata musi być dodatnia.');
        }

        $this->saldo += $kwota;
    }

    public function wyplac(float $kwota): void
    {
        if ($kwota <= 0) {
            throw new InvalidArgumentException('Wypłata musi być dodatnia.');
        }

        if ($kwota > $this->saldo) {
            throw new RuntimeException('Brak wystarczających środków.');
        }

        $this->saldo -= $kwota;
    }

    public function saldo(): float
    {
        return $this->saldo;
    }
}
PHP,
                'tests' => [
                    [
                        'name' => 'Wpłata i wypłata zmieniają saldo',
                        'mode' => 'call',
                        'expr' => '(function (): float { $k = new Konto(100); $k->wplac(50); $k->wyplac(30); return $k->saldo(); })()',
                        'expect' => 120,
                    ],
                    [
                        'name' => 'Ujemne saldo początkowe jest odrzucane',
                        'mode' => 'call',
                        'expr' => 'new Konto(-1)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Nie można wypłacić więcej niż saldo',
                        'mode' => 'call',
                        'expr' => '(function (): void { $k = new Konto(10); $k->wyplac(20); })()',
                        'throws' => 'RuntimeException',
                    ],
                    [
                        'name' => 'Nieudana wypłata nie zmienia salda',
                        'mode' => 'call',
                        'expr' => '(function (): float { $k = new Konto(10); try { $k->wyplac(20); } catch (RuntimeException) {} return $k->saldo(); })()',
                        'expect' => 10,
                    ],
                    [
                        'name' => 'Właściwość saldo jest prywatna',
                        'mode' => 'source',
                        'pattern' => '/private\s+float\s+\$saldo/',
                        'message' => 'Zadeklaruj prywatną właściwość $saldo.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'dziedziczenie',
            'title' => 'Dziedziczenie i polimorfizm',
            'summary' => 'Wspólny kontrakt, różne implementacje.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Tworzyć klasy potomne przez extends',
                'Nadpisywać metody i używać static::class',
                'Traktować różne obiekty przez wspólny typ',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Dziedziczenie pozwala zbudować klasę na bazie innej. Klasa potomna dziedziczy publiczne i chronione właściwości oraz metody, może je nadpisywać i dodawać własne. Kluczowe jest polimorfizm: kod operujący na typie bazowym nie musi wiedzieć, czy pracuje z kwadratem, czy kołem.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Klasa abstrakcyjna',
                    'code' => <<<'PHP'
<?php

abstract class Ksztalt
{
    abstract public function pole(): float;

    public function opis(): string
    {
        return static::class . ': ' . $this->pole();
    }
}

class Kwadrat extends Ksztalt
{
    public function __construct(private float $bok) {}

    public function pole(): float
    {
        return $this->bok ** 2;
    }
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Klasa abstrakcyjna nie może być utworzona bezpośrednio — wymusza implementację metod w klasach potomnych. <code>static::class</code> daje nazwę faktycznej klasy obiektu, a <code>self::class</code> — klasy, w której napisano kod. To subtelna, ale ważna różnica przy późnym wiązaniu statycznym.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Dziedziczenie nie jest do wszystkiego',
                    'html' => 'Jeśli klasa potomna nie jest naprawdę „rodzajem” klasy bazowej, dziedziczenie łamie LSP. Preferuj kompozycję: zamiast <code>Samochod extends Silnik</code> użyj <code>Samochod</code> z właściwością <code>Silnik</code>. Dziedzicz tylko wtedy, gdy relacja „jest” ma sens.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zbuduj hierarchię kształtów i wybierz największy.',
                'instructions' => '<p>Zaimplementuj:</p><ul><li>abstrakcyjną klasę <code>Ksztalt</code> z abstrakcyjną metodą <code>pole(): float</code> oraz <code>opis(): string</code> zwracającym np. <code>Kwadrat: 9,00 cm2</code>;</li><li><code>Kwadrat</code> z konstruktorem <code>float $bok</code>;</li><li><code>Kolo</code> z konstruktorem <code>float $promien</code> i polem <code>M_PI * r²</code>;</li><li><code>najwiekszy(array $ksztalty): ?Ksztalt</code> — zwraca kształt o największym polu lub <code>null</code> dla pustej tablicy.</li></ul>',
                'filename' => 'ksztalty.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

abstract class Ksztalt
{
    abstract public function pole(): float;
}

class Kwadrat extends Ksztalt
{
    public function __construct(private float $bok) {}
}

class Kolo extends Ksztalt
{
    public function __construct(private float $promien) {}
}

function najwiekszy(array $ksztalty): ?Ksztalt
{
    return null;
}

PHP,
                'hints' => [
                    'Pole koła: <code>M_PI * $this->promien ** 2</code>.',
                    'W <code>najwiekszy</code> śledź maksimum i zwróć obiekt, nie tylko jego pole.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

abstract class Ksztalt
{
    abstract public function pole(): float;

    public function opis(): string
    {
        return static::class . ': ' . number_format($this->pole(), 2, ',', ' ') . ' cm2';
    }
}

class Kwadrat extends Ksztalt
{
    public function __construct(private float $bok)
    {
    }

    public function pole(): float
    {
        return $this->bok ** 2;
    }
}

class Kolo extends Ksztalt
{
    public function __construct(private float $promien)
    {
    }

    public function pole(): float
    {
        return M_PI * $this->promien ** 2;
    }
}

function najwiekszy(array $ksztalty): ?Ksztalt
{
    $najwiekszy = null;
    $najwiekszePole = -1.0;

    foreach ($ksztalty as $ksztalt) {
        $pole = $ksztalt->pole();
        if ($pole > $najwiekszePole) {
            $najwiekszePole = $pole;
            $najwiekszy = $ksztalt;
        }
    }

    return $najwiekszy;
}
PHP,
                'tests' => [
                    ['name' => 'Pole kwadratu', 'mode' => 'call', 'expr' => '(new Kwadrat(4))->pole()', 'expect' => 16],
                    ['name' => 'Pole koła', 'mode' => 'call', 'expr' => 'round((new Kolo(1))->pole(), 5)', 'expect' => 3.14159],
                    ['name' => 'Opis używa nazwy klasy', 'mode' => 'call', 'expr' => '(new Kwadrat(3))->opis()', 'expect' => 'Kwadrat: 9,00 cm2'],
                    [
                        'name' => 'Wybiera największy kształt',
                        'mode' => 'call',
                        'expr' => 'najwiekszy([new Kwadrat(2), new Kolo(2)]) instanceof Kolo',
                        'expect' => true,
                    ],
                    ['name' => 'Pusta lista daje null', 'mode' => 'call', 'expr' => 'najwiekszy([])', 'expect' => null],
                    ['name' => 'Kwadrat dziedziczy po Ksztalt', 'mode' => 'source', 'pattern' => '/class\s+Kwadrat\s+extends\s+Ksztalt/', 'message' => 'Klasa Kwadrat ma dziedziczyć po Ksztalt.'],
                ],
            ],
        ],
        [
            'id' => 'interfejsy',
            'title' => 'Interfejsy i klasy abstrakcyjne',
            'summary' => 'Kontrakty, które łączą niezależne implementacje.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Definiować i implementować interfejsy',
                'Programować do kontraktu, nie do konkretu',
                'Wykorzystywać polimorfizm w kolekcjach',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Interfejs opisuje, co obiekt potrafi, nie jak to robi. Klasa może implementować wiele interfejsów, co czyni je elastyczniejszym narzędziem niż dziedziczenie po jednej klasie. Kod, który przyjmuje interfejs, współpracuje z każdą implementacją — także tą napisaną później.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Interfejs płatności',
                    'code' => <<<'PHP'
<?php

interface Platnosc
{
    public function kwota(): float;
    public function opis(): string;
}

class Karta implements Platnosc
{
    public function __construct(private float $kwota, private string $last4) {}

    public function kwota(): float { return $this->kwota; }
    public function opis(): string { return 'Karta •••• ' . $this->last4; }
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Klasa abstrakcyjna może zawieraćstan i wspólną implementację, ale ogranicza Cię do jednego dziedziczenia. Interfejs nie ma stanu i pozwala łączyć wiele kontraktów. Często używa się obu: interfejs definiuje rolę, a klasa abstrakcyjna dostarcza wspólną bazę.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Małe interfejsy są lepsze',
                    'html' => 'Zamiast jednego wielkiego interfejsu z dwudziestoma metodami twórz małe role: <code>Platnosc</code>, <code>Powiadomienie</code>, <code>Logowalny</code>. Klient zależy tylko od tego, czego naprawdę używa. To zasada segregacji interfejsów (ISP) z SOLID.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Zsumuj różne metody płatności przez wspólny interfejs.',
                'instructions' => '<p>Zaimplementuj:</p><ul><li>interfejs <code>Platnosc</code> z metodami <code>kwota(): float</code> i <code>opis(): string</code>;</li><li>klasę <code>KartaPlatnicza</code> — konstruktor <code>float $kwota, string $last4</code>, opis <code>Karta •••• 1234</code>;</li><li>klasę <code>Przelew</code> — konstruktor <code>float $kwota, string $bank</code>, opis <code>Przelew: mBank</code>;</li><li><code>sumujPlatnosci(array $platnosci): float</code> — suma kwot, zaokrąglona do 2 miejsc; każdy element musi implementować <code>Platnosc</code>, inaczej <code>InvalidArgumentException</code>.</li></ul>',
                'filename' => 'platnosci.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

interface Platnosc
{
    // kwota i opis
}

class KartaPlatnicza
{
    // ...
}

class Przelew
{
    // ...
}

function sumujPlatnosci(array $platnosci): float
{
    return 0.0;
}

PHP,
                'hints' => [
                    'Klasy implementują interfejs przez <code>implements Platnosc</code>.',
                    'W pętli sprawdź <code>if (!$platnosc instanceof Platnosc)</code>.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

interface Platnosc
{
    public function kwota(): float;
    public function opis(): string;
}

class KartaPlatnicza implements Platnosc
{
    public function __construct(
        private float $kwota,
        private string $last4,
    ) {
    }

    public function kwota(): float
    {
        return $this->kwota;
    }

    public function opis(): string
    {
        return 'Karta •••• ' . $this->last4;
    }
}

class Przelew implements Platnosc
{
    public function __construct(
        private float $kwota,
        private string $bank,
    ) {
    }

    public function kwota(): float
    {
        return $this->kwota;
    }

    public function opis(): string
    {
        return 'Przelew: ' . $this->bank;
    }
}

function sumujPlatnosci(array $platnosci): float
{
    $suma = 0.0;

    foreach ($platnosci as $platnosc) {
        if (!$platnosc instanceof Platnosc) {
            throw new InvalidArgumentException('Każda płatność musi implementować Platnosc.');
        }
        $suma += $platnosc->kwota();
    }

    return round($suma, 2);
}
PHP,
                'tests' => [
                    [
                        'name' => 'Sumuje różne płatności',
                        'mode' => 'call',
                        'expr' => 'sumujPlatnosci([new KartaPlatnicza(100, "1234"), new Przelew(50.5, "mBank")])',
                        'expect' => 150.5,
                    ],
                    ['name' => 'Puste płatności dają zero', 'mode' => 'call', 'expr' => 'sumujPlatnosci([])', 'expect' => 0],
                    ['name' => 'Opis karty', 'mode' => 'call', 'expr' => '(new KartaPlatnicza(10, "9876"))->opis()', 'expect' => 'Karta •••• 9876'],
                    ['name' => 'Opis przelewu', 'mode' => 'call', 'expr' => '(new Przelew(10, "PKO"))->opis()', 'expect' => 'Przelew: PKO'],
                    [
                        'name' => 'Odrzuca obiekt spoza interfejsu',
                        'mode' => 'call',
                        'expr' => 'sumujPlatnosci([new stdClass()])',
                        'throws' => 'InvalidArgumentException',
                    ],
                    ['name' => 'Definiuje interfejs Platnosc', 'mode' => 'source', 'pattern' => '/interface\s+Platnosc\b/', 'message' => 'Zdefiniuj interfejs Platnosc.'],
                ],
            ],
        ],
        [
            'id' => 'traits-enums',
            'title' => 'Traity, enumy i readonly',
            'summary' => 'Współdzielenie kodu i bezpieczne wartości w PHP 8.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Współdzielić zachowanie przez traity',
                'Modelować zamknięte zbiory wartości enumami',
                'Chronić stan przez readonly',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Trait to zestaw metod, który można włączyć do wielu klas. Nie jest typem — nie można utworzyć obiektu traitu ani sprawdzić <code>instanceof</code>. Rozwiązuje problem braku wielokrotnego dziedziczenia, ale nie zastępuje interfejsów: interfejs mówi „co”, trait dostarcza „jak”.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Trait',
                    'code' => <<<'PHP'
<?php

trait Numerowana
{
    public function numer(): string
    {
        return $this->numer;
    }
}

class Faktura
{
    use Numerowana;

    public function __construct(public readonly string $numer) {}
}
PHP,
                ],
                [
                    'type' => 'p',
                    'html' => 'Enum to typ z zamkniętym zbiorem przypadków. Backed enum ma wartość skalarną (<code>string</code> lub <code>int</code>) i można go utworzyć przez <code>from()</code> lub <code>tryFrom()</code>. Enumy mogą mieć metody i implementować interfejsy. Dzięki nim zamiast magicznych stringów używasz nazwanego typu.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Backed enum z metodą',
                    'code' => <<<'PHP'
<?php

enum Status: string
{
    case Nowe = 'nowe';
    case Oplacone = 'oplacone';

    public function etykieta(): string
    {
        return match ($this) {
            self::Nowe => 'Nowe',
            self::Oplacone => 'Opłacone',
        };
    }
}
PHP,
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'readonly chroni tożsamość',
                    'html' => 'Właściwość <code>readonly</code> można ustawić tylko raz — w konstruktorze lub metodzie zadeklarowanej w klasie. <code>public readonly string $numer</code> to dobry wybór dla identyfikatorów. Jeśli cała klasa ma być niezmienna, użyj <code>readonly class</code> (PHP 8.2).',
                ],
            ],
            'exercise' => [
                'prompt' => 'Połącz trait, enum i readonly w modelu zamówienia.',
                'instructions' => '<p>Zaimplementuj:</p><ul><li><code>StatusZamowienia: string</code> z przypadkami <code>Nowe = "nowe"</code>, <code>Oplacone = "oplacone"</code>, <code>Wyslane = "wyslane"</code> i metodą <code>etykieta(): string</code> („Nowe”, „Opłacone”, „Wysłane”);</li><li>trait <code>Numerowana</code> z metodą <code>numer(): string</code> zwracającą <code>$this-&gt;numer</code>;</li><li>klasę <code>Zamowienie</code> używającą traitu, z <code>public readonly string $numer</code> i prywatnym statusem (domyślnie Nowe);</li><li><code>status(): StatusZamowienia</code>, <code>oplac(): void</code> (tylko z Nowe, inaczej <code>LogicException</code>) oraz <code>etykieta(): string</code> w formacie <code>Z-1: Nowe</code>.</li></ul>',
                'filename' => 'zamowienie.php',
                'starterCode' => <<<'PHP'
<?php

declare(strict_types=1);

enum StatusZamowienia: string
{
    case Nowe = 'nowe';
    case Oplacone = 'oplacone';
    case Wyslane = 'wyslane';
}

trait Numerowana
{
}

class Zamowienie
{
}

PHP,
                'hints' => [
                    'W enumie użyj <code>match ($this)</code>.',
                    'W <code>oplac</code> porównaj status z <code>StatusZamowienia::Nowe</code> i przypisz nowy case.',
                ],
                'solution' => <<<'PHP'
<?php

declare(strict_types=1);

enum StatusZamowienia: string
{
    case Nowe = 'nowe';
    case Oplacone = 'oplacone';
    case Wyslane = 'wyslane';

    public function etykieta(): string
    {
        return match ($this) {
            self::Nowe => 'Nowe',
            self::Oplacone => 'Opłacone',
            self::Wyslane => 'Wysłane',
        };
    }
}

trait Numerowana
{
    public function numer(): string
    {
        return $this->numer;
    }
}

class Zamowienie
{
    use Numerowana;

    public function __construct(
        public readonly string $numer,
        private StatusZamowienia $status = StatusZamowienia::Nowe,
    ) {
    }

    public function status(): StatusZamowienia
    {
        return $this->status;
    }

    public function oplac(): void
    {
        if ($this->status !== StatusZamowienia::Nowe) {
            throw new LogicException('Zamówienie nie oczekuje na płatność.');
        }

        $this->status = StatusZamowienia::Oplacone;
    }

    public function etykieta(): string
    {
        return $this->numer . ': ' . $this->status->etykieta();
    }
}
PHP,
                'tests' => [
                    ['name' => 'Nowe zamówienie ma etykietę', 'mode' => 'call', 'expr' => '(new Zamowienie("Z-1"))->etykieta()', 'expect' => 'Z-1: Nowe'],
                    ['name' => 'Trait udostępnia numer', 'mode' => 'call', 'expr' => '(new Zamowienie("Z-7"))->numer()', 'expect' => 'Z-7'],
                    [
                        'name' => 'Opłacenie zmienia status',
                        'mode' => 'call',
                        'expr' => '(function (): string { $z = new Zamowienie("Z-1"); $z->oplac(); return $z->status()->value; })()',
                        'expect' => 'oplacone',
                    ],
                    ['name' => 'Etykieta statusu', 'mode' => 'call', 'expr' => 'StatusZamowienia::Wyslane->etykieta()', 'expect' => 'Wysłane'],
                    [
                        'name' => 'Nie można opłacić dwa razy',
                        'mode' => 'call',
                        'expr' => '(function (): void { $z = new Zamowienie("Z-1"); $z->oplac(); $z->oplac(); })()',
                        'throws' => 'LogicException',
                    ],
                    ['name' => 'Używa traitu Numerowana', 'mode' => 'source', 'pattern' => '/trait\s+Numerowana[\s\S]*use\s+Numerowana/', 'message' => 'Zdefiniuj trait Numerowana i użyj go w klasie.'],
                ],
            ],
        ],
    ],
];
