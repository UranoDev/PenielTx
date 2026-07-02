<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the public contact page loads.
     */
    public function test_public_contact_page_loads(): void
    {
        $response = $this->get(route('contact.index'));
        $response->assertStatus(200);
        $response->assertSee('Contacto y Consejería');
        $response->assertSee('Datos de Contacto');
        $response->assertSee('Envíanos un Mensaje');
    }

    /**
     * Test validation rules for public contact form.
     */
    public function test_contact_form_validation_rules(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    /**
     * Test that a valid contact form submission stores the message, sends an email, and redirects.
     */
    public function test_contact_form_submission_stores_message_and_sends_email(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Duda sobre ministerios',
            'message' => 'Hola, me gustaría saber más sobre el ministerio de jóvenes.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Duda sobre ministerios',
            'message' => 'Hola, me gustaría saber más sobre el ministerio de jóvenes.',
            'read_at' => null,
        ]);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\ContactMessageNotification::class, function ($mail) {
            return $mail->hasTo(setting('office_email', 'contacto@penieltequis.org')) &&
                   $mail->contactMessage->name === 'Jane Doe' &&
                   $mail->contactMessage->subject === 'Duda sobre ministerios';
        });
    }
}
