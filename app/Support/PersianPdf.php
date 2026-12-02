<?php

namespace App\Support;

use DOMDocument;
use DOMNode;
use DOMXPath;

/**
 * Prepare a rendered Blade view for DomPDF.
 *
 * DomPDF has no bidi or Arabic shaping support, so every Persian text node is
 * converted to presentation forms and reordered before the PDF is generated.
 */
final class PersianPdf
{
    public static function prepare(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);

        $document->loadHTML('<?xml encoding="UTF-8">'.$html);

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new DOMXPath($document);

        foreach ($xpath->query('//body//text()') ?: [] as $node) {
            if (! $node instanceof DOMNode || self::isIgnored($node)) {
                continue;
            }

            $node->nodeValue = self::shapeLines($node->nodeValue ?? '');
        }

        $html = str_replace(
            ['<?xml encoding="UTF-8">', '<?xml encoding="UTF-8"?>'],
            '',
            $document->saveHTML(),
        );

        return preg_replace_callback(
            '/&#(x?)([0-9a-fA-F]+);/',
            function (array $matches): string {
                $character = mb_chr(
                    $matches[1] === 'x' ? hexdec($matches[2]) : (int) $matches[2],
                    'UTF-8',
                );

                return $character === false ? $matches[0] : $character;
            },
            $html,
        ) ?? $html;
    }

    private static function isIgnored(DOMNode $node): bool
    {
        $parent = $node->parentNode;

        return $parent !== null && in_array(strtolower($parent->nodeName), ['script', 'style'], true);
    }

    private static function shapeLines(string $text): string
    {
        // HTML collapses source whitespace, so flatten it before shaping the
        // node as one phrase instead of reordering each source line separately.
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return PersianText::shape($text);
    }
}
