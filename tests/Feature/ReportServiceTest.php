<?php

namespace Tests\Feature;

use App\Enums\AttachmentType;
use App\Enums\ReportStatus;
use App\Exceptions\ReportOperationException;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\Room;
use App\Models\User;
use App\Services\ReportService;
use Database\Seeders\DemoSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_create_saves_the_private_photo_and_initial_status_history(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        Storage::fake('local');
        $student = $this->user('siswa1@sekolahbaik.test');
        $room = Room::query()->where('name', '203')->firstOrFail();
        $category = Category::query()->where('name', 'Elektronik')->firstOrFail();
        $photo = UploadedFile::fake()->image('proyektor.jpg');

        $report = app(ReportService::class)->create($student, [
            'category_id' => $category->getKey(),
            'room_id' => $room->getKey(),
            'item_id' => $room->items()->where('inventory_code', 'INV-EL-003')->value('id'),
            'title' => 'Proyektor berkedip',
            'description' => 'Gambar proyektor berkedip saat digunakan.',
        ], ['bukti_awal' => $photo]);

        $report->load('attachments');
        $attachment = $report->attachments->sole();

        $this->assertSame(ReportStatus::Baru, $report->status);
        $this->assertDatabaseHas('report_status_histories', [
            'report_id' => $report->getKey(),
            'changed_by_user_id' => $student->getKey(),
            'old_status' => null,
            'new_status' => ReportStatus::Baru->value,
        ]);
        $this->assertSame(AttachmentType::BuktiAwal, $attachment->type);
        Storage::disk('local')->assertExists($attachment->file_path);
    }

    public function test_change_status_records_the_transition_and_completion_photo(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        Storage::fake('local');
        $petugas = $this->user('petugas2@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');
        $photo = UploadedFile::fake()->image('komputer-selesai.png');

        $updatedReport = app(ReportService::class)->changeStatus(
            $report,
            $petugas,
            ReportStatus::Selesai,
            'Komputer sudah diperbaiki.',
            ['bukti_selesai' => $photo],
        );
        $attachment = $updatedReport->attachments()->firstOrFail();

        $this->assertSame(ReportStatus::Selesai, $updatedReport->status);
        $this->assertDatabaseHas('report_status_histories', [
            'report_id' => $report->getKey(),
            'changed_by_user_id' => $petugas->getKey(),
            'old_status' => ReportStatus::Diproses->value,
            'new_status' => ReportStatus::Selesai->value,
            'note' => 'Komputer sudah diperbaiki.',
        ]);
        $this->assertSame(AttachmentType::BuktiSelesai, $attachment->type);
        Storage::disk('local')->assertExists($attachment->file_path);
    }

    public function test_invalid_status_transition_cleans_up_a_photo_saved_before_the_transaction(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        Storage::fake('local');
        $petugas = $this->user('petugas1@sekolahbaik.test');
        $report = $this->report('Proyektor tidak menyala');
        $photo = UploadedFile::fake()->image('bukti-selesai.jpg');

        try {
            app(ReportService::class)->changeStatus(
                $report,
                $petugas,
                ReportStatus::Selesai,
                null,
                ['bukti_selesai' => $photo],
            );
            $this->fail('Transisi dari status baru ke selesai seharusnya ditolak.');
        } catch (ReportOperationException $exception) {
            $this->assertSame('Perubahan status tersebut tidak diperbolehkan.', $exception->getMessage());
        }

        Storage::disk('local')->assertDirectoryEmpty('reports');
        $this->assertSame(ReportStatus::Baru, $report->fresh()->status);
    }

    public function test_assign_deactivates_the_previous_assignment_and_keeps_history(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $admin = $this->user('admin@sekolahbaik.test');
        $newPetugas = $this->user('petugas2@sekolahbaik.test');
        $report = $this->report('Proyektor tidak menyala');
        $oldAssignment = $report->assignments()->where('is_active', true)->firstOrFail();

        $newAssignment = app(ReportService::class)->assign($report, $admin, $newPetugas);

        $this->assertFalse($oldAssignment->fresh()->is_active);
        $this->assertTrue($newAssignment->is_active);
        $this->assertSame(2, ReportAssignment::query()->where('report_id', $report->getKey())->count());
        $this->assertSame(1, ReportAssignment::query()
            ->where('report_id', $report->getKey())
            ->where('is_active', true)
            ->count());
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
