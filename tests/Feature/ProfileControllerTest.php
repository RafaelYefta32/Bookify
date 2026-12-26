<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Auth\Events\Registered;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_added_without_a_profile_picture(): void
    {
        Event::fake([Registered::class]);

        $response = $this->post('/profile/add', $this->userData());

        $response->assertRedirect('/User/user');

        $user = User::query()->where('email', 'new.reader@example.com')->firstOrFail();
        $this->assertSame('defaultpp.jpg', $user->Image);
        $this->assertDatabaseHas('tbkeranjang', ['ID_User' => $user->id]);
        Event::assertDispatched(Registered::class, fn (Registered $event) => $event->user->is($user));
    }

    public function test_user_can_be_added_with_a_profile_picture(): void
    {
        config(['filesystems.media_disk' => 'media_local']);
        Storage::fake('media_local');

        $response = $this->post('/profile/add', $this->userData([
            'profile_picture' => UploadedFile::fake()->image('avatar.jpg'),
        ]));

        $response->assertRedirect('/User/user');

        $user = User::query()->where('email', 'new.reader@example.com')->firstOrFail();
        Storage::disk('media_local')->assertExists('profilePicture/'.$user->Image);
        $this->assertNotSame('avatar.jpg', $user->Image);
    }

    private function userData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'New Reader',
            'phone_number' => '081234567890',
            'email' => 'new.reader@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'user_type' => 'user',
        ], $overrides);
    }
}
