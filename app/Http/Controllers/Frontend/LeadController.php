<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Mail\LeadNotificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    /**
     * POST /enquiry — backs the Quick Enquiry form (`<form data-enquiry-form>`)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'min:10', 'max:15'],
            'email' => ['nullable', 'email', 'max:255'],
            'service' => ['nullable', 'string', 'max:50'],
            'mode' => ['nullable', 'string', 'max:20'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'date_format:H:i'],
            'message' => ['nullable', 'string', 'max:2000'],
            'g-recaptcha-response' => ['required'],
        ], [
            'phone.required' => 'Please enter your phone number.',
            'phone.min' => 'Phone number must be at least 10 digits.',
            'phone.max' => 'Phone number cannot exceed 15 digits.',
            'g-recaptcha-response.required' => 'Please confirm you are not a robot.',
            'preferred_date.required' => 'Please select a preferred appointment date.',
            'preferred_date.after_or_equal' => 'The appointment date must be today or a future date.',
            'preferred_time.required' => 'Please select a preferred appointment time.',
        ]);

        $recaptchaSecret = config('services.recaptcha.secret_key') ?: '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe';

        $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $recaptchaSecret,
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $recaptchaResult = $recaptchaResponse->json();
        if (empty($recaptchaResult['success'])) {
            $message = 'We could not verify you are not a robot. Please try again.';

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }

            return back()->withErrors(['captcha' => $message])->withInput();
        }

        $lead = Lead::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'service' => $validated['service'] ?? null,
            'mode' => $validated['mode'] ?? null,
            'preferred_date' => $validated['preferred_date'] ?? null,
            'preferred_time' => $validated['preferred_time'] ?? null,
            'message' => $validated['message'] ?? null,
            'source_page' => $request->input('source_page', $request->headers->get('referer')),
            'status' => 1,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Send Email Notification
        $recipient = env('LEAD_NOTIFICATION_EMAIL', 'info@studiodentale.org');
        try {
            Mail::to($recipient)->send(new LeadNotificationMail($lead));
        } catch (\Throwable $e) {
            Log::error('Lead notification email failed to send: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Our team will reach out to you shortly.',
                'id' => $lead->id,
            ]);
        }

        return redirect()->route('thank-you');
    }
}
