<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $wantsJson = $request->expectsJson();

        // Honeypot: bots fill hidden fields, humans do not.
        if (filled($request->input('website'))) {
            if ($wantsJson) {
                return response()->json(['ok' => true, 'message' => 'Thanks! Your message has been sent.']);
            }

            return redirect()->back()
                ->with('contact_success', 'Thanks! Your message has been sent.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['nullable', 'string', 'max:190'],
            'service' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $duplicate = ContactMessage::query()
            ->where('email', $data['email'])
            ->where('message', $data['message'])
            ->where('created_at', '>=', now()->subSeconds(60))
            ->exists();

        if (! $duplicate) {
            $message = ContactMessage::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'subject' => $data['subject'] ?? null,
                'service' => $data['service'] ?? null,
                'message' => $data['message'],
                'status' => 'new',
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
            ]);

            $recipient = Profile::query()->value('email') ?: config('mail.from.address');

            // SMTP belum dikonfigurasi: jangan buang isi pesan ke log.
            if (config('mail.default') !== 'log' && $recipient) {
                try {
                    Mail::to($recipient)->send(new ContactMessageReceived($message));
                } catch (\Throwable $e) {
                    Log::warning('Contact notification failed: '.$e->getMessage());
                }
            }
        }

        if ($wantsJson) {
            return response()->json(['ok' => true, 'message' => 'Thanks! Your message has been sent.']);
        }

        return redirect()->back()
            ->with('contact_success', 'Thanks! Your message has been sent.');
    }
}