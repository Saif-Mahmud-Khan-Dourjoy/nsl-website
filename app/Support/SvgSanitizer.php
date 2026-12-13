<?php

namespace App\Support;

use enshrined\svgSanitize\Sanitizer;

/**
 * Strips scripts, event handlers, foreign objects and remote references from SVG.
 * Returns null when the input is not an SVG document it can process safely.
 */
class SvgSanitizer
{
    public static function clean(string $svg): ?string
    {
        if (! str_contains($svg, '<svg')) {
            return null;
        }

        $sanitizer = new Sanitizer;
        $sanitizer->removeRemoteReferences(true);
        $clean = $sanitizer->sanitize($svg);

        return is_string($clean) && str_contains($clean, '<svg') ? $clean : null;
    }
}
