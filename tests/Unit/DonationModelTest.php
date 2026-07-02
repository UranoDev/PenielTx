<?php

namespace Tests\Unit;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can create a donation and retrieve its values.
     */
    public function test_donation_can_be_created_and_attributes_are_cast(): void
    {
        $donation = Donation::factory()->create([
            'amount' => 150.50,
            'currency' => 'mxn',
            'status' => 'pending',
            'stripe_session_id' => 'cs_test_123',
            'donor_name' => 'John Doe',
            'donor_email' => 'john@example.com',
            'comment' => 'Keep up the good work!',
        ]);

        $this->assertDatabaseHas('donations', [
            'amount' => 150.50,
            'currency' => 'mxn',
            'status' => 'pending',
            'stripe_session_id' => 'cs_test_123',
            'donor_name' => 'John Doe',
            'donor_email' => 'john@example.com',
            'comment' => 'Keep up the good work!',
        ]);

        $this->assertEquals(150.50, $donation->amount);
        $this->assertEquals('mxn', $donation->currency);
    }

    /**
     * Test relationship with user.
     */
    public function test_donation_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $donation = Donation::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->assertNotNull($donation->user);
        $this->assertEquals($user->id, $donation->user->id);
    }

    /**
     * Test completed scope filters only completed donations.
     */
    public function test_completed_scope_filters_correctly(): void
    {
        Donation::factory()->create(['status' => 'completed']);
        Donation::factory()->create(['status' => 'pending']);
        Donation::factory()->create(['status' => 'failed']);

        $completedDonations = Donation::completed()->get();

        $this->assertCount(1, $completedDonations);
        $this->assertEquals('completed', $completedDonations->first()->status);
    }

    /**
     * Test recent scope sorts donations by created_at descending.
     */
    public function test_recent_scope_sorts_correctly(): void
    {
        $d1 = Donation::factory()->create(['created_at' => now()->subDays(2)]);
        $d2 = Donation::factory()->create(['created_at' => now()->subDay()]);
        $d3 = Donation::factory()->create(['created_at' => now()]);

        $recentDonations = Donation::recent()->get();

        $this->assertCount(3, $recentDonations);
        $this->assertEquals($d3->id, $recentDonations->get(0)->id);
        $this->assertEquals($d2->id, $recentDonations->get(1)->id);
        $this->assertEquals($d1->id, $recentDonations->get(2)->id);
    }
}
