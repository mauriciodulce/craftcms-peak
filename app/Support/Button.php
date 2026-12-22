<?php

namespace App\Support;

use CraftCms\Cms\Field\Data\LinkData;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Button helpers: port of statamic-peak-tools `snippets/_button_attributes`, reading
 * a Craft Link field (which holds Peak's label, link type, target, title and aria label).
 */
class Button
{
    /**
     * The link attributes for a button: href per link type, plus target, title and aria label.
     * Email addresses are obfuscated, as Peak does, so the string is returned as HTML.
     */
    public static function attributes(?LinkData $link, string $as = 'a'): HtmlString
    {
        $attributes = [];
        $url = $link?->getUrl() ?? '';

        if ($link && $url !== '') {
            $attributes[] = match ($link->getType()) {
                'email' => 'href="mailto:' . Email::obfuscate(Str::after($url, 'mailto:')) . '"',
                'asset' => 'href="' . e($url) . '" download',
                default => 'href="' . e($url) . '"',
            };
        } elseif ($as !== 'button') {
            $attributes[] = 'href="' . e($url) . '"';
        }

        if (self::opensInNewWindow($link)) {
            $attributes[] = 'rel="noopener" target="_blank"';
        }

        if (filled($link?->title)) {
            $attributes[] = 'title="' . e($link->title) . '"';
        }

        if (filled($link?->ariaLabel)) {
            $attributes[] = 'aria-label="' . e($link->ariaLabel) . '"';
        }

        return new HtmlString(implode(' ', $attributes));
    }

    /**
     * The button label; obfuscated for email links.
     */
    public static function label(?LinkData $link): HtmlString
    {
        $label = (string) $link?->getLabel();

        return new HtmlString($link?->getType() === 'email' ? Email::obfuscate($label) : e($label));
    }

    /**
     * Peak's `target_blank` toggle: the Link field's "open in a new tab" target.
     */
    public static function opensInNewWindow(?LinkData $link): bool
    {
        return $link?->target === '_blank';
    }
}
