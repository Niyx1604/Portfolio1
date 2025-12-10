<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CertificateUserAssociationTest extends TestCase
{
    use RefreshDatabase;

    public function test_certificate_upload_sets_user_id(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $file = UploadedFile::fake()->create('cert.jpg', 20, 'image/jpeg');
        $res = $this->post('/certificates/upload', ['cert_file' => $file, 'name' => 'Unit Test Cert']);
        $res->assertStatus(200)->assertJson(['ok' => true]);
        $cert = Certification::first();
        $this->assertNotNull($cert);
        $this->assertEquals($user->id, $cert->user_id);
    }
}
