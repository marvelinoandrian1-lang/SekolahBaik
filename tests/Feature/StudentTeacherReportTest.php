<?php

namespace Tests\Feature;

use App\Enums\AttachmentType;
use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\ReportStatusHistory;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class StudentTeacherReportTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_student_can_submit_a_report_with_a_private_photo_and_initial_history(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        Storage::fake('local');
        $student = $this->user('siswa1@sekolahbaik.test');
        $room = Room::query()->where('name', '203')->firstOrFail();
        $category = Category::query()->where('name', 'Kelistrikan')->firstOrFail();
        $reportCount = Report::query()->count();

        $response = $this->actingAs($student)
            ->post(route('reports.store'), [
                'title' => 'Lampu ruang 203 mati',
                'description' => 'Lampu tidak menyala sejak pagi.',
                'category_id' => $category->getKey(),
                'room_id' => $room->getKey(),
                'item_id' => $room->items()->where('inventory_code', 'INV-LI-002')->value('id'),
                'photo' => UploadedFile::fake()->image('lampu-rusak.jpg'),
            ]);

        $report = Report::query()->where('title', 'Lampu ruang 203 mati')->firstOrFail();

        $response->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('success', 'Pengaduan berhasil dikirim. Terima kasih sudah peduli pada sekolah!');
        $this->assertSame($reportCount + 1, Report::query()->count());
        $this->assertDatabaseHas('reports', [
            'id' => $report->getKey(),
            'reporter_user_id' => $student->getKey(),
            'status' => ReportStatus::Baru->value,
        ]);
        $this->assertSame(1, $report->histories()->count());
        $this->assertDatabaseHas('report_status_histories', [
            'report_id' => $report->getKey(),
            'changed_by_user_id' => $student->getKey(),
            'old_status' => null,
            'new_status' => ReportStatus::Baru->value,
        ]);

        $attachment = $report->attachments()->sole();
        $this->assertSame(AttachmentType::BuktiAwal, $attachment->type);
        Storage::disk('local')->assertExists($attachment->file_path);
    }

    public function test_report_rejects_an_item_from_another_room_and_keeps_the_form_input(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $student = $this->user('siswa1@sekolahbaik.test');
        $room = Room::query()->where('name', '203')->firstOrFail();
        $category = Category::query()->where('name', 'Elektronik')->firstOrFail();
        $otherRoomItemId = Room::query()
            ->where('name', '201')
            ->firstOrFail()
            ->items()
            ->value('id');

        $this->actingAs($student)
            ->from(route('reports.create'))
            ->post(route('reports.store'), [
                'title' => 'Barang dari ruangan lain',
                'description' => 'Barang ini bukan bagian dari ruangan yang dipilih.',
                'category_id' => $category->getKey(),
                'room_id' => $room->getKey(),
                'item_id' => $otherRoomItemId,
            ])
            ->assertRedirect(route('reports.create'))
            ->assertSessionHasErrors([
                'item_id' => 'Barang harus berada di ruangan yang sama dengan laporan.',
            ])
            ->assertSessionHas('_old_input.title', 'Barang dari ruangan lain');

        $this->assertDatabaseMissing('reports', ['title' => 'Barang dari ruangan lain']);
    }

    public function test_report_rejects_a_photo_larger_than_two_megabytes(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $student = $this->user('siswa1@sekolahbaik.test');
        $room = Room::query()->where('name', '203')->firstOrFail();
        $category = Category::query()->where('name', 'Elektronik')->firstOrFail();

        $this->actingAs($student)
            ->from(route('reports.create'))
            ->post(route('reports.store'), [
                'title' => 'Foto terlalu besar',
                'description' => 'Ukuran foto harus ditolak di server.',
                'category_id' => $category->getKey(),
                'room_id' => $room->getKey(),
                'photo' => UploadedFile::fake()->image('besar.jpg')->size(2049),
            ])
            ->assertRedirect(route('reports.create'))
            ->assertSessionHasErrors([
                'photo' => 'Ukuran foto maksimal 2 MB.',
            ]);

        $this->assertDatabaseMissing('reports', ['title' => 'Foto terlalu besar']);
    }

    public function test_transaction_failure_rolls_back_report_and_removes_the_uploaded_photo(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        Storage::fake('local');
        $student = $this->user('siswa1@sekolahbaik.test');
        $room = Room::query()->where('name', '203')->firstOrFail();
        $category = Category::query()->where('name', 'Elektronik')->firstOrFail();
        $reportCount = Report::query()->count();
        $historyCount = ReportStatusHistory::query()->count();
        $attachmentCount = ReportAttachment::query()->count();
        Event::listen('eloquent.created: '.ReportStatusHistory::class, function (): void {
            throw new RuntimeException('Simulasi kegagalan setelah laporan dibuat.');
        });

        $this->actingAs($student)
            ->from(route('reports.create'))
            ->post(route('reports.store'), [
                'title' => 'Laporan gagal transaksi',
                'description' => 'Input harus tetap tersedia setelah kegagalan.',
                'category_id' => $category->getKey(),
                'room_id' => $room->getKey(),
                'photo' => UploadedFile::fake()->image('bukti-gagal.png'),
            ])
            ->assertRedirect(route('reports.create'))
            ->assertSessionHasErrors([
                'submission' => 'Laporan gagal disimpan. Silakan coba kembali.',
            ])
            ->assertSessionHas('_old_input.title', 'Laporan gagal transaksi');

        $this->assertSame($reportCount, Report::query()->count());
        $this->assertSame($historyCount, ReportStatusHistory::query()->count());
        $this->assertSame($attachmentCount, ReportAttachment::query()->count());
        $this->assertDatabaseMissing('reports', ['title' => 'Laporan gagal transaksi']);
        Storage::disk('local')->assertDirectoryEmpty('reports');
    }

    public function test_teacher_cannot_post_a_status_change(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $teacher = $this->user('guru1@sekolahbaik.test');
        $report = $this->report('Proyektor tidak menyala');

        $this->actingAs($teacher)
            ->post(route('reports.status.update', $report), [
                'status' => ReportStatus::Diproses->value,
            ])
            ->assertForbidden();

        $this->assertSame(ReportStatus::Baru, $report->fresh()->status);
    }

    public function test_student_report_list_contains_only_their_own_reports(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $student = $this->user('siswa1@sekolahbaik.test');

        $this->actingAs($student)
            ->get(route('reports.mine.index'))
            ->assertOk()
            ->assertSeeText('Proyektor tidak menyala')
            ->assertSeeText('Laptop tidak mengisi daya')
            ->assertDontSeeText('Komputer sering mati');
    }

    public function test_student_can_open_the_report_form_with_room_dependent_item_selection(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $student = $this->user('siswa1@sekolahbaik.test');

        $this->actingAs($student)
            ->get(route('reports.create'))
            ->assertOk()
            ->assertSeeText('Informasi laporan')
            ->assertSeeText('Barang')
            ->assertSee('data-room-items', false)
            ->assertSee('data-photo-preview', false);
    }

    public function test_teacher_room_list_includes_reports_from_managed_rooms_including_their_own(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $teacher = $this->user('guru3@sekolahbaik.test');
        $managedRoom = Room::query()->where('name', '301')->firstOrFail();
        $category = Category::query()->where('name', 'Elektronik')->firstOrFail();
        Report::query()->create([
            'reporter_user_id' => $teacher->getKey(),
            'category_id' => $category->getKey(),
            'room_id' => $managedRoom->getKey(),
            'title' => 'Laporan guru di ruang PJ',
            'description' => 'Guru melaporkan kerusakan di ruangan tanggung jawabnya.',
            'status' => ReportStatus::Baru,
        ]);

        $this->actingAs($teacher)
            ->get(route('guru.rooms.reports.index'))
            ->assertOk()
            ->assertSeeText('Laporan guru di ruang PJ')
            ->assertSeeText('Laptop tidak mengisi daya')
            ->assertDontSeeText('Wastafel bocor');
    }

    public function test_student_cannot_open_teacher_room_reports(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $student = $this->user('siswa1@sekolahbaik.test');

        $this->actingAs($student)
            ->get(route('guru.rooms.reports.index'))
            ->assertForbidden();
    }

    public function test_logged_in_student_receives_only_items_from_the_requested_room(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $student = $this->user('siswa1@sekolahbaik.test');
        $room = Room::query()->where('name', '203')->firstOrFail();

        $this->actingAs($student)
            ->get(route('rooms.items.index', $room))
            ->assertOk()
            ->assertExactJson([
                [
                    'id' => $room->items()->where('inventory_code', 'INV-FU-003')->value('id'),
                    'inventory_code' => 'INV-FU-003',
                    'name' => 'Papan Tulis',
                ],
                [
                    'id' => $room->items()->where('inventory_code', 'INV-EL-003')->value('id'),
                    'inventory_code' => 'INV-EL-003',
                    'name' => 'Proyektor',
                ],
                [
                    'id' => $room->items()->where('inventory_code', 'INV-LI-002')->value('id'),
                    'inventory_code' => 'INV-LI-002',
                    'name' => 'Stop Kontak',
                ],
            ]);
    }

    public function test_guest_is_redirected_to_login_from_room_items_endpoint(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $room = Room::query()->where('name', '203')->firstOrFail();

        $this->get(route('rooms.items.index', $room))
            ->assertRedirect(route('login'));
    }

    private function user(string $email): User
    {
        return User::query()->where('email', $email)->firstOrFail();
    }

    private function report(string $title): Report
    {
        return Report::query()->where('title', $title)->firstOrFail();
    }
}
