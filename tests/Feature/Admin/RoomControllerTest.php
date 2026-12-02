<?php

namespace Tests\Feature\Admin;

use App\Enums\ItemCondition;
use App\Models\Building;
use App\Models\Category;
use App\Models\Item;
use App\Models\Rayon;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RoomControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_a_room_with_a_rayon_and_clear_the_other_assignment(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $teacher = $this->createUserWithRole('Guru');
        $rayon = Rayon::query()->create([
            'pembimbing_user_id' => $teacher->id,
            'name' => 'Rayon Cibedug',
        ]);
        $building = Building::query()->create(['name' => 'Gedung Utama']);

        $this->actingAs($admin)
            ->post(route('admin.rooms.store'), [
                'building_id' => $building->id,
                'name' => 'Ruang XI',
                'assignment_method' => 'rayon',
                'rayon_id' => $rayon->id,
            ])
            ->assertRedirect(route('admin.rooms.index'));

        $room = Room::query()->where('name', 'Ruang XI')->firstOrFail();
        $this->assertSame($rayon->id, $room->rayon_id);
        $this->assertNull($room->pj_user_id);
    }

    public function test_admin_can_change_a_room_to_a_rayon_and_clear_the_previous_teacher(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $teacher = $this->createUserWithRole('Guru');
        $previousTeacher = $this->createUserWithRole('Guru');
        $rayon = Rayon::query()->create([
            'pembimbing_user_id' => $teacher->id,
            'name' => 'Rayon Cibedug',
        ]);
        $building = Building::query()->create(['name' => 'Gedung Utama']);
        $room = Room::query()->create([
            'building_id' => $building->id,
            'pj_user_id' => $previousTeacher->id,
            'name' => 'Ruang XI',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.rooms.update', $room), [
                'building_id' => $building->id,
                'name' => $room->name,
                'assignment_method' => 'rayon',
                'rayon_id' => $rayon->id,
            ])
            ->assertRedirect(route('admin.rooms.index'));

        $room->refresh();
        $this->assertSame($rayon->id, $room->rayon_id);
        $this->assertNull($room->pj_user_id);
    }

    public function test_room_rejects_both_assignment_fields_when_both_are_filled(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $teacher = $this->createUserWithRole('Guru');
        $rayon = Rayon::query()->create([
            'pembimbing_user_id' => $teacher->id,
            'name' => 'Rayon Cibedug',
        ]);
        $building = Building::query()->create(['name' => 'Gedung Utama']);

        $this->actingAs($admin)
            ->from(route('admin.rooms.create'))
            ->post(route('admin.rooms.store'), [
                'building_id' => $building->id,
                'name' => 'Ruang Tidak Valid',
                'assignment_method' => 'rayon',
                'rayon_id' => $rayon->id,
                'pj_user_id' => $teacher->id,
            ])
            ->assertRedirect(route('admin.rooms.create'))
            ->assertSessionHasErrors([
                'assignment_method' => 'Pilih tepat satu: rayon atau guru langsung.',
            ]);

        $this->assertDatabaseMissing('rooms', ['name' => 'Ruang Tidak Valid']);
    }

    public function test_room_rejects_both_assignment_fields_when_both_are_empty(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $building = Building::query()->create(['name' => 'Gedung Utama']);

        $this->actingAs($admin)
            ->from(route('admin.rooms.create'))
            ->post(route('admin.rooms.store'), [
                'building_id' => $building->id,
                'name' => 'Ruang Tanpa Penanggung Jawab',
                'assignment_method' => 'rayon',
            ])
            ->assertRedirect(route('admin.rooms.create'))
            ->assertSessionHasErrors([
                'assignment_method' => 'Pilih tepat satu: rayon atau guru langsung.',
            ]);

        $this->assertDatabaseMissing('rooms', ['name' => 'Ruang Tanpa Penanggung Jawab']);
    }

    public function test_room_rejects_a_direct_assignee_who_is_not_a_teacher(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $student = $this->createUserWithRole('Siswa');
        $building = Building::query()->create(['name' => 'Gedung Utama']);

        $this->actingAs($admin)
            ->from(route('admin.rooms.create'))
            ->post(route('admin.rooms.store'), [
                'building_id' => $building->id,
                'name' => 'Ruang PJ Tidak Valid',
                'assignment_method' => 'guru',
                'pj_user_id' => $student->id,
            ])
            ->assertRedirect(route('admin.rooms.create'))
            ->assertSessionHasErrors([
                'pj_user_id' => 'PJ ruangan harus merupakan akun ber-role Guru.',
            ]);

        $this->assertDatabaseMissing('rooms', ['name' => 'Ruang PJ Tidak Valid']);
    }

    public function test_room_used_by_an_item_cannot_be_deleted(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $teacher = $this->createUserWithRole('Guru');
        $building = Building::query()->create(['name' => 'Gedung Utama']);
        $room = Room::query()->create([
            'building_id' => $building->id,
            'pj_user_id' => $teacher->id,
            'name' => 'Ruang Inventaris',
        ]);
        $category = Category::query()->create(['name' => 'Elektronik']);
        Item::query()->create([
            'room_id' => $room->id,
            'category_id' => $category->id,
            'inventory_code' => 'SB-ROOM-ITEM',
            'name' => 'Proyektor',
            'condition' => ItemCondition::Baik,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.rooms.destroy', $room))
            ->assertRedirect(route('admin.rooms.index'))
            ->assertSessionHas('error', 'Ruangan tidak dapat dihapus karena masih digunakan oleh barang atau laporan.');

        $this->assertModelExists($room);
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::query()->firstOrCreate(['name' => $roleName]);

        return User::factory()->for($role)->create();
    }
}
