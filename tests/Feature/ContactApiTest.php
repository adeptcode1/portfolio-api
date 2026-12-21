<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class ContactApiTest extends TestCase
{
    use RefreshDatabase;
    public function test_contact_endpoint_accepts_valid_data(): void
    {
        $response = $this->postJson('/api/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'subject' => 'Portfolio inquiry',
            'message' => 'I would like to discuss a project.',
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'message' => 'Your message was received.',
            ]);
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'test@example.com',
            'subject' => 'Portfolio inquiry',
        ]);
    }

    public function test_contact_endpoint_rejects_invalid_data(): void
    {
        $response = $this->postJson('/api/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'name',
                'email',
                'subject',
                'message',
            ]);

    }
}
