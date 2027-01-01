<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends a contact form message to our mailbox. The form posts with fetch and expects JSON, so the site needs no
 * session and sets no cookies; validation errors come back as the usual 422 JSON.
 */
class ContactController extends Controller
{
    /** A fresh timestamp for the spam check, for forms on pages that may come from the edge cache. */
    public function token(): JsonResponse
    {
        return response()->json(['started_at' => Crypt::encryptString((string) now()->timestamp)])
            ->header('X-Robots-Tag', 'noindex');
    }

    public function store(ContactFormRequest $request): JsonResponse
    {
        try {
            Mail::to(config('mail.contact_address'))
                ->send(new ContactMessage($request->safe()->only(['title', 'name', 'email', 'message'])));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Die Nachricht konnte gerade nicht versendet werden. Bitte schreiben Sie mir direkt an '.config('mail.contact_address').'.',
            ], 503);
        }

        return response()->json(['message' => 'Anfrage gesendet. Ich melde mich '.config('company.response_time').'.']);
    }
}
