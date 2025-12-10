<?php

namespace Tests\Feature;

use Tests\TestCase;

class CertificatesPageTest extends TestCase
{
    public function test_certificates_page_loads(): void
    {
        $response = $this->get('/certificates');
        $response->assertStatus(200);
        $response->assertSee('Certificates Library');
    }
}
