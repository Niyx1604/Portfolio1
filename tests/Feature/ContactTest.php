<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContactTest extends TestCase
{
    public function test_contact_submission_validation(): void
    {
        $response = $this->postJson('/contact', [
            'name' => 'A',
            'email' => 'bad',
            'message' => 'short',
        ]);
        $response->assertStatus(422);
    }

    public function test_contact_submission_success(): void
    {
        $response = $this->postJson('/contact', [
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'message' => 'This is a proper message with length.',
        ]);
        $response->assertStatus(200)->assertJson(['ok' => true]);
    }
}
