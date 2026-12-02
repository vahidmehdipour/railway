<?php

namespace App\Support;

/**
 * Shape Persian text and reorder it for renderers without bidi support.
 *
 * Browsers apply the Unicode bidi algorithm and OpenType shaping themselves.
 * DomPDF does neither, so Persian text ends up with disconnected letters and
 * a reversed word order. This class converts text to Arabic presentation
 * forms and returns it in visual (left-to-right drawing) order.
 */
final class PersianText
{
    private const ZWNJ = "\u{200C}";

    /**
     * Shape and reorder a single line of text.
     */
    public static function shape(string $text): string
    {
        if (! preg_match('/[\x{0600}-\x{06FF}\x{FB50}-\x{FEFF}]/u', $text)) {
            return $text;
        }

        $text = str_replace(
            ["\u{064A}", "\u{0643}", "\u{0640}"],
            ["\u{06CC}", "\u{06A9}", ''],
            $text,
        );

        $text = preg_replace(
            '/[\x{0610}-\x{061A}\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}]/u',
            '',
            $text,
        );

        $characters = mb_str_split($text, 1, 'UTF-8');

        return self::reorder(self::shapeCharacters($characters));
    }

    /**
     * Shape the given characters into their contextual presentation forms.
     *
     * @param  list<string>  $characters
     */
    private static function shapeCharacters(array $characters): string
    {
        $result = '';
        $count = count($characters);

        for ($index = 0; $index < $count; $index++) {
            $character = $characters[$index];

            if ($character === self::ZWNJ) {
                continue;
            }

            if (! isset(PersianGlyphs::FORMS[$character])) {
                $result .= $character;

                continue;
            }

            $previous = self::neighbour($characters, $index - 1);
            $next = self::neighbour($characters, $index + 1);
            $previousJoins = $previous !== null && self::joinsForward($previous);
            $nextJoins = $next !== null && self::joinsBackward($next);

            $ligature = $next !== null ? PersianGlyphs::LIGATURES[$character.$next] ?? null : null;

            if ($ligature !== null) {
                $result .= $ligature[$previousJoins ? 'final' : 'isolated'];
                $index++;

                continue;
            }

            $forms = PersianGlyphs::FORMS[$character];

            $form = match (true) {
                $previousJoins && $nextJoins && isset($forms['medial']) => 'medial',
                $previousJoins && isset($forms['final']) => 'final',
                $nextJoins && isset($forms['initial']) => 'initial',
                isset($forms['isolated']) => 'isolated',
                default => null,
            };

            $result .= $form !== null ? $forms[$form] : $character;
        }

        return $result;
    }

    /**
     * Find the nearest joining neighbour, stopping at separators.
     *
     * @param  list<string>  $characters
     */
    private static function neighbour(array $characters, int $index): ?string
    {
        if ($index < 0 || $index >= count($characters)) {
            return null;
        }

        $character = $characters[$index];

        if ($character === self::ZWNJ) {
            return null;
        }

        return isset(PersianGlyphs::FORMS[$character]) ? $character : null;
    }

    private static function joinsForward(string $character): bool
    {
        return isset(PersianGlyphs::FORMS[$character]['initial']);
    }

    private static function joinsBackward(string $character): bool
    {
        return isset(PersianGlyphs::FORMS[$character]['final']);
    }

    /**
     * Reorder shaped text into visual order for a left-to-right renderer.
     */
    private static function reorder(string $text): string
    {
        $characters = mb_str_split($text, 1, 'UTF-8');
        $runs = [];
        $pending = '';

        foreach ($characters as $character) {
            $direction = self::direction($character);

            if ($direction === null) {
                $pending .= $character;

                continue;
            }

            if ($pending !== '') {
                if ($direction === 'ltr' && preg_match('/^(.*?)([+\-−])$/u', $pending, $sign)) {
                    if ($sign[1] !== '') {
                        if ($runs === []) {
                            $runs[] = ['rtl' => false, 'text' => $sign[1]];
                        } else {
                            $runs[array_key_last($runs)]['text'] .= $sign[1];
                        }
                    }

                    $runs[] = ['rtl' => false, 'text' => $sign[2]];
                } elseif ($runs === []) {
                    $runs[] = ['rtl' => $direction === 'rtl', 'text' => $pending];
                } elseif ($runs[array_key_last($runs)]['rtl']) {
                    $runs[array_key_last($runs)]['text'] .= $pending;
                } elseif ($direction === 'rtl') {
                    $runs[] = ['rtl' => true, 'text' => $pending];
                } else {
                    $runs[array_key_last($runs)]['text'] .= $pending;
                }

                $pending = '';
            }

            $last = array_key_last($runs);

            if ($last !== null && $runs[$last]['rtl'] === ($direction === 'rtl')) {
                $runs[$last]['text'] .= $character;
            } else {
                $runs[] = ['rtl' => $direction === 'rtl', 'text' => $character];
            }
        }

        if ($pending !== '') {
            if ($runs === []) {
                return $pending;
            }

            $runs[array_key_last($runs)]['text'] .= $pending;
        }

        $visual = '';

        for ($index = count($runs) - 1; $index >= 0; $index--) {
            $run = $runs[$index];

            $visual .= $run['rtl']
                ? implode('', array_reverse(mb_str_split($run['text'], 1, 'UTF-8')))
                : $run['text'];
        }

        return $visual;
    }

    /**
     * Classify a single character as RTL, LTR or neutral.
     */
    private static function direction(string $character): ?string
    {
        if (preg_match('/[\x{0660}-\x{0669}\x{06F0}-\x{06F9}\p{Latin}]/u', $character)) {
            return 'ltr';
        }

        if (preg_match('/[\x{0600}-\x{06FF}\x{FB50}-\x{FEFF}]/u', $character)) {
            return 'rtl';
        }

        return null;
    }
}
