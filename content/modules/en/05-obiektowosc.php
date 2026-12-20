<?php

declare(strict_types=1);

return [
    'id' => 'obiektowosc',
    'title' => 'Objectivity',
    'subtitle' => 'Classes, contracts and modern structures',
    'description' => 'Model reality with objects: constructors, encapsulation, inheritance, interfaces, traits, enums and readonly.',
    'outcome' => 'You will design a small, testable domain model without chaos in tables.',
    'level' => 'Intermediate',
    'color' => '#fbbf24',
    'icon' => 'box',
    'lessons' => [
        [
            'id' => 'klasy',
            'title' => 'Classes, objects and constructors',
            'summary' => 'State, behavior and promoted constructor.',
            'minutes' => 18,
            'xp' => 35,
            'objectives' => [
                'Define a class with properties and methods',
                'Use a promoted constructor',
                'Model simple behavior rather than bare arrays',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A class is a recipe for an object: it combines data (properties) with behavior (methods). The object is created by <code>new </code>. Within methods, the current object is accessed by <code>$this </code>. A good class hides implementation details and exposes intents rather than raw fields.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Promoted class and constructor',
                    'code' => '<?php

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

$produkt = new Produkt(\'Klawiatura\', 100.0, 3);
echo $produkt->cenaBrutto(); // 123.0',
                ],
                [
                    'type' => 'p',
                    'html' => 'Promoted constructor (PHP 8.0) allows you to declare properties directly in the constructor signature. It\'s a shortcut, not a revolution: you can still have a regular constructor and separate properties if you need validation or logic. Public properties are convenient in simple DTOs, but are usually better protected in a domain model.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Object instead of array',
                    'html' => 'The <code>["nazwa" =&gt; ..., "cena" =&gt; ...]</code> array has no type or behavior. The <code>Produkt </code> class can validate the price, calculate gross and be autocompleted in the IDE. Don\'t turn everything into classes though — simple DTOs and values can remain arrays if they carry no logic.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a Product class with gross price and sales.',
                'instructions' => '<p>Implement class <code>Produkt </code>:</p><ul><li>promoted constructor: <code>string $nazwa </code>, <code>float $cena </code>, <code>int $stan = 0 </code>;</li><li><code>cenaBrutto(float $vat = 0.23): float </code> — price with VAT rounded to 2 places;</li><li><code>etykieta(): string </code> — e.g. <code>Klawiatura — 123,00 zł</code>;</li><li><code>sprzedaj(int $ile = 1): void </code> — decreases the status; for quantity < 1 or greater than stock it throws <code>InvalidArgumentException </code>.</li></ul>',
                'filename' => 'produkt.php',
                'starterCode' => '<?php

declare(strict_types=1);

class Produkt
{
    // Constructor, gross price, label, sell
}
',
                'hints' => [
                    'Price format: <code>number_format($this->cenaBrutto(), 2, \',\', \' \') . \' zł\'</code>.',
                    'In <code>sprzedaj </code>, check both conditions before changing the state.',
                ],
                'solution' => '<?php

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
        return $this->nazwa . \' — \' . number_format($this->cenaBrutto(), 2, \',\', \' \') . \' zł\';
    }

    public function sprzedaj(int $ile = 1): void
    {
        if ($ile < 1 || $ile > $this->stan) {
            throw new InvalidArgumentException(\'Nieprawidłowa ilość do sprzedaży.\');
        }

        $this->stan -= $ile;
    }
}',
                'tests' => [
                    [
                        'name' => 'Calculates the gross price',
                        'mode' => 'call',
                        'expr' => '(new Produkt("Klawiatura", 100.0))->cenaBrutto()',
                        'expect' => 123,
                    ],
                    [
                        'name' => 'Format the label',
                        'mode' => 'call',
                        'expr' => '(new Produkt("Klawiatura", 100.0))->etykieta()',
                        'expect' => 'Klawiatura — 123,00 zł',
                    ],
                    [
                        'name' => 'Sales reduce inventory',
                        'mode' => 'call',
                        'expr' => '(function (): int { $p = new Produkt("A", 10.0, 5); $p->sprzedaj(2); return $p->stan; })()',
                        'expect' => 3,
                    ],
                    [
                        'name' => 'You cannot sell more than stock',
                        'mode' => 'call',
                        'expr' => '(function (): void { $p = new Produkt("A", 10.0, 1); $p->sprzedaj(2); })()',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Class Product exists',
                        'mode' => 'source',
                        'pattern' => '/class\\s+Produkt\\b/',
                        'message' => 'Define the Product class.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'hermetyzacja',
            'title' => 'Encapsulation and immutability',
            'summary' => 'Private state, validation and access control.',
            'minutes' => 20,
            'xp' => 40,
            'objectives' => [
                'Hide state behind private properties',
                'Enforce business rules in methods',
                'Design classes that cannot be corrupted from the outside',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Encapsulation is when a class controls access to its state. If anyone can set <code>$konto-&gt;saldo = -1000 </code>, business rules do not exist. Private properties plus public methods with validation ensure that an object always remains in the correct state.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Private state with getter',
                    'code' => '<?php

class Konto
{
    private float $saldo;

    public function __construct(float $saldoPoczatkowe = 0.0)
    {
        if ($saldoPoczatkowe < 0) {
            throw new InvalidArgumentException(\'Saldo nie może być ujemne.\');
        }
        $this->saldo = $saldoPoczatkowe;
    }

    public function wplac(float $kwota): void
    {
        if ($kwota <= 0) {
            throw new InvalidArgumentException(\'Wpłata musi być dodatnia.\');
        }
        $this->saldo += $kwota;
    }

    public function saldo(): float
    {
        return $this->saldo;
    }
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'Methods instead of public setters are not a fad. The <code>setSaldo()</code> setter transfers responsibility to the client of the class. The <code>wplac()</code> method tells you what\'s going on and enforces the rules itself. Exceptions are part of the contract here: a bad operation should be a loud mistake, not a silent ignore.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'readonly and value objects',
                    'html' => 'If the value should not change after creation, use <code>readonly </code> (PHP 8.1) or the <code>readonly </code> class (PHP 8.2). A value object, e.g. <code>Email </code> or <code>Pieniadze </code>, is validated in the constructor and is then safe throughout the application.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Protect your account balance against invalid operations.',
                'instructions' => '<p>Implement class <code>Konto </code>:</p><ul><li>private <code>float $saldo </code>;</li><li>constructor assumes starting balance (default 0); negative value → <code>InvalidArgumentException </code>;</li><li><code>wplac(float $kwota): void </code> — amount must be> 0, otherwise <code>InvalidArgumentException </code>;</li><li><code>wyplac(float $kwota): void </code> — amount must be> 0; if there are no funds, throw <code>RuntimeException </code> and do not change the balance;</li><li><code>saldo(): float </code> — returns the current balance.</li></ul>',
                'filename' => 'konto.php',
                'starterCode' => '<?php

declare(strict_types=1);

class Konto
{
    private float $saldo;

    public function __construct(float $saldoPoczatkowe = 0.0)
    {
        $this->saldo = $saldoPoczatkowe;
    }

    // deposit, withdraw, balance
}
',
                'hints' => [
                    'In the constructor, check <code>$saldoPoczatkowe &lt; 0 </code>.',
                    'When withdrawing, first verify the amount and available funds, and only then subtract.',
                ],
                'solution' => '<?php

declare(strict_types=1);

class Konto
{
    private float $saldo;

    public function __construct(float $saldoPoczatkowe = 0.0)
    {
        if ($saldoPoczatkowe < 0) {
            throw new InvalidArgumentException(\'Saldo nie może być ujemne.\');
        }

        $this->saldo = $saldoPoczatkowe;
    }

    public function wplac(float $kwota): void
    {
        if ($kwota <= 0) {
            throw new InvalidArgumentException(\'Wpłata musi być dodatnia.\');
        }

        $this->saldo += $kwota;
    }

    public function wyplac(float $kwota): void
    {
        if ($kwota <= 0) {
            throw new InvalidArgumentException(\'Wypłata musi być dodatnia.\');
        }

        if ($kwota > $this->saldo) {
            throw new RuntimeException(\'Brak wystarczających środków.\');
        }

        $this->saldo -= $kwota;
    }

    public function saldo(): float
    {
        return $this->saldo;
    }
}',
                'tests' => [
                    [
                        'name' => 'Deposit and withdrawal change the balance',
                        'mode' => 'call',
                        'expr' => '(function (): float { $k = new Konto(100); $k->wplac(50); $k->wyplac(30); return $k->saldo(); })()',
                        'expect' => 120,
                    ],
                    [
                        'name' => 'A negative opening balance is discarded',
                        'mode' => 'call',
                        'expr' => 'new Konto(-1)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'You cannot withdraw more than your balance',
                        'mode' => 'call',
                        'expr' => '(function (): void { $k = new Konto(10); $k->wyplac(20); })()',
                        'throws' => 'RuntimeException',
                    ],
                    [
                        'name' => 'A failed withdrawal does not change your balance',
                        'mode' => 'call',
                        'expr' => '(function (): float { $k = new Konto(10); try { $k->wyplac(20); } catch (RuntimeException) {} return $k->saldo(); })()',
                        'expect' => 10,
                    ],
                    [
                        'name' => 'The balance property is private',
                        'mode' => 'source',
                        'pattern' => '/private\\s+float\\s+\\$saldo/',
                        'message' => 'Declare a private $balance property.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'dziedziczenie',
            'title' => 'Inheritance and polymorphism',
            'summary' => 'Common contract, different implementations.',
            'minutes' => 22,
            'xp' => 40,
            'objectives' => [
                'Create child classes using extends',
                'Override methods and use static::class',
                'Treat different objects by a common type',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Inheritance allows you to build a class on the basis of another class. The child class inherits public and protected properties and methods, and can overwrite them and add its own. The key is polymorphism: code operating on a base type does not need to know whether it is working with a square or a circle.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Abstract class',
                    'code' => '<?php

abstract class Ksztalt
{
    abstract public function pole(): float;

    public function opis(): string
    {
        return static::class . \': \' . $this->pole();
    }
}

class Kwadrat extends Ksztalt
{
    public function __construct(private float $bok) {}

    public function pole(): float
    {
        return $this->bok ** 2;
    }
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'An abstract class cannot be instantiated directly — it forces methods to be implemented in child classes. <code>static::class </code> gives the name of the object\'s actual class, and <code>self::class </code> gives the name of the class in which the code was written. This is a subtle but important difference in late static binding.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Inheritance doesn\'t fit everything',
                    'html' => 'If a child class is not truly a "kind" of the base class, inheritance breaks LSP. Prefer theme: instead of <code>Samochod extends Silnik </code>, use <code>Samochod </code> with the <code>Silnik </code> property. Inherit only if the "is" relationship makes sense.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a hierarchy of shapes and choose the largest one.',
                'instructions' => '<p>Implement:</p><ul><li>abstract class <code>Ksztalt </code> with abstract method <code>pole(): float </code> and <code>opis(): string </code> returning e.g. <code>Kwadrat: 9,00 cm2 </code>;</li><li><code>Kwadrat </code> with <code>float $bok </code> constructor;</li><li><code>Kolo </code> with <code>float $promien </code> constructor and <code>M_PI * r²</code> field;</li><li><code>najwiekszy(array $ksztalty): ?Ksztalt </code> — returns the shape with the largest area or <code>null </code> for an empty array.</li></ul>',
                'filename' => 'ksztalty.php',
                'starterCode' => '<?php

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
',
                'hints' => [
                    'Area of the circle: <code>M_PI * $this->promien ** 2 </code>.',
                    'In <code>najwiekszy </code>, keep track of the maximum and return the object, not just its area.',
                ],
                'solution' => '<?php

declare(strict_types=1);

abstract class Ksztalt
{
    abstract public function pole(): float;

    public function opis(): string
    {
        return static::class . \': \' . number_format($this->pole(), 2, \',\', \' \') . \' cm2\';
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
}',
                'tests' => [
                    [
                        'name' => 'Area of a square',
                        'mode' => 'call',
                        'expr' => '(new Kwadrat(4))->pole()',
                        'expect' => 16,
                    ],
                    [
                        'name' => 'Area of a circle',
                        'mode' => 'call',
                        'expr' => 'round((new Kolo(1))->pole(), 5)',
                        'expect' => 3.14159,
                    ],
                    [
                        'name' => 'The description uses the class name',
                        'mode' => 'call',
                        'expr' => '(new Kwadrat(3))->opis()',
                        'expect' => 'Kwadrat: 9,00 cm2',
                    ],
                    [
                        'name' => 'Selects the largest shape',
                        'mode' => 'call',
                        'expr' => 'najwiekszy([new Kwadrat(2), new Kolo(2)]) instanceof Kolo',
                        'expect' => true,
                    ],
                    [
                        'name' => 'An empty list is null',
                        'mode' => 'call',
                        'expr' => 'najwiekszy([])',
                        'expect' => null,
                    ],
                    [
                        'name' => 'Square inherits from Shape',
                        'mode' => 'source',
                        'pattern' => '/class\\s+Kwadrat\\s+extends\\s+Ksztalt/',
                        'message' => 'The Square class is supposed to inherit from Shape.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'interfejsy',
            'title' => 'Interfaces and abstract classes',
            'summary' => 'Contracts that connect independent implementations.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Define and implement interfaces',
                'Program to the contract, not to the specifics',
                'Use polymorphism in collections',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'An interface describes what an object can do, not how it does it. A class can implement multiple interfaces, which makes it more flexible than inheriting from a single class. Code that accepts an interface works with any implementation, including those written later.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Payment interface',
                    'code' => '<?php

interface Platnosc
{
    public function kwota(): float;
    public function opis(): string;
}

class Karta implements Platnosc
{
    public function __construct(private float $kwota, private string $last4) {}

    public function kwota(): float { return $this->kwota; }
    public function opis(): string { return \'Karta •••• \' . $this->last4; }
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'An abstract class can contain state and a common implementation, but limits you to a single inheritance. The interface is stateless and allows multiple contracts to be combined. Often both are used: the interface defines the role and the abstract class provides a common basis.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Small interfaces are better',
                    'html' => 'Instead of one big interface with twenty methods, create small roles: <code>Platnosc </code>, <code>Powiadomienie </code>, <code>Logowalny </code>. The customer only depends on what he really uses. This is the interface segregation principle (ISP) of SOLID.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Summarize different payment methods through a common interface.',
                'instructions' => '<p>Implement:</p><ul><li>interface <code>Platnosc </code> with methods <code>kwota(): float </code> and <code>opis(): string </code>;</li><li>class <code>KartaPlatnicza </code> — constructor <code>float $kwota, string $last4 </code>, description <code>Karta •••• 1234 </code>;</li><li>class <code>Przelew </code> — constructor <code>float $kwota, string $bank </code>, description <code>Przelew: mBank </code>;</li><li><code>sumujPlatnosci(array $platnosci): float </code> — sum of amounts, rounded to 2 places; each element must implement <code>Platnosc </code>, otherwise <code>InvalidArgumentException </code>.</li></ul>',
                'filename' => 'platnosci.php',
                'starterCode' => '<?php

declare(strict_types=1);

interface Platnosc
{
    // amount and description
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
',
                'hints' => [
                    'Classes implement the interface via <code>implements Platnosc </code>.',
                    'In the loop, check <code>if (!$platnosc instanceof Platnosc)</code>.',
                ],
                'solution' => '<?php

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
        return \'Karta •••• \' . $this->last4;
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
        return \'Przelew: \' . $this->bank;
    }
}

function sumujPlatnosci(array $platnosci): float
{
    $suma = 0.0;

    foreach ($platnosci as $platnosc) {
        if (!$platnosc instanceof Platnosc) {
            throw new InvalidArgumentException(\'Każda płatność musi implementować Platnosc.\');
        }
        $suma += $platnosc->kwota();
    }

    return round($suma, 2);
}',
                'tests' => [
                    [
                        'name' => 'Sums up various payments',
                        'mode' => 'call',
                        'expr' => 'sumujPlatnosci([new KartaPlatnicza(100, "1234"), new Przelew(50.5, "mBank")])',
                        'expect' => 150.5,
                    ],
                    [
                        'name' => 'Blank payments add up to zero',
                        'mode' => 'call',
                        'expr' => 'sumujPlatnosci([])',
                        'expect' => 0,
                    ],
                    [
                        'name' => 'Card description',
                        'mode' => 'call',
                        'expr' => '(new KartaPlatnicza(10, "9876"))->opis()',
                        'expect' => 'Karta •••• 9876',
                    ],
                    [
                        'name' => 'Transfer description',
                        'mode' => 'call',
                        'expr' => '(new Przelew(10, "PKO"))->opis()',
                        'expect' => 'Przelew: PKO',
                    ],
                    [
                        'name' => 'Discards an object outside the interface',
                        'mode' => 'call',
                        'expr' => 'sumujPlatnosci([new stdClass()])',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Defines the Payment interface',
                        'mode' => 'source',
                        'pattern' => '/interface\\s+Platnosc\\b/',
                        'message' => 'Define the Payment interface.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'traits-enums',
            'title' => 'Traits, enums and readonly',
            'summary' => 'Code sharing and safe values in PHP 8.',
            'minutes' => 22,
            'xp' => 45,
            'objectives' => [
                'Share behavior via traits',
                'Model closed sets of values with enums',
                'Protect state with readonly',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'Trait is a set of methods that can be included in many classes. Not a type — cannot create a trait object or check <code>instanceof </code>. It solves the problem of lack of multiple inheritance, but does not replace interfaces: interface says "what", trait provides "how".',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Trait',
                    'code' => '<?php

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
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'Enum is a closed-case type. The backed enum has a scalar value (<code>string </code> or <code>int </code>) and can be created by <code>from()</code> or <code>tryFrom()</code>. Enums can have methods and implement interfaces. Thanks to them, you use a named type instead of magic strings.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Backed enum with method',
                    'code' => '<?php

enum Status: string
{
    case Nowe = \'nowe\';
    case Oplacone = \'oplacone\';

    public function etykieta(): string
    {
        return match ($this) {
            self::Nowe => \'Nowe\',
            self::Oplacone => \'Opłacone\',
        };
    }
}',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'readonly protects identity',
                    'html' => 'The <code>readonly </code> property can only be set once, either in a constructor or a method declared in a class. <code>public readonly string $numer </code> is a good choice for IDs. If you want the entire class to be immutable, use <code>readonly class </code> (PHP 8.2).',
                ],
            ],
            'exercise' => [
                'prompt' => 'Combine trait, enum and readonly in order model.',
                'instructions' => '<p>Implement:</p><ul><li><code>StatusZamowienia: string </code> with cases <code>Nowe = "nowe"</code>, <code>Oplacone = "oplacone"</code>, <code>Wyslane = "wyslane"</code> and method <code>etykieta(): string </code> ("New", "Paid", "Sent");</li><li>trait <code>Numerowana </code> with method <code>numer(): string </code> returning <code>$this-&gt;numer </code>;</li><li>class <code>Zamowienie </code> using trait, with <code>public readonly string $numer </code> and private status (default New);</li><li><code>status(): StatusZamowienia </code>, <code>oplac(): void </code> (only with Nowe, otherwise <code>LogicException </code>) and <code>etykieta(): string </code> in the format <code>Z-1: Nowe </code>.</li></ul>',
                'filename' => 'zamowienie.php',
                'starterCode' => '<?php

declare(strict_types=1);

enum StatusZamowienia: string
{
    case Nowe = \'nowe\';
    case Oplacone = \'oplacone\';
    case Wyslane = \'wyslane\';
}

trait Numerowana
{
}

class Zamowienie
{
}
',
                'hints' => [
                    'In the enum, use <code>match ($this)</code>.',
                    'In <code>oplac </code>, compare the status with <code>StatusZamowienia::Nowe </code> and assign a new case.',
                ],
                'solution' => '<?php

declare(strict_types=1);

enum StatusZamowienia: string
{
    case Nowe = \'nowe\';
    case Oplacone = \'oplacone\';
    case Wyslane = \'wyslane\';

    public function etykieta(): string
    {
        return match ($this) {
            self::Nowe => \'Nowe\',
            self::Oplacone => \'Opłacone\',
            self::Wyslane => \'Wysłane\',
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
            throw new LogicException(\'Zamówienie nie oczekuje na płatność.\');
        }

        $this->status = StatusZamowienia::Oplacone;
    }

    public function etykieta(): string
    {
        return $this->numer . \': \' . $this->status->etykieta();
    }
}',
                'tests' => [
                    [
                        'name' => 'The new order has a label',
                        'mode' => 'call',
                        'expr' => '(new Zamowienie("Z-1"))->etykieta()',
                        'expect' => 'Z-1: Nowe',
                    ],
                    [
                        'name' => 'Trait shares the number',
                        'mode' => 'call',
                        'expr' => '(new Zamowienie("Z-7"))->numer()',
                        'expect' => 'Z-7',
                    ],
                    [
                        'name' => 'Paying changes the status',
                        'mode' => 'call',
                        'expr' => '(function (): string { $z = new Zamowienie("Z-1"); $z->oplac(); return $z->status()->value; })()',
                        'expect' => 'oplacone',
                    ],
                    [
                        'name' => 'Status label',
                        'mode' => 'call',
                        'expr' => 'StatusZamowienia::Wyslane->etykieta()',
                        'expect' => 'Wysłane',
                    ],
                    [
                        'name' => 'You can\'t pay twice',
                        'mode' => 'call',
                        'expr' => '(function (): void { $z = new Zamowienie("Z-1"); $z->oplac(); $z->oplac(); })()',
                        'throws' => 'LogicException',
                    ],
                    [
                        'name' => 'Uses the Numbered trait',
                        'mode' => 'source',
                        'pattern' => '/trait\\s+Numerowana[\\s\\S]*use\\s+Numerowana/',
                        'message' => 'Define the Numbered trait and use it in the class.',
                    ],
                ],
            ],
        ],
    ],
];
