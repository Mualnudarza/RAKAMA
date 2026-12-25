<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

final class ContactFormObject extends Form
{
    #[Validate('required|string|min:2|max:120')]
    public string $name = '';

    #[Validate('required|email|max:191')]
    public string $email = '';

    #[Validate('required|string|min:3|max:180')]
    public string $subject = '';

    #[Validate('required|string|min:10|max:4000')]
    public string $message = '';

    // Hidden honeypot field to deter automated bots.
    public string $website = '';

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'name' => __('site.contact.name'),
            'email' => __('site.contact.email'),
            'subject' => __('site.contact.subject'),
            'message' => __('site.contact.message'),
        ];
    }

    public function sanitizedPayload(): array
    {
        return [
            'name' => trim(strip_tags($this->name)),
            'email' => strtolower(trim($this->email)),
            'subject' => trim(strip_tags($this->subject)),
            'message' => trim(strip_tags($this->message)),
        ];
    }
}
