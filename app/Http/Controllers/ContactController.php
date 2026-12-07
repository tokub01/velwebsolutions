<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends a contact form message to our mailbox. The form posts with fetch and expects JSON, so the site needs no
 * session and sets no cookies; validation errors come back as the usual 422 JSON.
 */
class ContactController extends Controller
{
    public function store(ContactFormRequest $request): JsonResponse
    {
        try {
            Mail::to(config('mail.contact_address'))
                ->send(new ContactMessage($request->safe()->only(['title', 'name', 'email', 'message'])));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Die Nachricht konnte gerade nicht versendet werden. Bitte schreiben Sie uns direkt an '.config('mail.contact_address').'.',
            ], 503);
        }

        return response()->json(['message' => 'Nachricht gesendet. Ich melde mich in der Regel innerhalb von 24 Stunden.']);
    }
}
