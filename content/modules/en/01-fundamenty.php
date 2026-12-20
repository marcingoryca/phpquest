<?php

declare(strict_types=1);

return [
    'id' => 'fundamenty',
    'title' => 'PHP foundations',
    'subtitle' => 'First lines, types and logic',
    'description' => 'Start from scratch: run your first script, understand types, master decisions and loops, and then encapsulate the logic in functions.',
    'outcome' => 'You will write a simple PHP program on your own and understand what is happening under the hood.',
    'level' => 'Beginner',
    'color' => '#a78bfa',
    'icon' => 'rocket',
    'lessons' => [
        [
            'id' => 'hello-php',
            'title' => 'First contact with PHP',
            'summary' => 'What is PHP, how does an HTTP request work and how to print the first text.',
            'minutes' => 10,
            'xp' => 20,
            'objectives' => [
                'Understand how PHP is executed on the server side',
                'Open and close a PHP block correctly',
                'Echo text and add comments',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP is a scripting language executed on the server. When the browser requests a page, the server runs the <code>.php </code> file and sends the result — usually HTML — to the client. Unlike JavaScript, PHP code doesn\'t go to the browser, so the user doesn\'t see your variables or logic.',
                ],
                [
                    'type' => 'p',
                    'html' => 'A PHP file can contain HTML and code blocks. The block begins with <code>&lt;?php </code> and ends with <code>?&gt; </code>. In files containing only PHP, it is good practice to omit the closing tag — this eliminates accidental whitespace sent before HTTP headers.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'First script',
                    'code' => '<?php

declare(strict_types=1);

// One-line comment
# Another transcript of a one-line comment
/* Komentarz blokowy */

echo "Witaj w PHP!";
echo PHP_EOL; // PHP_EOL is the end of line character

print "To też działa, ale echo jest szybszy i przyjmuje wiele argumentów.";',
                ],
                [
                    'type' => 'list',
                    'items' => [
                        '<code>echo </code> takes one or more arguments and returns nothing.',
                        '<code>print </code> returns <code>1 </code>, so it can be used in an expression — in practice, <code>echo </code> will almost always suffice.',
                        'Each statement ends with a semicolon. Missing a semicolon is one of the most common beginner mistakes.',
                        '<code>declare(strict_types=1); </code> must be the first statement of the file and enables strict typing of arguments.',
                    ],
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'How do I run the code?',
                    'html' => 'In this course, the code runs in the editor on the right. Outside of the platform, you can use the built-in server: <code>php -S localhost:8000 </code> in your project directory and then open <code>http://localhost:8000 </code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'PHP is not HTML',
                    'html' => 'Outside the <code>&lt;?php ... ?&gt; </code> block, everything is treated as plain text and sent unchanged. This allows you to mix HTML with PHP, but it\'s also easy to accidentally print a space before your headers.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Please specify: Welcome to PHPQuest!',
                'instructions' => '<p>Complete the script so that it prints exactly one line when run:</p><pre class="inline-output">Witaj w PHPQuest! </pre><p>Do not add extra characters, blank lines or HTML.</p>',
                'filename' => 'index.php',
                'starterCode' => '<?php

declare(strict_types=1);

// Write your greeting here
',
                'hints' => [
                    'Use the <code>echo </code> statement and the text in quotation marks.',
                    'Remember the semicolon at the end of the statement.',
                ],
                'solution' => '<?php

declare(strict_types=1);

echo "Witaj w PHPQuest!";',
                'tests' => [
                    [
                        'name' => 'He spells out the greeting carefully',
                        'mode' => 'output',
                        'expect' => 'Witaj w PHPQuest!',
                    ],
                    [
                        'name' => 'Uses echo',
                        'mode' => 'source',
                        'pattern' => '/\\becho\\b/',
                        'message' => 'The task involves using the echo instruction.',
                    ],
                    [
                        'name' => 'The file contains a valid PHP tag',
                        'mode' => 'source',
                        'pattern' => '/<\\?php/',
                        'message' => 'The opening <?php tag is missing.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'zmienne-typy',
            'title' => 'Variables and types',
            'summary' => 'Scalars, arrays, nulls, and safe type checking.',
            'minutes' => 12,
            'xp' => 20,
            'objectives' => [
                'Declare variables and understand type dynamics',
                'Recognize types with is_* and gettype',
                'Use strict_types consciously and avoid accidental conversions',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A variable in PHP starts with the character <code>$</code>. You don\'t declare its type — PHP infers it from the value. This is convenient, but requires discipline: the same variable can hold different types while the program is running.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Basic types',
                    'code' => '<?php

$liczba = 42;          // int
$cena = 19.99;         // float
$imie = "Ala";         // string
$aktywny = true;       // bool
$pusty = null;         // null
$zakupy = ["chleb"];   // array

var_dump($liczba);     // int(42)
var_dump($cena);       // float(19.99)
var_dump(is_string($imie)); // bool(true)',
                ],
                [
                    'type' => 'p',
                    'html' => 'Functions <code>is_int()</code>, <code>is_float()</code>, <code>is_string()</code>, <code>is_bool()</code>, <code>is_array()</code>, <code>is_null()</code> and <code>is_object()</code> allow you to check the type without casting. <code>gettype()</code> returns the type name, but uses historical names: <code>integer </code>, <code>double </code>, <code>boolean </code>. Modern code uses <code>is_*</code> predicates more often.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => '== vs ===',
                    'html' => 'The <code>==</code> operator compares after type conversion, so <code>0 == "0"</code> and <code>"1" == 1 </code> are true. The <code>===</code> operator requires the same value and the same type. In application code, almost always use <code>===</code>.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Casting can be a trap',
                    'code' => '<?php

var_dump(0 == "0");      // bool(true)
var_dump(0 === "0");     // bool(false)
var_dump("10" + 5);      // int(15) — implicit conversion
var_dump((int) "10abc"); // int(10)',
                ],
                [
                    'type' => 'p',
                    'html' => 'Types can be sealed with declarations: <code>function suma(int $a, int $b): int </code>. Additionally, <code>declare(strict_types=1); </code> causes the call to <code>suma("2", 3)</code> to throw <code>TypeError </code> instead of silently converting the text to a number.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Write a Datatype function that returns a readable type name.',
                'instructions' => '<p>Implement the <code>typDanych(mixed $wartosc): string </code> function, which returns one of the following names:</p><ul><li><code>int </code>, <code>float </code>, <code>string </code>, <code>bool </code>, <code>array </code>, <code>null </code>, <code>object </code>.</li></ul><p>Use the predicates <code>is_*</code> or <code>match (true)</code>. The order matters: <code>null </code> is not an array, and <code>true </code> is not a number.</p>',
                'filename' => 'typy.php',
                'starterCode' => '<?php

declare(strict_types=1);

function typDanych(mixed $wartosc): string
{
    // Return the type name
}
',
                'hints' => [
                    'You can use <code>match (true) { is_int($wartosc) => \'int\', ... }</code>.',
                    'For objects, use <code>is_object()</code> as the last condition.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function typDanych(mixed $wartosc): string
{
    return match (true) {
        is_int($wartosc) => \'int\',
        is_float($wartosc) => \'float\',
        is_string($wartosc) => \'string\',
        is_bool($wartosc) => \'bool\',
        is_array($wartosc) => \'array\',
        is_null($wartosc) => \'null\',
        default => \'object\',
    };
}',
                'tests' => [
                    [
                        'name' => 'Integer',
                        'mode' => 'call',
                        'expr' => 'typDanych(42)',
                        'expect' => 'int',
                    ],
                    [
                        'name' => 'Floating-point number',
                        'mode' => 'call',
                        'expr' => 'typDanych(3.14)',
                        'expect' => 'float',
                    ],
                    [
                        'name' => 'Text',
                        'mode' => 'call',
                        'expr' => 'typDanych("PHP")',
                        'expect' => 'string',
                    ],
                    [
                        'name' => 'Boolean value',
                        'mode' => 'call',
                        'expr' => 'typDanych(true)',
                        'expect' => 'bool',
                    ],
                    [
                        'name' => 'Array',
                        'mode' => 'call',
                        'expr' => 'typDanych([1, 2])',
                        'expect' => 'array',
                    ],
                    [
                        'name' => 'Null',
                        'mode' => 'call',
                        'expr' => 'typDanych(null)',
                        'expect' => 'null',
                    ],
                ],
            ],
        ],
        [
            'id' => 'operatory-decyzje',
            'title' => 'Operators and decisions',
            'summary' => 'Arithmetic, comparisons, matches and clear decision branches.',
            'minutes' => 15,
            'xp' => 25,
            'objectives' => [
                'Use arithmetic and logical operators',
                'Express decisions with if/else and match',
                'Validate input and throw exceptions',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'PHP has arithmetic (<code>+ - * / % **</code>), comparison (<code>== === != !== &lt; &gt; &lt;= &gt;= &lt;=&gt; </code>) and logical (<code>&amp;&amp; || ! and or xor </code>) operators known from other languages. The <code>?? </code> operator returns the left side if it exists and is not <code>null </code> — great for defaults.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'if, else and conditional operator',
                    'code' => '<?php

$wiek = 20;

if ($wiek >= 18) {
    echo "Dorosły";
} elseif ($wiek >= 13) {
    echo "Nastolatek";
} else {
    echo "Dziecko";
}

$status = $wiek >= 18 ? "pełnoletni" : "niepełnoletni";
$imie = $_GET[\'imie\'] ?? \'Gość\';',
                ],
                [
                    'type' => 'p',
                    'html' => 'Since PHP 8.0 we have the expression <code>match </code>. Unlike <code>switch </code>, it compares strictly (<code>===</code>), returns a value, and does not require <code>break </code>. If no patterns match, it throws <code>UnhandledMatchError </code> — unless you add a <code>default </code> branch.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'match with conditions',
                    'code' => '<?php

$punkty = 87;

$ocena = match (true) {
    $punkty >= 90 => \'celujący\',
    $punkty >= 75 => \'dobry\',
    $punkty >= 50 => \'dostateczny\',
    default       => \'poprawa\',
};',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'Validate at the system boundary',
                    'html' => 'A function that accepts points should discard out-of-range values. In PHP you can throw <code>InvalidArgumentException </code> — an exception that clearly tells you that the argument is invalid.',
                ],
            ],
            'exercise' => [
                'prompt' => 'Convert points to grade and discard invalid data.',
                'instructions' => '<p>Write the function <code>ocena(int $punkty): string </code>:</p><ul><li><code>90–100 </code> → <code>celujący </code></li><li><code>75–89 </code> → <code>dobry </code></li><li><code>50–74 </code> → <code>dostateczny </code></li><li><code>0–49 </code> → <code>poprawa </code></li><li>values out of range → exception <code>InvalidArgumentException </code> with the message <code>Punkty muszą być w zakresie 0-100. </code></li></ul><p>Use <code>match </code>.</p>',
                'filename' => 'oceny.php',
                'starterCode' => '<?php

declare(strict_types=1);

function ocena(int $punkty): string
{
    // Validation first, then match
}
',
                'hints' => [
                    'You can check the range with <code>$punkty &lt; 0 || $punkty &gt; 100 </code>.',
                    'In <code>match (true)</code>, conditions are checked from the top, so you don\'t have to repeat upper bounds.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function ocena(int $punkty): string
{
    if ($punkty < 0 || $punkty > 100) {
        throw new InvalidArgumentException(\'Punkty muszą być w zakresie 0-100.\');
    }

    return match (true) {
        $punkty >= 90 => \'celujący\',
        $punkty >= 75 => \'dobry\',
        $punkty >= 50 => \'dostateczny\',
        default => \'poprawa\',
    };
}',
                'tests' => [
                    [
                        'name' => '100 points is excellent',
                        'mode' => 'call',
                        'expr' => 'ocena(100)',
                        'expect' => 'celujący',
                    ],
                    [
                        'name' => '90 points is excellent',
                        'mode' => 'call',
                        'expr' => 'ocena(90)',
                        'expect' => 'celujący',
                    ],
                    [
                        'name' => '89 points is good',
                        'mode' => 'call',
                        'expr' => 'ocena(89)',
                        'expect' => 'dobry',
                    ],
                    [
                        'name' => '75 points is good',
                        'mode' => 'call',
                        'expr' => 'ocena(75)',
                        'expect' => 'dobry',
                    ],
                    [
                        'name' => '50 points is sufficient',
                        'mode' => 'call',
                        'expr' => 'ocena(50)',
                        'expect' => 'dostateczny',
                    ],
                    [
                        'name' => '49 points is an improvement',
                        'mode' => 'call',
                        'expr' => 'ocena(49)',
                        'expect' => 'poprawa',
                    ],
                    [
                        'name' => 'Rejects a negative value',
                        'mode' => 'call',
                        'expr' => 'ocena(-1)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Discards a value above 100',
                        'mode' => 'call',
                        'expr' => 'ocena(101)',
                        'throws' => 'InvalidArgumentException',
                    ],
                    [
                        'name' => 'Uses match',
                        'mode' => 'source',
                        'pattern' => '/\\bmatch\\s*\\(/',
                        'message' => 'Use the match expression in the solution.',
                    ],
                ],
            ],
        ],
        [
            'id' => 'petle',
            'title' => 'Loops under control',
            'summary' => 'for, while, foreach, break and continue without infinite iterations.',
            'minutes' => 15,
            'xp' => 25,
            'objectives' => [
                'Match the loop to the type of data',
                'Build scoreboards in a loop',
                'Avoid infinite loops and borderline errors',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'The <code>for </code> loop is good when you know the number of iterations. <code>while </code> checks the condition before each iteration, and <code>do...while </code> checks the condition after each iteration, so it will execute the body at least once. <code>foreach </code> is used to traverse arrays and iterable objects.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Three faces of the loop',
                    'code' => '<?php

for ($i = 0; $i < 3; $i++) {
    echo $i; // 012
}

$licznik = 3;
while ($licznik > 0) {
    echo $licznik; // 321
    $licznik--;
}

$owoce = [\'jabłko\', \'gruszka\'];
foreach ($owoce as $indeks => $owoc) {
    echo "$indeks: $owoc" . PHP_EOL;
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'In <code>foreach </code> you can iterate over values (<code>as $wartosc </code>) or keys and values (<code>as $klucz =&gt; $wartosc </code>). Iterating by reference (<code>as &amp;$wartosc </code>) can be a trap — after the loop, the variable still points to the last element. If you use it, call <code>unset($wartosc)</code>.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'warning',
                    'title' => 'Iteration limits',
                    'html' => 'The condition <code>$i &lt;= $n </code> on <code>$i = 0 </code> will give <code>n + 1 </code> iterations. Always check the edge cases: zero, one element, negative value. In this task, the limit of 0 is supposed to return an empty array.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'break and continue',
                    'code' => '<?php

foreach (range(1, 10) as $liczba) {
    if ($liczba % 2 !== 0) {
        continue; // skip odd
    }
    if ($liczba > 6) {
        break; // stop after 6
    }
    echo $liczba;
}',
                ],
            ],
            'exercise' => [
                'prompt' => 'Collect even numbers from 2 up to the given limit.',
                'instructions' => '<p>Write a function <code>parzysteDo(int $limit): array </code> that returns an array of even numbers in the range from <code>2 </code> to <code>$limit </code>, inclusive.</p><ul><li><code>parzysteDo(10)</code> → <code>[2, 4, 6, 8, 10]</code></li><li>For limit less than 2, return an empty array.</li><li>The result should have the following keys <code>0, 1, 2, ... </code>.</li></ul>',
                'filename' => 'petle.php',
                'starterCode' => '<?php

declare(strict_types=1);

function parzysteDo(int $limit): array
{
    $wynik = [];

    // Complete the loop

    return $wynik;
}
',
                'hints' => [
                    'Start with <code>2 </code> and increment the counter by <code>2 </code>.',
                    'You don\'t have to use <code>% 2 </code> if you go straight to even numbers.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function parzysteDo(int $limit): array
{
    $wynik = [];

    for ($i = 2; $i <= $limit; $i += 2) {
        $wynik[] = $i;
    }

    return $wynik;
}',
                'tests' => [
                    [
                        'name' => 'Even numbers up to 10',
                        'mode' => 'call',
                        'expr' => 'parzysteDo(10)',
                        'expect' => [
                            2,
                            4,
                            6,
                            8,
                            10,
                        ],
                    ],
                    [
                        'name' => 'Even numbers up to 7',
                        'mode' => 'call',
                        'expr' => 'parzysteDo(7)',
                        'expect' => [
                            2,
                            4,
                            6,
                        ],
                    ],
                    [
                        'name' => 'Limit 1 produces an empty array',
                        'mode' => 'call',
                        'expr' => 'parzysteDo(1)',
                        'expect' => [],
                    ],
                    [
                        'name' => 'Limit 0 produces an empty array',
                        'mode' => 'call',
                        'expr' => 'parzysteDo(0)',
                        'expect' => [],
                    ],
                    [
                        'name' => 'A negative limit produces an empty array',
                        'mode' => 'call',
                        'expr' => 'parzysteDo(-5)',
                        'expect' => [],
                    ],
                ],
            ],
        ],
        [
            'id' => 'funkcje',
            'title' => 'Functions and scope',
            'summary' => 'Parameters, returning values, types and the black box.',
            'minutes' => 18,
            'xp' => 30,
            'objectives' => [
                'Define functions with parameter and result types',
                'Understand variable scope and passing by value',
                'Design functions that do one thing well',
            ],
            'content' => [
                [
                    'type' => 'p',
                    'html' => 'A function is a named piece of code that takes arguments, does work, and returns a result. A good function has a clear contract: a name, input and output types, and predictable behavior. This makes it easy to test and reuse.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Signature and default values',
                    'code' => '<?php

declare(strict_types=1);

function powitanie(string $imie, string $jezyk = \'pl\'): string
{
    return $jezyk === \'pl\'
        ? "Cześć, $imie!"
        : "Hello, $imie!";
}

echo powitanie(\'Ala\');
echo powitanie(imie: \'Ala\', jezyk: \'en\'); // named arguments',
                ],
                [
                    'type' => 'p',
                    'html' => 'Variables defined inside functions are local. The function doesn\'t see external variables unless you pass them as arguments or use <code>global </code> (which we avoid in healthy code). Parameters are passed by value by default; <code>&amp;$x </code> passes a reference, but in most cases it is better to return a new value.',
                ],
                [
                    'type' => 'callout',
                    'variant' => 'tip',
                    'title' => 'A function should have one task',
                    'html' => 'If a function description has a lot of "ands", it\'s probably doing too much. Break it into smaller functions: one retrieves data, the second validates it, the third formats the result. It is then easier to test each element separately.',
                ],
                [
                    'type' => 'code',
                    'caption' => 'Early return instead of nesting',
                    'code' => '<?php

function srednia(array $liczby): float
{
    if ($liczby === []) {
        return 0.0;
    }

    return array_sum($liczby) / count($liczby);
}',
                ],
                [
                    'type' => 'p',
                    'html' => 'The <code>: array </code>, <code>: string </code>, <code>: void </code> return types document the intent and allow static tools to catch errors. <code>void </code> means that the function returns nothing; <code>never </code> — that it never ends normally (e.g. always throws an exception).',
                ],
            ],
            'exercise' => [
                'prompt' => 'Build a function that summarizes a set of numbers.',
                'instructions' => '<p>Write a function <code>podsumowanie(array $liczby): array </code> that returns:</p><ul><li><code>suma </code> — sum of numbers,</li><li><code>srednia </code> — arithmetic mean (for an empty array <code>0 </code>),</li><li><code>min </code> and <code>max </code> — the smallest and largest values, respectively (for an empty array <code>null </code>),</li><li><code>ile </code> — number of elements.</li></ul><p>For an empty array: <code>["suma" =&gt; 0, "srednia" =&gt; 0, "min" =&gt; null, "max" =&gt; null, "ile" =&gt; 0]</code>.</p>',
                'filename' => 'funkcje.php',
                'starterCode' => '<?php

declare(strict_types=1);

function podsumowanie(array $liczby): array
{
    // Keep the board empty

    return [
        \'suma\' => 0,
        \'srednia\' => 0,
        \'min\' => null,
        \'max\' => null,
        \'ile\' => 0,
    ];
}
',
                'hints' => [
                    '<code>array_sum()</code>, <code>count()</code>, <code>min()</code> and <code>max()</code> will be useful.',
                    'For an empty array, <code>min()</code> and <code>max()</code> make no sense — return <code>null </code>.',
                ],
                'solution' => '<?php

declare(strict_types=1);

function podsumowanie(array $liczby): array
{
    $ile = count($liczby);

    if ($ile === 0) {
        return [
            \'suma\' => 0,
            \'srednia\' => 0,
            \'min\' => null,
            \'max\' => null,
            \'ile\' => 0,
        ];
    }

    $suma = array_sum($liczby);

    return [
        \'suma\' => $suma,
        \'srednia\' => $suma / $ile,
        \'min\' => min($liczby),
        \'max\' => max($liczby),
        \'ile\' => $ile,
    ];
}',
                'tests' => [
                    [
                        'name' => 'Summarizes some numbers',
                        'mode' => 'call',
                        'expr' => 'podsumowanie([2, 4, 6])',
                        'expect' => [
                            'suma' => 12,
                            'srednia' => 4,
                            'min' => 2,
                            'max' => 6,
                            'ile' => 3,
                        ],
                    ],
                    [
                        'name' => 'Supports one number',
                        'mode' => 'call',
                        'expr' => 'podsumowanie([7])',
                        'expect' => [
                            'suma' => 7,
                            'srednia' => 7,
                            'min' => 7,
                            'max' => 7,
                            'ile' => 1,
                        ],
                    ],
                    [
                        'name' => 'Supports an empty array',
                        'mode' => 'call',
                        'expr' => 'podsumowanie([])',
                        'expect' => [
                            'suma' => 0,
                            'srednia' => 0,
                            'min' => null,
                            'max' => null,
                            'ile' => 0,
                        ],
                    ],
                    [
                        'name' => 'Counts fractions',
                        'mode' => 'call',
                        'expr' => 'podsumowanie([1, 2, 4])',
                        'expect' => [
                            'suma' => 7,
                            'srednia' => 2.3333333333333335,
                            'min' => 1,
                            'max' => 4,
                            'ile' => 3,
                        ],
                    ],
                ],
            ],
        ],
    ],
];
