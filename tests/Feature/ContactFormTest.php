<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Public\ContactForm;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Services\SiteSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

final class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        app(SiteSettingsService::class)->set('contact_email', 'inbox@rakama.local', 'inbox@rakama.local', 'contact', 'email');
    }

    public function test_validation_fails_for_empty_and_invalid_input(): void
    {
        Livewire::test(ContactForm::class)
            ->set('form.name', '')
            ->set('form.email', 'bukan-email')
            ->set('form.subject', 'Hi')
            ->set('form.message', 'Pendek')
            ->call('submit')
            ->assertHasErrors([
                'form.name',
                'form.email',
                'form.subject',
                'form.message',
            ]);

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_valid_submission_saves_unread_message_with_ip_hash_and_sends_mail(): void
    {
        Livewire::test(ContactForm::class)
            ->set('form.name', 'Budi Santoso')
            ->set('form.email', 'BUDI@EXAMPLE.COM')
            ->set('form.subject', 'Permintaan Informasi Kemitraan')
            ->set('form.message', 'Halo tim RAKAMA, kami ingin mendiskusikan peluang kerja sama strategis.')
            ->set('form.website', '')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true)
            ->assertSet('rateLimited', false);

        $this->assertDatabaseCount('contact_messages', 1);
        $message = ContactMessage::query()->firstOrFail();

        $this->assertSame('Budi Santoso', $message->name);
        $this->assertSame('budi@example.com', $message->email);
        $this->assertSame(ContactMessage::STATUS_UNREAD, $message->status);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', (string) $message->ip_hash);
        $this->assertStringNotContainsString('127.0.0.1', (string) $message->ip_hash);

        Mail::assertSent(ContactMessageReceived::class, static function (ContactMessageReceived $mail): bool {
            return $mail->hasTo('inbox@rakama.local');
        });
    }

    public function test_honeypot_submission_is_silently_dropped(): void
    {
        Livewire::test(ContactForm::class)
            ->set('form.name', 'Spam Bot')
            ->set('form.email', 'bot@spam.example')
            ->set('form.subject', 'Penawaran Otomatis')
            ->set('form.message', 'Ini adalah pesan spam otomatis dari bot yang mengisi honeypot.')
            ->set('form.website', 'https://spam-bot.example')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_rate_limiter_blocks_after_five_submissions(): void
    {
        RateLimiter::clear('contact-form:'.app('App\Services\AnalyticsService')->ipHash(request()));

        for ($i = 1; $i <= 5; $i++) {
            Livewire::test(ContactForm::class)
                ->set('form.name', 'Pengirim '.$i)
                ->set('form.email', "pengirim{$i}@example.com")
                ->set('form.subject', 'Pesan Ke '.$i)
                ->set('form.message', 'Isi pesan valid yang dikirim ke sistem kontak nomor '.$i.'.')
                ->set('form.website', '')
                ->call('submit')
                ->assertHasNoErrors()
                ->assertSet('submitted', true)
                ->assertSet('rateLimited', false);
        }

        // 6th submission must be rejected by rate limiter
        Livewire::test(ContactForm::class)
            ->set('form.name', 'Pengirim 6')
            ->set('form.email', 'pengirim6@example.com')
            ->set('form.subject', 'Pesan Ke 6')
            ->set('form.message', 'Isi pesan keenam yang seharusnya ditolak oleh rate limiter.')
            ->set('form.website', '')
            ->call('submit')
            ->assertSet('submitted', false)
            ->assertSet('rateLimited', true);

        $this->assertDatabaseCount('contact_messages', 5);
        Mail::assertSentCount(5);
    }

    public function test_contact_page_renders_dynamic_channels_without_legacy_placeholders_or_dead_links(): void
    {
        $settings = app(SiteSettingsService::class);
        $settings->set('brand_name', 'RAKAMA', 'RAKAMA', 'brand', 'text');
        $settings->set('contact_phone', '(+62) 812-3456-7890', '(+62) 812-3456-7890', 'contact', 'text');
        $settings->set('contact_whatsapp', '6281234567890', '6281234567890', 'contact', 'text');
        $settings->set('contact_address', 'Jl. Nusantara Raya No. 10, Malang', 'Jl. Nusantara Raya No. 10, Malang', 'contact', 'textarea');
        $settings->set('social_instagram', 'https://instagram.com/rakama.official', 'https://instagram.com/rakama.official', 'social', 'url');
        $settings->set('map_embed_url', '', '', 'map', 'embed');

        $response = $this->get('/hubungi-kami');

        $response->assertOk()
            ->assertDontSee('contact@site.com')
            ->assertDontSee('+96 325')
            ->assertDontSee('href="#"', false)
            ->assertSee('inbox@rakama.local')
            ->assertSee('tel:+6281234567890', false)
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('Hubungi via WhatsApp')
            ->assertSee('Estimasi respon')
            ->assertSee('/images/contact/location-map.svg', false)
            ->assertSee('Buka di Peta');
    }

    public function test_contact_page_renders_https_map_iframe_when_configured(): void
    {
        $embedUrl = 'https://www.openstreetmap.org/export/embed.html?bbox=112.60,-7.96,112.63,-7.94';
        app(SiteSettingsService::class)->set('map_embed_url', $embedUrl, $embedUrl, 'map', 'embed');

        $response = $this->get('/hubungi-kami');

        $response->assertOk()
            ->assertSee('<iframe', false)
            ->assertSee($embedUrl, false);
    }
}
