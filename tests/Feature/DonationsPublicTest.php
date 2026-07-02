<?php

namespace Tests\Feature;

use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationsPublicTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the public donations page loads.
     */
    public function test_public_donations_page_loads(): void
    {
        $response = $this->get(route('donations.index'));
        $response->assertStatus(200);
        $response->assertSee('Donaciones y Ofrendas');
        $response->assertSee('BBVA Bancomer');
        $response->assertSee('Pago en Línea con Tarjeta');
    }

    /**
     * Test validation on donation checkout.
     */
    public function test_checkout_validation_rules(): void
    {
        // Amount under 10 or missing email
        $response = $this->post(route('donations.checkout'), [
            'amount' => 5, // under minimum 10
            'donor_email' => 'not-an-email',
        ]);

        $response->assertSessionHasErrors(['amount', 'donor_email']);
    }

    /**
     * Test checkout creates pending donation and attempts to redirect to Stripe.
     */
    public function test_checkout_creates_pending_donation(): void
    {
        // Mock StripeClient and checkout sessions
        $stripeMock = \Mockery::mock(\Stripe\StripeClient::class);
        $sessionsMock = \Mockery::mock();
        $sessionMock = (object) [
            'id' => 'cs_test_mocked_123',
            'url' => 'https://checkout.stripe.com/pay/cs_test_mocked_123',
        ];

        $sessionsMock->shouldReceive('create')->once()->andReturn($sessionMock);
        $stripeMock->checkout = (object) ['sessions' => $sessionsMock];

        // Bind the mock instance to the container
        $this->app->instance(\Stripe\StripeClient::class, $stripeMock);

        // We submit a valid checkout form
        $response = $this->post(route('donations.checkout'), [
            'amount' => 250.00,
            'donor_name' => 'Dwight Schrute',
            'donor_email' => 'dwight@schrutebeetfarms.com',
            'comment' => 'For the building fund',
        ]);

        // Assert redirect to Stripe Checkout URL
        $response->assertRedirect('https://checkout.stripe.com/pay/cs_test_mocked_123');

        // A donation record should be created in the database with pending status
        $this->assertDatabaseHas('donations', [
            'amount' => 250.00,
            'donor_name' => 'Dwight Schrute',
            'donor_email' => 'dwight@schrutebeetfarms.com',
            'comment' => 'For the building fund',
            'status' => 'pending',
            'stripe_session_id' => 'cs_test_mocked_123',
        ]);
    }

    /**
     * Test Stripe webhook handles checkout.session.completed event.
     */
    public function test_stripe_webhook_processes_completed_donation(): void
    {
        // Let's create a pending donation first
        $donation = Donation::factory()->create([
            'amount' => 150.00,
            'status' => 'pending',
            'stripe_session_id' => 'cs_test_12345',
        ]);

        // Mock Stripe Webhook payload
        $payload = [
            'type' => 'checkout.session.completed',
            'data' => [
                'object' => [
                    'id' => 'cs_test_12345',
                    'payment_status' => 'paid',
                    'metadata' => [
                        'donation_id' => $donation->id,
                    ],
                ],
            ],
        ];

        // Send the payload to our webhook route
        $response = $this->postJson(route('stripe.webhook'), $payload);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);

        // Check if the donation has been marked as completed in the database
        $this->assertDatabaseHas('donations', [
            'id' => $donation->id,
            'status' => 'completed',
        ]);
    }

    /**
     * Test return page success loads correctly.
     */
    public function test_success_return_page_loads(): void
    {
        $donation = Donation::factory()->create([
            'amount' => 500.00,
            'status' => 'completed',
            'stripe_session_id' => 'cs_test_999',
        ]);

        $response = $this->get(route('donations.success', ['session_id' => 'cs_test_999']));
        $response->assertStatus(200);
        $response->assertSee('¡Muchas Gracias!');
        $response->assertSee('500.00');
    }
}
