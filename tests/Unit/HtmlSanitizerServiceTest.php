<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\HtmlSanitizerService;
use PHPUnit\Framework\TestCase;

final class HtmlSanitizerServiceTest extends TestCase
{
    private HtmlSanitizerService $sanitizer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sanitizer = new HtmlSanitizerService;
    }

    public function test_returns_empty_string_for_null_or_whitespace(): void
    {
        $this->assertSame('', $this->sanitizer->clean(null));
        $this->assertSame('', $this->sanitizer->clean(''));
        $this->assertSame('', $this->sanitizer->clean("   \n\t  "));
    }

    public function test_removes_dangerous_tags_and_their_subtrees(): void
    {
        $dirty = '<p>Aman</p>'
            .'<script>alert("xss")</script>'
            .'<iframe src="https://evil.example/embed"></iframe>'
            .'<svg onload="alert(1)"><circle cx="50" cy="50" r="40"/></svg>'
            .'<style>body{display:none}</style>'
            .'<object data="evil.swf"></object>'
            .'<embed src="evil.swf"></embed>'
            .'<form action="/steal"><input name="pw"><button>Kirim</button></form>'
            .'<p>Selesai</p>';

        $clean = $this->sanitizer->clean($dirty);

        $this->assertStringContainsString('<p>Aman</p>', $clean);
        $this->assertStringContainsString('<p>Selesai</p>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('alert("xss")', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringNotContainsString('<svg', $clean);
        $this->assertStringNotContainsString('<style', $clean);
        $this->assertStringNotContainsString('<object', $clean);
        $this->assertStringNotContainsString('<embed', $clean);
        $this->assertStringNotContainsString('<form', $clean);
        $this->assertStringNotContainsString('<input', $clean);
        $this->assertStringNotContainsString('<button', $clean);
    }

    public function test_removes_inline_event_handlers(): void
    {
        $dirty = '<p onclick="alert(1)" onmouseover="evil()">Teks</p>'
            .'<img src="/images/sample.jpg" onerror="alert(2)" onload="evil()" alt="Sampel">'
            .'<a href="https://rakama.test" onfocus="alert(3)">Tautan</a>';

        $clean = $this->sanitizer->clean($dirty);

        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('onmouseover', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('onload', $clean);
        $this->assertStringNotContainsString('onfocus', $clean);
        $this->assertStringContainsString('<p>Teks</p>', $clean);
        $this->assertStringContainsString('src="/images/sample.jpg"', $clean);
        $this->assertStringContainsString('alt="Sampel"', $clean);
        $this->assertStringContainsString('href="https://rakama.test"', $clean);
    }

    public function test_removes_javascript_vbscript_data_and_protocol_relative_urls(): void
    {
        $dirty = '<a href="javascript:alert(1)">JS</a>'
            .'<a href="  JaVaScRiPt:alert(2)">Mixed</a>'
            .'<a href="vbscript:msgbox(1)">VBS</a>'
            .'<a href="data:text/html,<script>alert(1)</script>">DataLink</a>'
            .'<a href="//evil.example/path">ProtoRel</a>'
            .'<img src="data:image/svg+xml;base64,PHN2Zz4=" alt="bad">'
            .'<img src="javascript:alert(1)" alt="badjs">'
            .'<a href="https://example.org/info">ValidHTTPS</a>'
            .'<a href="mailto:info@rakama.local">Email</a>'
            .'<a href="tel:+62341000000">Tel</a>'
            .'<a href="/hubungi-kami">Internal</a>';

        $clean = $this->sanitizer->clean($dirty);

        $this->assertStringNotContainsString('javascript:', strtolower($clean));
        $this->assertStringNotContainsString('vbscript:', strtolower($clean));
        $this->assertStringNotContainsString('data:', strtolower($clean));
        $this->assertStringNotContainsString('//evil.example', $clean);
        $this->assertStringContainsString('href="https://example.org/info"', $clean);
        $this->assertStringContainsString('href="mailto:info@rakama.local"', $clean);
        $this->assertStringContainsString('href="tel:+62341000000"', $clean);
        $this->assertStringContainsString('href="/hubungi-kami"', $clean);
    }

    public function test_preserves_allowed_semantic_and_table_tags(): void
    {
        $html = '<h2>Judul Bagian</h2>'
            .'<p>Paragraf dengan <strong>tebal</strong> dan <em>miring</em>.</p>'
            .'<ul><li>Satu</li><li>Dua</li></ul>'
            .'<ol><li>Pertama</li></ol>'
            .'<blockquote>Kutipan resmi</blockquote>'
            .'<table><thead><tr><th scope="col">Kolom</th></tr></thead>'
            .'<tbody><tr><td colspan="1" rowspan="1">Nilai</td></tr></tbody></table>';

        $clean = $this->sanitizer->clean($html);

        $this->assertStringContainsString('<h2>Judul Bagian</h2>', $clean);
        $this->assertStringContainsString('<strong>tebal</strong>', $clean);
        $this->assertStringContainsString('<em>miring</em>', $clean);
        $this->assertStringContainsString('<ul><li>Satu</li><li>Dua</li></ul>', $clean);
        $this->assertStringContainsString('<ol><li>Pertama</li></ol>', $clean);
        $this->assertStringContainsString('<blockquote>Kutipan resmi</blockquote>', $clean);
        $this->assertStringContainsString('<table>', $clean);
        $this->assertStringContainsString('<thead>', $clean);
        $this->assertStringContainsString('<tbody>', $clean);
        $this->assertStringContainsString('<th scope="col">Kolom</th>', $clean);
        $this->assertStringContainsString('<td colspan="1" rowspan="1">Nilai</td>', $clean);
    }

    public function test_enforces_noopener_noreferrer_on_target_blank_links(): void
    {
        $dirty = '<a href="https://example.org" target="_blank">Eksternal</a>'
            .'<a href="https://example.org/two" target="_blank" rel="opener">Dua</a>'
            .'<a href="https://example.org/bad" target="evilframe">Tiga</a>';

        $clean = $this->sanitizer->clean($dirty);

        $this->assertStringContainsString('href="https://example.org" target="_blank" rel="noopener noreferrer"', $clean);
        $this->assertStringContainsString('href="https://example.org/two" target="_blank" rel="noopener noreferrer"', $clean);
        $this->assertStringNotContainsString('target="evilframe"', $clean);
        $this->assertStringNotContainsString('rel="opener"', $clean);
    }

    public function test_strips_disallowed_attributes_and_comments(): void
    {
        $dirty = '<!-- komentar rahasia --><div class="hack" style="color:red"><span id="x">Isi</span></div>';

        $clean = $this->sanitizer->clean($dirty);

        $this->assertSame('Isi', $clean);
        $this->assertStringNotContainsString('komentar', $clean);
        $this->assertStringNotContainsString('style=', $clean);
        $this->assertStringNotContainsString('class=', $clean);
        $this->assertStringNotContainsString('<div', $clean);
        $this->assertStringNotContainsString('<span', $clean);
    }

    public function test_unclosed_embed_tag_fails_closed_without_leaving_dangerous_markup(): void
    {
        $dirty = '<p>Awal</p><embed src="evil.swf"><script>alert(1)</script><p>Akhir</p>';

        $clean = $this->sanitizer->clean($dirty);

        $this->assertStringContainsString('<p>Awal</p>', $clean);
        $this->assertStringNotContainsString('<embed', $clean);
        $this->assertStringNotContainsString('<script', $clean);
    }
}
