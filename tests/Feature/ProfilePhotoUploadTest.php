<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProfilePhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_profile_photo(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $file = UploadedFile::fake()->create('avatar.jpg', 15, 'image/jpeg');
        $res = $this->post('/profile/photo', ['photo' => $file]);
        $res->assertStatus(200)->assertJson(['ok' => true]);
        $this->get('/profile/photo')->assertStatus(200);
    }
}
