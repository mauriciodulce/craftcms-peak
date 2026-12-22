<?php

namespace App\Listeners;

use App\Support\Favicons;
use CraftCms\Cms\Element\Events\ElementSaved;
use CraftCms\Cms\Entry\Elements\Entry;

/**
 * Regenerates the favicons whenever the `browserAppearance` single is saved (ported from Peak tools).
 */
class GenerateFavicons
{
    public function handle(ElementSaved $event): void
    {
        $element = $event->element;

        if (
            ! $element instanceof Entry
            || $element->getSection()?->handle !== 'browserAppearance'
            || $element->getIsDraft()
            || $element->getIsRevision()
        ) {
            return;
        }

        dispatch(fn () => Favicons::generate())->afterResponse();
    }
}
