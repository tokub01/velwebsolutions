<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;

/**
 * Contact form, validated on the server instead of the former EmailJS + reCAPTCHA setup in the browser.
 *
 * Spam protection needs no third party and no cookie: a honeypot field that people never see, and an encrypted
 * timestamp from the moment the page was rendered, or, on cached pages, from the moment the visitor started on the
 * form – bots that post faster than a person can type fail. The route additionally limits how often one IP address
 * may send.
 *
 * Tests: php vendor/bin/pest tests/Feature/ContactTest.php
 */
class ContactFormRequest extends FormRequest
{
    public const MINIMUM_SECONDS = 3;

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['prohibited'],
            'started_at' => ['required', 'string', $this->filledSlowEnough(...)],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Bitte geben Sie einen Betreff an.',
            'name.required' => 'Bitte geben Sie Ihren Namen an.',
            'email.required' => 'Bitte geben Sie Ihre E-Mail-Adresse an.',
            'email.email' => 'Bitte prüfen Sie Ihre E-Mail-Adresse.',
            'message.required' => 'Bitte beschreiben Sie Ihr Anliegen.',
            'max' => 'Bitte höchstens :max Zeichen.',
            'website.prohibited' => 'Die Spam-Prüfung ist fehlgeschlagen. Bitte laden Sie die Seite neu.',
            'started_at.required' => 'Die Spam-Prüfung ist fehlgeschlagen. Bitte laden Sie die Seite neu.',
        ];
    }

    private function filledSlowEnough(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $startedAt = (int) Crypt::decryptString((string) $value);
        } catch (DecryptException) {
            $fail('Die Spam-Prüfung ist fehlgeschlagen. Bitte laden Sie die Seite neu.');

            return;
        }

        if (now()->timestamp - $startedAt < self::MINIMUM_SECONDS) {
            $fail('Die Spam-Prüfung ist fehlgeschlagen. Bitte versuchen Sie es in ein paar Sekunden erneut.');
        }
    }
}
