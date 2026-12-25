<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\AnalyticsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class AnalyticsServiceTest extends TestCase
{
    private AnalyticsService $analytics;

    protected function setUp(): void
    {
        parent::setUp();
        $this->analytics = new AnalyticsService;
        config(['app.key' => 'base64:dGVzdC1rZXktZm9yLWFuYWx5dGljcy11bml0LXRlc3Rz']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[DataProvider('botUserAgentProvider')]
    public function test_detects_bot_and_empty_user_agents(?string $userAgent): void
    {
        $this->assertTrue($this->analytics->isBot($userAgent));
    }

    /**
     * @return array<string, array{0: ?string}>
     */
    public static function botUserAgentProvider(): array
    {
        return [
            'googlebot' => ['Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'],
            'bingbot' => ['Mozilla/5.0 (compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm)'],
            'curl' => ['curl/8.5.0'],
            'python-requests' => ['python-requests/2.31.0'],
            'wget' => ['Wget/1.21.4'],
            'headless-chrome' => ['Mozilla/5.0 HeadlessChrome/124.0.0.0 Safari/537.36'],
            'lighthouse' => ['Mozilla/5.0 Chrome-Lighthouse'],
            'null-ua' => [null],
            'empty-ua' => [''],
            'whitespace-ua' => ['   '],
        ];
    }

    #[DataProvider('browserUserAgentProvider')]
    public function test_allows_normal_browser_user_agents(string $userAgent): void
    {
        $this->assertFalse($this->analytics->isBot($userAgent));
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function browserUserAgentProvider(): array
    {
        return [
            'chrome-windows' => ['Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36'],
            'firefox-linux' => ['Mozilla/5.0 (X11; Linux x86_64; rv:127.0) Gecko/20100101 Firefox/127.0'],
            'safari-macos' => ['Mozilla/5.0 (Macintosh; Intel Mac OS X 14_5) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15'],
        ];
    }

    public function test_visitor_hash_is_daily_rotating_sha256_without_raw_ip(): void
    {
        $ip = '203.0.113.42';
        $ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/126.0.0.0 Safari/537.36';

        $request = Request::create('/profil', 'GET', [], [], [], [
            'REMOTE_ADDR' => $ip,
            'HTTP_USER_AGENT' => $ua,
        ]);

        Carbon::setTestNow(Carbon::create(2026, 6, 15, 10, 0, 0, 'Asia/Jakarta'));
        $hashDayOneA = $this->analytics->visitorHash($request);
        $hashDayOneB = $this->analytics->visitorHash($request);

        Carbon::setTestNow(Carbon::create(2026, 6, 16, 10, 0, 0, 'Asia/Jakarta'));
        $hashDayTwo = $this->analytics->visitorHash($request);

        $requestOtherUa = Request::create('/profil', 'GET', [], [], [], [
            'REMOTE_ADDR' => $ip,
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (X11; Linux x86_64) Firefox/127.0',
        ]);
        $hashOtherUa = $this->analytics->visitorHash($requestOtherUa);

        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $hashDayOneA);
        $this->assertSame($hashDayOneA, $hashDayOneB);
        $this->assertNotSame($hashDayOneA, $hashDayTwo);
        $this->assertNotSame($hashDayTwo, $hashOtherUa);
        $this->assertStringNotContainsString($ip, $hashDayOneA);
        $this->assertStringNotContainsString($ip, $hashDayTwo);
    }

    public function test_ip_hash_is_sha256_and_does_not_contain_raw_ip(): void
    {
        $ip = '198.51.100.77';
        $request = Request::create('/hubungi-kami', 'POST', [], [], [], [
            'REMOTE_ADDR' => $ip,
        ]);

        Carbon::setTestNow(Carbon::create(2026, 6, 15, 12, 0, 0, 'Asia/Jakarta'));
        $dayOne = $this->analytics->ipHash($request);

        Carbon::setTestNow(Carbon::create(2026, 6, 16, 12, 0, 0, 'Asia/Jakarta'));
        $dayTwo = $this->analytics->ipHash($request);

        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $dayOne);
        $this->assertNotSame($dayOne, $dayTwo);
        $this->assertStringNotContainsString($ip, $dayOne);
    }
}
