<?php

namespace Tests\Feature\Admin;

use App\Enums\ItemCondition;
use App\Enums\ReportStatus;
use App\Models\Building;
use App\Models\Category;
use App\Models\Item;
use App\Models\Rayon;
use App\Models\Report;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_an_item_with_a_public_photo(): void
    {
        Storage::fake('public');
        $admin = $this->createUserWithRole('Admin');
        $room = $this->createRoom();
        $category = Category::query()->create(['name' => 'Elektronik']);
        $photo = UploadedFile::fake()->image('proyektor.png');

        $this->actingAs($admin)
            ->post(route('admin.items.store'), [
                'room_id' => $room->id,
                'category_id' => $category->id,
                'inventory_code' => 'SB-ITEM-001',
                'name' => 'Proyektor',
                'condition' => ItemCondition::Baik->value,
                'purchase_price' => '1500000.00',
                'photo' => $photo,
            ])
            ->assertRedirect(route('admin.items.index'))
            ->assertSessionHas('success', 'Barang berhasil ditambahkan.');

        $item = Item::query()->where('inventory_code', 'SB-ITEM-001')->firstOrFail();
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'room_id' => $room->id,
            'category_id' => $category->id,
            'condition' => ItemCondition::Baik->value,
            'purchase_price' => '1500000.00',
        ]);
        Storage::disk('public')->assertExists($item->photo_url);
    }

    public function test_duplicate_inventory_code_is_rejected(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $room = $this->createRoom();
        $category = Category::query()->create(['name' => 'Furnitur']);
        $this->createItem($room, $category, 'SB-DUPLICATE');

        $this->actingAs($admin)
            ->from(route('admin.items.create'))
            ->post(route('admin.items.store'), [
                'room_id' => $room->id,
                'category_id' => $category->id,
                'inventory_code' => 'SB-DUPLICATE',
                'name' => 'Meja',
                'condition' => ItemCondition::Baik->value,
            ])
            ->assertRedirect(route('admin.items.create'))
            ->assertSessionHasErrors([
                'inventory_code' => 'Kode inventaris sudah digunakan.',
            ]);

        $this->assertDatabaseCount('items', 1);
    }

    public function test_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');
        $admin = $this->createUserWithRole('Admin');
        $room = $this->createRoom();
        $category = Category::query()->create(['name' => 'Elektronik']);

        $this->actingAs($admin)
            ->from(route('admin.items.create'))
            ->post(route('admin.items.store'), [
                'room_id' => $room->id,
                'category_id' => $category->id,
                'inventory_code' => 'SB-NON-IMAGE',
                'name' => 'Barang dengan berkas tidak valid',
                'condition' => ItemCondition::Baik->value,
                'photo' => UploadedFile::fake()->create('dokumen.jpg', 10, 'text/plain'),
            ])
            ->assertRedirect(route('admin.items.create'))
            ->assertSessionHasErrors([
                'photo' => 'Foto barang harus berupa gambar.',
            ]);

        $this->assertDatabaseMissing('items', ['inventory_code' => 'SB-NON-IMAGE']);
    }

    public function test_photo_larger_than_two_megabytes_is_rejected(): void
    {
        Storage::fake('public');
        $admin = $this->createUserWithRole('Admin');
        $room = $this->createRoom();
        $category = Category::query()->create(['name' => 'Elektronik']);

        $this->actingAs($admin)
            ->from(route('admin.items.create'))
            ->post(route('admin.items.store'), [
                'room_id' => $room->id,
                'category_id' => $category->id,
                'inventory_code' => 'SB-OVERSIZED',
                'name' => 'Barang dengan foto terlalu besar',
                'condition' => ItemCondition::Baik->value,
                'photo' => UploadedFile::fake()->image('besar.png')->size(2049),
            ])
            ->assertRedirect(route('admin.items.create'))
            ->assertSessionHasErrors([
                'photo' => 'Ukuran foto maksimal 2 MB.',
            ]);

        $this->assertDatabaseMissing('items', ['inventory_code' => 'SB-OVERSIZED']);
    }

    public function test_admin_can_replace_an_item_photo_and_the_old_file_is_removed(): void
    {
        Storage::fake('public');
        $admin = $this->createUserWithRole('Admin');
        $room = $this->createRoom();
        $category = Category::query()->create(['name' => 'Elektronik']);
        $item = $this->createItem($room, $category, 'SB-PHOTO-REPLACE', [
            'photo_url' => 'items/old-photo.png',
        ]);
        Storage::disk('public')->put($item->photo_url, 'old photo');

        $this->actingAs($admin)
            ->put(route('admin.items.update', $item), [
                'room_id' => $room->id,
                'category_id' => $category->id,
                'inventory_code' => $item->inventory_code,
                'name' => $item->name,
                'condition' => ItemCondition::Baik->value,
                'photo' => UploadedFile::fake()->image('new-photo.png'),
            ])
            ->assertRedirect(route('admin.items.index'));

        $item->refresh();
        $this->assertNotSame('items/old-photo.png', $item->photo_url);
        Storage::disk('public')->assertMissing('items/old-photo.png');
        Storage::disk('public')->assertExists($item->photo_url);
    }

    public function test_item_used_by_a_report_cannot_be_deleted(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $reporter = $this->createUserWithRole('Siswa');
        $room = $this->createRoom();
        $category = Category::query()->create(['name' => 'Elektronik']);
        $item = $this->createItem($room, $category, 'SB-REPORTED-ITEM');
        Report::query()->create([
            'reporter_user_id' => $reporter->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'item_id' => $item->id,
            'title' => 'Proyektor rusak',
            'description' => 'Proyektor tidak menyala.',
            'status' => ReportStatus::Baru,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.items.destroy', $item))
            ->assertRedirect(route('admin.items.index'))
            ->assertSessionHas('error', 'Barang tidak dapat dihapus karena masih digunakan oleh laporan.');

        $this->assertModelExists($item);
    }

    public function test_admin_can_delete_an_unused_item_and_its_photo(): void
    {
        Storage::fake('public');
        $admin = $this->createUserWithRole('Admin');
        $room = $this->createRoom();
        $category = Category::query()->create(['name' => 'Elektronik']);
        $item = $this->createItem($room, $category, 'SB-DELETE-ITEM', [
            'photo_url' => 'items/delete-photo.png',
        ]);
        Storage::disk('public')->put($item->photo_url, 'photo');

        $this->actingAs($admin)
            ->delete(route('admin.items.destroy', $item))
            ->assertRedirect(route('admin.items.index'))
            ->assertSessionHas('success', 'Barang berhasil dihapus.');

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
        Storage::disk('public')->assertMissing('items/delete-photo.png');
    }

    public function test_item_detail_shows_inventory_attributes_and_room_responsibility(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $teacher = $this->createUserWithRole('Guru');
        $rayon = Rayon::query()->create([
            'pembimbing_user_id' => $teacher->id,
            'name' => 'Rayon Cibedug',
        ]);
        $room = $this->createRoom(['rayon_id' => $rayon->id]);
        $category = Category::query()->create(['name' => 'Elektronik']);
        $item = $this->createItem($room, $category, 'SB-DETAIL-ITEM', [
            'brand' => 'Epson',
            'model' => 'X1',
            'specification' => 'HDMI',
            'serial_number' => 'SN-123',
            'received_date' => '2025-03-04',
            'purchase_price' => '250000.00',
            'notes' => 'Catatan barang',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.items.show', $item))
            ->assertOk()
            ->assertSee('SB-DETAIL-ITEM')
            ->assertSee('Gedung Uji')
            ->assertSee('Ruang Uji')
            ->assertSee('Rayon Cibedug')
            ->assertSee($teacher->name)
            ->assertSee('Epson')
            ->assertSee('X1')
            ->assertSee('HDMI')
            ->assertSee('SN-123')
            ->assertSee('Catatan barang');
    }

    public function test_item_list_filters_by_room_category_and_condition(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $room = $this->createRoom();
        $otherRoom = $this->createRoom();
        $category = Category::query()->create(['name' => 'Elektronik']);
        $otherCategory = Category::query()->create(['name' => 'Furnitur']);
        $this->createItem($room, $category, 'SB-FILTER-KEEP', [
            'condition' => ItemCondition::Baik,
        ]);
        $this->createItem($otherRoom, $otherCategory, 'SB-FILTER-HIDE', [
            'condition' => ItemCondition::RusakBerat,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.items.index', [
                'room_id' => $room->id,
                'category_id' => $category->id,
                'condition' => ItemCondition::Baik->value,
            ]))
            ->assertOk()
            ->assertSee('SB-FILTER-KEEP')
            ->assertDontSee('SB-FILTER-HIDE');
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::query()->firstOrCreate(['name' => $roleName]);

        return User::factory()->for($role)->create();
    }

    /**
     * @param  array<string, int|null>  $attributes
     */
    private function createRoom(array $attributes = []): Room
    {
        $building = Building::query()->create(['name' => 'Gedung Uji']);
        if (! isset($attributes['rayon_id']) && ! isset($attributes['pj_user_id'])) {
            $attributes['pj_user_id'] = $this->createUserWithRole('Guru')->id;
        }

        if (isset($attributes['rayon_id'])) {
            $attributes['pj_user_id'] = null;
        }

        return Room::query()->create([
            'building_id' => $building->id,
            'name' => 'Ruang Uji',
            ...$attributes,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createItem(Room $room, Category $category, string $inventoryCode, array $attributes = []): Item
    {
        return Item::query()->create([
            'room_id' => $room->id,
            'category_id' => $category->id,
            'inventory_code' => $inventoryCode,
            'name' => 'Barang Uji',
            'condition' => ItemCondition::Baik,
            ...$attributes,
        ]);
    }
}
