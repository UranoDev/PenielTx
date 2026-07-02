<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class DonationController extends Controller
{
    /**
     * Show the public donations and tithes page.
     */
    public function index()
    {
        return view('donaciones');
    }

    /**
     * Create a Stripe Checkout Session for a donation.
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10'],
            'donor_name' => ['nullable', 'string', 'max:255'],
            'donor_email' => ['required', 'email', 'max:255'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        // Create local donation record
        $donation = Donation::create([
            'user_id' => auth()->id(),
            'amount' => $validated['amount'],
            'currency' => 'mxn',
            'status' => 'pending',
            'donor_name' => $validated['donor_name'] ?: 'Donante Anónimo',
            'donor_email' => $validated['donor_email'],
            'comment' => $validated['comment'] ?: null,
        ]);

        try {
            // Instantiate Stripe Client
            $stripeKey = config('cashier.secret') ?: env('STRIPE_SECRET');
            
            // Fallback for tests if no key is set
            if (empty($stripeKey) && app()->environment('testing')) {
                $stripeKey = 'sk_test_fake_key_for_testing';
            }

            // Resolve StripeClient from container if bound (e.g., in tests), or instantiate manually
            $stripe = app()->bound(StripeClient::class) ? app(StripeClient::class) : new StripeClient($stripeKey);

            // Create Stripe Checkout Session
            $session = $stripe->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'mxn',
                        'product_data' => [
                            'name' => 'Ofrenda / Donación — Iglesia Peniel',
                            'description' => $donation->comment ?: 'Ofrenda para los ministerios, ayuda social o misiones.',
                        ],
                        'unit_amount' => (int) ($donation->amount * 100), // Stripe expects cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'customer_email' => $donation->donor_email,
                'success_url' => route('donations.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('donations.cancel'),
                'metadata' => [
                    'donation_id' => $donation->id,
                ],
            ]);

            // Update local donation with stripe session ID
            $donation->update([
                'stripe_session_id' => $session->id,
            ]);

            return redirect()->away($session->url);

        } catch (\Exception $e) {
            Log::error('Stripe Checkout Error: ' . $e->getMessage());

            // Mark donation as failed
            $donation->update(['status' => 'failed']);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Hubo un problema al conectar con la pasarela de pagos. Por favor, inténtelo de nuevo.');
        }
    }

    /**
     * Handle return from Stripe on success.
     */
    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');
        $donation = null;

        if ($sessionId) {
            $donation = Donation::where('stripe_session_id', $sessionId)->first();

            // Try to double check status with Stripe directly for instant verification
            if ($donation && $donation->status === 'pending') {
                try {
                    $stripeKey = config('cashier.secret') ?: env('STRIPE_SECRET');
                    
                    if (!empty($stripeKey) && !str_starts_with($stripeKey, 'sk_test_fake')) {
                        $stripe = new StripeClient($stripeKey);
                        $session = $stripe->checkout->sessions->retrieve($sessionId);

                        if ($session && $session->payment_status === 'paid') {
                            $donation->update(['status' => 'completed']);
                        }
                    }
                } catch (\Exception $e) {
                    Log::warning('Could not retrieve Checkout Session on return: ' . $e->getMessage());
                }
            }
        }

        return view('donations.success', compact('donation'));
    }

    /**
     * Handle cancellation of Stripe Checkout.
     */
    public function cancel()
    {
        return redirect()->route('donations.index')
            ->with('warning', 'La donación fue cancelada. Puedes intentarlo de nuevo cuando lo desees.');
    }

    /**
     * Process Stripe webhook notifications.
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('cashier.webhook.secret') ?: env('STRIPE_WEBHOOK_SECRET');

        $event = null;

        if ($endpointSecret && !app()->environment('testing')) {
            try {
                $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
            } catch (SignatureVerificationException $e) {
                Log::error('Stripe Webhook Signature Verification Failed: ' . $e->getMessage());
                return response()->json(['error' => 'Invalid signature'], 400);
            } catch (\UnexpectedValueException $e) {
                Log::error('Stripe Webhook Invalid Payload: ' . $e->getMessage());
                return response()->json(['error' => 'Invalid payload'], 400);
            }
        } else {
            // Decode directly in testing or if secret is missing
            $event = json_decode($payload);
        }

        if (!$event || !isset($event->type)) {
            return response()->json(['error' => 'Invalid event data'], 400);
        }

        Log::info("Received Stripe Webhook Event: {$event->type}");

        // Handle the event
        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $donationId = $session->metadata->donation_id ?? null;

            if ($donationId) {
                $donation = Donation::find($donationId);
            } else {
                $donation = Donation::where('stripe_session_id', $session->id)->first();
            }

            if ($donation) {
                if ($session->payment_status === 'paid') {
                    $donation->update(['status' => 'completed']);
                    Log::info("Donation ID {$donation->id} marked as COMPLETED via webhook.");
                } else {
                    $donation->update(['status' => 'failed']);
                    Log::warning("Donation ID {$donation->id} marked as FAILED via webhook.");
                }
            } else {
                Log::warning("No donation found for Stripe Checkout Session: " . ($session->id ?? 'unknown'));
            }
        }

        return response()->json(['status' => 'success']);
    }
}
