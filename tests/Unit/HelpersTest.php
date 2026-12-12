<?php

namespace Tests\Unit;

use App\Support\Helpers;
use PHPUnit\Framework\TestCase;

class HelpersTest extends TestCase
{
    public function test_ekstrak_youtube_id_supports_standard_short_embed_and_rejects_invalid(): void
    {
        $this->assertSame('dQw4w9WgXcQ', Helpers::ekstrakYoutubeId('https://www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', Helpers::ekstrakYoutubeId('https://youtu.be/dQw4w9WgXcQ?t=10'));
        $this->assertSame('dQw4w9WgXcQ', Helpers::ekstrakYoutubeId('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', Helpers::ekstrakYoutubeId('dQw4w9WgXcQ'));
        $this->assertNull(Helpers::ekstrakYoutubeId('https://evil.invalid/watch?v=dQw4w9WgXcQ'));
        $this->assertNull(Helpers::ekstrakYoutubeId('bukan-url'));
    }

    public function test_escape_like_escapes_sql_wildcards(): void
    {
        $this->assertSame('100\\%\\_\\\\', Helpers::escapeLike('100%_\\'));
    }

    public function test_sanitize_sort_uses_whitelist(): void
    {
        $hasil = Helpers::sanitizeSort('DROP TABLE users;', 'INVALID', ['id', 'nama'], 'id', 'desc');
        $this->assertSame(['column' => 'id', 'direction' => 'desc'], $hasil);

        $valid = Helpers::sanitizeSort('nama', 'ASC', ['id', 'nama']);
        $this->assertSame(['column' => 'nama', 'direction' => 'asc'], $valid);
    }
}
