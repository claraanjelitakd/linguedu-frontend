<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_edit_shows_the_logged_in_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profile/edit')
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee(route('profile.update'));
    }

    public function test_profile_edit_saves_changes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from('/profile/edit')
            ->put('/profile/update', ['name' => 'Nama Baru', 'email' => 'baru@example.com'])
            ->assertRedirect('/profile/edit')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
        ]);
    }

    public function test_admin_login_page_posts_to_the_login_route(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('action="' . route('login.perform') . '"', false);
    }

    public function test_admin_login_redirects_to_the_admin_dashboard(): void
    {
        $admin = User::factory()->create();

        Http::fake(['*/api/login' => Http::response([
            'token' => 'test-token',
            'user' => ['id' => $admin->id, 'email' => $admin->email, 'role' => 'admin'],
        ])]);

        $this->from('/admin/login')
            ->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_failed_admin_login_returns_to_the_admin_form_with_an_error(): void
    {
        Http::fake(['*/api/login' => Http::response([], 401)]);

        $this->followingRedirects()->from('/admin/login')
            ->post('/login', ['email' => 'admin@example.com', 'password' => 'salah'])
            ->assertOk()
            ->assertSee('Admin Panel')
            ->assertSee('Email atau password salah.');
    }

    public function test_admin_dashboard_renders_for_an_admin(): void
    {
        $response = $this->actingAs($this->userWithRole('admin'))->get('/admin/dashboard');

        $response->assertOk();

        // Windows tidak membedakan huruf besar/kecil, Linux iya.
        $this->assertSame('Admin.dashboard', $response->original->name());
    }

    #[DataProvider('adminPages')]
    public function test_guests_are_sent_to_the_admin_login(string $path): void
    {
        $this->get($path)->assertRedirect(route('admin.login'));
    }

    #[DataProvider('adminPages')]
    public function test_members_cannot_open_admin_pages(string $path): void
    {
        $this->actingAs($this->userWithRole('member'))->get($path)
            ->assertRedirect(route('dashboard.index'));
    }

    public static function adminPages(): array
    {
        $pages = ['dashboard', 'users', 'paket', 'bahasa', 'materi', 'kuis', 'sertifikasi', 'sertifikat', 'teori'];

        return array_combine($pages, array_map(fn ($page) => ["/admin/{$page}"], $pages));
    }

    // Kolom role dibuat oleh migrasi API, jadi di sini cukup diisi di model.
    private function userWithRole(string $role): User
    {
        return User::factory()->create()->forceFill(['role' => $role]);
    }
}
