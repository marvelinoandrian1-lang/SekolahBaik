<?php

namespace Tests\Feature;

use App\Enums\AttachmentType;
use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportAttachment;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportAccessTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_visible_scope_limits_students_to_their_own_reports(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $student = $this->user('siswa1@sekolahbaik.test');

        $titles = Report::query()->visibleTo($student)->orderBy('id')->pluck('title')->all();

        $this->assertSame(['Proyektor tidak menyala', 'Laptop tidak mengisi daya'], $titles);
    }

    public function test_visible_scope_includes_supervised_rayon_and_directly_managed_rooms_for_teachers(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $rayonTeacher = $this->user('guru1@sekolahbaik.test');
        $roomTeacher = $this->user('guru3@sekolahbaik.test');
        $unrelatedRoomReport = $this->report('Wastafel bocor');
        Report::query()->create([
            'reporter_user_id' => $rayonTeacher->getKey(),
            'category_id' => $unrelatedRoomReport->category_id,
            'room_id' => $unrelatedRoomReport->room_id,
            'title' => 'Laporan guru di ruangan lain',
            'description' => 'Guru melaporkan kerusakan di ruangan yang tidak dibimbingnya.',
            'status' => ReportStatus::Baru,
        ]);

        $rayonTitles = Report::query()->visibleTo($rayonTeacher)->orderBy('id')->pluck('title')->all();
        $roomTitles = Report::query()->visibleTo($roomTeacher)->orderBy('id')->pluck('title')->all();

        $this->assertSame(
            [
                'Proyektor tidak menyala',
                'Komputer sering mati',
                'Kursi siswa patah',
                'Laporan guru di ruangan lain',
            ],
            $rayonTitles,
        );
        $this->assertSame(['Laptop tidak mengisi daya'], $roomTitles);
    }

    public function test_visible_scope_includes_all_reports_for_petugas_and_admin(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $petugas = $this->user('petugas1@sekolahbaik.test');
        $admin = $this->user('admin@sekolahbaik.test');

        $petugasCount = Report::query()->visibleTo($petugas)->count();
        $adminCount = Report::query()->visibleTo($admin)->count();

        $this->assertSame(6, $petugasCount);
        $this->assertSame(6, $adminCount);
    }

    public function test_student_can_view_own_report_but_receives_403_for_another_students_report(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $student = $this->user('siswa1@sekolahbaik.test');
        $ownReport = $this->report('Proyektor tidak menyala');
        $otherReport = $this->report('Komputer sering mati');

        $this->actingAs($student)
            ->get(route('reports.show', $ownReport))
            ->assertOk()
            ->assertSeeText($ownReport->title);

        $this->get(route('reports.show', $otherReport))->assertForbidden();
    }

    public function test_teacher_can_view_supervised_room_report_but_receives_403_for_an_unrelated_room(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $teacher = $this->user('guru1@sekolahbaik.test');
        $supervisedReport = $this->report('Proyektor tidak menyala');
        $unrelatedReport = $this->report('Wastafel bocor');

        $this->actingAs($teacher)
            ->get(route('reports.show', $supervisedReport))
            ->assertOk()
            ->assertSeeText($supervisedReport->reporter->name);

        $this->get(route('reports.show', $unrelatedReport))->assertForbidden();
    }

    public function test_petugas_can_view_all_reports_but_cannot_update_an_unassigned_report(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $petugas = $this->user('petugas1@sekolahbaik.test');
        $assignedReport = $this->report('Proyektor tidak menyala');
        $unassignedReport = $this->report('Komputer sering mati');
        $finalReport = $this->report('Kursi siswa patah');
        ReportAssignment::query()->create([
            'report_id' => $finalReport->getKey(),
            'assigned_to_user_id' => $petugas->getKey(),
            'assigned_by_user_id' => $this->user('admin@sekolahbaik.test')->getKey(),
            'is_active' => true,
        ]);

        $this->actingAs($petugas)
            ->get(route('reports.show', $unassignedReport))
            ->assertOk()
            ->assertSeeText($unassignedReport->title);

        $this->assertTrue($petugas->can('updateStatus', $assignedReport));
        $this->assertFalse($petugas->can('updateStatus', $unassignedReport));
        $this->assertFalse($petugas->can('updateStatus', $finalReport));
    }

    public function test_admin_can_view_all_reports_and_assign_but_cannot_update_status(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $admin = $this->user('admin@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');

        $this->actingAs($admin)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSeeText($report->title);

        $this->assertTrue($admin->can('assign', $report));
        $this->assertFalse($admin->can('updateStatus', $report));
    }

    public function test_teacher_can_create_reports_but_cannot_assign_or_update_status(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        $teacher = $this->user('guru1@sekolahbaik.test');
        $report = $this->report('Proyektor tidak menyala');

        $this->assertTrue($teacher->can('create', Report::class));
        $this->assertFalse($teacher->can('assign', $report));
        $this->assertFalse($teacher->can('updateStatus', $report));
    }

    public function test_private_attachment_from_a_report_outside_the_users_scope_returns_403(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        Storage::fake('local');
        $student = $this->user('siswa1@sekolahbaik.test');
        $otherReport = $this->report('Komputer sering mati');
        $path = 'reports/foreign-proof.png';
        Storage::disk('local')->put($path, 'private image');
        $attachment = $this->attachment($otherReport, $path);

        $this->actingAs($student)
            ->get(route('reports.attachments.show', [$otherReport, $attachment]))
            ->assertForbidden();
    }

    public function test_authorized_user_receives_a_private_attachment_inline(): void
    {
        $this->seed([RoleSeeder::class, DemoSeeder::class]);
        Storage::fake('local');
        $student = $this->user('siswa2@sekolahbaik.test');
        $report = $this->report('Komputer sering mati');
        $path = 'reports/own-proof.png';
        Storage::disk('local')->put($path, 'private image');
        $attachment = $this->attachment($report, $path);

        $response = $this->actingAs($student)
            ->get(route('reports.attachments.show', [$report, $attachment]))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->assertStringStartsWith('inline;', (string) $response->headers->get('Content-Disposition'));
    }

    private function user(string $email): User
    {
        return User::query()->where('email', $email)->firstOrFail();
    }

    private function report(string $title): Report
    {
        return Report::query()->where('title', $title)->firstOrFail();
    }

    private function attachment(Report $report, string $path): ReportAttachment
    {
        return ReportAttachment::query()->create([
            'report_id' => $report->getKey(),
            'uploaded_by_user_id' => $report->reporter_user_id,
            'file_path' => $path,
            'mime_type' => 'image/png',
            'file_size' => 13,
            'type' => AttachmentType::BuktiAwal,
        ]);
    }
}
