<?php

namespace Tests\Feature;

use Tests\TestCase;

class CertificateFallbackTest extends TestCase
{
    public function test_missing_image_serves_placeholder(): void
    {
        $response = $this->get('/certificates/DoesNotExist.png');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'image/svg+xml');
    }

    public function test_missing_pdf_serves_placeholder(): void
    {
        $response = $this->get('/certificates/NoFile.pdf');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'image/svg+xml');
    }
}
