<?php

namespace App\Support;

/**
 * Turns a YouTube or Vimeo page URL into a privacy-friendly embed URL.
 * Returns null for anything else, so only those two hosts are ever embedded.
 */
class VideoEmbed
{
    public static function url(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $patterns = [
            '~^https?://(?:www\.|m\.)?youtube\.com/watch\?(?:.*&)?v=([\w-]{11})~i' => 'https://www.youtube-nocookie.com/embed/%s?autoplay=1&rel=0',
            '~^https?://(?:www\.)?youtube\.com/(?:embed|shorts|live)/([\w-]{11})~i' => 'https://www.youtube-nocookie.com/embed/%s?autoplay=1&rel=0',
            '~^https?://youtu\.be/([\w-]{11})~i' => 'https://www.youtube-nocookie.com/embed/%s?autoplay=1&rel=0',
            '~^https?://(?:www\.)?vimeo\.com/(\d+)~i' => 'https://player.vimeo.com/video/%s?autoplay=1&dnt=1',
            '~^https?://player\.vimeo\.com/video/(\d+)~i' => 'https://player.vimeo.com/video/%s?autoplay=1&dnt=1',
        ];

        foreach ($patterns as $pattern => $embed) {
            if (preg_match($pattern, trim($url), $m)) {
                return sprintf($embed, $m[1]);
            }
        }

        return null;
    }
}
