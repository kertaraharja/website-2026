<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function challenge(): string
    {
        $this->get('/login/captcha')->assertOk()->assertHeader('Content-Type', 'image/png');
        $code = session('login_captcha.code');
        $this->assertMatchesRegularExpression('/^[0-9]{5}$/', $code);

        return $code;
    }

    public function test_login_rejects_missing_wrong_reused_and_expired_codes(): void
    {
        $user = User::factory()->create();
        $data = ['email' => $user->email, 'password' => 'password'];
        $this->post('/login', $data)->assertSessionHasErrors('captcha');
        $code = $this->challenge();
        $this->post('/login', $data + ['captcha' => '00000'])->assertSessionHasErrors('captcha');
        $this->post('/login', $data + ['captcha' => $code])->assertSessionHasErrors('captcha');
        $code = $this->challenge();
        $this->travel(6)->minutes();
        $this->post('/login', $data + ['captcha' => $code])->assertSessionHasErrors('captcha');
        $this->assertGuest();
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertOk()->assertSee('name="captcha"', false)->assertSee(route('login.captcha'));
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'captcha' => $this->challenge(),
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        // Non-admin users are sent home, not to a nonexistent dashboard â€”
        // see bootstrap/app.php's redirectUsersTo().
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'captcha' => $this->challenge(),
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email')->assertSessionMissing('login_captcha');

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
