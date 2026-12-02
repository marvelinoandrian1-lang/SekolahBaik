<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_forbidden_response_displays_the_indonesian_error_page(): void
    {
        $studentRole = Role::factory()->create(['name' => 'Siswa']);
        $student = User::factory()->for($studentRole)->create();

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSeeText('Akses ditolak');
    }

    public function test_not_found_response_displays_the_indonesian_error_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSeeText('Halaman tidak ditemukan');
    }

    public function test_expired_session_error_template_displays_the_indonesian_message(): void
    {
        $html = view('errors.419')->render();

        $this->assertStringContainsString('Sesi kedaluwarsa', strip_tags($html));
        $this->assertStringContainsString('Silakan kembali dan kirim ulang formulir.', strip_tags($html));
    }

    public function test_server_error_template_displays_the_indonesian_message(): void
    {
        $html = view('errors.500')->render();

        $this->assertStringContainsString('Terjadi kesalahan', strip_tags($html));
        $this->assertStringContainsString('Silakan coba beberapa saat lagi.', strip_tags($html));
    }
}
