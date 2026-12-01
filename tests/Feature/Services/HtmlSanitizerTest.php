<?php

namespace Tests\Feature\Services;

use App\Services\HtmlSanitizer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function cases(): array
    {
        return [
            'keeps page formatting' => ['<h2>Title</h2><p>Text <b>bold</b></p><ul><li>One</li></ul>', '<h2>Title</h2><p>Text <b>bold</b></p><ul><li>One</li></ul>'],
            'keeps safe links' => ['<a href="contact.php">c</a><a href="mailto:a@b.in">m</a><a href="https://x.in">h</a>', '<a href="contact.php">c</a><a href="mailto:a@b.in">m</a><a href="https://x.in">h</a>'],
            'drops scripts with their content' => ['<p>a</p><script>alert(1)</script><style>p{}</style>', '<p>a</p>'],
            'drops event handlers and styles' => ['<p onclick="x()" style="color:red" class="c">a</p>', '<p>a</p>'],
            'drops javascript links even when disguised' => ['<a href=" jAvA&#115;cript:alert(1)">x</a>', '<a>x</a>'],
            'unwraps unknown tags but keeps their text' => ['<div><span>keep</span></div><img src=x onerror=alert(1)>', 'keep'],
            'keeps unicode' => ['<p>₹1,50,000 – ünïcode</p>', '<p>₹1,50,000 – ünïcode</p>'],
        ];
    }

    #[DataProvider('cases')]
    public function test_cleans_page_html(string $input, string $expected): void
    {
        $this->assertSame($expected, (new HtmlSanitizer)->clean($input));
    }
}
