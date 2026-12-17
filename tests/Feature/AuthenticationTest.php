<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_login_page_can_be_rendered(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Login Administrator Portal');
    }

    public function test_admin_can_login(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_email_is_case_insensitive(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'Admin@Example.COM',
        ]);

        $this->assertSame('admin@example.com', $admin->email);

        $response = $this->post(route('login.store'), [
            'email' => 'ADMIN@EXAMPLE.COM',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_editor_can_login(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->post(route('login.store'), [
            'email' => $editor->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($editor);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->editor()->create([
            'email' => 'editor@example.com',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'editor@example.com',
            'password' => 'kata-sandi-salah',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_public_registration_route_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))
                ->post(route('login.store'), [
                    'email' => 'rate-limit@example.com',
                    'password' => 'kata-sandi-salah',
                ])
                ->assertSessionHasErrors('email');
        }

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'rate-limit@example.com',
            'password' => 'kata-sandi-salah',
        ]);

        $response->assertSessionHasErrors('email');

        $errors = session('errors');
        $this->assertNotNull($errors);
        $this->assertStringContainsString('Terlalu banyak percobaan login', $errors->first('email'));
    }

    public function test_guest_is_redirected_from_admin_area(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
