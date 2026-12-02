<?php

namespace Tests\Feature\Admin;

use App\Models\Building;
use App\Models\Rayon;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RayonControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_and_update_a_rayon_with_a_teacher(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $teacher = $this->createUserWithRole('Guru');

        $this->actingAs($admin)
            ->post(route('admin.rayons.store'), [
                'name' => 'Rayon Cibedug',
                'pembimbing_user_id' => $teacher->id,
            ])
            ->assertRedirect(route('admin.rayons.index'));

        $rayon = Rayon::query()->where('name', 'Rayon Cibedug')->firstOrFail();
        $newTeacher = User::factory()->for($teacher->role)->create();

        $this->put(route('admin.rayons.update', $rayon), [
            'name' => 'Rayon Utama',
            'pembimbing_user_id' => $newTeacher->id,
        ])->assertRedirect(route('admin.rayons.index'));

        $this->assertDatabaseHas('rayons', [
            'id' => $rayon->id,
            'name' => 'Rayon Utama',
            'pembimbing_user_id' => $newTeacher->id,
        ]);
    }

    public function test_rayon_rejects_a_pembimbing_who_is_not_a_teacher(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $student = $this->createUserWithRole('Siswa');

        $this->actingAs($admin)
            ->from(route('admin.rayons.create'))
            ->post(route('admin.rayons.store'), [
                'name' => 'Rayon Uji',
                'pembimbing_user_id' => $student->id,
            ])
            ->assertRedirect(route('admin.rayons.create'))
            ->assertSessionHasErrors([
                'pembimbing_user_id' => 'Pembimbing harus merupakan akun ber-role Guru.',
            ]);

        $this->assertDatabaseMissing('rayons', ['name' => 'Rayon Uji']);
    }

    public function test_rayon_used_by_a_room_cannot_be_deleted(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $teacher = $this->createUserWithRole('Guru');
        $rayon = Rayon::query()->create([
            'pembimbing_user_id' => $teacher->id,
            'name' => 'Rayon Uji',
        ]);
        $building = Building::query()->create(['name' => 'Gedung Uji']);
        Room::query()->create([
            'building_id' => $building->id,
            'rayon_id' => $rayon->id,
            'name' => 'Ruang Uji',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.rayons.destroy', $rayon))
            ->assertRedirect(route('admin.rayons.index'))
            ->assertSessionHas('error', 'Rayon tidak dapat dihapus karena masih digunakan oleh ruangan.');

        $this->assertModelExists($rayon);
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::factory()->create(['name' => $roleName]);

        return User::factory()->for($role)->create();
    }
}
