<?php

namespace Tests\Feature\Admin;

use App\Enums\ItemCondition;
use App\Enums\ReportStatus;
use App\Models\Building;
use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_and_update_a_category(): void
    {
        $admin = $this->createUserWithRole('Admin');

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Elektronik',
                'description' => 'Perangkat sekolah',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('name', 'Elektronik')->firstOrFail();

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Elektronik kelas',
            'description' => 'Perangkat belajar',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Elektronik kelas',
            'description' => 'Perangkat belajar',
        ]);
    }

    public function test_category_used_by_a_report_or_item_cannot_be_deleted(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $reporter = $this->createUserWithRole('Siswa');
        $room = $this->createRoom();
        $reportCategory = Category::query()->create(['name' => 'Kategori laporan']);
        $itemCategory = Category::query()->create(['name' => 'Kategori barang']);

        Report::query()->create([
            'reporter_user_id' => $reporter->id,
            'category_id' => $reportCategory->id,
            'room_id' => $room->id,
            'title' => 'Lampu tidak menyala',
            'description' => 'Lampu di ruangan tidak berfungsi.',
            'status' => ReportStatus::Baru,
        ]);

        Item::query()->create([
            'room_id' => $room->id,
            'category_id' => $itemCategory->id,
            'inventory_code' => 'TEST-CATEGORY-ITEM',
            'name' => 'Lampu',
            'condition' => ItemCondition::Baik,
        ]);

        $this->actingAs($admin);

        foreach ([$reportCategory, $itemCategory] as $category) {
            $this->delete(route('admin.categories.destroy', $category))
                ->assertRedirect(route('admin.categories.index'))
                ->assertSessionHas('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang atau laporan.');

            $this->assertModelExists($category);
        }
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::factory()->create(['name' => $roleName]);

        return User::factory()->for($role)->create();
    }

    private function createRoom(): Room
    {
        $building = Building::query()->create(['name' => 'Gedung Uji']);

        return Room::query()->create([
            'building_id' => $building->id,
            'name' => 'Ruang Uji',
        ]);
    }
}
