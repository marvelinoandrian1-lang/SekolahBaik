<?php

namespace Tests\Feature\Admin;

use App\Models\Building;
use App\Models\Room;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BuildingControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_and_update_a_building(): void
    {
        $admin = $this->createUserWithRole('Admin');

        $this->actingAs($admin)
            ->post(route('admin.buildings.store'), [
                'name' => 'Gedung A',
                'description' => 'Gedung utama',
            ])
            ->assertRedirect(route('admin.buildings.index'));

        $building = Building::query()->where('name', 'Gedung A')->firstOrFail();

        $this->put(route('admin.buildings.update', $building), [
            'name' => 'Gedung Utama',
            'description' => 'Gedung kegiatan belajar',
        ])->assertRedirect(route('admin.buildings.index'));

        $this->assertDatabaseHas('buildings', [
            'id' => $building->id,
            'name' => 'Gedung Utama',
            'description' => 'Gedung kegiatan belajar',
        ]);
    }

    public function test_building_used_by_a_room_cannot_be_deleted(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $building = Building::query()->create(['name' => 'Gedung Uji']);
        Room::query()->create([
            'building_id' => $building->id,
            'name' => 'Ruang Uji',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.buildings.destroy', $building))
            ->assertRedirect(route('admin.buildings.index'))
            ->assertSessionHas('error', 'Gedung tidak dapat dihapus karena masih digunakan oleh ruangan.');

        $this->assertModelExists($building);
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::factory()->create(['name' => $roleName]);

        return User::factory()->for($role)->create();
    }
}
