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

        $admin = User::factory()->create(['user_type' => 'admin']);
        $response = $this->actingAs($admin)->post('/profile/add', $this->userData());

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
        $admin = User::factory()->create(['user_type' => 'admin']);

        $response = $this->actingAs($admin)->post('/profile/add', $this->userData([
            'profile_picture' => UploadedFile::fake()->image('avatar.jpg'),
        ]));

        $response->assertRedirect('/User/user');

        $user = User::query()->where('email', 'new.reader@example.com')->firstOrFail();
        Storage::disk('media_local')->assertExists('profilePicture/'.$user->Image);
        $this->assertNotSame('avatar.jpg', $user->Image);
    }

    public function test_non_admin_cannot_create_users_through_the_admin_endpoint(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/profile/add', $this->userData())
            ->assertForbidden();

        $this->assertDatabaseMissing('tbuser', ['email' => 'new.reader@example.com']);
    }

    public function test_non_admin_cannot_open_the_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/Dashboard/dashboard')
            ->assertForbidden();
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
