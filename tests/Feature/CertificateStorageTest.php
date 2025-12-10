<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificateStorageTest extends TestCase
{
    public function test_upload_valid_image_and_thumbnail_endpoint(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('my-cert.jpg', 20, 'image/jpeg');
        $res = $this->post('/certificates/upload', [
            'cert_file' => $file,
            'name' => 'My Cert',
        ], ['Accept' => 'application/json']);
        $res->assertStatus(200);
        $json = $res->json();
        $this->assertTrue($json['ok']);

        $url = $json['item']['url'];
        $thumb = $json['item']['thumb'];
        $this->get($url)->assertStatus(200);
        $this->get($thumb)->assertStatus(200);
    }

    public function test_upload_pdf_and_thumbnail_placeholder(): void
    {
        Storage::fake('public');
        $pdf = UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf');
        $res = $this->post('/certificates/upload', [
            'cert_file' => $pdf,
        ], ['Accept' => 'application/json']);
        $res->assertStatus(200);
        $json = $res->json();
        $this->get($json['item']['thumb'])->assertStatus(200);
    }

    public function test_invalid_upload_rejected(): void
    {
        Storage::fake('public');
        $bad = UploadedFile::fake()->create('malware.exe', 10, 'application/octet-stream');
        $res = $this->post('/certificates/upload', [
            'cert_file' => $bad,
        ], ['Accept' => 'application/json']);
        $res->assertStatus(422);
    }

    public function test_api_returns_items(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('certificates/sample.jpg', 'dummy');
        $res = $this->get('/api/certificates');
        $res->assertStatus(200);
        $this->assertArrayHasKey('items', $res->json());
    }
}
