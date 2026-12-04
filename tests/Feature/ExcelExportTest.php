<?php

namespace Tests\Feature;

use App\Enums\ItemCondition;
use App\Enums\ReportStatus;
use App\Models\Building;
use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Testing\TestResponse;
use OpenSpout\Reader\XLSX\Reader;
use Tests\TestCase;

class ExcelExportTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guru_can_export_own_reports_and_siswa_cannot(): void
    {
        $guru = $this->createUserWithRole('Guru', ['name' => 'Bu Sari']);
        $otherGuru = $this->createUserWithRole('Guru', ['name' => 'Pak Budi']);
        $siswa = $this->createUserWithRole('Siswa', ['name' => 'Ani']);
        $category = Category::query()->create(['name' => 'Elektronik']);
        $room = $this->createRoom();
        $item = Item::query()->create([
            'room_id' => $room->id,
            'category_id' => $category->id,
            'inventory_code' => 'INV-001',
            'name' => 'Proyektor',
            'condition' => ItemCondition::RusakRingan,
        ]);

        Report::query()->create([
            'reporter_user_id' => $guru->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'item_id' => $item->id,
            'title' => 'Proyektor redup',
            'description' => 'Tampilan proyektor sangat gelap.',
            'status' => ReportStatus::Diproses,
        ]);

        Report::query()->create([
            'reporter_user_id' => $otherGuru->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'title' => 'Laporan guru lain',
            'description' => 'Tidak boleh muncul di export Bu Sari.',
            'status' => ReportStatus::Baru,
        ]);

        $this->actingAs($siswa)
            ->get(route('reports.mine.index'))
            ->assertOk()
            ->assertDontSee(route('reports.mine.export'));

        $this->actingAs($siswa)
            ->get(route('reports.mine.export'))
            ->assertForbidden();

        $this->actingAs($guru)
            ->get(route('reports.mine.index'))
            ->assertOk()
            ->assertSee(route('reports.mine.export'));

        $response = $this->actingAs($guru)->get(route('reports.mine.export'));
        $rows = $this->assertXlsxDownloadAndReadRows($response);

        $this->assertCount(2, $rows);
        $this->assertSame(
            ['No', 'Kode Laporan', 'Judul', 'Kategori', 'Gedung', 'Ruangan', 'Barang', 'Deskripsi', 'Status', 'Tanggal Dibuat'],
            $rows[0],
        );
        $this->assertSame('Proyektor redup', $rows[1][2]);
        $this->assertSame('Elektronik', $rows[1][3]);
        $this->assertSame('Proyektor (INV-001)', $rows[1][6]);
        $this->assertSame('Diproses', $rows[1][8]);
    }

    public function test_petugas_can_export_only_actively_assigned_reports(): void
    {
        $admin = $this->createUserWithRole('Admin', ['name' => 'Admin Utama']);
        $petugasA = $this->createUserWithRole('Petugas Sarpras', ['name' => 'Petugas A']);
        $petugasB = $this->createUserWithRole('Petugas Sarpras', ['name' => 'Petugas B']);
        $siswa = $this->createUserWithRole('Siswa', ['name' => 'Pelapor Siswa']);
        $category = Category::query()->create(['name' => 'Meubeler']);
        $room = $this->createRoom();
        $reportService = app(ReportService::class);

        $activeReport = Report::query()->create([
            'reporter_user_id' => $siswa->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'title' => 'Kursi patah',
            'description' => 'Satu kursi patah di baris depan.',
            'status' => ReportStatus::Baru,
        ]);
        $reportService->assign($activeReport, $admin, $petugasA);

        $completedReport = Report::query()->create([
            'reporter_user_id' => $siswa->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'title' => 'Meja goyang',
            'description' => 'Meja sudah diperbaiki.',
            'status' => ReportStatus::Selesai,
        ]);
        $reportService->assign($completedReport, $admin, $petugasA);

        $reassignedReport = Report::query()->create([
            'reporter_user_id' => $siswa->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'title' => 'Lemari dialihkan',
            'description' => 'Dialihkan ke petugas B.',
            'status' => ReportStatus::Baru,
        ]);
        $reportService->assign($reassignedReport, $admin, $petugasA);
        $reportService->assign($reassignedReport, $admin, $petugasB);

        Report::query()->create([
            'reporter_user_id' => $siswa->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'title' => 'Belum ditugaskan',
            'description' => 'Belum ada petugas.',
            'status' => ReportStatus::Baru,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertDontSee(route('petugas.assignments.export'));

        $this->actingAs($admin)
            ->get(route('petugas.assignments.export'))
            ->assertForbidden();

        $this->actingAs($petugasA)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee(route('petugas.assignments.export'));

        $response = $this->actingAs($petugasA)->get(route('petugas.assignments.export'));
        $rows = $this->assertXlsxDownloadAndReadRows($response);

        $this->assertCount(3, $rows);
        $titles = array_column(array_slice($rows, 1), 2);
        $this->assertContains('Kursi patah', $titles);
        $this->assertContains('Meja goyang', $titles);
        $this->assertNotContains('Lemari dialihkan', $titles);
        $this->assertNotContains('Belum ditugaskan', $titles);
        $this->assertSame('Admin Utama', $rows[1][11]);
    }

    public function test_admin_can_export_categories_and_non_admin_cannot(): void
    {
        $admin = $this->createUserWithRole('Admin');
        $guru = $this->createUserWithRole('Guru');
        $room = $this->createRoom();
        $category = Category::query()->create([
            'name' => 'Kelistrikan',
            'description' => 'Instalasi listrik dan lampu',
        ]);

        Item::query()->create([
            'room_id' => $room->id,
            'category_id' => $category->id,
            'inventory_code' => 'LST-01',
            'name' => 'Lampu LED',
            'condition' => ItemCondition::Baik,
        ]);

        Report::query()->create([
            'reporter_user_id' => $guru->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'title' => 'Lampu berkedip',
            'description' => 'Lampu ruang kelas berkedip.',
            'status' => ReportStatus::Baru,
        ]);

        $this->actingAs($guru)
            ->get(route('admin.categories.export'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee(route('admin.categories.export'));

        $response = $this->actingAs($admin)->get(route('admin.categories.export'));
        $rows = $this->assertXlsxDownloadAndReadRows($response);

        $this->assertCount(2, $rows);
        $this->assertSame(['No', 'Nama Kategori', 'Deskripsi', 'Jumlah Barang', 'Jumlah Laporan'], $rows[0]);
        $this->assertSame([1, 'Kelistrikan', 'Instalasi listrik dan lampu', 1, 1], $rows[1]);
    }

    public function test_admin_can_export_users_with_optional_role_filter_and_non_admin_cannot(): void
    {
        $admin = $this->createUserWithRole('Admin', ['name' => 'Admin Sekolah', 'email' => 'admin@sekolah.test']);
        $guru = $this->createUserWithRole('Guru', ['name' => 'Guru Matematika', 'email' => 'guru@sekolah.test']);
        $this->createUserWithRole('Siswa', ['name' => 'Siswa Kelas X', 'email' => 'siswa@sekolah.test']);

        $this->actingAs($guru)
            ->get(route('admin.users.export'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee(route('admin.users.export'));

        $allResponse = $this->actingAs($admin)->get(route('admin.users.export'));
        $allRows = $this->assertXlsxDownloadAndReadRows($allResponse);

        $this->assertCount(4, $allRows);
        $this->assertSame(['No', 'Nama', 'Email', 'Peran', 'Tanggal Dibuat'], $allRows[0]);

        $filteredResponse = $this->actingAs($admin)->get(route('admin.users.export', ['role_id' => $guru->role_id]));
        $filteredRows = $this->assertXlsxDownloadAndReadRows($filteredResponse);

        $this->assertCount(2, $filteredRows);
        $this->assertSame('Guru Matematika', $filteredRows[1][1]);
        $this->assertSame('guru@sekolah.test', $filteredRows[1][2]);
        $this->assertSame('Guru', $filteredRows[1][3]);
    }

    /**
     * @return list<list<mixed>>
     */
    private function assertXlsxDownloadAndReadRows(TestResponse $response): array
    {
        $response->assertOk();
        $response->assertHeader(
            'content-type',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        );

        $filePath = $response->baseResponse->getFile()->getPathname();
        $reader = new Reader();
        $reader->open($filePath);

        $rows = [];

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $rows[] = $row->toArray();
            }

            break;
        }

        $reader->close();
        @unlink($filePath);

        return $rows;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createUserWithRole(string $roleName, array $attributes = []): User
    {
        $role = Role::query()->firstOrCreate(['name' => $roleName]);

        return User::factory()->for($role)->create($attributes);
    }

    private function createRoom(): Room
    {
        $building = Building::query()->create(['name' => 'Gedung A']);

        return Room::query()->create([
            'building_id' => $building->id,
            'name' => 'R101',
        ]);
    }
}
