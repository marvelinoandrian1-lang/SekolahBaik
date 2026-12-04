<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_dashboard_displays_weekly_status_and_category_chart_data(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 4, 10, 0, 0));

        try {
            $admin = $this->createUserWithRole('Admin');
            $siswa = $this->createUserWithRole('Siswa');
            $building = Building::query()->create(['name' => 'Gedung Utama']);
            $room = Room::query()->create(['building_id' => $building->id, 'name' => 'X-1']);
            $elektronik = Category::query()->create(['name' => 'Elektronik']);
            $sanitasi = Category::query()->create(['name' => 'Sanitasi']);

            // 2 reports this week (Monday Dec 1 & Friday Dec 4)
            $this->createReportAt($siswa, $elektronik, $room, ReportStatus::Baru, Carbon::create(2026, 12, 1, 9, 0));
            $this->createReportAt($siswa, $elektronik, $room, ReportStatus::Selesai, Carbon::create(2026, 12, 4, 8, 30));

            // 1 report last week (should not count in weekly total, but counts in total & status & category)
            $this->createReportAt($siswa, $sanitasi, $room, ReportStatus::Diproses, Carbon::create(2026, 11, 25, 10, 0));

            $response = $this->actingAs($admin)->get(route('admin.dashboard'));

            $response->assertOk()
                ->assertSee('Laporan minggu ini')
                ->assertSee('Persentase status laporan')
                ->assertSee('Laporan per kategori')
                ->assertSee('adminWeeklyReportsChart')
                ->assertSee('adminStatusPercentageChart')
                ->assertSee('adminCategoryReportsChart')
                ->assertSee('chart.js')
                ->assertViewHas('totalReports', 3)
                ->assertViewHas('weeklyTotal', 2)
                ->assertViewHas('unassignedCount', 1);

            $chartData = $response->viewData('chartData');

            $this->assertSame(2, $chartData['weekly']['total']);
            $this->assertSame(7, count($chartData['weekly']['labels']));
            $this->assertSame(2, array_sum($chartData['weekly']['counts']));
            $this->assertSame([1, 1, 1, 0], $chartData['status']['counts']);
            $this->assertSame(['Elektronik', 'Sanitasi'], $chartData['categories']['labels']);
            $this->assertSame([2, 1], $chartData['categories']['counts']);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $guru = $this->createUserWithRole('Guru');

        $this->actingAs($guru)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::query()->firstOrCreate(['name' => $roleName]);

        return User::factory()->for($role)->create();
    }

    private function createReportAt(User $reporter, Category $category, Room $room, ReportStatus $status, Carbon $createdAt): Report
    {
        $report = Report::query()->create([
            'reporter_user_id' => $reporter->id,
            'category_id' => $category->id,
            'room_id' => $room->id,
            'title' => 'Laporan '.$status->value,
            'description' => 'Deskripsi uji.',
            'status' => $status,
        ]);

        $report->forceFill([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ])->saveQuietly();

        return $report;
    }
}
