<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Table helpers. Peak's table fieldtype stores rows of cells; in Craft the table is
 * written in a CKEditor field, so its HTML is read back into the same shape.
 */
class Table
{
    /**
     * The rows of the first table in the HTML, each a list of cell inner HTML.
     *
     * @return list<list<string>>
     */
    public static function rows(?string $html): array
    {
        if (blank($html)) {
            return [];
        }

        $document = new DOMDocument();
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8"?><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $xpath = new DOMXPath($document);
        $table = $xpath->query('//table')->item(0);

        if (! $table) {
            return [];
        }

        $rows = [];

        foreach ($xpath->query('.//tr', $table) as $row) {
            $cells = [];

            foreach ($row->childNodes as $cell) {
                if ($cell instanceof DOMElement && in_array($cell->nodeName, ['td', 'th'], true)) {
                    $cells[] = self::innerHtml($cell);
                }
            }

            $rows[] = $cells;
        }

        return $rows;
    }

    private static function innerHtml(DOMElement $element): string
    {
        $html = '';

        foreach ($element->childNodes as $child) {
            $html .= $element->ownerDocument->saveHTML($child);
        }

        return trim($html);
    }
}
