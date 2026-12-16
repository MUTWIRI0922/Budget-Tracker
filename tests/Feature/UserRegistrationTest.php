<?php

use App\Models\users;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class UserRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_an_email_verification_notification(): void
    {
        Notification::fake();

        $response = $this->post(route('users.store'), [
            'name' => 'Taylor Example',
            'email' => 'taylor@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('verification.notice'));

        $user = users::where('email', 'taylor@example.com')->firstOrFail();
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_login_uses_the_registered_user_model(): void
    {
        $user = users::create([
            'name' => 'Taylor Example',
            'email' => 'taylor@example.com',
            'password' => bcrypt('password123'),
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $response = $this->post(route('login'), [
            'email' => 'taylor@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_unverified_user_cannot_log_in(): void
    {
        users::create([
            'name' => 'Taylor Example',
            'email' => 'taylor@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'taylor@example.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
