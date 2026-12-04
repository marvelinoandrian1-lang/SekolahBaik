<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Exceptions\ReportOperationException;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use App\Services\ExcelExportService;
use App\Services\ReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $reports = Report::query()
            ->visibleTo($user)
            ->where('reporter_user_id', $user->getKey())
            ->with(['category', 'room.building'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('reports.mine', [
            'reports' => $reports,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function exportMine(Request $request, ExcelExportService $excelExportService): BinaryFileResponse
    {
        $user = $request->user();
        $reports = Report::query()
            ->visibleTo($user)
            ->where('reporter_user_id', $user->getKey())
            ->with(['category', 'room.building', 'item'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $rows = $reports->values()->map(fn (Report $report, int $index): array => [
            $index + 1,
            $report->code,
            $report->title,
            $report->category->name,
            $report->room->building->name,
            $report->room->name,
            $report->item ? $report->item->name.' ('.$report->item->inventory_code.')' : '—',
            $report->description,
            $report->status->label(),
            $report->created_at->format('d/m/Y H:i'),
        ]);

        return $excelExportService->download(
            filename: 'laporan-saya-'.now()->format('Y-m-d').'.xlsx',
            sheetName: 'Laporan Saya',
            headers: ['No', 'Kode Laporan', 'Judul', 'Kategori', 'Gedung', 'Ruangan', 'Barang', 'Deskripsi', 'Status', 'Tanggal Dibuat'],
            rows: $rows,
            columnWidths: [
                1 => 6.0,
                2 => 16.0,
                3 => 28.0,
                4 => 18.0,
                5 => 18.0,
                6 => 18.0,
                7 => 26.0,
                8 => 38.0,
                9 => 14.0,
                10 => 18.0,
            ],
        );
    }

    public function create(): View
    {
        return view('reports.create', [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'rooms' => Room::query()->with('building')->orderBy('building_id')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreReportRequest $request, ReportService $reportService): RedirectResponse
    {
        $data = $request->safe()->only(['title', 'description', 'category_id', 'room_id', 'item_id']);

        try {
            $report = $reportService->create(
                $request->user(),
                $data,
                ['bukti_awal' => $request->file('photo')],
            );
        } catch (ReportOperationException $exception) {
            return back()
                ->withInput($request->except('photo'))
                ->withErrors(['submission' => $exception->getMessage()]);
        }

        return to_route('reports.show', $report)
            ->with('success', 'Pengaduan berhasil dikirim. Terima kasih sudah peduli pada sekolah!');
    }

    public function items(Room $room): JsonResponse
    {
        return response()->json(
            $room->items()
                ->orderBy('name')
                ->get(['id', 'inventory_code', 'name']),
        );
    }

    public function changeStatus(UpdateReportStatusRequest $request, Report $report, ReportService $reportService): RedirectResponse
    {
        $data = $request->validated();

        try {
            $reportService->changeStatus(
                $report,
                $request->user(),
                ReportStatus::from($data['status']),
                $data['note'] ?? null,
                ['bukti_selesai' => $request->file('bukti_selesai')],
            );
        } catch (ReportOperationException $exception) {
            return back()
                ->withInput($request->except('bukti_selesai'))
                ->withErrors(['status' => $exception->getMessage()]);
        }

        return to_route('reports.show', $report)
            ->with('success', 'Pembaruan berhasil disimpan. Status dan catatan sudah dapat dilihat siswa.');
    }

    public function show(Report $report): View
    {
        Gate::authorize('view', $report);

        $report->load([
            'reporter',
            'category',
            'room.building',
            'room.rayon.pembimbing',
            'room.pj',
            'item',
            'histories' => fn ($query) => $query->with('changedBy')->orderBy('changed_at')->orderBy('id'),
            'assignments' => fn ($query) => $query->with(['assignedTo', 'assignedBy'])->orderBy('assigned_at')->orderBy('id'),
            'attachments' => fn ($query) => $query->orderBy('created_at')->orderBy('id'),
        ]);

        return view('reports.show', [
            'report' => $report,
            'petugasUsers' => auth()->user()->isAdmin()
                ? User::query()
                    ->where('role_id', Role::query()->where('name', 'Petugas Sarpras')->value('id'))
                    ->orderBy('name')
                    ->get(['id', 'name'])
                : collect(),
        ]);
    }

    public function attachment(Report $report, ReportAttachment $attachment): StreamedResponse
    {
        abort_unless($attachment->report_id === $report->getKey(), 404);

        Gate::authorize('view', $report);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($attachment->file_path), 404);

        return $disk->response(
            $attachment->file_path,
            null,
            [
                'Content-Type' => $attachment->mime_type,
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline',
        );
    }
}
