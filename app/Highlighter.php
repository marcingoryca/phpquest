<?php

declare(strict_types=1);

namespace App;

/**
 * A small, dependency-free PHP syntax highlighter based on ext-tokenizer.
 * It is used for lesson snippets so the HTML never needs to ship a client-side
 * highlighter just to render static examples.
 */
final class Highlighter
{
    /** @var array<int, string>|null */
    private static ?array $keywordIds = null;

    /** @var array<string, true> */
    private const KEYWORDS = [
        '__halt_compiler' => true,
        'abstract' => true,
        'and' => true,
        'array' => true,
        'as' => true,
        'break' => true,
        'callable' => true,
        'case' => true,
        'catch' => true,
        'class' => true,
        'clone' => true,
        'const' => true,
        'continue' => true,
        'declare' => true,
        'default' => true,
        'die' => true,
        'do' => true,
        'echo' => true,
        'else' => true,
        'elseif' => true,
        'empty' => true,
        'enddeclare' => true,
        'endfor' => true,
        'endforeach' => true,
        'endif' => true,
        'endswitch' => true,
        'endwhile' => true,
        'enum' => true,
        'eval' => true,
        'exit' => true,
        'extends' => true,
        'final' => true,
        'finally' => true,
        'fn' => true,
        'for' => true,
        'foreach' => true,
        'function' => true,
        'global' => true,
        'goto' => true,
        'if' => true,
        'implements' => true,
        'include' => true,
        'include_once' => true,
        'instanceof' => true,
        'insteadof' => true,
        'interface' => true,
        'isset' => true,
        'list' => true,
        'match' => true,
        'namespace' => true,
        'new' => true,
        'or' => true,
        'parent' => true,
        'print' => true,
        'private' => true,
        'protected' => true,
        'public' => true,
        'readonly' => true,
        'require' => true,
        'require_once' => true,
        'return' => true,
        'self' => true,
        'static' => true,
        'switch' => true,
        'throw' => true,
        'trait' => true,
        'try' => true,
        'unset' => true,
        'use' => true,
        'var' => true,
        'while' => true,
        'xor' => true,
        'yield' => true,
        'from' => true,
        'true' => true,
        'false' => true,
        'null' => true,
    ];

    public static function php(string $code): string
    {
        $tokens = token_get_all($code);
        $output = '';
        $previousSignificant = null;
        $count = count($tokens);

        foreach ($tokens as $index => $token) {
            if (is_string($token)) {
                $output .= self::classForOperator($token) !== null
                    ? '<span class="' . self::classForOperator($token) . '">' . self::escape($token) . '</span>'
                    : self::escape($token);
                if (trim($token) !== '') {
                    $previousSignificant = $token;
                }
                continue;
            }

            [$id, $text] = $token;

            if ($id === T_WHITESPACE || $id === T_INLINE_HTML) {
                $output .= self::escape($text);
                continue;
            }

            $class = self::classify($id, $text, $previousSignificant, $tokens, $index);
            $output .= '<span class="' . $class . '">' . self::escape($text) . '</span>';

            if (trim($text) !== '') {
                $previousSignificant = $text;
            }
        }

        return $output;
    }

    public static function inline(string $code): string
    {
        return '<code>' . self::escape($code) . '</code>';
    }

    /**
     * @param array<int, array{0:int,1:string}|string> $tokens
     */
    private static function classify(int $id, string $text, ?string $previous, array $tokens, int $index): string
    {
        if ($id === T_OPEN_TAG || $id === T_OPEN_TAG_WITH_ECHO || $id === T_CLOSE_TAG) {
            return 'tok-tag';
        }

        if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
            return 'tok-comment';
        }

        if ($id === T_VARIABLE) {
            return 'tok-var';
        }

        if ($id === T_LNUMBER || $id === T_DNUMBER) {
            return 'tok-num';
        }

        if (
            $id === T_CONSTANT_ENCAPSED_STRING
            || $id === T_ENCAPSED_AND_WHITESPACE
            || $id === T_START_HEREDOC
            || $id === T_END_HEREDOC
        ) {
            return 'tok-str';
        }

        if ($id === T_STRING_VARNAME) {
            return 'tok-var';
        }

        if (
            $id === T_NAME_QUALIFIED
            || $id === T_NAME_FULLY_QUALIFIED
            || $id === T_NAME_RELATIVE
            || $id === T_NS_SEPARATOR
        ) {
            return 'tok-type';
        }

        if (
            $id === T_DOUBLE_COLON
            || $id === T_OBJECT_OPERATOR
            || $id === T_NULLSAFE_OBJECT_OPERATOR
        ) {
            return 'tok-op';
        }

        if ($id === T_ATTRIBUTE) {
            return 'tok-attr';
        }

        $keyword = strtolower(ltrim($text, '\\'));
        if (isset(self::KEYWORDS[$keyword])) {
            return 'tok-kw';
        }

        if ($id === T_STRING || $id === T_STRING_CAST) {
            if (self::nextSignificant($tokens, $index) === '(') {
                return 'tok-fn';
            }

            if ($previous === '->' || $previous === '?->' || $previous === '::' || self::nextSignificant($tokens, $index) === '::') {
                return 'tok-fn';
            }

            if (ctype_upper($text[0] ?? '')) {
                return 'tok-type';
            }

            return 'tok-name';
        }

        if (str_starts_with(token_name($id), 'T_')) {
            $name = substr(token_name($id), 2);
            if (str_ends_with($name, 'CAST')) {
                return 'tok-kw';
            }
        }

        return 'tok-plain';
    }

    /**
     * @param array<int, array{0:int,1:string}|string> $tokens
     */
    private static function nextSignificant(array $tokens, int $index): ?string
    {
        $count = count($tokens);
        for ($i = $index + 1; $i < $count; $i++) {
            $token = $tokens[$i];
            if (is_string($token)) {
                if (trim($token) !== '') {
                    return $token;
                }
                continue;
            }

            if ($token[0] === T_WHITESPACE || $token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT) {
                continue;
            }

            return $token[1];
        }

        return null;
    }

    private static function classForOperator(string $token): ?string
    {
        return match ($token) {
            '+', '-', '*', '/', '%', '**', '=', '==', '===', '!=', '!==', '<', '>', '<=', '>=', '<=>', '=>',
            '->', '?->', '::', '&&', '||', '!', '&', '|', '^', '~', '<<', '>>', '+=', '-=', '*=', '/=', '%=',
            '.=', '??', '??=', '?', ':', ';', ',', '.', '\\' => 'tok-op',
            '(', ')', '[', ']', '{', '}' => 'tok-bracket',
            default => null,
        };
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
