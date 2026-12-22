<?php

namespace App\Support;

/**
 * Fluid grid helpers (Peak's `size` switch, extracted as dulce-site's `span_class`).
 */
class Fluid
{
    /**
     * The span class for a `size` field value (md / lg / xl). Falls back to `span-md`, as Peak does.
     */
    public static function span(mixed $size): string
    {
        return match ((string) $size) {
            'lg' => 'span-lg',
            'xl' => 'span-xl',
            default => 'span-md',
        };
    }
}
