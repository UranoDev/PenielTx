<?php

namespace Tests\Unit;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can create a contact message and retrieve its values.
     */
    public function test_contact_message_can_be_created_and_attributes_are_cast(): void
    {
        $message = ContactMessage::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Prayer Request',
            'message' => 'Please pray for my family.',
        ]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Prayer Request',
            'message' => 'Please pray for my family.',
        ]);

        $this->assertNull($message->read_at);
    }

    /**
     * Test unread and read scopes.
     */
    public function test_unread_and_read_scopes_filter_correctly(): void
    {
        ContactMessage::factory()->create(['read_at' => null]);
        ContactMessage::factory()->create(['read_at' => now()]);

        $unreadMessages = ContactMessage::unread()->get();
        $readMessages = ContactMessage::read()->get();

        $this->assertCount(1, $unreadMessages);
        $this->assertCount(1, $readMessages);
    }

    /**
     * Test recent scope sorts messages correctly.
     */
    public function test_recent_scope_sorts_correctly(): void
    {
        $m1 = ContactMessage::factory()->create(['created_at' => now()->subDays(2)]);
        $m2 = ContactMessage::factory()->create(['created_at' => now()->subDay()]);
        $m3 = ContactMessage::factory()->create(['created_at' => now()]);

        $recentMessages = ContactMessage::recent()->get();

        $this->assertCount(3, $recentMessages);
        $this->assertEquals($m3->id, $recentMessages->get(0)->id);
        $this->assertEquals($m2->id, $recentMessages->get(1)->id);
        $this->assertEquals($m1->id, $recentMessages->get(2)->id);
    }
}
