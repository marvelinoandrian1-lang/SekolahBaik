<?php

namespace App\Services;

use App\Enums\AttachmentType;
use App\Enums\ReportStatus;
use App\Exceptions\ReportOperationException;
use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\ReportAssignment;
use App\Models\ReportAttachment;
use App\Models\ReportStatusHistory;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ReportService
{
    /**
     * @param  array{category_id: int|string, room_id: int|string, item_id?: int|string|null, title: string, description: string}  $data
     * @param  array{bukti_awal?: UploadedFile|null}  $files
     */
    public function create(User $user, array $data, array $files): Report
    {
        if (! $user->isSiswa() && ! $user->isGuru()) {
            throw new ReportOperationException('Hanya Siswa dan Guru yang dapat membuat laporan.');
        }

        $categoryId = $this->requiredId($data['category_id'] ?? null, 'kategori');

        if (! Category::query()->whereKey($categoryId)->exists()) {
            throw new ReportOperationException('Kategori laporan tidak ditemukan.');
        }

        $roomId = $this->requiredId($data['room_id'] ?? null, 'ruangan');
        $room = Room::query()->find($roomId);

        if ($room === null) {
            throw new ReportOperationException('Ruangan laporan tidak ditemukan.');
        }

        $itemId = $data['item_id'] ?? null;

        if ($itemId === '') {
            $itemId = null;
        }

        if ($itemId !== null) {
            $itemId = $this->requiredId($itemId, 'barang');
            $item = Item::query()->find($itemId);

            if ($item === null || $item->room_id !== $roomId) {
                throw new ReportOperationException('Barang harus berada di ruangan yang sama dengan laporan.');
            }
        }

        $title = $data['title'] ?? null;
        $description = $data['description'] ?? null;

        if (! is_string($title) || trim($title) === '' || Str::length($title) > 150) {
            throw new ReportOperationException('Judul laporan wajib diisi dan maksimal 150 karakter.');
        }

        if (! is_string($description) || trim($description) === '') {
            throw new ReportOperationException('Deskripsi laporan wajib diisi.');
        }

        $this->assertAllowedFileKeys($files, ['bukti_awal']);
        $file = $this->validatedFile($files['bukti_awal'] ?? null);
        $storedPath = $file === null ? null : $this->storePrivateFile($file);

        try {
            return DB::transaction(function () use ($user, $categoryId, $roomId, $itemId, $title, $description, $file, $storedPath): Report {
                $report = Report::query()->create([
                    'reporter_user_id' => $user->getKey(),
                    'category_id' => $categoryId,
                    'room_id' => $roomId,
                    'item_id' => $itemId,
                    'title' => $title,
                    'description' => $description,
                    'status' => ReportStatus::Baru,
                ]);

                ReportStatusHistory::query()->create([
                    'report_id' => $report->getKey(),
                    'changed_by_user_id' => $user->getKey(),
                    'old_status' => null,
                    'new_status' => ReportStatus::Baru,
                    'note' => null,
                ]);

                if ($file !== null && $storedPath !== null) {
                    $this->createAttachment($report, $user, $file, $storedPath, AttachmentType::BuktiAwal);
                }

                return $report;
            });
        } catch (Throwable $exception) {
            $this->cleanupOrFail($storedPath === null ? [] : [$storedPath], $exception);

            if ($exception instanceof ReportOperationException) {
                throw $exception;
            }

            throw new ReportOperationException('Laporan gagal disimpan. Silakan coba kembali.', previous: $exception);
        }
    }

    /**
     * @param  array{bukti_selesai?: UploadedFile|null}  $files
     */
    public function changeStatus(Report $report, User $user, ReportStatus $status, ?string $note, array $files): Report
    {
        if (! $user->isPetugas()) {
            throw new ReportOperationException('Hanya Petugas Sarpras yang dapat mengubah status laporan.');
        }

        $this->assertAllowedFileKeys($files, ['bukti_selesai']);
        $file = $this->validatedFile($files['bukti_selesai'] ?? null);

        if ($file !== null && $status !== ReportStatus::Selesai) {
            throw new ReportOperationException('Foto bukti selesai hanya dapat dilampirkan saat laporan diselesaikan.');
        }

        $storedPath = $file === null ? null : $this->storePrivateFile($file);

        try {
            return DB::transaction(function () use ($report, $user, $status, $note, $file, $storedPath): Report {
                $lockedReport = Report::query()
                    ->whereKey($report->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedReport->status->isFinal()) {
                    throw new ReportOperationException('Status laporan sudah final dan tidak dapat diubah.');
                }

                if (! in_array($status, $lockedReport->status->allowedNext(), true)) {
                    throw new ReportOperationException('Perubahan status tersebut tidak diperbolehkan.');
                }

                $hasActiveAssignment = ReportAssignment::query()
                    ->where('report_id', $lockedReport->getKey())
                    ->where('assigned_to_user_id', $user->getKey())
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->exists();

                if (! $hasActiveAssignment) {
                    throw new ReportOperationException('Laporan tidak memiliki penugasan aktif untuk Anda.');
                }

                if ($status === ReportStatus::Ditolak && ($note === null || trim($note) === '')) {
                    throw new ReportOperationException('Catatan wajib diisi saat laporan ditolak.');
                }

                if ($status === ReportStatus::Selesai && $lockedReport->attachments()->where('type', AttachmentType::BuktiSelesai->value)->exists()) {
                    throw new ReportOperationException('Laporan sudah memiliki foto bukti selesai.');
                }

                $oldStatus = $lockedReport->status;
                $lockedReport->status = $status;
                $lockedReport->save();

                ReportStatusHistory::query()->create([
                    'report_id' => $lockedReport->getKey(),
                    'changed_by_user_id' => $user->getKey(),
                    'old_status' => $oldStatus,
                    'new_status' => $status,
                    'note' => $note,
                ]);

                if ($file !== null && $storedPath !== null) {
                    $this->createAttachment($lockedReport, $user, $file, $storedPath, AttachmentType::BuktiSelesai);
                }

                return $lockedReport;
            });
        } catch (Throwable $exception) {
            $this->cleanupOrFail($storedPath === null ? [] : [$storedPath], $exception);

            if ($exception instanceof ReportOperationException) {
                throw $exception;
            }

            throw new ReportOperationException('Perubahan status laporan gagal disimpan.', previous: $exception);
        }
    }

    public function assign(Report $report, User $admin, User $petugas): ReportAssignment
    {
        if (! $admin->isAdmin()) {
            throw new ReportOperationException('Hanya Admin yang dapat menugaskan laporan.');
        }

        if (! $petugas->isPetugas()) {
            throw new ReportOperationException('Petugas yang ditugaskan harus ber-role Petugas Sarpras.');
        }

        try {
            return DB::transaction(function () use ($report, $admin, $petugas): ReportAssignment {
                $lockedReport = Report::query()
                    ->whereKey($report->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedReport->assignments()
                    ->where('is_active', true)
                    ->update(['is_active' => false]);

                return $lockedReport->assignments()->create([
                    'assigned_to_user_id' => $petugas->getKey(),
                    'assigned_by_user_id' => $admin->getKey(),
                    'is_active' => true,
                ]);
            });
        } catch (Throwable $exception) {
            if ($exception instanceof ReportOperationException) {
                throw $exception;
            }

            throw new ReportOperationException('Penugasan laporan gagal disimpan.', previous: $exception);
        }
    }

    private function requiredId(mixed $value, string $attribute): int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {
            throw new ReportOperationException('Data '.$attribute.' tidak valid.');
        }

        return $id;
    }

    /**
     * @param  array<string, mixed>  $files
     * @param  list<string>  $allowedKeys
     */
    private function assertAllowedFileKeys(array $files, array $allowedKeys): void
    {
        if (array_diff(array_keys($files), $allowedKeys) !== []) {
            throw new ReportOperationException('Jenis foto laporan tidak valid.');
        }
    }

    private function validatedFile(mixed $file): ?UploadedFile
    {
        if ($file === null) {
            return null;
        }

        if (! $file instanceof UploadedFile || ! $file->isValid()) {
            throw new ReportOperationException('Foto gagal diunggah. Silakan pilih ulang berkas.');
        }

        $extension = strtolower((string) $file->guessExtension());
        $size = $file->getSize();

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)
            || ! str_starts_with((string) $file->getMimeType(), 'image/')
            || $size === false
            || $size > 2 * 1024 * 1024) {
            throw new ReportOperationException('Foto harus JPG, PNG, atau WebP dengan ukuran maksimal 2 MB.');
        }

        return $file;
    }

    private function storePrivateFile(UploadedFile $file): string
    {
        try {
            $path = $file->store('reports', 'local');
        } catch (Throwable $exception) {
            throw new ReportOperationException('Foto gagal disimpan. Silakan kirim ulang laporan.', previous: $exception);
        }

        if ($path === false) {
            throw new ReportOperationException('Foto gagal disimpan. Silakan kirim ulang laporan.');
        }

        return $path;
    }

    private function createAttachment(
        Report $report,
        User $user,
        UploadedFile $file,
        string $path,
        AttachmentType $type,
    ): ReportAttachment {
        $mimeType = $file->getMimeType();
        $fileSize = $file->getSize();

        if ($mimeType === null || $fileSize === false) {
            throw new ReportOperationException('Metadata foto tidak dapat dibaca.');
        }

        return $report->attachments()->create([
            'uploaded_by_user_id' => $user->getKey(),
            'file_path' => $path,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'type' => $type,
        ]);
    }

    /**
     * @param  list<string>  $paths
     */
    private function cleanupOrFail(array $paths, Throwable $cause): void
    {
        if ($paths !== [] && ! Storage::disk('local')->delete($paths)) {
            throw new ReportOperationException('Transaksi gagal dan berkas privat sementara tidak dapat dibersihkan.', previous: $cause);
        }
    }
}
