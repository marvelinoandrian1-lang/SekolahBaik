<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Exceptions\ReportOperationException;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportStatusHistory;
use App\Models\User;
use App\Services\ReportService;
use Database\Seeders\DemoSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class ReportWorkflowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_report_list_displays_reporter_room_status_and_active_petugas(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $admin = $this->user('admin@sekolahbaik.test');

        $response = $this->actingAs($admin)->get(route('admin.reports.index'));

        $response->assertOk()
            ->assertSeeText('Semua laporan')
            ->assertSeeText('Siswa Satu')
            ->assertSeeText('Ruang 203')
            ->assertSeeText('Petugas Satu');
    }

    public function test_petugas_dashboard_lists_all_reports_and_offers_assigned_to_me_filter(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $petugas = $this->user('petugas1@sekolahbaik.test');

        $response = $this->actingAs($petugas)->get(route('petugas.dashboard'));

        $response->assertOk()
            ->assertSeeText('Dashboard petugas')
            ->assertSeeText('Proyektor tidak menyala')
            ->assertSeeText('Komputer sering mati')
            ->assertSeeText('Ditugaskan ke saya')
            ->assertSeeText('Tidak memenuhi kriteria')
            ->assertDontSee('/petugas/reports');

        $this->actingAs($petugas)->get('/petugas/reports')->assertNotFound();
    }

    public function test_admin_receives_403_when_submitting_a_status_change(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $admin = $this->user('admin@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');

        $this->actingAs($admin)
            ->post(route('reports.status.update', $report), [
                'status' => ReportStatus::Selesai->value,
                'note' => 'Sudah diperbaiki.',
            ])
            ->assertForbidden();

        $this->assertSame(ReportStatus::Diproses, $report->fresh()->status);
    }

    public function test_unassigned_petugas_receives_403_when_submitting_a_status_change(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $petugas = $this->user('petugas1@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');

        $this->actingAs($petugas)
            ->post(route('reports.status.update', $report), [
                'status' => ReportStatus::Selesai->value,
                'note' => 'Sudah diperbaiki.',
            ])
            ->assertForbidden();

        $this->assertSame(ReportStatus::Diproses, $report->fresh()->status);
    }

    public function test_status_form_is_only_shown_to_the_assigned_petugas_with_allowed_transitions(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $assignedPetugas = $this->user('petugas2@sekolahbaik.test');
        $otherPetugas = $this->user('petugas1@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');

        $this->actingAs($assignedPetugas)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('value="selesai"', false)
            ->assertSee('value="ditolak"', false)
            ->assertDontSee('value="baru"', false)
            ->assertSeeText('Simpan pembaruan');

        $this->actingAs($otherPetugas)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertDontSeeText('Simpan pembaruan');
    }

    public function test_reassignment_leaves_one_active_assignment_and_forbids_the_previous_petugas(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $admin = $this->user('admin@sekolahbaik.test');
        $previousPetugas = $this->user('petugas2@sekolahbaik.test');
        $newPetugas = $this->user('petugas1@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');
        $oldAssignment = $report->activeAssignment()->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.reports.assign', $report), [
                'assigned_to_user_id' => $newPetugas->getKey(),
            ])
            ->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('success');

        $this->assertFalse($oldAssignment->fresh()->is_active);
        $this->assertSame(1, ReportAssignment::query()
            ->where('report_id', $report->getKey())
            ->where('is_active', true)
            ->count());
        $this->assertDatabaseHas('report_assignments', [
            'report_id' => $report->getKey(),
            'assigned_to_user_id' => $newPetugas->getKey(),
            'is_active' => true,
        ]);

        $this->actingAs($previousPetugas)
            ->post(route('reports.status.update', $report), [
                'status' => ReportStatus::Selesai->value,
                'note' => 'Selesai.',
            ])
            ->assertForbidden();
    }

    public function test_admin_cannot_assign_a_user_without_the_petugas_role(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $admin = $this->user('admin@sekolahbaik.test');
        $teacher = $this->user('guru1@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');
        $assignmentCount = $report->assignments()->count();

        $this->actingAs($admin)
            ->post(route('admin.reports.assign', $report), [
                'assigned_to_user_id' => $teacher->getKey(),
            ])
            ->assertSessionHasErrors(['assigned_to_user_id']);

        $this->assertSame($assignmentCount, $report->assignments()->count());
        $this->assertSame($this->user('petugas2@sekolahbaik.test')->getKey(), $report->activeAssignment()->value('assigned_to_user_id'));
    }

    public function test_rejected_status_requires_a_note_and_does_not_change_the_report(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $petugas = $this->user('petugas2@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');

        $this->actingAs($petugas)
            ->from(route('reports.show', $report))
            ->post(route('reports.status.update', $report), [
                'status' => ReportStatus::Ditolak->value,
            ])
            ->assertRedirect(route('reports.show', $report))
            ->assertSessionHasErrors(['note']);

        $this->assertSame(ReportStatus::Diproses, $report->fresh()->status);
    }

    public function test_valid_status_change_adds_exactly_one_history_with_the_old_and_new_status(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $petugas = $this->user('petugas2@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');
        $historyCount = $report->histories()->count();

        $this->actingAs($petugas)
            ->post(route('reports.status.update', $report), [
                'status' => ReportStatus::Selesai->value,
                'note' => 'Komputer sudah diperbaiki.',
            ])
            ->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('success');

        $this->assertSame(ReportStatus::Selesai, $report->fresh()->status);
        $this->assertSame($historyCount + 1, $report->histories()->count());
        $this->assertDatabaseHas('report_status_histories', [
            'report_id' => $report->getKey(),
            'changed_by_user_id' => $petugas->getKey(),
            'old_status' => ReportStatus::Diproses->value,
            'new_status' => ReportStatus::Selesai->value,
            'note' => 'Komputer sudah diperbaiki.',
        ]);
    }

    public function test_final_report_cannot_transition_back_to_processing(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $petugas = $this->user('petugas1@sekolahbaik.test');
        $report = $this->report('Kursi siswa patah');

        try {
            app(ReportService::class)->changeStatus(
                $report,
                $petugas,
                ReportStatus::Diproses,
                null,
                [],
            );
            $this->fail('Laporan selesai tidak boleh dibuka kembali.');
        } catch (ReportOperationException $exception) {
            $this->assertSame('Status laporan sudah final dan tidak dapat diubah.', $exception->getMessage());
        }

        $this->assertSame(ReportStatus::Selesai, $report->fresh()->status);
    }

    public function test_failure_during_status_history_creation_rolls_back_status_history_and_photo(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        Storage::fake('local');
        $petugas = $this->user('petugas2@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');
        $historyCount = $report->histories()->count();
        $photo = UploadedFile::fake()->image('bukti-selesai.png');

        ReportStatusHistory::creating(function (ReportStatusHistory $history): void {
            throw new RuntimeException('Simulasi kegagalan saat menyimpan riwayat.');
        });

        try {
            app(ReportService::class)->changeStatus(
                $report,
                $petugas,
                ReportStatus::Selesai,
                'Komputer sudah diperbaiki.',
                ['bukti_selesai' => $photo],
            );
            $this->fail('Kegagalan pembuatan riwayat seharusnya membatalkan transaksi.');
        } catch (ReportOperationException $exception) {
            $this->assertSame('Perubahan status laporan gagal disimpan.', $exception->getMessage());
        }

        $this->assertSame(ReportStatus::Diproses, $report->fresh()->status);
        $this->assertSame($historyCount, $report->histories()->count());
        $this->assertSame(0, $report->attachments()->where('type', 'bukti_selesai')->count());
        Storage::disk('local')->assertDirectoryEmpty('reports');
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
