<?php

namespace Tests\Unit;

use App\Support\VideoEmbed;
use PHPUnit\Framework\TestCase;

class VideoEmbedTest extends TestCase
{
    public function test_youtube_and_vimeo_urls_become_embeds(): void
    {
        $this->assertSame('https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ?autoplay=1&rel=0', VideoEmbed::url('https://www.youtube.com/watch?v=aqz-KE-bpKQ'));
        $this->assertSame('https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ?autoplay=1&rel=0', VideoEmbed::url('https://youtu.be/aqz-KE-bpKQ'));
        $this->assertSame('https://player.vimeo.com/video/76979871?autoplay=1&dnt=1', VideoEmbed::url('https://vimeo.com/76979871'));
    }

    public function test_other_urls_are_rejected(): void
    {
        $this->assertNull(VideoEmbed::url('https://evil.example.com/video.mp4'));
        $this->assertNull(VideoEmbed::url('javascript:alert(1)'));
        $this->assertNull(VideoEmbed::url(null));
    }
}
