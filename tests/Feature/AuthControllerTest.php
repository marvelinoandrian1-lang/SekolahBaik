<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public static function roleHomeRoutes(): array
    {
        return [
            'student account from staff tab' => ['Siswa', 'dashboard', 'staff'],
            'teacher account from student tab' => ['Guru', 'dashboard', 'student'],
            'facilities account from student tab' => ['Petugas Sarpras', 'petugas.dashboard', 'student'],
            'admin account from staff tab' => ['Admin', 'admin.dashboard', 'staff'],
        ];
    }

    public static function loginModes(): array
    {
        return [
            'student tab' => ['student'],
            'staff tab' => ['staff'],
        ];
    }

    public function test_authenticated_user_visiting_root_is_redirected_by_role(): void
    {
        $user = $this->createUserWithRole('Admin');

        $this->actingAs($user)
            ->get(route('root'))
            ->assertRedirect(route('admin.dashboard'));
    }

    #[DataProvider('roleHomeRoutes')]
    public function test_successful_login_redirects_by_account_role(
        string $roleName,
        string $routeName,
        string $loginMode,
    ): void {
        $user = $this->createUserWithRole($roleName);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
            'login_mode' => $loginMode,
        ]);

        $response->assertRedirect(route($routeName));
        $this->assertSame($user->id, Auth::id());
    }

    #[DataProvider('loginModes')]
    public function test_invalid_credentials_show_the_same_indonesian_message_for_each_tab(string $loginMode): void
    {
        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'tidak-ada@sekolah.sch.id',
            'password' => 'salah',
            'login_mode' => $loginMode,
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        $this->assertFalse(Auth::check());
    }

    public function test_login_page_shows_shared_email_form_and_role_tabs(): void
    {
        $response = $this->get(route('login'));

        $response
            ->assertOk()
            ->assertSeeText('Guru & Petugas')
            ->assertSeeText('Email')
            ->assertSeeText('Kata sandi')
            ->assertDontSeeText('Lupa kata sandi')
            ->assertDontSeeText('Daftar');
    }

    public function test_user_becomes_guest_after_logging_in_and_posting_logout(): void
    {
        $user = $this->createUserWithRole('Siswa');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertSame($user->id, Auth::id());

        $response = $this->post(route('logout'));

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Anda berhasil keluar.');
        $this->assertFalse(Auth::check());
    }

    public function test_login_attempts_are_throttled_with_an_indonesian_message(): void
    {
        $this->travelTo(now()->startOfMinute());

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))->post(route('login.store'), [
                'email' => 'percobaan@sekolah.sch.id',
                'password' => 'salah',
            ]);
        }

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'percobaan@sekolah.sch.id',
            'password' => 'salah',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam satu menit.',
            ]);
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::factory()->create(['name' => $roleName]);

        return User::factory()->for($role)->create();
    }
}
