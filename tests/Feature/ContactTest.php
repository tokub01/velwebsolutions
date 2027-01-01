<?php

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

/*
 * Contact form on our own server: valid messages reach the mailbox with the visitor as reply-to; the honeypot,
 * a too-fast submission and a forged timestamp are refused without sending anything.
 */

function contactForm(array $overrides = []): array
{
    return array_merge([
        'title' => 'Neue Website',
        'name' => 'Erika Muster',
        'email' => 'erika@example.tld',
        'message' => 'Wir brauchen eine neue Website.',
        'website' => '',
        'started_at' => Crypt::encryptString((string) now()->subMinute()->timestamp),
    ], $overrides);
}

beforeEach(function () {
    Mail::fake();
    config(['mail.contact_address' => 'info@example.tld']);
});

it('renders the form with a fresh encrypted timestamp and a honeypot', function () {
    $this->freezeTime();
    $html = $this->get('/kontakt')->assertOk()->getContent();

    expect($html)->toContain('x-ref="startedAt"')->toContain('x-model="form.website"');
    preg_match('/x-ref="startedAt" value="([^"]+)"/', $html, $match);
    expect((int) Crypt::decryptString(html_entity_decode($match[1])))->toBe(now()->timestamp);
});

it('mails the message to our mailbox with the visitor as reply-to', function () {
    $this->postJson('/kontakt', contactForm())->assertOk()->assertJsonPath('message', fn ($m) => str_contains($m, 'gesendet'));

    Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
        return $mail->hasTo('info@example.tld')
            && $mail->hasReplyTo('erika@example.tld')
            && $mail->hasSubject('Kontaktformular: Neue Website');
    });
});

it('writes the title, the sender and the unescaped message into the mail', function () {
    $mail = new ContactMessage([
        'title' => 'Neue Website',
        'name' => 'Erika Muster',
        'email' => 'erika@example.tld',
        'message' => "Wir brauchen eine neue Website.\nBitte um Rückruf.",
    ]);

    $mail->assertSeeInOrderInText([
        'Betreff: Neue Website',
        'Name: Erika Muster',
        'E-Mail: erika@example.tld',
        "Wir brauchen eine neue Website.\nBitte um Rückruf.",
    ]);
});

it('requires every field', function () {
    $this->postJson('/kontakt', contactForm(['title' => '', 'name' => '', 'email' => 'kein-mail', 'message' => '']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'name', 'email', 'message']);

    Mail::assertNothingSent();
});

it('refuses the honeypot, a too fast submission and a forged timestamp', function (array $overrides) {
    $this->postJson('/kontakt', contactForm($overrides))->assertUnprocessable();

    Mail::assertNothingSent();
})->with([
    'honeypot' => [fn () => ['website' => 'https://spam.example.tld']],
    'too fast' => [fn () => ['started_at' => Crypt::encryptString((string) now()->timestamp)]],
    'forged' => [fn () => ['started_at' => (string) now()->timestamp]],
]);

it('limits how often one address may send', function () {
    foreach (range(1, 5) as $ignored) {
        $this->postJson('/kontakt', contactForm())->assertOk();
    }

    $this->postJson('/kontakt', contactForm())->assertTooManyRequests();
});

it('answers with a hint to write directly when the mail cannot be sent', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

    $this->postJson('/kontakt', contactForm())
        ->assertServiceUnavailable()
        ->assertJsonPath('message', fn ($m) => str_contains($m, 'info@example.tld'));
});
