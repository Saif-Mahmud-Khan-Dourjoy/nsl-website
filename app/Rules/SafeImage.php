<?php

namespace App\Rules;

use App\Support\ImageStore;
use App\Support\SvgSanitizer;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * Checks that an upload is really what it claims to be:
 * raster files must decode as JPEG/PNG/WebP, SVG files must survive sanitising.
 */
class SafeImage implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            return;
        }

        if (ImageStore::isSvg($value->getRealPath(), $value->getClientOriginalName())) {
            if (SvgSanitizer::clean((string) file_get_contents($value->getRealPath())) === null) {
                $fail('The :attribute is not a valid SVG file.');
            }

            return;
        }

        $info = @getimagesize($value->getRealPath());
        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            $fail('The :attribute must be a JPG, PNG or WebP image.');
        }
    }
}
