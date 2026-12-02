<?php

namespace Tests\Feature\Admin;

use App\Enums\ReportStatus;
use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_duplicate_email_is_rejected_when_creating_an_account(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $student = $this->createUserWithRole('Siswa');
        $teacherRole = Role::factory()->create(['name' => 'Guru']);

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => 'Akun Baru',
                'email' => $student->email,
                'role_id' => $teacherRole->id,
                'password' => 'password-baru',
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors(['email' => 'Email sudah digunakan oleh akun lain.']);

        $this->from(route('admin.users.edit', $student))
            ->put(route('admin.users.update', $student), [
                'name' => $student->name,
                'email' => $admin->email,
                'role_id' => $student->role_id,
                'password' => '',
            ])
            ->assertRedirect(route('admin.users.edit', $student))
            ->assertSessionHasErrors(['email' => 'Email sudah digunakan oleh akun lain.']);

        $this->assertDatabaseMissing('users', ['name' => 'Akun Baru']);
    }

    public function test_admin_can_create_and_update_an_account_without_overwriting_an_empty_password(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $studentRole = Role::factory()->create(['name' => 'Siswa']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Murid Uji',
                'email' => 'murid.uji@sekolah.sch.id',
                'role_id' => $studentRole->id,
                'password' => 'password-lama',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'murid.uji@sekolah.sch.id')->firstOrFail();
        $this->assertTrue(Hash::check('password-lama', $user->password));

        $this->put(route('admin.users.update', $user), [
            'name' => 'Murid Diperbarui',
            'email' => $user->email,
            'role_id' => $studentRole->id,
            'password' => '',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Murid Diperbarui',
        ]);
    }

    public function test_admin_cannot_delete_an_account_referenced_by_a_report(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $reporter = $this->createUserWithRole('Siswa');
        $category = Category::query()->create(['name' => 'Kategori Uji']);
        $building = Building::query()->create(['name' => 'Gedung Uji']);
        $room = Room::query()->create([
            'building_id' => $building->id,
            'name' => 'Ruang Uji',
        ]);
        Report::query()->create([
            'reporter_user_id' => $reporter->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'title' => 'Kursi rusak',
            'description' => 'Salah satu kursi rusak.',
            'status' => ReportStatus::Baru,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $reporter))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error', 'Akun tidak dapat dihapus karena masih digunakan oleh data lain.');

        $this->assertModelExists($reporter);
    }

    public function test_admin_cannot_delete_the_account_used_for_the_current_session(): void
    {
        $admin = $this->createUserWithRole('Admin');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error', 'Akun yang sedang digunakan tidak dapat dihapus.');

        $this->assertModelExists($admin);
    }

    public function test_account_list_can_be_filtered_by_role(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $student = $this->createUserWithRole('Siswa');
        $teacher = $this->createUserWithRole('Guru');
        $teacherRole = $teacher->role;

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role_id' => $teacherRole->id]))
            ->assertOk()
            ->assertSeeText($teacher->name)
            ->assertDontSeeText($student->name);
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::factory()->create(['name' => $roleName]);

        return User::factory()->for($role)->create();
    }
}
