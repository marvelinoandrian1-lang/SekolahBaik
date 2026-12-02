<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EnsureUserHasRoleTest extends TestCase
{
    use LazilyRefreshDatabase;

    public static function roleDashboardRoutes(): array
    {
        return [
            'student' => ['Siswa', 'dashboard'],
            'teacher' => ['Guru', 'dashboard'],
            'facilities staff' => ['Petugas Sarpras', 'petugas.dashboard'],
            'admin' => ['Admin', 'admin.dashboard'],
        ];
    }

    #[DataProvider('roleDashboardRoutes')]
    public function test_each_role_can_open_its_dashboard(string $roleName, string $routeName): void
    {
        $user = $this->createUserWithRole($roleName);

        $this->actingAs($user)
            ->get(route($routeName))
            ->assertOk();
    }

    public function test_student_gets_forbidden_when_opening_admin_dashboard(): void
    {
        $student = $this->createUserWithRole('Siswa');

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_a_protected_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::factory()->create(['name' => $roleName]);

        return User::factory()->for($role)->create();
    }
}
