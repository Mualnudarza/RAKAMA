<?php

declare(strict_types=1);

namespace App\Livewire\Public;

use App\Livewire\Forms\ContactFormObject;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Services\AnalyticsService;
use App\Services\SiteSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;
use Throwable;

final class ContactForm extends Component
{
    public ContactFormObject $form;

    public bool $submitted = false;

    public bool $rateLimited = false;

    public function submit(AnalyticsService $analytics, SiteSettingsService $settings): void
    {
        $this->submitted = false;
        $this->rateLimited = false;

        // Honeypot check: silently pretend success for automated bots.
        if (trim($this->form->website) !== '') {
            Log::notice('Contact form honeypot triggered.', [
                'ip_hash' => $analytics->ipHash(request()),
            ]);

            $this->form->reset();
            $this->submitted = true;

            return;
        }

        $ipHash = $analytics->ipHash(request());
        $throttleKey = 'contact-form:'.$ipHash;

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $this->rateLimited = true;

            return;
        }

        $this->form->validate();

        RateLimiter::hit($throttleKey, 600);

        $payload = $this->form->sanitizedPayload();

        $contactMessage = ContactMessage::query()->create([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'subject' => $payload['subject'],
            'message' => $payload['message'],
            'ip_hash' => $ipHash,
            'status' => ContactMessage::STATUS_UNREAD,
        ]);

        $recipient = $settings->get('contact_email', (string) config('mail.from.address', 'info@rakama.local'));

        try {
            if ($recipient !== '' && filter_var($recipient, FILTER_VALIDATE_EMAIL) !== false) {
                Mail::to($recipient)->send(new ContactMessageReceived($contactMessage));
            }
        } catch (Throwable $exception) {
            Log::warning('Contact notification mail could not be delivered.', [
                'contact_message_id' => $contactMessage->getKey(),
                'error' => $exception->getMessage(),
            ]);
        }

        $this->form->reset();
        $this->submitted = true;
    }

    public function render(): View
    {
        return view('livewire.public.contact-form');
    }
}
