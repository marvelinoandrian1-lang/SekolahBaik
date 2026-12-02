<?php

namespace Tests\Feature\Admin;

use App\Enums\ItemCondition;
use App\Models\Building;
use App\Models\Category;
use App\Models\Item;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MasterDataAuthorizationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public static function nonAdminRoles(): array
    {
        return [
            'student' => ['Siswa'],
            'teacher' => ['Guru'],
            'facilities staff' => ['Petugas Sarpras'],
        ];
    }

    #[DataProvider('nonAdminRoles')]
    public function test_non_admin_roles_get_forbidden_on_master_data_lists(string $roleName): void
    {
        $role = Role::factory()->create(['name' => $roleName]);
        $user = User::factory()->for($role)->create();
        $this->actingAs($user);

        foreach ([
            'admin.categories.index',
            'admin.buildings.index',
            'admin.users.index',
            'admin.rayons.index',
            'admin.rooms.index',
            'admin.items.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertForbidden();
        }
    }

    public function test_admin_can_open_each_master_data_list_and_create_form(): void
    {
        $role = Role::factory()->create(['name' => 'Admin']);
        $admin = User::factory()->for($role)->create();
        $this->actingAs($admin);

        foreach ([
            'admin.categories.index',
            'admin.categories.create',
            'admin.buildings.index',
            'admin.buildings.create',
            'admin.users.index',
            'admin.users.create',
            'admin.rayons.index',
            'admin.rayons.create',
            'admin.rooms.index',
            'admin.rooms.create',
            'admin.items.index',
            'admin.items.create',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_non_admin_cannot_open_an_item_detail(): void
    {
        $adminRole = Role::factory()->create(['name' => 'Admin']);
        $admin = User::factory()->for($adminRole)->create();
        $studentRole = Role::factory()->create(['name' => 'Siswa']);
        $student = User::factory()->for($studentRole)->create();
        $teacherRole = Role::factory()->create(['name' => 'Guru']);
        $teacher = User::factory()->for($teacherRole)->create();
        $building = Building::query()->create(['name' => 'Gedung Uji']);
        $room = Room::query()->create([
            'building_id' => $building->id,
            'pj_user_id' => $teacher->id,
            'name' => 'Ruang Uji',
        ]);
        $category = Category::query()->create(['name' => 'Kategori Uji']);
        $item = Item::query()->create([
            'room_id' => $room->id,
            'category_id' => $category->id,
            'inventory_code' => 'SB-AUTH-ITEM',
            'name' => 'Barang Uji',
            'condition' => ItemCondition::Baik,
        ]);

        $this->actingAs($student)
            ->get(route('admin.items.show', $item))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.items.show', $item))
            ->assertOk();
    }
}
